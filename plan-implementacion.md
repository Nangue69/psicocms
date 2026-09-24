# Plan de implementación — PsicoCMS

## Contexto

El repositorio hoy solo contiene especificación y material de referencia: `CLAUDE.md` (fuente de verdad funcional, 18 fases), `tema-visual-base/` (maquetación estática HTML/CSS/JS de la web pública) y `dashboard-design/` (5 PNG con el prototipo del panel). No hay ni una línea de aplicación.

El objetivo es construir **PsicoCMS**: un CMS monolítico en Laravel para una psicóloga independiente, con web pública multi-tema y un panel privado que cubre citas, pacientes, historias clínicas, blog, disponibilidad y toda la configuración del sitio.

Este plan está escrito para que un agente (Claude Code / Sonnet) lo ejecute **fase a fase**, parando al final de cada una para validación manual, siguiendo el flujo SDD descrito en `apuntes.md`. Cada fase es autocontenida: entradas, ficheros a crear, reglas y criterios de aceptación verificables.

### Decisiones ya cerradas con el usuario

| Decisión | Elección |
|---|---|
| Temas visuales | **Motor común + 5 skins**: partials Blade compartidos en `themes/_compartido/`, cada tema aporta `theme.json` + CSS propio + overrides opcionales |
| Calendario del panel | **FullCalendar 6** (vanilla JS, MIT), descargado a `public/vendor/fullcalendar/` |
| Instalador | **Instalador web completo**: pide credenciales MySQL, crea la BD, escribe `.env`, migra y siembra |
| Assets | **Estáticos en `public/`**, sin Vite ni npm. Versionado con `?v=filemtime()` |

---

## 0. Convenciones obligatorias (aplican a TODAS las fases)

El agente debe releer esta sección al empezar cada fase.

### Stack
- Laravel 12 · PHP 8.2+ · MySQL/MariaDB · Blade · CSS3 y JS nativos.
- **Sin Breeze, sin Jetstream, sin Livewire, sin Tailwind, sin Vite, sin npm.** La autenticación se construye a mano sobre el guard `web` de Laravel.
- Paquetes permitidos (solo estos): `barryvdh/laravel-dompdf` (PDF, fase 9) e `intervention/image` (miniaturas, fase 13). Cualquier otro requiere preguntar.

### Idioma y nombres
- Todo el texto visible en **español**. Locale de la app `es`, timezone `Europe/Madrid`.
- **Rutas, tablas, columnas, modelos, vistas y clases CSS en español** (`citas`, `pacientes`, `Cita`, `panel/citas/index.blade.php`). Consistencia total; no mezclar inglés y español.
- Todas las URLs del panel bajo `/panel-psicologa`. Login en `/acceso-psicologa`. Instalador en `/instalacion`.

### Código
- `const`/`let`, nunca `var`.
- Nada de `alert`, `confirm`, `prompt`. Todo el feedback en el DOM (toasts + modales propios).
- Nada de `innerHTML`. Construir nodos con `document.createElement` + `appendChild` (o `textContent` para texto plano).
- `preventDefault()` en todo handler de `submit` y de `click` sobre enlaces con comportamiento JS.
- CSS: `html { font-size: 62.5% }` → **1rem = 10px**. Flexbox y Grid. Un archivo CSS por zona/componente, **nunca mezclar** el CSS del panel con el de los temas públicos.
- HTML semántico (`header`, `nav`, `main`, `aside`, `section`, `article`, `footer`).
- Comentarios al mínimo; el código debe explicarse solo.

### Seguridad (no negociable)
- Todo `/panel-psicologa/*` detrás del middleware `auth` + `verificado.instalado`. Sin excepciones, incluidas las rutas AJAX/JSON.
- Validación en **FormRequest** para toda entrada; nunca `$request->all()` sin `validate`.
- CSRF activo en todos los formularios y peticiones AJAX (meta `csrf-token` + cabecera `X-CSRF-TOKEN`).
- Contraseña con `Hash::make` (bcrypt). Rate limiting en login (5 intentos/min por IP+email).
- **Los adjuntos de historias clínicas van a `storage/app/privado/historias/` (fuera de `public/`)** y se sirven mediante un controlador autenticado con `Storage::download`. Nunca en `public/storage`. Es dato de salud (categoría especial RGPD).
- Uploads: validar mime real y tamaño, renombrar siempre a un nombre generado (`Str::uuid()`), nunca usar el nombre original en la ruta.

### UX transversal
- **Empty state** en toda lista vacía: icono Font Awesome, frase amable, botón de acción primaria.
- **Confirmación modal** antes de cualquier borrado, con el nombre del elemento en el texto.
- Toast de éxito/error tras cada acción (leído de `session('exito')` / `session('error')` y de respuestas AJAX).
- Responsive en panel y web. Breakpoints del panel: 1200 / 992 / 768 / 480. Sidebar colapsable en <992px y off-canvas en <768px.
- Reutilizar componentes Blade siempre; si algo se repite dos veces, se extrae.

### Ficheros de seguimiento SDD (raíz del proyecto)
El agente los crea en la Fase 0 y los mantiene:
- `plan-implementacion.md` — copia de este plan (**sin tilde en el nombre**, para evitar problemas de codificación en rutas; `CLAUDE.md` lo menciona con tilde).
- `tareas.md` — checklist por fase; se marca cada subtarea al completarla.
- `prompts.md` — cada prompt del usuario, en orden, añadido al recibirlo.
- `project-map.md` — estado real del sistema (módulos, rutas, entidades, decisiones técnicas). Se actualiza tras cada cambio relevante. Es la referencia que se consulta antes de empezar cualquier tarea.

---

## 1. Estructura de carpetas objetivo

```
Spec-D-D/
├── CLAUDE.md, apuntes.md                 (no tocar)
├── plan-implementacion.md, tareas.md, prompts.md, project-map.md
├── tema-visual-base/                     (referencia, NO modificar)
├── dashboard-design/                     (referencia, NO modificar)
└── psicocms/                             (proyecto Laravel)
    ├── app/
    │   ├── Http/Controllers/
    │   │   ├── Instalacion/InstaladorController.php
    │   │   ├── Auth/AccesoController.php
    │   │   ├── Panel/…                   (un controlador por módulo)
    │   │   └── Publico/…
    │   ├── Http/Middleware/
    │   │   ├── VerificarInstalacion.php
    │   │   ├── RedirigirSiAutenticada.php
    │   │   ├── CompartirAjustes.php      (ajustes + tema + avisos globales)
    │   │   └── SeccionActiva.php         (404 si la sección está desactivada)
    │   ├── Http/Requests/…
    │   ├── Models/…
    │   ├── Services/
    │   │   ├── AjustesService.php
    │   │   ├── DisponibilidadService.php   ← pieza central
    │   │   ├── TemaService.php
    │   │   ├── ImagenService.php
    │   │   ├── CorreoService.php
    │   │   └── BuscadorService.php
    │   ├── Mail/NuevaCitaReservada.php
    │   └── View/Components/Panel/…
    ├── resources/views/
    │   ├── instalacion/
    │   ├── acceso/
    │   ├── panel/{layouts,componentes,inicio,citas,calendario,pacientes,
    │   │          historias,blog,disponibilidad,web,config,perfil,buscador,ayuda}/
    │   └── themes/
    │       ├── _compartido/{layouts,secciones,parciales}/
    │       ├── serenidad/  (theme.json [+ overrides])
    │       ├── calma/  aurora/  natura/  lumen/
    ├── public/
    │   ├── css/panel/*.css        (reset, variables, layout, componentes, <modulo>.css)
    │   ├── css/publico/base.css   (reset + tipografía común a todos los temas)
    │   ├── js/panel/*.js
    │   ├── js/publico/*.js
    │   ├── themes/{tema}/css/theme.css  +  preview.jpg
    │   ├── vendor/{fontawesome,jodit,fullcalendar}/
    │   ├── fonts/                 (lexend, castoro → woff2)
    │   └── img/                   (stock copiado de tema-visual-base)
    ├── storage/app/privado/historias/     (adjuntos clínicos, NO públicos)
    └── storage/app/public/{avatares,pacientes,blog,web}/   (symlink)
```

---

## 2. Modelo de datos completo

Se crea entero en la Fase 0 (una migración por tabla) para no tener que editar migraciones ya aplicadas en fases posteriores. Motor InnoDB, `utf8mb4_unicode_ci`.

