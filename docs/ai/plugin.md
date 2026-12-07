# Gesimatic Static Forms

El slug y el dominio de traducción son `gesimatic-static-forms`. Aplica el [AGENTS.md del repositorio](../../AGENTS.md) y las [instrucciones comunes de Gesimatic](common/).

## Propósito

Gesimatic Static Forms ofrece formularios preconstruidos como bloques de WordPress. El editor inserta el bloque en una página o entrada y ajusta las opciones disponibles del formulario. La estructura y el comportamiento vienen definidos por el plugin, de modo que el editor puede publicar el formulario sin montarlo campo por campo con Gesimatic Forms u otro constructor.

Un formulario puede limitarse a recoger y enviar datos o ejecutar una acción concreta en el servidor, como registrar un usuario o iniciar una sesión. El único formulario implementado actualmente es **User Register** (`user-register`). El inicio de sesión es un ejemplo de ampliación futura.

## Dependencias y arranque

- El plugin declara WordPress 6.5 como mínimo y requiere `gesimatic` y `gesimatic-action-scheduler`. Core proporciona la integración REST compartida y Gesimatic Action Scheduler ejecuta las tareas de limpieza de registros pendientes. Aunque la cabecera de Static Forms indica PHP 7.0, las dependencias requieren PHP 8.0 o superior.
- El archivo principal carga el autoloader de Composer cuando está presente. Si falta, registra el autoloader PSR-4 de respaldo para `GesimaticStaticForms\`, cuyo código reside en `includes/`.
- El archivo principal crea una instancia de `GesimaticStaticForms\Core\Core`. Esta conecta los bloques, el controlador REST, las acciones de cada formulario y los callbacks del ciclo de registro de usuarios.

## Formulario de registro

1. `includes/Blocks/Blocks.php` registra `gesimatic-static-forms/user-register` y genera su HTML en el servidor. `blocks/user-register/block.json` define los atributos del bloque, entre ellos las etiquetas y el rol configurado. El código del editor vive en `blocks/user-register/src/` y se compila con `npm run build:user-register`. El script de envío del formulario es `blocks/user-register/gesimatic-static-forms-user-register.js`.
2. El script envía el formulario a `POST /wp-json/gesimatic-static-forms/v1/user-register` cuando WordPress utiliza la ruta REST habitual. Core incorpora `StaticFormsController` mediante el filtro `gesimatic_api_controllers`. El controlador selecciona la acción mediante el filtro `gesimatic_static_forms` y llama a sus métodos `validate` y `handle`. La clase `includes/Api/Api.php` contiene una ruta anterior que el arranque actual deja sin registrar.
3. `UserRegisterAction` valida los datos en el servidor y resuelve el rol permitido a partir del bloque guardado. Crea una cuenta pendiente con una contraseña aleatoria y envía un enlace para establecer la contraseña.
4. El mismo manejador programa una limpieza a las 24 horas mediante Gesimatic Action Scheduler. La tarea usa el hook `gesimatic_cleanup_user`, recibe el ID del usuario y pertenece al grupo `gesimatic`. Si el programador no está disponible, el registro devuelve un error 503 antes de crear la cuenta. Core del propio plugin registra tanto el callback de limpieza como el del restablecimiento de contraseña.

Al establecer la contraseña, el callback borra `_gesimatic_pending_activation` y `_gesimatic_activation_expire`. La limpieza exige que la cuenta siga pendiente y que haya vencido, lo que protege también las cuentas activadas que conservaron una fecha de expiración. Conserva el hook, el grupo y los argumentos de las tareas pendientes al cambiar la implementación.

## Incorporar formularios

Define los campos, las opciones del editor y el comportamiento del envío para cada bloque. Si el formulario necesita una acción en el servidor, registra sus callbacks de validación y ejecución mediante `gesimatic_static_forms` y reutiliza el controlador y los validadores existentes cuando encajen. Verifica los datos y permisos en el servidor antes de realizar la acción. Mantén estables los nombres de bloques y los atributos ya guardados para que sigan funcionando los formularios publicados.
