-- Para cada país ("ES" y "PT"), encuentre el número total de contratos activos y el consumo mensual promedio (kWh) en los últimos 6 meses.

WITH last_6_months AS (
    SELECT contract_id, kwh_consumed
    FROM meter_readings
    WHERE reading_date >= DATEADD(month, -6, GETDATE())
      AND reading_date < GETDATE()
),
active_contracts AS (
    SELECT c.id AS contract_id, cl.country
    FROM contracts c
    JOIN clients cl ON c.client_id = cl.id
    WHERE c.status = 'active'
)
SELECT
    ac.country,
    COUNT(DISTINCT ac.contract_id) AS active_contracts,
    COALESCE(SUM(l6.kwh_consumed) / 6.0, 0) AS avg_monthly_kwh
FROM active_contracts ac
LEFT JOIN last_6_months l6 
    ON ac.contract_id = l6.contract_id
WHERE ac.country IN ('ES', 'PT')
GROUP BY ac.country
ORDER BY ac.country;