| Tabla | Columnas clave | Notas |
|---|---|---|
| `psicologas` | `nombre`, `apellidos`, `email` UNIQUE, `telefono` UNIQUE, `password`, `avatar`, `tema_panel` (claro/oscuro), `color_panel`, `remember_token` | **Una sola fila**. Modelo `Psicologa implements Authenticatable` |
| `ajustes` | `clave` UNIQUE, `valor` (text), `grupo`, `tipo` (texto/html/bool/json/imagen) | Key-value cacheado. Cubre info pública, frases, redes, SEO, email, toggles de secciones, tema activo |
| `servicios` | `titulo`, `slug`, `descripcion_corta`, `descripcion` (html), `icono`, `imagen`, `orden`, `activo` | |
| `especialidades` | `nombre`, `icono`, `descripcion`, `orden`, `activa` | |
| `planes` | `nombre`, `modalidad` (online/presencial), `precio`, `periodo`, `caracteristicas` (json), `destacado`, `orden`, `activo` | |
| `disponibilidad_config` | `modalidad` UNIQUE, `duracion_minutos`, `descanso_activo`, `descanso_minutos`, `hora_inicio`, `hora_fin`, `requiere_reconfiguracion` | **2 filas**: online, presencial |
| `disponibilidad_slots` | `modalidad`, `dia_semana` (1-7), `hora_inicio` — UNIQUE(modalidad, dia_semana, hora_inicio) | Los huecos marcados a click en la rejilla semanal |
| `periodos_vacaciones` | `fecha_inicio`, `fecha_fin`, `motivo` nullable | |
| `pacientes` | `telefono` UNIQUE (identificador de negocio), `nombre`, `apellidos`, `email`, `fecha_nacimiento`, `genero`, `direccion`, `ciudad`, `dni`, `estado` (activo/pausado/alta), `motivo_principal`, `notas`, `consentimiento_datos`, `fecha_consentimiento`, softDeletes | |
| `citas` | `paciente_id` FK, `fecha`, `hora_inicio`, `hora_fin`, `modalidad`, `estado` (pendiente/confirmada/completada/cancelada/no_asistio), `motivo`, `notas_internas`, `origen` (publica/manual), softDeletes — INDEX(`fecha`,`hora_inicio`) | |
| `sesiones_historia` | `paciente_id` FK, `cita_id` FK nullable, `fecha`, `titulo`, `contenido` (longtext HTML) | Una entrada por sesión de terapia |
| `historia_adjuntos` | `sesion_id` FK, `nombre_original`, `ruta`, `mime`, `tamanio` | Ruta relativa dentro de `storage/app/privado/` |
| `categorias_blog` | `nombre`, `slug` UNIQUE, `descripcion`, `orden` | Seed: Ansiedad, Depresión, Relaciones de pareja, Autoestima, Crecimiento personal, Terapia infantil, Mindfulness |
| `articulos` | `categoria_id` FK, `titulo`, `slug` UNIQUE, `extracto`, `contenido` (longtext), `imagen`, `estado` (borrador/publicado), `publicado_en`, `meta_titulo`, `meta_descripcion`, `visitas` | |
| `faqs` | `pregunta`, `respuesta` (html), `orden`, `activa` | |
| `imagenes_web` | `clave` UNIQUE, `ruta`, `alt` | Override de los huecos de imagen del tema |
| `plantillas_documento` | `tipo` UNIQUE, `titulo`, `contenido` (longtext HTML con placeholders) | Fase 9 |
| `sessions`, `cache`, `jobs` | estándar Laravel | Sesión en BD para que "recordarme" sobreviva a reinicios |

### Placeholders de `plantillas_documento`
`{{nombre}} {{apellidos}} {{telefono}} {{email}} {{dni}} {{direccion}} {{fecha_nacimiento}} {{fecha_hoy}} {{psicologa_nombre}} {{psicologa_colegiado}} {{consulta_direccion}}`

---

## 3. El núcleo del sistema: `DisponibilidadService`

Es la pieza que más veces se reutiliza y la que más bugs puede generar si se duplica lógica. **Se implementa una sola vez en la Fase 4 y todo lo demás la consume.** Nunca recalcular huecos en otro sitio.

```php
class DisponibilidadService
{
    public function paso(string $modalidad): int;
    // duracion_minutos + (descanso_activo ? descanso_minutos : 0)

    public function rejillaSemanal(string $modalidad): array;
    // Matriz dia_semana × horas generada desde hora_inicio/hora_fin con el paso.
    // Es lo que pinta la rejilla clicable del dashboard.

    public function huecosDelDia(Carbon $fecha, string $modalidad, ?int $citaExcluida = null): array;
    // [['hora' => '09:00', 'libre' => true|false, 'motivo' => null|'ocupado'|'pasado'], ...]

    public function estaLibre(Carbon $fecha, string $hora, string $modalidad, ?int $citaExcluida = null): bool;

    public function diaBloqueado(Carbon $fecha): ?string;
    // 'modo_vacaciones' | 'periodo_vacaciones' | 'sin_disponibilidad' | null

    public function diasBloqueadosEnRango(Carbon $desde, Carbon $hasta): array;
    // Para pintar el calendario público de un vistazo
}
```

**Reglas que implementa (en este orden):**
1. Modo vacaciones global activo → todo bloqueado.
2. Fecha dentro de un `periodos_vacaciones` → día bloqueado.
3. Fecha anterior a hoy, u hora ya pasada en el día de hoy → no disponible.
4. No existe `disponibilidad_slots` para ese `dia_semana` + `modalidad` → día sin huecos.
5. Un hueco se marca ocupado si **solapa con cualquier cita no cancelada**, sea de la modalidad que sea (la psicóloga es una sola persona). Solape = `nueva_inicio < existente_fin AND nueva_fin > existente_inicio`.
6. `hora_fin` de una cita = `hora_inicio + duracion_minutos` (el descanso **no** se guarda como parte de la cita; solo separa los inicios de hueco).

**Consumidores obligatorios:** formulario público de reservas (F17), alta manual de cita (F4/F7), edición de cita (F4), calendario FullCalendar (F5), tarjeta de disponibilidad del inicio del panel (F4).

**Aviso de reconfiguración:** al guardar cambios en `duracion_minutos`, `descanso_*`, `hora_inicio` u `hora_fin` de una modalidad, se pone `requiere_reconfiguracion = true` y se muestra un banner persistente en el panel ("Has cambiado la duración de tus sesiones online: revisa y vuelve a marcar tus huecos semanales"). Se limpia al guardar la rejilla de esa modalidad.

**Validación de solapamiento** como Rule reutilizable (`App\Rules\HuecoDisponible`) usada por `GuardarCitaRequest` tanto en el panel como en la reserva pública.

---

## FASE 0 — Andamiaje (previa a la Fase 1 de `CLAUDE.md`) — ✅ COMPLETADA

> No está numerada en `CLAUDE.md` pero es imprescindible para que el resto encaje.
>
> **Desviación aplicada:** sesión y caché van en **fichero**, no en base de datos. El asistente de
> instalación necesita sesión antes de que la base de datos exista. Registrado en `project-map.md`.

1. `composer create-project laravel/laravel psicocms`; locale `es`, timezone `Europe/Madrid`; sesión y caché en BD.
2. Crear los 4 ficheros SDD en la raíz (`plan-implementacion.md`, `tareas.md`, `prompts.md`, `project-map.md`).
3. **Todas** las migraciones de la sección 2, en un solo lote.
4. Modelos Eloquent con `$fillable`, casts y relaciones (`Paciente hasMany Cita`, `Paciente hasMany SesionHistoria`, `SesionHistoria hasMany HistoriaAdjunto`, `Articulo belongsTo CategoriaBlog`, `Cita belongsTo Paciente`).
5. Guard `web` apuntando al provider `psicologas`. Modelo `Psicologa implements Authenticatable, CanResetPassword`.
6. Seeders: categorías de blog, especialidades por defecto, FAQs de ejemplo, claves de `ajustes` con sus valores por defecto (frases públicas extraídas de `tema-visual-base`), 2 filas de `disponibilidad_config`.
7. **Preparar assets compartidos:**
   - Podar Font Awesome 6.1.2 → copiar solo `css/all.min.css` + `webfonts/` a `public/vendor/fontawesome/` (de ~20 MB a ~280 KB).
   - Convertir Lexend y Castoro a `.woff2` en `public/fonts/`. **Descartar Montserrat** (está declarada en `fonts.css` pero no se usa en ninguna regla).
   - Copiar las imágenes de stock de `tema-visual-base/assets/img/` a `public/img/`. Comprimir `psicologa.png` (987 KB → objetivo <200 KB). Omitir `person.jpg` (huérfana).
   - Descargar a `public/vendor/`: Jodit 4.7.6 (css+js), FullCalendar 6 (bundle `index.global.min.js` + locale `es`).
