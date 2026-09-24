# Tareas — PsicoCMS

Estado de cada subtarea del `plan-implementacion.md`.
Leyenda: `[ ]` pendiente · `[~]` en curso · `[x]` completada · `[!]` bloqueada

**Las 18 fases del proyecto están completadas y validadas.**

---

## FASE 0 — Andamiaje ✅

- [x] Preparar el entorno: XAMPP 8.2 (PHP 8.2.12) + Composer 2.10.3, extensiones `gd`/`zip`/`intl`/`exif`
- [x] Crear proyecto Laravel 12 en `psicocms/` y eliminar el scaffolding de Vite/npm
- [x] Configurar locale `es`, timezone `Europe/Madrid`, sesión y caché **en fichero** (ver decisión 7 del map)
- [x] Ficheros SDD en la raíz (`plan-implementacion.md`, `tareas.md`, `prompts.md`, `project-map.md`)
- [x] Migraciones: `psicologas`, `ajustes`
- [x] Migraciones: `servicios`, `especialidades`, `planes`
- [x] Migraciones: `disponibilidad_config`, `disponibilidad_slots`, `periodos_vacaciones`
- [x] Migraciones: `pacientes`, `citas`
- [x] Migraciones: `sesiones_historia`, `historia_adjuntos`
- [x] Migraciones: `categorias_blog`, `articulos`, `faqs`
- [x] Migraciones: `imagenes_web`, `plantillas_documento`
- [x] Modelos Eloquent con `$fillable`, casts, relaciones y scopes
- [x] `App\Support\Telefono` como única fuente de verdad del formato de teléfono
- [x] Guard `web` sobre el provider `psicologas` (eliminado el modelo `User`)
- [x] Seeders (ajustes por defecto, categorías blog, especialidades, FAQs, `disponibilidad_config`, plantilla RGPD)
- [x] Podar Font Awesome 6.1.2 a `public/vendor/fontawesome/` (17,9 MB → 1,0 MB)
- [x] Convertir Lexend y Castoro a WOFF2 en `public/fonts/` (4,7 MB → 234 KB; Montserrat descartada)
- [x] Copiar y optimizar imágenes de stock a `public/img/` (2,1 MB → 1,0 MB; `psicologa.png` 986 → 174 KB)
- [x] Descargar Jodit 4.7.6 y FullCalendar 6.1.15 (+ locale es) a `public/vendor/`
- [x] Helper `asset_v()` con `filemtime`, más `ajuste()` y `ajuste_activo()`
- [x] `AjustesService` con caché y tolerante a que la tabla no exista aún
- [x] Disco `privado` en `config/filesystems.php` y carpetas de `storage`
- [x] Verificación: `php -l` limpio, `view:cache` compila, `route:list` correcto

## FASE 1 — Asistente de instalación ✅

- [x] Middleware `VerificarInstalacion` y `BloquearSiInstalado`
- [x] Layout Blade del instalador con barra de progreso y lista de pasos
- [x] CSS propio `public/css/instalacion.css` (base 10px, responsive 992/768/480)
- [x] `InstalacionService`: prueba PDO, `CREATE DATABASE`, reescritura de `.env`, candado, conexión en caliente
- [x] `InstalacionAlmacen`: estado entre pasos en sesión, sin perder datos al volver atrás
- [x] FormRequest de los 5 pasos con mensajes de error en español
- [x] Paso 1 — base de datos (probar conexión AJAX, crear BD, escribir `.env`, migrar y sembrar)
- [x] Paso 1 — bloque de configuración manual si el `.env` no es escribible
- [x] Paso 2 — cuenta de acceso con medidor de fuerza y comprobación de coincidencia
- [x] Paso 3 — información pública con repetidor de servicios y chips de especialidades
- [x] Paso 4 — foto con arrastrar y soltar, previsualización y validación doble
- [x] Paso 5 — selección de tema (5 previews reales) y modo landing/multipágina
- [x] `TemaService` base + 5 `theme.json` + generación de `preview.jpg`
- [x] `InstaladorFinalizador`: vuelca todo en una transacción
- [x] Finalizar: `instalado.lock`, login automático con «recordarme», redirección al panel
- [x] Corrección: el paso 1 escribe el `.env` al final (el reinicio de `artisan serve` cortaba las migraciones)
- [x] Corrección: casilla para vaciar una base de datos con tablas de un intento anterior
- [x] Verificación end-to-end — **validada por el usuario el 2026-09-21**

