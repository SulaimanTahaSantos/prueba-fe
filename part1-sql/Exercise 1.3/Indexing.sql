-- Mirando las consultas que escribiste anteriormente, sugiere 2-3 índices que mejorarían su rendimiento. Para cada uno, explique: - Qué tabla y columnas - Por qué ayuda.

-- 1) Index para filtro y join en meter_readings por contract_id + reading_date
CREATE INDEX IX_meter_readings_contract_date ON meter_readings (contract_id, reading_date)
-- Por qué: en la consulta 1 y el stored procedure se filtra por contract_id y mes/fecha.
-- Esto acelera el acceso a las lecturas de un contrato específico y reduce table scan.

-- 2) Index en invoices por contract_id + billing_period
CREATE INDEX IX_invoices_contract_period ON invoices (contract_id, billing_period)
-- Por qué: en el stored procedure se comprueba existencia de factura para (contrato, período).
-- El índice permite detectar duplicados rápidamente y mejorar operaciones de validación y búsqueda.

-- 3) Index para contracts en status y client_id
CREATE INDEX IX_contracts_status_client ON contracts (status, client_id)
-- Por qué: en las consultas 1, 2 y 3 se filtran contratos activos y luego se hace join por client_id.
-- Ayuda a leer solo los contratos activos y optimiza joins a clientes/tarifas.