8. Helper `asset_v($ruta)` que añade `?v=filemtime()`.
9. `AjustesService` con caché (`Cache::rememberForever('ajustes')`, invalidada al guardar).

**Aceptación:** `php artisan migrate:fresh --seed` termina sin errores; `php artisan serve` levanta; las fuentes y Font Awesome cargan desde `public/vendor`.

---

## FASE 1 — Asistente de instalación — ✅ COMPLETADA

**Rutas:** `GET|POST /instalacion/paso/{n}` (1..5), `POST /instalacion/finalizar`.
**Middleware `VerificarInstalacion`:** si no existe `storage/app/instalado.lock`, cualquier ruta redirige a `/instalacion`; si existe, `/instalacion` devuelve 404.

| Paso | Contenido |
|---|---|
| 1. Base de datos | host, puerto, usuario, contraseña, nombre de BD. Botón "Probar conexión" (AJAX, PDO). Al continuar: `CREATE DATABASE IF NOT EXISTS`, reescribir `.env`, `config:clear`, `migrate --seed` |
| 2. Cuenta de acceso | nombre, apellidos, email, teléfono, contraseña + repetir. Crea la fila única de `psicologas`. Indicador de fuerza de contraseña en JS |
| 3. Información pública | eslogan, nº colegiado, teléfono de citas, email de citas, "sobre mí" (textarea; el WYSIWYG llega en F6), servicios principales (repetidor), especialidades (chips), planes online/presencial con precio, horario, dirección y lugar de consulta |
| 4. Foto | Upload con previsualización. Texto: "Preferiblemente una foto PNG con el fondo recortado". Validar jpg/png/webp, máx 4 MB |
| 5. Tema visual | Grid con las 5 tarjetas (`preview.jpg` + nombre + descripción) + selector **landing / multipágina**. Al guardar: escribe `instalado.lock`, autentica a la psicóloga y redirige a `/panel-psicologa` |

**Detalles:**
- Estado entre pasos en sesión; barra de progreso; botón "Atrás" que no pierde datos.
- Diseño propio y limpio en `public/css/instalacion.css` (no reutiliza el CSS del panel).
- Si `.env` no es escribible, mostrar el bloque de configuración para copiar y pegar a mano.

**Aceptación:** partiendo de una BD inexistente, el asistente completo deja la aplicación funcionando y aterriza en el panel autenticada.

---

## FASE 2 — Autenticación — ✅ COMPLETADA

- `GET|POST /acceso-psicologa`, `POST /salir`.
- Formulario con **los 3 campos obligatorios**: email, teléfono y contraseña, + checkbox "Mantener la sesión iniciada".
- Lógica: buscar por `email`; si no existe → error genérico. Comparar `telefono` **normalizado** (quitar espacios, guiones, puntos y prefijo `+34`) contra el guardado normalizado. Verificar `Hash::check`. Solo si los tres coinciden, `Auth::login($psicologa, $recordarme)` + `session()->regenerate()`.
- Mensaje de error siempre genérico ("Los datos introducidos no son correctos") para no filtrar qué campo falla.
- `RateLimiter` de 5 intentos por minuto sobre `email|ip`; al superarlo, mensaje con segundos restantes.
- Middleware `RedirigirSiAutenticada` en la ruta de login.
- Recuperación de contraseña: **fuera de alcance** (usuario único, sin registro). Si el usuario la pide después, se añade vía email de la Fase 15.
- Diseño: pantalla centrada, tarjeta blanca sobre fondo degradado suave, logo, coherente con la paleta del panel.

**Aceptación:** no se puede entrar con 2 de 3 datos correctos; "recordarme" sobrevive a cerrar el navegador; `/panel-psicologa` sin sesión redirige al login.

---

## FASE 3 — Layout y menú del dashboard — ✅ COMPLETADA

> **Desviación aplicada:** los componentes son *anónimos* de Blade en
> `resources/views/components/panel/` (convención de Laravel, uso `<x-panel.boton>`), sin clases en
> `app/View/Components/Panel/`. Se usa igual que preveía el plan y es más simple de mantener.

Base visual tomada de `dashboard-design/`: sidebar blanco de ~26rem, contenido sobre `#f8fafc`, tarjetas blancas con `border-radius: 1.2rem` y sombra muy suave, azul primario `#3a5a80`, tipografía sans, acentos verde salvia y lavanda para los badges.

**Archivos CSS del panel** (separados, en `public/css/panel/`): `variables.css`, `base.css`, `layout.css`, `componentes.css`, `formularios.css`, `tablas.css`, `modales.css`, y luego uno por módulo.

**Variables CSS** en `variables.css` con roles semánticos (`--panel-primario`, `--panel-superficie`, `--panel-texto`, `--panel-borde`, `--panel-exito`…), preparadas desde ya para el claro/oscuro de la Fase 14. Nunca hexadecimales sueltos en los CSS de módulo.

**Estructura del menú lateral** (los desplegables recuerdan su estado en `localStorage`):

```
Inicio
Citas            › Listado · Calendario
Pacientes        › Listado · Historias
Blog             › Artículos · Categorías
Disponibilidad
Preguntas frecuentes
Gestión web      › Información pública · Servicios · Especialidades ·
                   Planes y precios · Frases públicas · Imágenes · Temas · Redes sociales
Configuración    › Secciones activas · Email y notificaciones · Documentos legales
─────────
Ver mi web  (abre en pestaña nueva)
```

**Header:** buscador global, campana de notificaciones, botón de tema claro/oscuro, botón Ayuda, avatar con menú (Mi perfil, Cerrar sesión).

**Componentes Blade a crear ya** (`resources/views/panel/componentes/` + clases en `app/View/Components/Panel/`) — son la base de reutilización de todo el proyecto:

`cabecera-pagina`, `tarjeta`, `tarjeta-estadistica`, `boton`, `campo`, `select`, `toggle`, `editor` (Jodit, desde F6), `subida-imagen`, `tabla`, `paginacion`, `filtros`, `badge`, `estado-vacio`, `modal`, `confirmar-borrado`, `aviso`, `toast`.

**JS del panel:** `sidebar.js` (colapsar + desplegables + off-canvas), `modales.js` (abrir/cerrar, foco atrapado, Esc), `toasts.js`, `confirmar.js` (sustituye a `confirm()`), `subida-imagen.js`.

**Aceptación:** el layout se ve correcto de 320px a 1920px; todos los enlaces del menú existen (aunque muchos apunten a páginas con empty state); ningún módulo define colores fuera de `variables.css`.

---

## FASE 4 — Inicio, disponibilidad y citas — ✅ COMPLETADA

> **Datos de prueba:** `CLAUDE.md` pide que el inicio se vea «inicialmente con datos de prueba» y este
> plan pide no inventar datos en el código. Se cumplen ambos con el comando
> `php artisan psicocms:datos-prueba` (y `--borrar`): los datos viven en la BD y el inicio los lee
> con consultas reales.

La fase más grande. Se ejecuta en tres bloques.

### 4.A · Página de inicio del panel
- 4 tarjetas de estadística: Próximas citas (hoy), Pacientes activos, Artículos de blog, Citas este mes. Se calculan con consultas reales; si las tablas están vacías, muestran 0 con su empty state (**sin datos falsos hardcodeados**).
- Panel "Próximas citas de hoy" (hora, paciente, modalidad, menú de acciones) con enlace "Ver todas".
- Botón primario "Nueva cita".
- Tarjeta "Disponibilidad semanal" resumida, con lápiz que lleva a la configuración.
- Zona de avisos: modo vacaciones activo, reconfiguración pendiente, email sin configurar.

### 4.B · Configuración de disponibilidad (`/panel-psicologa/disponibilidad`)
Pestañas **Online** / **Presencial** (configuración independiente por modalidad):
1. Tarjeta *Duración de la sesión*: input en minutos + accesos rápidos 30/45/50/60.
2. Tarjeta *Descanso entre sesiones*: toggle activar + input de minutos. Texto en vivo: "Tus huecos serán de **60 min**: 09:00, 10:00, 11:00…".
3. Tarjeta *Franja horaria*: `<input type="time">` de entrada y de salida máxima.
4. Tarjeta *Rejilla semanal*: 7 columnas (Lun–Dom) × filas de huecos generados con el paso. Click alterna disponible/no disponible. Arrastrar selecciona varios. Botones "Copiar de lunes al resto", "Limpiar semana", "Seleccionar todo". Se pinta con JS a partir de `rejillaSemanal()`.
5. Botón **Guardar** (guarda config + slots en una transacción; borra y reinserta los slots de esa modalidad).