## FASE 2 — Autenticación ✅

- [x] Vista y CSS de `/acceso-psicologa` (`acceso/login.blade.php` + `public/css/acceso.css`)
- [x] `AccesoController` (mostrar, entrar, salir) y `AccesoRequest` con validación de los 3 campos
- [x] Normalización de teléfono compartida (`App\Support\Telefono`, la misma del instalador)
- [x] "Mantener la sesión iniciada" (remember token) + sesión que caduca al cerrar el navegador si no se marca
- [x] Rate limiting 5/min por email+IP, aviso de intentos restantes y cuenta atrás en el botón
- [x] Mensaje de error genérico y hash señuelo para no revelar si un email existe
- [x] Middleware `RedirigirSiAutenticada` (alias `invitada`) y ruta `POST /salir`
- [x] `/panel-psicologa` protegido con `auth`; `redirectGuestsTo` hacia el login
- [x] Formulario caducado (419): vuelve al formulario con aviso en lugar de la página en blanco
- [x] Botón «Cerrar sesión» en el panel provisional
- [x] Corrección 1: límite de intentos por dispositivo (IP) y no por email; los formularios mal rellenados también cuentan; aviso de intentos restantes desde el 1er fallo; bloqueo con cuenta atrás de 60 s completos en el mismo 5º fallo
- [x] Corrección 2: `public/js/panel/sesion-navegador.js` + parcial `panel/parciales/sesion-navegador.blade.php` cierran la sesión no recordada al reabrir el navegador
- [x] Verificación: 2 de 3 datos no entran, bloqueo, «Mantener la sesión iniciada», cierre de sesión y panel protegido — **validada por el usuario el 2026-09-22**

## FASE 3 — Layout y menú del dashboard ✅

- [x] `variables.css` con roles semánticos (único archivo del panel con colores; preparado para F14)
- [x] `base.css`, `layout.css`, `componentes.css`, `formularios.css`, `tablas.css`, `modales.css`
- [x] Layout Blade del panel (`panel/layouts/app.blade.php`: menú lateral + barra superior + contenido)
- [x] Parcial `sesion-navegador` incluido en el `<head>` del layout (deuda 1b del project-map)
- [x] `App\Support\MenuPanel`: definición única del menú y de las secciones pendientes
- [x] Menú lateral con grupos desplegables, estado recordado en `localStorage` y grupo activo abierto
- [x] Menú responsive: contraíble en escritorio, en iconos en tablet, fuera de pantalla en móvil
- [x] Barra superior: buscador (atajo `/`), notificaciones, apariencia, ayuda y menú de usuario
- [x] Botón «Ver mi web» al pie del menú lateral y en el menú de usuario
- [x] Componentes Blade: cabecera-pagina, tarjeta, tarjeta-estadistica, boton, campo, select, toggle
- [x] Componentes Blade: tabla, paginacion, filtros, badge, estado-vacio, modal, confirmar-borrado, aviso, toast, subida-imagen
- [x] JS: `sidebar.js`, `modales.js`, `toasts.js`, `confirmar.js`, `subida-imagen.js`, `interfaz.js`, `preferencias-iniciales.js`
- [x] Página de inicio provisional con accesos rápidos (las estadísticas reales son de la F4)
- [x] 22 secciones enlazadas desde el menú con página «En construcción» (se sustituyen en su fase)
- [x] Guía de componentes en `/panel-psicologa/componentes` (solo entorno local)
- [x] Auditoría: sin `innerHTML`, `var`, `alert/confirm/prompt`, estilos en línea ni colores fuera de `variables.css`
- [x] Verificación visual y responsive — **validada por el usuario el 2026-09-22**, sin correcciones

## FASE 4 — Inicio, disponibilidad y citas ✅

### Núcleo compartido
- [x] `DisponibilidadService` completo (paso, rejilla, huecos del día, motivo de no disponibilidad, días bloqueados en rango, resumen semanal, guardado transaccional)
- [x] Regla `HuecoDisponible` (reutilizable en F17)
- [x] `CitaService`: guardado con revalidación dentro de transacción + bloqueo, resolución de paciente por teléfono
- [x] Modelo `Cita` con estados, modalidades y etiquetas; componentes `badge-estado` y `badge-modalidad`
- [x] Avisos globales persistentes en todo el panel (modo vacaciones, huecos por revisar)
- [x] Comando `php artisan psicocms:datos-prueba` (y `--borrar`) para ver el panel con datos de prueba

