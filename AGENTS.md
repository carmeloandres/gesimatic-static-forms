# Gesimatic — Guía de desarrollo para agentes de IA

Este repositorio forma parte del ecosistema **Gesimatic**.

Antes de realizar modificaciones, comprende el objetivo del plugin, inspecciona su arquitectura actual y aplica las reglas de este documento y de la documentación situada en `docs/ai/`.

Las instrucciones comunes situadas en `docs/ai/common/` definen las normas generales que deben seguir todos los plugins del ecosistema Gesimatic.

Las instrucciones específicas de `docs/ai/plugin.md` describen el comportamiento, arquitectura y particularidades de este plugin.

---

## 1. Objetivo

El código generado o modificado debe ser:

1. Seguro.
2. Estable.
3. Mantenible.
4. Consistente con el proyecto.
5. Fácil de comprender.
6. Compatible con WordPress y con las versiones declaradas por el repositorio.

No sacrificar claridad, seguridad o compatibilidad para reducir unas pocas líneas de código.

Evitar tanto la duplicación innecesaria como la sobreingeniería.

---

## 2. Documentación obligatoria

Consulta los siguientes documentos cuando la tarea afecte a sus respectivas áreas:

1. `docs/ai/plugin.md`
2. `docs/ai/common/01-project.md`
3. `docs/ai/common/02-architecture.md`
4. `docs/ai/common/03-wordpress.md`
5. `docs/ai/common/04-security.md`
5. `docs/ai/common/05-api.md`


### Prioridad de las instrucciones

Aplicar las instrucciones en este orden:

1. Requisitos expresos de la tarea actual.
2. Reglas obligatorias de este `AGENTS.md`.
3. Reglas específicas de `docs/ai/plugin.md`.
4. Reglas comunes de `docs/ai/`.
5. Convenciones observadas en el código existente.

Si dos instrucciones parecen contradictorias, no asumir una solución silenciosamente. Explicar la contradicción antes de realizar un cambio que pueda afectar a la arquitectura, seguridad o compatibilidad.

---

## 3. Tecnologías

El ecosistema Gesimatic utiliza habitualmente:

* PHP.
* Composer.
* Autoload PSR-4.
* PSR-12.
* WordPress.
* WordPress REST API.
* JavaScript moderno.

Algunos plugins también pueden utilizar:

* WordPress Multisite.
* Action Scheduler.
* React.
* herramientas de compilación de assets;
* servicios remotos del ecosistema Gesimatic.

Antes de utilizar una tecnología, comprobar que forma parte del repositorio actual.

Las versiones mínimas de PHP, WordPress, Composer, Node.js y demás dependencias deben obtenerse de los archivos reales del proyecto, especialmente:

* `composer.json`;
* cabecera principal del plugin;
* `package.json`;
* archivos de configuración;
* `docs/ai/plugin.md`.

No modificar versiones mínimas, dependencias o requisitos de plataforma sin autorización expresa.

---

## 4. Composer y autoload PSR-4

El código orientado a objetos del plugin utiliza Composer y autoload PSR-4.

No utilizar para cargar clases propias:

* `require`;
* `require_once`;
* `include`;
* `include_once`.

Nunca modificar el namespace raíz del proyecto salvo autorización expresa.

---

## 5. Estructura base y funcionalidad compartida

El código PHP cargado mediante PSR-4 parte habitualmente de:

```text
includes/
```

La estructura base prevista incluye:

```text
includes/
└── Core/
    ├── Core.php
    ├── Setup.php
    └── Config.php
```

### `Core.php`

`includes/Core/Core.php` coordina el núcleo y la carga modular del plugin.

Puede encargarse de:

* iniciar módulos;
* registrar servicios;
* conectar hooks de WordPress;
* coordinar componentes;
* preparar integraciones.

No debe acumular lógica de negocio que pertenezca a servicios, controladores, manejadores u otros componentes.

### `Setup.php`

`includes/Core/Setup.php` coordina el ciclo de vida del plugin:

* activación;
* desactivación;
* actualizaciones;
* migraciones;
* desinstalación o borrado.

No heredar de `Setup` únicamente para reutilizar constantes o métodos.

### `Config.php`

`includes/Core/Config.php` es opcional.