Debajo, **dos paneles lado a lado** (grid de 2 columnas, apilados en móvil):
- **Modo vacaciones**: toggle deslizante + explicación de que pausa las nuevas reservas sin cancelar las existentes.
- **Periodos de vacaciones**: formulario con dos `<input type="date">` (validar fin ≥ inicio, avisar si solapa con otro periodo o si hay citas ya agendadas dentro), lista de periodos con botón de borrar y empty state.

Si `requiere_reconfiguracion` está activo, banner ámbar arriba de la página.

### 4.C · Gestión de citas (`/panel-psicologa/citas`)
- Listado paginado (15/pág) con filtros: rango de fechas, modalidad, estado, texto libre (paciente o teléfono). Filtros en GET para que la URL sea compartible. Orden por fecha/hora.
- Columnas: fecha y hora, paciente (nombre + teléfono), modalidad (badge), estado (badge), acciones (ver, editar, cambiar estado, eliminar).
- **Formulario de cita (crear/editar)** — el componente más reutilizado del proyecto, se extrae a un partial:
  - Modalidad (online/presencial) → recarga los huecos.
  - Fecha (`<input type="date">`, con mínimo hoy y los días bloqueados avisados).
  - Hueco horario: se piden por AJAX a `GET /panel-psicologa/api/disponibilidad?fecha=&modalidad=&cita_id=` y se pintan como chips; los ocupados salen deshabilitados con su motivo.
  - Paciente: por ahora nombre + teléfono + motivo (el buscador con autocompletado llega en la Fase 7; dejar el campo preparado).
  - Estado y notas internas.
  - Validación de solapamiento con `HuecoDisponible` **también en servidor** (nunca confiar en el JS).
- Cambio rápido de estado desde el listado (AJAX + toast).
- Borrado con modal de confirmación (soft delete).

**Aceptación:** cambiar duración o descanso altera los huecos ofrecidos en la misma sesión; un periodo de vacaciones bloquea el alta manual en esas fechas; no se puede guardar una cita que solape con otra ni por formulario ni por petición directa.

---

## FASE 5 — Calendario — ✅ COMPLETADA

> **Desviaciones aplicadas:** 1) las rutas JSON son `api/calendario/citas`, `api/calendario/bloqueos` y
> `PATCH api/calendario/citas/{cita}/mover` (agrupadas bajo `calendario`). 2) **Redimensionar está
> desactivado**: la regla 6 del §3 fija `hora_fin = inicio + duración de la modalidad`, así que estirar una
> cita crearía duraciones que el resto del sistema no conoce. 3) «Ir al paciente» del modal de detalle
> enlaza de momento a la ficha de la cita (con Llamar/WhatsApp/Email); la ficha del paciente llega en la F7.

- `/panel-psicologa/citas/calendario` con FullCalendar 6 desde `public/vendor/fullcalendar/`, locale `es`, `firstDay: 1`.
- Vistas Mes / Semana / Día + botón Hoy, como en `calendario-citas-panel-gestion-PsicoCMS.png`.
- Fuente de eventos: `GET /panel-psicologa/api/citas?desde=&hasta=` (JSON). Color por modalidad: presencial verde salvia, online azul. Opacidad reducida en canceladas.
- Panel lateral derecho **"Agenda del día"** con las citas de la fecha seleccionada y empty state ilustrado.
- Click en un hueco libre → abre el modal de nueva cita con fecha y hora precargadas.
- Click en una cita → modal de detalle con acciones (editar, cambiar estado, ir al paciente).
- Arrastrar y redimensionar → `PATCH` que revalida con `DisponibilidadService`; si el destino no es válido, se revierte visualmente (`info.revert()`) y se muestra un toast explicando el motivo.
- Fondo sombreado en días de vacaciones y en horas fuera de la disponibilidad configurada.
- Estilos propios en `public/css/panel/calendario.css` sobrescribiendo las variables de FullCalendar para que case con el panel.

**Aceptación:** crear, mover y borrar citas desde el calendario se refleja en el listado y viceversa; no se puede arrastrar una cita a un hueco ocupado o de vacaciones.

---

## FASE 6 — Blog y editor WYSIWYG — ✅ COMPLETADA

> **Desviaciones aplicadas:** 1) el recorte 16:9 de la imagen destacada se hace en el servidor con **GD**
> (`App\Support\Imagenes`), no con `intervention/image`: no hace falta el paquete y la imagen se guarda ya
> recortada en WebP. 2) El editor se aplica a los textos con formato (blog ahora; «sobre mí», servicios,
> FAQs, plantillas legales e historias en sus fases); **el motivo y las notas internas de una cita siguen en
> texto plano**, porque se muestran tal cual en listados, calendario y buscador. 3) El orden de las
> categorías se cambia arrastrando **o con flechas** (accesible desde teclado).

- **Jodit 4.7.6** ya descargado en `public/vendor/jodit/`. Componente `<x-panel.editor name="contenido" :value="…" />` que inicializa Jodit en `es`, con altura mínima 40rem, subida de imágenes a `POST /panel-psicologa/api/subir-imagen` (devuelve la URL), y barra de herramientas reducida y comprensible. **Se aplica a partir de aquí a todo campo de texto largo** (sobre mí, servicios, FAQs, plantillas legales, historias).
- CRUD de **artículos**: listado con buscador, filtro por categoría y estado, tarjetas de totales (Total / Publicados / Borradores), paginación — siguiendo `gestion-del-blog-psicocms.png`.
- Formulario de artículo: título (genera `slug` automáticamente, editable y único), extracto, contenido (Jodit), categoría, imagen destacada con previsualización y recorte de proporción 16:9, estado borrador/publicado, fecha de publicación, meta título y meta descripción con contador de caracteres y previsualización tipo Google.
- CRUD de **categorías** con orden arrastrable y aviso si tiene artículos asociados al borrar (reasignar o bloquear).
- Sanear el HTML que llega del editor antes de guardarlo (lista blanca de etiquetas/atributos, fuera `<script>` y `on*`).

**Aceptación:** un artículo publicado con imagen y categoría se guarda y se recupera íntegro; el slug nunca colisiona; el editor carga en todos los campos largos ya existentes.

---

## FASE 7 — Pacientes — ✅ COMPLETADA

> **Desviaciones aplicadas:** 1) el criterio de teléfono ya existía en `App\Support\Telefono` desde la F0;
> la F7 añade el trait `NormalizaTelefono` que lo aplica en `Paciente` y `Psicologa` (antes era un mutator
> repetido). 2) **No hay citas que vincular retroactivamente**: `citas.paciente_id` es obligatorio desde la
> F4 y el teléfono es único, así que nunca ha habido citas sueltas. 3) Se añade **recuperar ficha**: sin eso,
> una ficha con borrado suave quedaba inaccesible para siempre. 4) La «modalidad habitual» del listado es la
> de su cita más reciente (no hay columna propia en `pacientes`).

- Listado (`gestion-pacientes-psicocms.png`): tarjetas Total / Activos este mes / Consultas hoy; filtros por estado, modalidad habitual y texto; columnas paciente (avatar de iniciales), última cita, próxima cita, modalidad, estado, acciones; paginación.
- **Ficha del paciente** con pestañas: Datos personales · Citas · Historia (Fase 8) · Documentos (Fase 9).
- Alta y edición manual: teléfono obligatorio y **normalizado siempre** (`preg_replace('/\D/', '', $telefono)`, sin prefijo duplicado) antes de validar la unicidad. Si ya existe, ofrecer ir a su ficha en lugar de fallar.
- Trait o casteo compartido `NormalizaTelefono` usado por reservas públicas, alta manual y login, para que el criterio sea idéntico en los tres sitios.
- **Autocompletado de pacientes en el formulario de cita**: `GET /panel-psicologa/api/pacientes/buscar?q=` (mínimo 2 caracteres, debounce 300 ms, máx 8 resultados con nombre + teléfono). Al elegir uno se rellenan los campos y se fija `paciente_id`. Si no existe, al guardar la cita **se crea el paciente en la misma transacción** y se vincula.
- Vincular retroactivamente citas ya creadas que compartan teléfono.
- Borrado: soft delete, con advertencia clara de que también oculta su historia clínica.

