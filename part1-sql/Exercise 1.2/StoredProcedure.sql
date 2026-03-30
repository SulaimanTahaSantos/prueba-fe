-- Diseñe un procedimiento almacenado llamado sp_GenerateInvoice que: - Recibe @contract_id INT y @billing_period VARCHAR(7) (por ejemplo, '2026-02'). - Comprueba que el contrato está activo y que no existe ninguna factura para ese período. - Calcula la factura: total_kwh = SUMA de lecturas de metros para ese contrato en ese mes total_amount = (total_kwh * tarif.price_per_kwh) + tarif.fixed_monthly - Inserta una nueva factura con el estado 'draft'. Devuelve los datos de la factura creados. - Maneja errores: ¿qué sucede si no hay lecturas para el período? ¿Qué pasa si el contrato no existe? Usa TRY/CATCH.

CREATE PROCEDURE sp_GenerateInvoice
    @contract_id INT,
    @billing_period VARCHAR(7)
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @total_kwh DECIMAL(12,3) = 0;
    DECLARE @price_per_kwh DECIMAL(10,6);
    DECLARE @fixed_monthly DECIMAL(10,2);
    DECLARE @total_amount DECIMAL(10,2);
    DECLARE @new_invoice_id INT;

    BEGIN TRY
        -- Verificar que el contrato existe y está activo
        IF NOT EXISTS (SELECT 1 FROM contracts WHERE id = @contract_id AND status = 'active')
        BEGIN
            RAISERROR('El contrato no existe o no está activo.', 16, 1);
            RETURN;
        END

        -- Verificar que no existe factura para este período
        IF EXISTS (SELECT 1 FROM invoices WHERE contract_id = @contract_id AND billing_period = @billing_period)
        BEGIN
            RAISERROR('Ya existe una factura para este contrato en el período especificado.', 16, 1);
            RETURN;
        END

        -- Calcular total_kwh (suma de lecturas del mes)
        SELECT @total_kwh = COALESCE(SUM(kwh_consumed), 0)
        FROM meter_readings
        WHERE contract_id = @contract_id
          AND CONVERT(VARCHAR(7), reading_date, 120) = @billing_period;

        -- Si no hay lecturas, podríamos permitirlo (total_kwh = 0) o lanzar error
        -- En este caso, permitimos total_kwh = 0 pero podríamos agregar validación si se requiere

        -- Obtener datos de la tarifa
        SELECT @price_per_kwh = t.price_per_kwh, @fixed_monthly = t.fixed_monthly
        FROM tariffs t
        JOIN contracts c ON c.tariff_id = t.id
        WHERE c.id = @contract_id;

        IF @price_per_kwh IS NULL
        BEGIN
            RAISERROR('No se pudo encontrar la tarifa para el contrato.', 16, 1);
            RETURN;
        END

        -- Calcular total_amount
        SET @total_amount = (@total_kwh * @price_per_kwh) + @fixed_monthly;

        -- Insertar nueva factura
        INSERT INTO invoices (contract_id, billing_period, total_kwh, total_amount, status)
        VALUES (@contract_id, @billing_period, @total_kwh, @total_amount, 'draft');

        SET @new_invoice_id = SCOPE_IDENTITY();

        -- Devolver los datos de la factura creada
        SELECT id, contract_id, billing_period, total_kwh, total_amount, status, issued_at, created_at
        FROM invoices
        WHERE id = @new_invoice_id;

    END TRY
    BEGIN CATCH
        -- Manejar errores
        DECLARE @ErrorMessage NVARCHAR(4000) = ERROR_MESSAGE();
        DECLARE @ErrorSeverity INT = ERROR_SEVERITY();
        DECLARE @ErrorState INT = ERROR_STATE();

        RAISERROR(@ErrorMessage, @ErrorSeverity, @ErrorState);
    END CATCH
END

