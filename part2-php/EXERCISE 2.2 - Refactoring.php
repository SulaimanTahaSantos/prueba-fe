<?php

/**
 * Part 2 - Code to review and refactor.
 *
 * Instructions: See the PDF for exercises 2.1 and 2.2.
 */
class InvoiceCalculator
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function calculate($contractId, $month)
    {
        // ✓ VALIDACIÓN (FIX #4): Parámetros de entrada
        if (!is_int($contractId) || $contractId <= 0) {
            throw new \InvalidArgumentException("Contract ID debe ser entero positivo");
        }
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            throw new \InvalidArgumentException("Month debe ser YYYY-MM");
        }

        // ✓ FIX SQL INJECTION #1: Prepared statement
        $stmt = $this->db->prepare(
            "SELECT c.*, t.code as tariff_code, t.price_per_kwh, t.fixed_monthly
             FROM contracts c JOIN tariffs t ON c.tariff_id = t.id
             WHERE c.id = ?"
        );
        $stmt->execute([$contractId]);
        $contract = $stmt->fetch();

        if (!$contract) {
            throw new \Exception("Contract not found");
        }

        // ✓ FIX SQL INJECTION #2: Prepared statement
        $stmt = $this->db->prepare(
            "SELECT SUM(kwh_consumed) as total
             FROM meter_readings
             WHERE contract_id = ?
             AND DATE_FORMAT(reading_date, '%Y-%m') = ?"
        );
        $stmt->execute([$contractId, $month]);
        $readings = $stmt->fetch();

        $totalKwh = $readings['total'] ?? 0;

        if (strpos($contract['tariff_code'], 'FIX') !== false) {
            $amount = $totalKwh * $contract['price_per_kwh'];
            $amount += $contract['fixed_monthly'];
            if ($contract['tariff_code'] == 'FIX_PROMO') {
                $amount = $amount * 0.9;
            }
        } elseif (strpos($contract['tariff_code'], 'INDEX') !== false) {
            // ✓ FIX MALAS PRÁCTICAS #6 y #7: Manejo de API con timeout y validación
            try {
                $context = stream_context_create(['http' => ['timeout' => 5]]);
                $spotPrice = @file_get_contents(
                    "https://api.energy-market.eu/spot?month=" . urlencode($month),
                    false,
                    $context
                );

                if ($spotPrice === false) {
                    throw new \Exception("No se pudo conectar con API de precios spot");
                }

                $spotData = json_decode($spotPrice, true);

                // ✓ FIX #7: Validar que JSON decodificó correctamente
                if ($spotData === null || !isset($spotData['avg_price'])) {
                    throw new \Exception("Respuesta inválida de API: campo avg_price no encontrado");
                }

                $amount = $totalKwh * $spotData['avg_price'];
                $amount += $contract['fixed_monthly'];
                if ($totalKwh > 500) {
                    $amount = $amount * 0.95;
                }
            } catch (\Exception $e) {
                throw new \Exception("Error al obtener precio spot: " . $e->getMessage());
            }
        } elseif ($contract['tariff_code'] == 'FLAT_RATE') {
            $amount = $contract['fixed_monthly'];
        } else {
            // ✓ FIX #5: Excepción en lugar de echo
            throw new \Exception("Unknown tariff type: " . $contract['tariff_code']);
        }

        if ($contract['country'] == 'PT') {
            $tax = $amount * 0.23;
        } else {
            $tax = $amount * 0.21;
        }

        $total = $amount + $tax;

        // ✓ FIX #8: Transacciones para garantizar consistencia
        try {
            $this->db->beginTransaction();

            // ✓ FIX SQL INJECTION #3: Prepared statement
            $stmt = $this->db->prepare(
                "INSERT INTO invoices (contract_id, billing_period, total_kwh, total_amount, status)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([$contractId, $month, $totalKwh, $total, 'draft']);

            $this->db->commit();

            return [
                'status' => 'success',
                'total' => $total,
                'contract_id' => $contractId,
                'billing_period' => $month,
                'message' => "Invoice created: $total EUR"
            ];
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw new \Exception("Error al crear factura: " . $e->getMessage());
        }
    }
}