**Aceptación:** una reserva pública y un alta manual con el mismo teléfono (escrito distinto: `+34 600 11 22 33` vs `600112233`) resuelven al **mismo** paciente.

---

## FASE 8 — Historias clínicas — ✅ COMPLETADA

> **Desviaciones aplicadas:** 1) borrar una anotación la elimina **de verdad** (con sus archivos), en vez de
> usar el borrado suave de la tabla: el plan pide borrar los ficheros del disco y un borrado suave dejaría la
> anotación irrecuperable en pantalla pero los datos de salud seguirían ocupando sitio. La confirmación lo
> dice claramente. 2) La historia tiene su URL propia (como pide el plan) **y** se ve como una pestaña más de
> la ficha: `?pestana=historia` redirige a ella. 3) La sección «Historias clínicas» del menú es un listado de
> pacientes con historia (con buscador y totales), no una lista plana de anotaciones sueltas.

- `/panel-psicologa/pacientes/{id}/historia`: línea de tiempo descendente de `sesiones_historia`, cada entrada con fecha, título, contenido HTML y sus adjuntos.
- Crear entrada: fecha (por defecto hoy), título opcional, contenido con Jodit, cita vinculada opcional (selector con las citas de ese paciente), y subida múltiple de adjuntos.
- **Adjuntos:** jpg/png/webp/pdf, máx 10 MB. Se guardan en `storage/app/privado/historias/{paciente_id}/{uuid}.{ext}`. Se sirven **solo** por `GET /panel-psicologa/historias/adjunto/{id}` con `auth` + comprobación de pertenencia. Miniatura para imágenes, icono para PDF, previsualización en modal.
- Desde una cita en estado "completada", botón "Anotar sesión" que abre el formulario precargado.
- Edición y borrado de entradas con confirmación; al borrar una entrada se borran sus ficheros del disco.
- Empty state: "Aún no hay sesiones registradas para este paciente".

**Aceptación:** pegar la URL directa de un adjunto en una ventana sin sesión devuelve 302 al login, nunca el archivo.

---

## FASE 9 — Documentos de protección de datos — ✅ COMPLETADA

> **Desviaciones aplicadas:** 1) la numeración de páginas se hace con **contadores CSS**
> (`counter(page)`), no con el bloque `<script type="text/php">` de DomPDF: así no hace falta activar
> `isPhpEnabled`, que permitiría ejecutar PHP incrustado en el HTML. 2) Los huecos sin dato se sustituyen por
> una **línea para rellenar a mano** (`__________`), nunca por el código `{{campo}}`; esa es también la
> «plantilla vacía». 3) La lógica se reparte en dos servicios: `PdfService` (DomPDF) y `DocumentoService`
> (plantilla, huecos y datos), para que las fases siguientes puedan generar otros PDF sin duplicar nada.

- `/panel-psicologa/config/documentos`: editor Jodit con la plantilla, panel lateral con la lista de placeholders disponibles (click para insertar) y botón "Descargar plantilla vacía en PDF".
- Seed con una plantilla de consentimiento informado / protección de datos razonable y editable.
- `PdfService` con `barryvdh/laravel-dompdf`: sustituye los placeholders, aplica una hoja de estilos propia (`resources/views/pdf/documento.blade.php` + CSS embebido), cabecera con el nombre y nº de colegiado y pie con paginación.
- En la ficha del paciente, pestaña **Documentos** con botón "Descargar consentimiento relleno" (`GET /panel-psicologa/pacientes/{id}/documento/{tipo}`) y marca de consentimiento firmado (checkbox + fecha) que se guarda en `pacientes`.

**Aceptación:** el PDF generado contiene los datos reales del paciente, sin placeholders sin sustituir, y las tildes y la ñ se renderizan bien (fuente DejaVu o similar embebida).

---

## FASE 10 — Preguntas frecuentes — ✅ COMPLETADA

> **Desviaciones aplicadas:** 1) al ser la segunda lista ordenable del panel, el arrastrar se extrae a
> `public/js/panel/ordenable.js` y las categorías del blog pasan a usarlo (misma conducta, la mitad de
> código). 2) El acordeón de la vista previa usa `<details>`/`<summary>` nativos: sin JavaScript, accesible
> con teclado y con el mismo aspecto que la web. 3) La lista **no se pagina**: hacen falta todas a la vez
> para poder ordenarlas, y son pocas por definición.

- CRUD simple con orden arrastrable (`orden` actualizado por AJAX), toggle de activa/inactiva, respuesta con Jodit, empty state y buscador.
- Vista previa de acordeón dentro del propio panel para que se vea cómo quedará en la web.

---

## FASE 11 — Información pública — ✅ COMPLETADA

> **Desviaciones aplicadas:** 1) el plan reunía las 7 pestañas en una pantalla, pero el menú de la F3 ya
> tenía entradas propias para Servicios, Especialidades y Planes: se respeta el menú, así que
> «Información pública» agrupa **Identidad, Contacto, Sobre mí y SEO**, y los tres CRUD tienen su página.
> 2) La foto principal se sube desde Identidad y escribe `imagenes_web` (`hero_retrato` y `sobre_mi_foto`);
> el resto de huecos de imagen son de la F13. 3) La imagen Open Graph se deja para la F13, que es donde vive
> la gestión de imágenes; SEO incorpora en su lugar la elección de salir o no en buscadores (`seo_robots`),
> que es lo que luego alimentará `robots.txt`. 4) Solo puede haber **un plan destacado**: al marcar uno se
> desmarca el resto.

Agrupa en pestañas todo lo que se rellenó "provisionalmente" en el instalador, ahora ampliable:
- **Identidad**: nombre, apellidos, eslogan, nº colegiado, descripción corta, foto principal.
- **Contacto**: teléfono de citas, WhatsApp, email de citas, dirección, ciudad, código postal, coordenadas o URL del mapa, horario de atención.
- **Sobre mí**: contenido largo con Jodit, formación, años de experiencia, enfoque terapéutico.
- **Servicios**: CRUD completo (título, descripción, icono FA, imagen, orden, activo).
- **Especialidades**: CRUD con icono y orden.
- **Planes y precios**: CRUD por modalidad, con características en lista y plan destacado.
- **SEO**: meta título y descripción por página, imagen Open Graph, `robots.txt`, verificación de Google.

Cada pestaña es un formulario independiente que guarda sin recargar la página entera y muestra toast. Todo escribe en `ajustes` o en su tabla y **invalida la caché**.

---

## FASE 12 — Sistema de temas — ✅ COMPLETADA

> **Desviaciones aplicadas:** 1) el CSS se reparte en tres capas en vez de duplicar la maquetación en cada
> tema: `css/publico/base.css` (reset y tipografía), `css/publico/secciones.css` (toda la maquetación, escrita
> solo con variables) y `themes/{tema}/css/theme.css`, que **solo** define variables y cuatro retoques de
> carácter. Añadir un tema sigue siendo copiar una carpeta, pero ahora ocupa ~60 líneas en vez de ~2.000.
> 2) La vista previa no necesita token firmado: la ruta ya exige sesión (`auth`), que es la misma garantía y
> menos piezas. 3) En modo multipágina la vista previa muestra las secciones seguidas, porque las URLs por
> sección se crean en la F16; el layout ya está separado. 4) Los datos que las plantillas necesitan salen de
> `ContenidoWebService`, que la F16 reutilizará en su `ViewComposer`.

**Arquitectura plug and play:**

```
resources/views/themes/
  _compartido/
    layouts/{landing.blade.php, multipagina.blade.php}
    secciones/{hero,sobre-mi,servicios,especialidades,planes,pasos,
               estadisticas,blog,faq,reservas,contacto,cta}.blade.php
    parciales/{cabecera,pie,menu-movil,boton-flotante,seo}.blade.php
  serenidad/theme.json        ← terracota, el equivalente a tema-visual-base
  calma/theme.json            ← azul y verde agua, minimalista
  aurora/theme.json           ← lavanda y crema, curvas suaves
  natura/theme.json           ← verdes tierra, orgánico
  lumen/theme.json            ← claro y tipográfico, muy sobrio
public/themes/{tema}/css/theme.css
public/themes/{tema}/preview.jpg
```

`theme.json`: `nombre`, `descripcion`, `autor`, `version`, `modos: ["landing","multipagina"]`, `secciones` (orden y cuáles usa), `paleta` (para el selector), `vistas_propias` (secciones que este tema sobrescribe en lugar de usar `_compartido`).

