-- Enumere todos los contratos activos con su nombre de cliente, código de tarifa y total de kWh consumidos en el año en curso. Orden por kWh total descendente. (Pista: tendrás que UNIRTE a varias tablas.)

SELECT co.id, c.full_name AS client_name, t.code AS tariff_code,
    SUM(mr.kwh_consumed) AS total_kwh FROM contracts co
JOIN clients c ON co.client_id = c.id
JOIN tariffs t ON co.tariff_id = t.id
JOIN meter_readings mr ON co.id = mr.contract_id
WHERE co.status = 'active'
AND YEAR(mr.reading_date) = YEAR(GETDATE())
GROUP BY co.id, c.full_name, t.code
ORDER BY total_kwh DESC;