Puede utilizarse para constantes estructurales compartidas, como:

* nombres internos de opciones;
* slugs;
* identificadores;
* versiones de esquema;
* nombres de hooks;
* nombres de capacidades.

No utilizar constantes para valores modificables por el usuario, credenciales, tokens o configuración dinámica.

No almacenar lógica en Config.

Config únicamente define constantes.

No debe contener métodos, lógica de negocio ni acceso a WordPress.

### Funcionalidad compartida

`Support.php` es opcional y no constituye un contenedor obligatorio de métodos comunes.

La funcionalidad compartida debe agruparse en clases con nombres y responsabilidades claras.

Pueden crearse, cuando estén justificadas:

* servicios;
* validadores;
* normalizadores;
* transformadores;
* repositorios;
* helpers;
* clientes HTTP;
* componentes de seguridad;
* formatters;
* factories.

Los métodos estáticos pueden utilizarse para operaciones pequeñas, deterministas y sin estado.

La lógica que dependa de WordPress, configuración, almacenamiento, HTTP, usuario actual u otros componentes debe ubicarse preferentemente en clases específicas con dependencias explícitas.

No duplicar implementaciones en varias clases.

No crear una abstracción nueva únicamente porque una operación pueda reutilizarse hipotéticamente en el futuro.

Consultar `docs/ai/common/02-architecture.md` para las reglas completas.

---

## 6. Reglas obligatorias

Estas reglas deben cumplirse siempre.

No cambiar nombres de clases, namespaces,
directorios o archivos únicamente por preferencia
de estilo.

Si existe una mejora estructural,
proponerla antes de aplicarla.

### Compatibilidad

* No romper compatibilidad hacia atrás sin autorización expresa.
* No modificar APIs públicas sin advertirlo.
* No eliminar o renombrar hooks, filtros, endpoints, clases públicas o claves persistentes sin analizar el impacto.
* No cambiar contratos públicos silenciosamente.
* Cuando una ruptura sea necesaria, proponer una estrategia de migración.

### Arquitectura

* Respetar la arquitectura existente.
* Buscar implementaciones similares antes de crear una nueva.
* No introducir capas, patrones o abstracciones innecesarias.
* Mantener las responsabilidades separadas.
* No utilizar herencia únicamente para reutilizar código.
* No realizar refactorizaciones amplias como efecto secundario de una tarea pequeña.
* No modificar archivos no relacionados salvo necesidad justificada.
* No realizar refactorizaciones amplias durante una tarea cuyo objetivo sea corregir un bug o implementar una funcionalidad puntual.
* Las refactorizaciones importantes deben proponerse por separado.

### Código PHP

* Seguir PSR-12.
* Utilizar `declare(strict_types=1);` cuando sea coherente con el repositorio.
* Utilizar namespaces en las clases cargadas mediante PSR-4.
* Utilizar tipos en parámetros, retornos y propiedades cuando sean compatibles con las versiones admitidas.
* Documentar los elementos públicos cuando el propósito, contrato o tipos no resulten evidentes.
* Evitar código duplicado.
* No introducir variables globales nuevas.
* No crear helpers globales nuevos sin una justificación clara.
* No añadir dependencias sin autorización expresa.

### WordPress

* Utilizar las APIs oficiales de WordPress cuando sean adecuadas.
* Internacionalizar todos los textos visibles para el usuario.
* Sanear, normalizar y validar las entradas según su tipo y finalidad.
* Escapar toda salida dinámica según el contexto en el momento de mostrarla.
* Comprobar capacidades para las operaciones sensibles.
* Verificar nonces cuando corresponda, sin tratarlos como sustitutos de la autorización.
* Definir un `permission_callback` real en los endpoints REST.
* Considerar Multisite cuando el plugin lo declare compatible.

### Seguridad

* Tratar toda entrada externa como no confiable.
* No exponer contraseñas, tokens, nonces, credenciales o trazas.
* No registrar información sensible.
* No construir SQL con concatenación de datos externos.
* No desactivar la verificación SSL.
* No incluir secretos en JavaScript o en el repositorio.
* Revisar especialmente cualquier cambio relacionado con autenticación, permisos, tokens, firmas, rate limiting, bloqueos, archivos o comunicación remota.

---