### 4.A Inicio
- [x] Tarjetas de estadística con datos reales (citas de hoy, pacientes activos, artículos, citas del mes)
- [x] Panel "Citas de hoy" con estado vacío
- [x] Tarjeta "Disponibilidad semanal" con franjas online/presencial y lápiz a la configuración
- [x] Zona de avisos (sin horarios, vacaciones en curso, email sin configurar)
- [x] Botón «Nueva cita» → `panel.citas.crear` (deuda 2b resuelta, también en el menú lateral)

### 4.B Disponibilidad
- [x] Pestañas Online / Presencial
- [x] Duración de sesión (accesos rápidos 30/45/50/60 + campo libre)
- [x] Descanso entre sesiones (interruptor + minutos)
- [x] Franja horaria de entrada y salida máxima
- [x] Rejilla semanal clicable, arrastrar con ratón, filas/columnas completas, copiar lunes, marcar todo, limpiar
- [x] Rejilla y resumen recalculados en vivo al cambiar el ritmo, con aviso
- [x] Guardado transaccional de config + slots (descarta horas que no encajan)
- [x] Aviso de reconfiguración pendiente + botón «Mis huecos están bien»
- [x] Modo vacaciones (interruptor sin recargar)
- [x] Periodos de vacaciones (añadir, listar, borrar con confirmación, aviso de solapes y de citas afectadas)
- [x] Paneles de modo vacaciones y periodos uno al lado del otro

### 4.C Citas
- [x] Listado paginado (15) con Próximas/Pasadas/Todas y filtros en GET (texto, fechas, modalidad, estado)
- [x] Tarjetas: hoy, esta semana, pendientes de confirmar
- [x] Formulario de cita (partial reutilizable) para crear y editar
- [x] Endpoint `api/disponibilidad` (huecos del día en JSON)
- [x] Validación de solapamiento en servidor (formulario y petición directa)
- [x] Cambio rápido de estado desde el listado (AJAX + toast) y desde el detalle
- [x] Página de detalle con datos del paciente y enlaces para llamar/WhatsApp
- [x] Borrado con confirmación (soft delete)
- [x] Verificación automática de las reglas: 23/23 (transacción deshecha, sin datos residuales)
- [x] Corrección 2: barra fija de cambios sin guardar, modal al salir sin guardar, botón «Ir al próximo día con horario» y enlace a Disponibilidad en el formulario de cita
- [x] Corrección 3: el navegador bloqueaba el guardado en silencio (`step="5"` con `min="1"` en un campo oculto); `step="1"` + `novalidate`. Verificado en Chrome real 15/15
- [x] Corrección 4: horas mostradas como bloque «09:00 – 09:50»; el paciente existente nunca se renombra desde una cita; aviso en vivo del titular del teléfono. Verificado en Chrome real 7/7
- [x] Corrección 5: modo vacaciones con fecha de vuelta opcional (solo bloquea hasta la vuelta; sin fecha, pausa total) y «próximo día con horas libres» calculado por el servidor. Reglas 31/31, Chrome real 9/9
- [x] Validación manual del usuario — **validada el 2026-09-22**

## FASE 5 — Calendario ✅

- [x] Integrar FullCalendar 6 desde `public/vendor/` (locale `es`, semana desde el lunes); la sección sale de «En construcción»
- [x] Endpoints `api/calendario/citas` y `api/calendario/bloqueos` (JSON por rango de fechas)
- [x] Vistas Mes / Semana / Día + Hoy y flechas, con barra propia y la vista elegida recordada
- [x] Panel «Agenda del día» (día seleccionado, huecos libres entre citas, aviso de vacaciones y estado vacío)
- [x] Click en una hora (Semana/Día) → modal de nueva cita con día, hora y modalidad precargados (mismo formulario y mismas validaciones que «Nueva cita»)
- [x] Click en cita → modal de detalle (contacto, cambio de estado sin recargar, editar, ver ficha, eliminar con confirmación)
- [x] Arrastrar con revalidación en servidor (`CitaService::mover()`); si no vale se deshace y se explica. **Redimensionar desactivado** (la duración la fija la modalidad)
- [x] Sombreado de vacaciones (rayado) y de horas fuera de la disponibilidad configurada
- [x] `calendario.css` alineado con el panel (colores solo desde `variables.css`) y responsive
- [x] Corrección 1: eliminar desde el detalle del calendario bloqueaba la página (modal anterior sin ocultar en `modales.js`)
- [x] Validación manual del usuario — **validada el 2026-09-22**

