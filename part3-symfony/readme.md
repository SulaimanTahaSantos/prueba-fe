### A) ¿Cómo evitaría que el mismo contrato se sincronice dos veces simultáneamente (por ejemplo, si alguien hace clic en el botón dos veces rápidamente)?

Hay dos formas de abordarlo.

A nivel de frontend, deshabilitaría el botón tras el primer clic y mostraría un indicador de carga (spinner) para evitar múltiples envíos por parte del usuario.

La solución principal debe estar en backend. En Symfony, añadiría un estado al contrato (por ejemplo, `en_progreso`) y antes de iniciar la sincronización comprobaría si ya está en proceso, evitando así ejecuciones duplicadas.


### B) Si la API ERSE está temporalmente caída, ¿qué harías con la solicitud de sincronización para que no se pierda?

Para que no se pierda la solicitud, lo que haría es gestionarla de forma asíncrona, de manera que se guarde y se intente de nuevo cuando la API ERSE vuelva a estar disponible, evitando así perder los datos.


### C) ¿Dónde almacenaría la URL de la API ERSE y el token Bearer en su marco? ¿Por qué?

Almacenaría la URL de la API y el token Bearer en variables de entorno.

Esto se hace por seguridad, ya que son datos sensibles y no deben estar directamente en el código ni subirse a repositorios como Git. De esta forma se pueden gestionar de forma segura y cambiar según el entorno.