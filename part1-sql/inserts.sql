-- Sample data inserts for testing the query
-- Insert clients
INSERT INTO clients (fiscal_id, full_name, email, country) VALUES
('12345678A', 'Juan Pérez García', 'juan.perez@email.com', 'ES'),
('87654321B', 'María López Sánchez', 'maria.lopez@email.com', 'ES'),
('11111111C', 'Pedro Martínez Ruiz', 'pedro.martinez@email.com', 'PT'),
('22222222D', 'Ana Fernández Gómez', 'ana.fernandez@email.com', 'ES');

-- Insert tariffs
INSERT INTO tariffs (code, description, price_per_kwh, fixed_monthly, country, active) VALUES
('FIX_2024', 'Tarifa fija 2024', 0.150000, 15.00, 'ES', 1),
('INDEX_ES', 'Tarifa indexada España', 0.140000, 10.00, 'ES', 1),
('FIX_PT', 'Tarifa fija Portugal', 0.160000, 12.00, 'PT', 1),
('INDEX_PT', 'Tarifa indexada Portugal', 0.155000, 11.00, 'PT', 1);

-- Insert contracts (some active, some cancelled)
INSERT INTO contracts (client_id, tariff_id, cups, start_date, end_date, status) VALUES
(1, 1, 'ES1234567890123456AB', '2024-01-01', NULL, 'active'),
(2, 2, 'ES9876543210987654CD', '2024-03-01', NULL, 'active'),
(3, 3, 'PT1111111111111111EF', '2024-02-01', NULL, 'active'),
(4, 4, 'PT2222222222222222GH', '2024-01-15', '2025-12-31', 'cancelled'),
(1, 2, 'ES5555555555555555IJ', '2023-06-01', NULL, 'active');

-- Insert meter readings for current year (2026)
INSERT INTO meter_readings (contract_id, reading_date, kwh_consumed, source) VALUES
-- Contract 1 readings
(1, '2026-01-15', 250.500, 'smart_meter'),
(1, '2026-02-15', 220.300, 'smart_meter'),
(1, '2026-03-15', 200.100, 'smart_meter'),
-- Contract 2 readings
(2, '2026-01-20', 180.400, 'manual'),
(2, '2026-02-20', 190.600, 'manual'),
-- Contract 3 readings
(3, '2026-01-10', 300.800, 'smart_meter'),
(3, '2026-02-10', 280.200, 'smart_meter'),
(3, '2026-03-10', 320.500, 'smart_meter'),
-- Contract 5 readings (another contract for client 1)
(5, '2026-01-25', 150.300, 'estimate'),
(5, '2026-02-25', 160.700, 'estimate');

-- Insert some readings for previous year (to ensure filtering works)
INSERT INTO meter_readings (contract_id, reading_date, kwh_consumed, source) VALUES
(1, '2025-12-15', 240.000, 'smart_meter'),
(2, '2025-11-20', 170.000, 'manual');

-- Insert some invoices for testing (some clients will have invoices, others won't)
INSERT INTO invoices (contract_id, billing_period, total_kwh, total_amount, status, issued_at) VALUES
-- Contract 1 (client 1) - has invoices
(1, '2025-12', 240.000, 42.00, 'paid', '2025-12-31 10:00:00'),
(1, '2026-01', 250.500, 44.34, 'paid', '2026-01-31 10:00:00'),
-- Contract 2 (client 2) - has invoices
(2, '2025-11', 170.000, 26.80, 'paid', '2025-11-30 10:00:00'),
(2, '2026-01', 180.400, 28.46, 'issued', '2026-01-31 10:00:00');