## FASE 6 — Blog y editor WYSIWYG ✅

- [x] Componente `<x-panel.editor>` con Jodit 4.7.6 en español, barra reducida y carga automática de su CSS/JS
- [x] Endpoint de subida de imágenes del editor (`POST api/subir-imagen`, nombre generado, máx. 4 MB)
- [x] Saneado del HTML entrante con lista blanca (`App\Support\HtmlSeguro`), aplicado en el FormRequest y en el servicio
- [x] CRUD de artículos + listado con buscador, filtros por categoría y estado, totales y paginación
- [x] Imagen destacada con previsualización, recorte automático a 16:9 (WebP) y opción de quitarla
- [x] Dirección (slug) automática y sin repetir, y campos SEO con contador y vista previa de Google
- [x] CRUD de categorías con orden arrastrable (y flechas), aviso y reasignación de artículos al borrar
- [x] Validación manual del usuario — **validada el 2026-09-22**

## FASE 7 — Pacientes ✅

- [x] Listado con tarjetas (total, con cita este mes, consultas de hoy), buscador, filtros por estado y modalidad, última y próxima cita, y paginación
- [x] Ficha con pestañas: Datos personales · Citas · Historia (FASE 8) · Documentos (FASE 9)
- [x] Alta y edición manual con teléfono normalizado; si el teléfono ya existe, ofrece ir a su ficha (o recuperarla si estaba eliminada)
- [x] Trait `NormalizaTelefono` compartido por `Paciente` y `Psicologa` (mismo criterio en login, alta manual y reservas)
- [x] Autocompletado de pacientes en el formulario de cita (`api/pacientes/buscar`, desde 2 letras, con teclado y ratón)
- [x] Citas nuevas vinculadas al paciente elegido; si el teléfono es nuevo, se crea su ficha al guardar la cita
- [x] Borrado suave con aviso claro y recuperación desde «Eliminadas»
- [x] Enlace a la ficha del paciente desde el detalle de la cita y desde el calendario (deuda 2e)
- [x] Validación manual del usuario — **validada el 2026-09-22**

## FASE 8 — Historias clínicas ✅

- [x] Línea de tiempo de sesiones dentro de la ficha del paciente, con página propia (`/pacientes/{id}/historia`)
- [x] Alta y edición de anotaciones con el editor de texto, fecha, título y cita vinculada
- [x] Subida múltiple de adjuntos (JPG, PNG, WEBP o PDF, hasta 10 MB) a `storage/app/privado/historias/{paciente}/`
- [x] Controlador autenticado de descarga: los archivos no son accesibles desde la web
- [x] Miniaturas de las imágenes, tarjeta para los PDF y previsualización en ventana del panel
- [x] Botón «Anotar sesión» desde una cita completada, con la cita ya vinculada
- [x] Borrado de anotaciones y de archivos sueltos con confirmación (se borran también del disco)
- [x] Sección «Historias clínicas» del menú: pacientes con historia, buscador y totales
- [x] Verificación: la URL directa de un adjunto sin sesión devuelve 302 al login
- [x] Validación manual del usuario — **validada el 2026-09-23**

## FASE 9 — Documentos de protección de datos ✅

- [x] Paquete `barryvdh/laravel-dompdf` 3.1 instalado (el que ya preveía el plan)
- [x] Página `/panel-psicologa/config/documentos` con el editor de la plantilla y su título
- [x] Panel lateral con los datos que se rellenan solos; al pulsarlos se insertan donde está el cursor
- [x] Botón «Descargar plantilla vacía» en PDF (los huecos salen como líneas para rellenar a mano)
- [x] `PdfService` + `DocumentoService`: sustitución de huecos, hoja de estilos propia, cabecera con tu
      nombre y número de colegiada y pie con la numeración de páginas