`TemaService`: descubre temas escaneando el directorio, cachea el `theme.json`, resuelve la vista de cada sección (override del tema → `_compartido`), expone el tema activo y su modo.

**Pantalla `/panel-psicologa/web/temas`:**
- Grid de tarjetas con `preview.jpg`, nombre, descripción y badge "Activo".
- Selector landing / multipágina por tema.
- Botón **"Vista previa"** → abre `/vista-previa/{tema}?modo=` en pestaña nueva; es la web real con los datos reales de la psicóloga pero sin activar el tema (token firmado en sesión, solo autenticada).
- Botón **"Activar"** con confirmación.
- Bloque final: *"¿Quieres un diseño personalizado? Pídemelo aquí"* → `https://victorroblesweb.es/contacto` (`target="_blank" rel="noopener"`).

**Serenidad** se porta desde `tema-visual-base` renombrando las 47 variables de color a roles semánticos (`--tema-primario`, `--tema-superficie`, `--tema-texto`…). Los otros 4 temas solo redefinen esas variables más ajustes de forma (radios, sombras, densidad, tipografía) y, si hace falta, una o dos secciones propias.

---

## FASE 13 — Gestión de imágenes — ✅ COMPLETADA

> **Desviaciones aplicadas:** 1) **no se instala `intervention/image`**: el recorte y la reducción siguen
> haciéndose con el helper `Imagenes` (GD), que ya usaban el blog y los servicios. Una dependencia menos para
> lo mismo. 2) El catálogo son **5 huecos, los que las plantillas pintan de verdad** (logo, hero_retrato,
> sobre_mi_foto, contacto_foto, og_imagen). Los otros cinco que enumeraba el plan (`servicio_fondo`,
> `experiencia_foto`, `terapia_1..3`, `video_miniatura`) no los usa ninguna sección: aparecerán en la pantalla
> cuando una sección los pinte, para no ofrecer huecos que no se ven en ningún sitio. 3) Las dimensiones
> mínimas no bloquean: por debajo del tamaño ideal la imagen se guarda y se avisa de que puede verse borrosa,
> igual que en la imagen destacada del blog.

- Cada hueco de imagen del tema tiene una **clave** estable: `logo`, `hero_retrato`, `sobre_mi_foto`, `video_miniatura`, `terapia_1..3`, `servicio_fondo`, `experiencia_foto`, `contacto_foto`, `og_imagen`.
- `/panel-psicologa/web/imagenes`: grid por secciones; cada tarjeta muestra la imagen actual (la subida o, si no hay, la de stock del tema), su tamaño recomendado, botón Subir/Reemplazar y Restaurar la original.
- `ImagenService::url($clave)`: devuelve la subida si existe en `imagenes_web`, si no la del tema. **Todas las secciones Blade usan este helper**, nunca una ruta fija.
- Validación de dimensiones mínimas y peso; miniaturas con `intervention/image`; campo `alt` editable por SEO y accesibilidad.

---

## FASE 14 — Tema del panel y secciones activables — ✅ COMPLETADA

> **Desviaciones aplicadas:** 1) los ocho colores se usan **algo más oscuros** que los hexadecimales del
> plan (salvia `#4f7a68` en vez de `#6b9080`, ocre `#8d6f35` en vez de `#b59152`…): con los originales el
> texto blanco encima no llegaba al contraste mínimo. La muestra del selector enseña el tono real, así que lo
> que se elige es lo que se ve. 2) Los tonos suaves salen de `--panel-primario-rgb` con `rgba()`, así que un
> color son **cuatro líneas** en vez de una paleta entera; sigue siendo CSS, no se calcula nada en JS.
> 3) En modo oscuro el color principal se **aclara** y el texto que va encima pasa a ser oscuro: un azul
> oscuro sobre fondo oscuro no se lee. 4) El `<html>` lo escribe el servidor desde la base de datos, que es
> la fuente de verdad; `localStorage` queda como espejo para las pantallas que aún no lo traen.
> 5) `SeccionActiva` queda **registrado y listo** (`->middleware('seccion:blog')`), pero no se engancha a
> ninguna ruta pública porque todavía no existen: se aplican en la F16. 6) Se corrige de paso un fallo de la
> F12: ningún `theme.json` declaraba la sección `reservas`, así que su interruptor no controlaba nada y el
> botón «Pide tu cita» no aparecía en ningún sitio.

### Claro/oscuro + color primario
- Botón en el header → modal con: selector Claro/Oscuro (dos tarjetas ilustradas) y **8 colores** con nombre: Azul sereno `#3a5a80` (el actual), Verde salvia `#6b9080`, Lavanda `#7c6bb0`, Terracota `#b07d62`, Turquesa `#3f8f9d`, Ciruela `#8a5a7a`, Ocre suave `#b59152`, Grafito `#4a5568`.
- Cada color define su paleta derivada en CSS (`[data-color="salvia"] { --panel-primario: …; --panel-primario-suave: …; }`); nada de calcular tonos en JS.
- Persistencia en `psicologas.tema_panel` y `psicologas.color_panel`, y espejo en `localStorage` para pintar el `<html data-tema data-color>` **antes** del primer render y evitar el destello.
- Revisar que los CSS de módulo ya escritos no tengan colores fijos; de ahí que las variables se definan en la Fase 3.

### Secciones activables
- `/panel-psicologa/config/secciones`: lista de toggles — Blog, Reservas online, Preguntas frecuentes, Servicios, Especialidades, Planes y precios, Casos/testimonios, Newsletter, Redes sociales, Mapa.
- Middleware `SeccionActiva` en las rutas públicas correspondientes (404 si está desactivada) + ocultado en menú, footer y sitemap.
- Si se desactiva Reservas, el botón "Pedir cita" pasa a llamar por teléfono o WhatsApp en lugar de al formulario.

---

## FASE 15 — Configuración avanzada y utilidades del panel — ✅ COMPLETADA

> **Desviaciones aplicadas:** 1) el inventario de frases son las **22 que las plantillas usan de verdad**,
> no un listado teórico: viven en `App\Support\FrasesPublicas`, de donde leen a la vez el seeder (valores por
> defecto) y el botón «Restaurar original». 2) **WhatsApp no está en Redes sociales**: ya se configuraba en
> Información pública › Contacto, porque además del icono alimenta los botones de «Escríbeme»; la pantalla lo
> dice y enlaza allí. Tampoco hay un interruptor por red: una red sin enlace sencillamente no se pinta.
> 3) El envío de prueba **traduce los errores de SMTP** a lenguaje llano (contraseña rechazada, no se puede
> conectar, certificado), porque el mensaje original es incomprensible. 4) El buscador muestra **5 resultados
> por tipo** con filtro para ver solo uno; resalta las coincidencias partiendo el texto y escapando cada
> trozo, nunca insertando HTML. 5) Al quedarse el menú sin secciones pendientes, se retiran
> `MenuPanel::pendientes()`, `SeccionPendienteController` y la vista «En construcción». 6) Se añade el aviso
> global «aún no recibes avisos por correo» que preveía la F4 y que hasta ahora no tenía dónde enlazar.

- **Frases públicas** (`/panel-psicologa/web/frases`): todos los textos por defecto de los temas, agrupados por sección, con el valor original visible y un botón "Restaurar original" por campo. El inventario exacto está en la sección *Textos candidatos* del análisis de `tema-visual-base` (hero, about, servicios, cómo empezar, precios, estadísticas, blog, CTA, footer y los micro-copys "Ver más", "Pedir cita", etc.).
- **Redes sociales**: Instagram, Facebook, X/Twitter, LinkedIn, TikTok, YouTube, WhatsApp. URL + toggle por red; solo se pintan las rellenas.
- **Email y notificaciones**: formulario SMTP (host, puerto, cifrado, usuario, contraseña de aplicación, remitente) con valores por defecto de Gmail ya puestos, toggles de qué notificar, **botón "Enviar email de prueba"**, y un mini tutorial desplegable explicando cómo activar la verificación en dos pasos y generar una contraseña de aplicación en Google. La contraseña se guarda **cifrada** (`Crypt::encryptString`). `CorreoService` configura el mailer en tiempo de ejecución desde estos ajustes.
- **Mi perfil** (`/panel-psicologa/perfil`, accesible desde el avatar): nombre, email privado, teléfono privado, avatar y cambio de contraseña (pide la actual). Al cambiar email o teléfono, avisar de que son credenciales de acceso.
- **Buscador global** (`/panel-psicologa/buscar?q=`): `BuscadorService` consulta en paralelo pacientes (nombre, teléfono, email), citas (motivo, paciente), sesiones de historia (contenido), artículos (título, contenido), FAQs y servicios. Resultados agrupados por tipo con icono, fragmento resaltado, enlace directo y contador; filtro por tipo; empty state con sugerencias. Atajo de teclado `/` para enfocar el buscador.
- **Ayuda** (`/panel-psicologa/ayuda`): manual en texto plano y sencillo, con índice lateral pegajoso y una sección por módulo, escrito para alguien sin conocimientos técnicos. Hover del botón con un menú rápido a las secciones más consultadas.
- **"Ver mi web"** al pie del sidebar, con icono de enlace externo.

