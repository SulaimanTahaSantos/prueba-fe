# Parte 1 - Consultas SQL

## Ejercicio 1.1

### A) Contratos activos con consumo anual
Necesitaba juntar info de contratos activos con nombres de clientes y códigos de tarifa, más el consumo total del año. Unimos 4 tablas (contracts, clients, tariffs, meter_readings) porque cada dato venía de una tabla diferente. Filtramos solo contratos 'active' y lecturas del año actual con YEAR(). Agrupamos por contrato para sumar kWh y ordenamos por consumo total descendente.

### B) Contratos activos y consumo promedio por país
Para cada país, queríamos contar contratos activos y calcular consumo promedio mensual de los últimos 6 meses. Usamos CTEs para organizar: uno trae lecturas recientes, otro contratos activos con países. LEFT JOIN incluye contratos sin lecturas (evitando excluirlos). Sumamos todo el consumo y dividimos entre 6 meses para el promedio.

### C) Clientes con contratos pero sin facturas
Buscábamos clientes que tienen contratos pero jamás han recibido facturas. Unimos clients y contracts, pero el truco fue usar NOT EXISTS a nivel cliente (no contrato) para verificar que ningún contrato suyo tenga facturas. Si uno solo tiene factura, el cliente entero se excluye. Agrupamos y contamos contratos por cliente.


## Ejercicio 1.2: Stored Procedure sp_GenerateInvoice

Pensamos en el procedimiento como un "generador automático de facturas" que debe ser robusto y seguro. Hay que identificar qué necesita un contrato específico y un mes concreto.

**Primero, los parámetros:** Decidimos que reciba `@contract_id` y `@billing_period` porque son los datos mínimos para identificar exactamente qué facturar. El período como VARCHAR(7) nos permite usar formatos como '2026-02' que son fáciles de manejar.

**Luego, las validaciones críticas:** Antes de calcular nada, verificamos que el contrato existe y está activo (no queremos facturar contratos cancelados). También comprobamos que no haya ya una factura para ese mes, para evitar duplicados que causarían problemas.

**El cálculo de consumo:** Para `total_kwh`, sumamos todas las lecturas del contador de ese contrato en ese mes específico. Usamos `CONVERT(VARCHAR(7), reading_date, 120)` para extraer 'YYYY-MM' de las fechas, que es eficiente y preciso.

**Los datos de tarifa:** Necesitamos el precio por kWh y el fijo mensual de la tarifa asociada al contrato. Un JOIN con la tabla tariffs nos da esto directamente.

**Cálculo del total:** La fórmula `(total_kwh * precio_kwh) + fijo_mensual` es straightforward, pero decidimos permitir `total_kwh = 0` si no hay lecturas (tal vez el cliente no consumió), en lugar de fallar.

**Inserción y retorno:** Creamos la factura en estado 'draft' para que pueda revisarse después. Usamos `SCOPE_IDENTITY()` para obtener el ID generado y devolver todos los datos de la factura creada.

**Manejo de errores:** TRY/CATCH es esencial porque pueden pasar muchas cosas malas: contrato inexistente, tarifa no encontrada, duplicados. Cada error lanza un mensaje claro con `RAISERROR` para que el sistema sepa qué salió mal.

En resumen, priorizamos la seguridad (validaciones), la precisión (cálculos correctos) y la usabilidad (manejo de errores claro y retorno de datos).


## Ejercicio 1.3: Optimización con Índices

### El Problema
Las consultas que escribimos funcionan bien con pocos datos, pero cuando la base crece (millones de lecturas, miles de contratos), las búsquedas se vuelven lentas. Por eso necesitamos índices: son como "atajos" que SQL Server usa para encontrar filas rápidamente sin leer toda la tabla.

### Cómo llegamos a estos 3 índices

**1) `IX_meter_readings_contract_date` en meter_readings**
Miramos las consultas y vimos que constantemente filtran por `contract_id` y `reading_date` (fecha o mes). En OneExercise buscamos "lecturas de este año para este contrato", en TwoExercise "últimos 6 meses" y en sp_GenerateInvoice "lecturas de este mes". Un índice que combine contract_id + reading_date acelera porque SQL no tiene que escanear toda la tabla, simplemente salta a la rama del índice.

**2) `IX_invoices_contract_period` en invoices**
En sp_GenerateInvoice validamos "¿ya existe factura para este contrato en este período?" Eso es una búsqueda (contract_id, billing_period). Sin índice, SQL miraría faila por fila. Con índice, encuentra la respuesta en microsegundos. También ayuda en ThreeExercise que busca "clientes sin facturas".

**3) `IX_contracts_status_client` en contracts**
Todas nuestras consultas filtran por `status = 'active'` y después hacen JOIN a clientes. Sin índice, SQL lee todos los contratos. Con este índice, primero filtra "solo activos" y luego accede directo a los clientes. Ganancia enorme en tablas grandes.

### Conclusion
Con estos 3 índices, tus 3 consultas y el procedimiento ejecutan mucho más rápido sin cambiar ni una línea de código SQL. Solo agregamos estructura de datos que el motor aprovecha automáticamente.