- [x] Pestaña «Documentos» de la ficha con el botón «Descargar relleno» y aviso de los datos que faltan
- [x] Marca de consentimiento firmado (interruptor + fecha) guardada en la ficha del paciente
- [x] Verificación aislada: el PDF se genera, no queda ningún `{{hueco}}` y las tildes y la ñ salen bien
- [x] Corrección 1: Blade se comía las llaves dobles en la lista de huecos (error 500 en Documentos legales); además ahora se comprueba la sintaxis de **todas** las vistas compiladas
- [x] Ajuste: teléfono, email y DNI visibles en la cabecera de la ficha del paciente
- [x] Ajuste: campo de email opcional en el formulario de cita (se guarda en la ficha solo si estaba vacía)
- [x] Validación manual del usuario — **validada el 2026-09-23**

## FASE 10 — Preguntas frecuentes ✅

- [x] CRUD completo con la respuesta en el editor de texto
- [x] Orden arrastrable (o con flechas) guardado solo por AJAX
- [x] Interruptor «visible en mi web» en cada fila, sin recargar
- [x] Buscador en preguntas y respuestas, contador de visibles y estados vacíos
- [x] Vista previa en acordeón dentro del panel, con solo las preguntas visibles y en su orden
- [x] Reutilización: `ordenable.js` genérico (lo usan categorías del blog y preguntas) y `.contenido-html`
      movido a `componentes.css`
- [x] Validación manual del usuario — **validada el 2026-09-23**

## FASE 11 — Información pública ✅

- [x] Pestañas de información pública: Identidad · Contacto · Sobre mí · Google y SEO
- [x] Cada pestaña guarda **sin recargar la página** (`formulario-ajax.js`), con los errores en su campo
- [x] Identidad: nombre público, frase de bienvenida con palabra destacada, descripción corta, nº de colegiada y foto principal
- [x] Contacto: teléfono, WhatsApp, email, horario, dirección, ciudad, código postal y enlace del mapa
- [x] Sobre mí: presentación, formación y enfoque terapéutico con el editor, más años de experiencia
- [x] SEO: título y descripción para Google, código de verificación y elección de aparecer o no en buscadores
- [x] CRUD de servicios (frase corta, descripción con editor, icono, imagen 4:3, visible) con orden arrastrable
- [x] CRUD de especialidades (nombre, descripción, icono, visible) con orden arrastrable y alta en la misma página
- [x] CRUD de planes por modalidad (precio, periodo, lista de ventajas, icono, destacado, visible) con orden arrastrable
- [x] Componente reutilizable `<x-panel.selector-icono>` con vista previa y sugerencias
- [x] Validación manual del usuario — **validada el 2026-09-23**

## FASE 12 — Sistema de temas ✅

- [x] Motor de temas: `TemaService` resuelve tema activo, modo, secciones y la vista de cada sección
- [x] Plantillas compartidas en `themes/_compartido`: 2 layouts, 5 parciales y 12 secciones
- [x] `ContenidoWebService`: todo lo que necesitan las plantillas (ajustes, servicios, planes, blog, contacto, imágenes)
- [x] CSS público separado: `base.css` (reset y tipografía) + `secciones.css` (maquetación) y un `theme.css` por tema
- [x] Los 5 temas: Serenidad (portado de `tema-visual-base`), Calma, Aurora, Natura y Lumen
- [x] Pantalla `/panel-psicologa/web/temas` con tarjetas, paleta, selector de modo y badge «Activo»
- [x] Vista previa en pestaña nueva (`/vista-previa/{tema}?modo=`) con datos reales y solo con sesión iniciada
- [x] Activar el tema con confirmación
- [x] Bloque «¿Quieres un diseño personalizado? Pídemelo aquí» → victorroblesweb.es/contacto
- [x] Validación manual del usuario

## FASE 13 — Gestión de imágenes ✅

- [x] `ImagenService`: catálogo de huecos, resolución (subida → de ejemplo), subida, restauración y caché
- [x] Las plantillas piden la clave al servicio; ninguna escribe una ruta fija
- [x] Pantalla `/panel-psicologa/web/imagenes` agrupada por sección de la web
- [x] Cada hueco: imagen actual, tamaño ideal, badge «Tu imagen / De ejemplo», subir y restaurar
- [x] Texto alternativo editable en las fotos, usado ya por las plantillas
- [x] Recorte al recuadro de la plantilla, o reducción respetando la forma en logotipo y retrato
- [x] Imagen pequeña: se acepta y se avisa, en lugar de rechazarla
- [x] Un fichero compartido por dos huecos no se borra al restaurar solo uno
- [x] Validación manual del usuario

## FASE 14 — Tema del panel y secciones activables ✅