---

## FASE 16 — Web pública: estructura y secciones — ✅ COMPLETADA

> **Desviaciones aplicadas:** 1) **no se inserta CSS crítico en línea**: las tres hojas públicas suman muy
> poco y partirlas añadiría complejidad y riesgo de parpadeo; en su lugar se precargan la tipografía
> principal y la hoja de secciones. 2) **WebP sin `<picture>`**: `psicocms:optimizar-imagenes` genera una
> copia WebP de cada imagen de ejemplo e `ImagenService` la sirve cuando existe, dejando la original como
> respaldo. Una etiqueta por imagen en vez de dos, y las subidas ya se guardaban en WebP. 3) `/blog` y
> `/pedir-cita` existen ya como páginas, pero de momento pintan la sección del tema: el listado paginado es
> de la F18 y el formulario de reserva, de la F17. El `sitemap.xml` solo lista los artículos **cuando exista
> su ruta**, para no publicar enlaces rotos mientras tanto. 4) El `h1` único de cada página interior lo pone
> una cabecera propia (`portada-pagina`) con su miga de pan, en vez de tocar el encabezado de las doce
> secciones. 5) Las URL de las páginas salen de `App\Support\PaginasPublicas`, que es también de donde leen
> el menú, el sitemap y `ContenidoWebService::enlace()`.

- `PublicoController` + `TemaService`. Un `ViewComposer` inyecta en todas las vistas públicas: ajustes, servicios, especialidades, planes, redes, imágenes y secciones activas.
- **Modo landing**: `/` renderiza `_compartido/layouts/landing.blade.php` con todas las secciones activas en orden y anclas (`#sobre-mi`, `#servicios`…). Scroll suave por CSS (`scroll-behavior: smooth`, ya presente en el reset del tema base). Las rutas de sección redirigen 301 a `/#ancla`.
- **Modo multipágina**: `/`, `/sobre-mi`, `/servicios`, `/servicios/{slug}`, `/especialidades`, `/blog`, `/preguntas-frecuentes`, `/pedir-cita`, `/contacto`.
- Botones de acción presentes en todo el sitio: **Pedir cita**, **Llamar** (`tel:`), **WhatsApp** (`https://wa.me/…` con mensaje prerrellenado) y **Email** (`mailto:`). Barra flotante de acciones en móvil.
- Todos los teléfonos, emails y textos salen de `ajustes` — se elimina la inconsistencia de la maqueta original (5 teléfonos distintos hardcodeados).
- **SEO**: `<title>` y `meta description` por página, canonical, Open Graph y Twitter Card, JSON-LD (`Person` + `MedicalBusiness` + `BlogPosting` en los artículos + `FAQPage`), `h1` único por página, `alt` en todas las imágenes, `loading="lazy"` salvo en el hero, `/sitemap.xml` dinámico y `/robots.txt`.
- Rendimiento: CSS crítico del hero en línea, resto diferido; `preload` de la fuente principal; imágenes en WebP con fallback.

---

## FASE 17 — Reservas públicas — ✅ COMPLETADA

> **Desviaciones aplicadas:** 1) la reserva **reutiliza `CitaService::guardar()`**, que ya hacía la
> transacción con `lockForUpdate` y el alta del paciente por teléfono normalizado; solo se le añade el
> parámetro `$origen`. Duplicar esa lógica en el lado público era justo el error que el plan quería evitar.
> 2) **El motivo del rechazo nunca se copia tal cual**: el mensaje del panel nombra a la otra persona
> («se solapa con la cita de …»), así que en la web se responde con un texto genérico y el detalle se queda
> en el log. 3) Lo mismo con los días bloqueados: los textos de `DisponibilidadService` están escritos para
> la psicóloga («añádelo en Disponibilidad») y aquí se traducen a lenguaje de paciente. 4) El enlace al
> `.ics` es una **URL firmada de dos horas**, para que nadie pueda descargar la cita de otra persona
> cambiando el número. 5) El enlace de la política de privacidad abre una **ventana con el resumen del
> tratamiento de datos** (responsable, finalidad, qué se guarda y derechos) en vez de una página aparte:
> no existe esa página y el consentimiento completo se firma al empezar terapia. 6) Si la psicóloga no tiene
> ningún horario configurado, el formulario se sustituye por los botones de teléfono y WhatsApp.

`/pedir-cita` en dos columnas (apiladas en móvil): a la izquierda el flujo de reserva, a la derecha, con menos peso visual, "¿Dónde estamos?" con dirección, mapa de Google embebido (iframe con `loading="lazy"`), teléfono y datos de contacto.

**Flujo en 3 pasos, sin recargar:**
1. **Modalidad**: dos tarjetas grandes, Online / Presencial. Solo se muestran las que tengan disponibilidad configurada.
2. **Fecha y hora**: calendario mensual propio en JS nativo (`document.createElement`, sin librería). Pide los días bloqueados del mes a `GET /api/disponibilidad/mes?mes=&modalidad=` y los pinta deshabilitados (pasados, vacaciones, sin huecos). Al elegir día, `GET /api/disponibilidad/dia?fecha=&modalidad=` devuelve los huecos y se pintan como chips; los ocupados salen deshabilitados.
3. **Datos**: nombre (obligatorio), teléfono (obligatorio, `inputmode="numeric"`, validado en cliente y servidor a solo dígitos y normalizado), motivo de la consulta (opcional), checkbox de aceptación de la política de privacidad (obligatorio, con enlace).

**Al enviar** (`POST /pedir-cita`, con throttle 5/min por IP y honeypot antispam):
- Revalida el hueco con `DisponibilidadService` **dentro de una transacción con bloqueo**, para evitar que dos personas reserven el mismo hueco a la vez. Si ya no está libre, responde con un mensaje claro y refresca los huecos.
- `Paciente::firstOrCreate` por teléfono normalizado; actualiza el nombre si venía vacío.
- Crea la cita con `origen = 'publica'` y `estado = 'pendiente'`.
- Envía el email de aviso a la psicóloga con `CorreoService`, **envuelto en try/catch y registrado en log**: un fallo de SMTP nunca debe romper la reserva.

**Modal de confirmación** con el resumen (fecha, hora, modalidad, dirección si es presencial) y dos botones sin necesidad de API:
- *Añadir a Google Calendar*: `https://calendar.google.com/calendar/render?action=TEMPLATE&text=…&dates=YYYYMMDDTHHMMSS/YYYYMMDDTHHMMSS&details=…&location=…`
- *Descargar .ics* generado por un controlador, que funciona en Apple Calendar y Outlook.

**Email a la psicóloga** (`NuevaCitaReservada`, Blade con estilos en línea): datos del paciente, fecha, hora, modalidad, motivo y enlace directo a la cita en el panel.

---

## FASE 18 — Blog público y redes en el footer — ✅ COMPLETADA

> **Desviaciones aplicadas:** 1) el **filtro por categorías solo lista las que tienen artículos
> publicados**: un filtro que lleva a una página vacía no ayuda a nadie (la URL directa sigue existiendo y
> muestra su empty state). 2) La **paginación es anterior/siguiente con el número de página**, en vez de la
> lista de números: con 9 artículos por página y un blog de una persona, la lista de números sobra y se ve
> peor en el móvil. 3) El **contador de visitas suma una por persona y artículo mientras dure su sesión**,
> así que recargar no infla la cifra; se guarda con `incrementQuietly` para no tocar `updated_at` (y con
> ello el `lastmod` del sitemap). 4) **Copiar el enlace** usa el portapapeles del navegador y, si no hay
> permiso, lo dice en pantalla en vez de fallar en silencio. 5) Los **iconos de redes del pie ya estaban**
> desde la F15, con su `rel` y su `aria-label`; aquí solo se comprueban. 6) Se añaden a la hoja común los
> estilos de `.etiqueta-pequena` y `.seccion--alterna`, que la sección de blog de la portada usaba desde la
> F12 sin tenerlos definidos.

