# Ejercicio 4.1

## Context

The team needs to implement a feature: every night at 03:00, the system must generate invoices for all active contracts for the previous month. There are currently ~10,000 active contracts. The process must:

- Not duplicate invoices if run twice for the same period
- Log which contracts succeeded and which failed
- Continue processing even if one contract fails
- Send a summary email when finished

---

## EXERCISE 4.1 - Implementation Approach

Describe how you would implement this using your chosen framework (Symfony or Yii2). Your answer should cover:

### a) How you would trigger the job (cron, Symfony Command)

Crear un Symfony Command (`app:generate-invoices`) que contenga la lógica de generación de facturas para todos los contratos activos del mes anterior. Programar un cron job que ejecute el comando cada noche a las 03:00:

```
0 3 * * * /usr/bin/php /ruta/proyecto/bin/console app:generate-invoices
```

### b) The high-level flow of your code

1. Tomar el mes anterior al día de ejecución para determinar el periodo de la factura.
2. Obtener todos los contratos activos: `SELECT * FROM contracts WHERE status = 'active'`
3. Para cada contrato: verificar si ya existe factura para ese contrato y periodo; si existe, saltar al siguiente.
4. Contar total de facturas exitosas y fallidas y guardar lista de contratos que fallaron.
5. Enviar un correo con los números de facturas generadas, fallidas y lista de contratos con errores.

### c) How you handle errors for individual contracts without stopping the whole batch

- En el bucle que procesa cada contrato, envolver en un `try/catch` cada generación de factura.
- Guardar en un log o en un array los contratos que fallaron para incluirlos en el resumen final.
- Al capturar la excepción, el bucle no se interrumpe, por lo que los siguientes contratos siguen procesándose normalmente.
- Al finalizar, se envía un correo con total de éxitos y fallos, incluyendo los contratos que fallaron.

**Ejemplo en código** (`src/Command/GenerateInvoicesCommand.php`):

```php
foreach ($contracts as $contract) {
    try {
        // Servicio de Symfony que genera la factura
        $invoiceService->generateInvoice($contract, $month, $year);

        // Log de éxito usando el logger de Symfony
        $this->logger->info("Factura generada para contrato {$contract->getId()}");

        $successCount++;

    } catch (\Exception $e) {
        // Log del fallo
        $this->logger->error(
            "Error al generar factura para contrato {$contract->getId()}: " . $e->getMessage()
        );

        $failureCount++;
        $failedContracts[] = $contract->getId();

        // El bucle sigue con el siguiente contrato
        continue;
    }
}

// Al final del comando, enviar resumen por correo
$emailService->sendSummary($successCount, $failureCount, $failedContracts);
```

### d) How you prevent duplicate invoices

Hacer una restricción por `contract_id`, `month`, `year` para que no haya más de una factura con el mismo id de contrato, mes y año.

**Ejemplo:**

```php
$existingInvoice = $invoiceRepository->findOneBy([
    'contract' => $contract,
    'month'    => $month,
    'year'     => $year,
]);

if ($existingInvoice) {
    // Saltar este contrato, ya tiene factura
    continue;
}
```

---

# Ejercicio 4.2 - Preguntas de escala

> Respuesta breve (2-4 oraciones cada una)

### a) Si el número de contratos crece a 100.000, el proceso nocturno lleva demasiado tiempo. ¿Qué cambiarías para hacerlo más rápido?

Procesamiento por lotes, dividir la consulta en grupos de por ejemplo 1.000-3.000 registros e iterar sobre ellos, evitando cargar todo en la memoria de una vez.

Revisar que los campos usados en WHERE y JOIN tengan índices adecuados; un índice mal puesto en una tabla grande multiplica el tiempo de consulta.

Ejecución asíncrona: si el proceso lo permite, moverlo a una cola a través de Symfony Messenger para que corra en varios backgronds jobs que corran en paralelo y así acabar antes.

### b) Te das cuenta de que el proceso a veces falla en el contrato #5,000 debido a un tiempo de espera de la base de datos. ¿Qué investigarías y cómo lo arreglarías?

Revisar los logs para ver si el error está en algún parámetro de la consulta, una relación que genera un producto cartesiano accidentalmente o un timeout configurado demasiado bajo en el servidor.

Si los logs no revelan nada obvio, entonces revisar si hay consultas N+1, JOIN sin índice o lógica de negocio que se ejecuta en bucle innecesariamente.

### c) Un compañero sugiere ejecutar el proceso durante el horario comercial en lugar de por la noche. ¿Qué preocupaciones plantearías?

Ejecutar el proceso durante el horario comercial no es recomendable, porque la gente está usando el sistema y podría afectar el rendimiento. Además, cualquier cambio en producción durante el día puede causar problemas visibles para los usuarios. Por eso, lo mejor es hacerlo durante los picos donde hay menos trabajo.