- [x] Modal claro/oscuro con 8 colores, con miniatura de cada tema y palomita en el color elegido
- [x] Paletas derivadas en CSS por color (claro y oscuro), sin calcular tonos en JavaScript
- [x] Persistencia en `psicologas.tema_panel` / `color_panel` + espejo en `localStorage` sin destello
- [x] Auditoría de colores fijos: todo el CSS del panel usa solo variables
- [x] Pantalla `/panel-psicologa/config/secciones` con los 10 interruptores agrupados
- [x] Middleware `SeccionActiva` registrado como alias `seccion`
- [x] Ocultado en la web: menú, secciones, redes del pie y botón «Pedir cita» con respaldo
- [x] Validación manual del usuario

## FASE 15 — Configuración avanzada y utilidades ✅

- [x] Frases públicas con restaurar original (22 textos agrupados por sección)
- [x] Redes sociales
- [x] Email y notificaciones + tutorial de Gmail + email de prueba
- [x] `CorreoService` con configuración dinámica y contraseña cifrada
- [x] Mi perfil (datos privados, avatar, cambio de contraseña)
- [x] `BuscadorService` y página de resultados agrupados
- [x] Página de Ayuda con manual completo
- [x] Botón "Ver mi web" en el sidebar (ya existía desde la FASE 3)
- [x] Validación manual del usuario

## FASE 16 — Web pública ✅

- [x] `PublicoController` y ViewComposer global
- [x] Modo landing con anclas y scroll suave (las URL de sección redirigen 301 a su ancla)
- [x] Modo multipágina con sus rutas, cada una con su `h1` y su `title`
- [x] Botones Pedir cita / Llamar / WhatsApp / Email
- [x] Barra flotante de acciones en móvil (ya existía desde la FASE 12)
- [x] SEO: metas, canonical, Open Graph, Twitter Card, JSON-LD (Person, MedicalBusiness, FAQPage)
- [x] `sitemap.xml` dinámico y `robots.txt`
- [x] Optimización de carga (preload de fuente y CSS, WebP de las imágenes de ejemplo, lazy salvo el hero)
- [x] Validación manual del usuario

## FASE 17 — Reservas públicas ✅

- [x] Paso 1 — selector de modalidad (solo las que tienen horario configurado)
- [x] Paso 2 — calendario propio en JS nativo, sin librerías
- [x] Endpoints públicos de disponibilidad (mes y día)
- [x] Paso 3 — datos del paciente con validación en cliente y servidor
- [x] Transacción con bloqueo contra dobles reservas (la de `CitaService`, la misma del panel)
- [x] `firstOrCreate` de paciente por teléfono normalizado
- [x] Modal de confirmación (y otro con el detalle del tratamiento de datos)
- [x] Botón Google Calendar y descarga `.ics` por enlace firmado
- [x] Email `NuevaCitaReservada` tolerante a fallos
- [x] Bloque «¿Dónde estamos?» con mapa incrustado
- [x] Throttle (5/min) y honeypot antispam
- [x] Validación manual del usuario

## FASE 18 — Blog público y redes ✅

- [x] Listado paginado de artículos (9 por página) con imagen, categoría, fecha, extracto y tiempo de lectura
- [x] Filtrado por categoría (solo se ofrecen las que tienen algo publicado)
- [x] Detalle del artículo con relacionados, compartir y copiar enlace
- [x] JSON-LD `BlogPosting` y contador de visitas (una por persona y sesión)
- [x] Respeto del toggle de blog: 404, fuera del menú y fuera del sitemap
- [x] Iconos de redes en el footer, con `rel="noopener noreferrer"` y `aria-label`
- [x] Validación manual del usuario

## Mejoras posteriores a las 18 fases

### M1 — Página propia por especialidad ✅

- [x] `slug`, `contenido` y SEO propios en `especialidades` (migración)
- [x] Editor de la página en el panel, con su dirección a la vista y enlace para verla
- [x] `/especialidades/{slug}` con su `h1`, su SEO y el botón de pedir cita
- [x] La tarjeta solo enlaza cuando hay contenido escrito
- [x] Las páginas de detalle (servicios y especialidades) existen también en modo «una sola página»
- [x] Las especialidades con página entran en el `sitemap.xml`
- [x] Validación manual del usuario

---

## Verificación final (tras FASE 18)

- [ ] Recorrido end-to-end completo (14 pasos de la sección 5 del plan)