- `/blog`: rejilla de artículos publicados, paginada (9/pág), con imagen, categoría, fecha, extracto y tiempo estimado de lectura. Empty state si no hay artículos.
- `/blog/categoria/{slug}`: mismo listado filtrado, con las categorías como pestañas o chips y la activa destacada.
- `/blog/{slug}`: artículo completo con imagen destacada, contenido, fecha, categoría, botones de compartir (WhatsApp, X, LinkedIn, copiar enlace), 3 artículos relacionados de la misma categoría, CTA de pedir cita y JSON-LD `BlogPosting`. Contador de visitas.
- Toda la sección respeta el toggle "Blog" de la Fase 14 (404 + oculta del menú y del sitemap si está desactivada).
- Footer: iconos de las redes configuradas (solo las rellenas), con `rel="noopener noreferrer"` y `aria-label`.

---

## Mejoras posteriores a las 18 fases

Acordadas con la usuaria una vez visto el proyecto terminado. No estaban en el plan original.

### M1 — Página propia por especialidad — ✅ COMPLETADA

La usuaria planteó dos opciones para «Mis especialidades»: convertir cada una en una tarjeta que lleve a una
página con la explicación y la hoja de ruta del tratamiento, o simplemente añadir una descripción breve bajo
cada nombre. **La descripción breve ya estaba construida** (el campo existía en el panel y la web lo pintaba;
solo estaba sin rellenar), así que se hace lo primero, que es lo que de verdad faltaba.

- `especialidades` gana `slug`, `contenido` (HTML del editor), `meta_titulo` y `meta_descripcion`.
- En el panel, al editar una especialidad el formulario pasa a ocupar el ancho y aparece el editor de su
  página, con la dirección que tendrá y un enlace para verla.
- `/especialidades/{slug}`: icono, nombre como `h1`, la descripción como entradilla, el contenido y una
  llamada a pedir cita. Debajo, el resto de especialidades que ya tengan página.
- **La tarjeta solo enlaza si hay contenido escrito**, el mismo criterio que se usó con el blog: así se
  pueden ir rellenando a su ritmo sin publicar páginas vacías.
- Se corrige de paso una incoherencia de la F16: `/servicios/{slug}` mostraba la portada cuando la web está
  en modo «una sola página». Ahora las páginas de detalle existen en los dos modos, y el `sitemap.xml` las
  lista también en landing (donde las secciones no tienen URL, pero los detalles sí).

**Queda pendiente de la usuaria** decidir si renombra las especialidades («Terapia de ansiedad» → «Ansiedad»)
para separarlas de los servicios, con los que hoy se solapan.

---

## 4. Optimizaciones que propongo (respuesta al punto de `CLAUDE.md`)

Ya incorporadas al plan; las listo aparte para que queden explícitas:

1. **`DisponibilidadService` único** como fuente de verdad. Es la decisión que más bugs evita: el error clásico en este tipo de CMS es que el formulario público y el alta manual del panel calculen los huecos con lógica distinta y acaben permitiendo dobles reservas.
2. **`ajustes` key-value cacheado** en lugar de una tabla con 60 columnas: las fases 11, 14 y 15 añaden claves sin tocar migraciones.
3. **Adjuntos clínicos fuera de `public/`**. Historias clínicas son datos de salud; dejarlos en `public/storage` con una URL adivinable sería un problema legal serio, no solo técnico.
4. **Podar Font Awesome**: la carpeta actual pesa ~20 MB (2.018 SVG sueltos + `icons.json` de 4,65 MB). Solo hacen falta `all.min.css` + `webfonts/` (~280 KB).
5. **Eliminar Montserrat**: está declarada en `fonts.css` con 18 TTF (~3,5 MB) pero **no se usa en ninguna regla** de `styles.css`. Convertir Lexend y Castoro a WOFF2.
6. **Comprimir `psicologa.png`** (987 KB, la imagen más pesada) y servir WebP en toda la web.
7. **Unificar contacto**: la maqueta tiene 5 teléfonos y 2 WhatsApp distintos hardcodeados, y erratas ("Piscologia", "De luenes a viernes"). Todo pasa a `ajustes`, corregido.
8. **Renombrar las 47 variables CSS** de `--color-gray15` a roles semánticos al portar el tema; sin eso, los otros 4 skins son inmantenibles.
9. **Índices** en `citas(fecha, hora_inicio)`, `pacientes(telefono)`, `articulos(slug, estado, publicado_en)`.
10. **Soft deletes** en pacientes, citas e historias: nunca perder histórico clínico por un click.
11. **Transacción con bloqueo** en la reserva pública para la condición de carrera de dos pacientes reservando el mismo hueco.
12. **Email de reserva tolerante a fallos**: try/catch + log, la reserva nunca depende del SMTP.
13. Sobre el descanso entre sesiones, dejo constancia de la interpretación asumida (coincide con los ejemplos de `CLAUDE.md`): el descanso **separa los inicios de hueco** pero **no forma parte de la duración de la cita**. Con 50 min + 10 de descanso, la cita de las 09:00 termina a las 09:50 y el siguiente hueco ofrecido es a las 10:00.

---

## 5. Verificación

### Por fase
El agente **no da una fase por terminada** hasta que:
- `php artisan migrate:fresh --seed` funciona desde cero.
- Todas las rutas nuevas responden, autenticadas y sin autenticar (302 al login en las privadas, incluidas las AJAX).
- Cada listado nuevo se ve correcto vacío (empty state) y con datos.
- Cada formulario se prueba con datos inválidos y muestra los errores en su campo.
- Se revisa a 375px, 768px y 1440px.
- La consola del navegador está limpia de errores.
- Se busca `innerHTML`, `var `, `alert(`, `confirm(` en el código nuevo y no aparece ninguno.
- `tareas.md` y `project-map.md` quedan sincronizados con el estado real.

### Recorrido end-to-end (tras la Fase 18)
1. Borrar la BD y `instalado.lock` → completar el instalador → llegar al panel.
2. Configurar disponibilidad online (50 min + 10 de descanso) y presencial (50 min sin descanso). Comprobar que los huecos son de 60 y 50 min respectivamente.
3. Añadir un periodo de vacaciones la semana que viene.
4. Reservar desde la web pública una cita online → verificar que se crea el paciente, la cita aparece en listado y calendario, llega el email y el botón de Google Calendar abre el evento correcto.
5. Intentar reservar el mismo hueco otra vez → debe rechazarlo.
6. Intentar reservar dentro del periodo de vacaciones → días deshabilitados.
7. Desde el panel, crear una cita manual escribiendo un teléfono ya existente con espacios → debe resolver al mismo paciente.
8. Marcar la cita como completada, anotar la sesión en la historia y subir un PDF. Abrir la URL del adjunto en incógnito → debe redirigir al login.
9. Descargar el consentimiento relleno y comprobar que no queda ningún `{{placeholder}}`.
10. Publicar un artículo con imagen y verlo en `/blog`.
11. Cambiar de tema y de modo (landing ↔ multipágina) y comprobar que la web sigue coherente.
12. Cambiar el panel a oscuro con otro color primario, cerrar sesión, volver a entrar → persiste.
13. Desactivar el blog → `/blog` da 404 y desaparece del menú, del footer y del sitemap.
14. Buscar un paciente desde el buscador global y llegar a su ficha.

---

## 6. Orden de ejecución y puntos de parada

```
F0 andamiaje ─► F1 instalador ─► F2 login ─► F3 layout ─► F4 inicio+disponibilidad+citas
   ─► F5 calendario ─► F6 blog+editor ─► F7 pacientes ─► F8 historias ─► F9 documentos
   ─► F10 faq ─► F11 info pública ─► F12 temas ─► F13 imágenes ─► F14 tema panel+toggles
   ─► F15 config avanzada ─► F16 web pública ─► F17 reservas ─► F18 blog público
```

**El agente para después de cada fase** para que el usuario pruebe, corrija y dé paso a la siguiente con el prompt entre fases de `apuntes.md`.

Dependencias duras a respetar: F4 antes que F5/F17 (todo depende de `DisponibilidadService`) · F6 antes que F8/F9/F10/F11 (el editor Jodit) · F7 antes que F8/F9 · F12 antes que F13/F16 · F11+F12+F13+F15 antes que F16/F17/F18.

**Git**: un commit por fase completada (`feat(fase-N): …`), para poder volver atrás si una fase rompe algo.