## 7. Criterios de diseño recomendados

Siempre que encajen con la arquitectura actual:

* preferir composición frente a herencia;
* aplicar responsabilidad única;
* aplicar KISS;
* evitar duplicación real;
* utilizar early return;
* mantener métodos comprensibles;
* reducir anidaciones;
* evitar efectos secundarios inesperados;
* hacer explícitas las dependencias;
* separar autorización, validación y ejecución;
* utilizar nombres que expresen la intención.

SOLID, DRY y otros principios deben utilizarse como criterios de decisión, no como motivos para añadir abstracciones innecesarias.

No dividir el código en clases excesivamente pequeñas si eso dificulta su comprensión.

---

## 8. Forma de trabajar

Antes de modificar código:

1. Comprender el problema y el resultado esperado.
2. Inspeccionar los archivos relacionados.
3. Revisar `docs/ai/plugin.md`.
4. Buscar implementaciones similares.
5. Identificar APIs públicas y datos persistentes afectados.
6. Comprobar qué pruebas y herramientas de validación existen.
7. Limitar el cambio al alcance de la tarea.

Durante la modificación:

* mantener coherencia con el estilo existente;
* evitar cambios cosméticos no relacionados;
* no eliminar código sin comprender su propósito;
* no ocultar errores relevantes;
* no asumir que otros plugins Gesimatic están activos;
* no cambiar interfaces públicas sin analizar sus consumidores.

Cuando existan varias soluciones:

1. Elegir la más sencilla que cumpla correctamente los requisitos.
2. Explicar brevemente la elección.
3. Indicar inconvenientes relevantes.
4. Mantener compatibilidad con la arquitectura actual.
5. Evitar sobreingeniería.

No crear nuevas abstracciones sin una justificación concreta.

---

## 9. Pruebas y comprobaciones

Después de modificar código:

* ejecutar las pruebas disponibles;
* ejecutar las comprobaciones de sintaxis;
* ejecutar las herramientas de estilo o análisis configuradas;
* comprobar el autoload cuando se creen o muevan clases;
* revisar errores de PHP;
* revisar el comportamiento afectado;
* comprobar casos límite razonables.

Utilizar únicamente los comandos definidos o compatibles con el repositorio.

No corregir automáticamente todos los problemas ajenos a la tarea.

Al finalizar, indicar:

* qué archivos fueron modificados;
* qué comprobaciones fueron ejecutadas;
* cuál fue su resultado;
* qué comprobaciones no pudieron ejecutarse;
* qué riesgos o decisiones relevantes permanecen.

No afirmar que una prueba pasó si no fue ejecutada.

---

## 10. Comprobación final

Antes de considerar terminada una tarea, revisar:

* seguridad;
* compatibilidad con WordPress;
* compatibilidad con PHP;
* funcionamiento en Multisite cuando corresponda;
* rendimiento razonable;
* manejo de errores;
* legibilidad;
* duplicación;
* casos límite;
* internacionalización;
* efectos sobre APIs públicas;
* efectos sobre datos persistentes;
* coherencia con las convenciones de Gesimatic.

Priorizar la estabilidad frente a optimizaciones prematuras.

---

## 11. Revisión de código

Cuando la tarea consista en revisar código, analizar:

* bugs y comportamientos inesperados;
* vulnerabilidades;
* autorización y permisos;
* sanitización, validación y escape;
* rendimiento;
* arquitectura;
* responsabilidades;
* nomenclatura;
* compatibilidad;
* duplicación;
* manejo de errores;
* casos límite;
* pruebas ausentes;
* cumplimiento de las convenciones de Gesimatic.

Presentar primero los problemas de mayor impacto.

Distinguir claramente entre:

* errores;
* riesgos;
* mejoras recomendadas;
* preferencias de estilo.

No modificar código durante una revisión si la tarea solicita únicamente análisis.

## 12. Filosofía del proyecto

Antes de crear una nueva clase,
comprobar siempre si ya existe otra
que resuelva el mismo problema.

Antes de crear un nuevo servicio,
buscar implementaciones similares.

Antes de crear una nueva abstracción,
preguntarse si realmente será reutilizada.

Gesimatic prioriza la evolución
de una arquitectura coherente
frente a la proliferación de nuevas clases.
