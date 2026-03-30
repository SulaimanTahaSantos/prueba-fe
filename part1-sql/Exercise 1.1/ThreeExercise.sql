-- Encuentre a todos los clientes que tienen al menos un contrato pero NUNCA han recibido una factura. Devolución: nombre del cliente, fiscal_id y recuento de contratos.

SELECT
    c.full_name AS client_name,
    c.fiscal_id,
    COUNT(co.id) AS contract_count
FROM clients c
JOIN contracts co ON c.id = co.client_id
WHERE NOT EXISTS (
    SELECT 1
    FROM invoices i
    JOIN contracts co2 ON i.contract_id = co2.id
    WHERE co2.client_id = c.id
)
GROUP BY c.id, c.full_name, c.fiscal_id
ORDER BY contract_count DESC;

