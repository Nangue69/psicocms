# Project Map — PsicoCMS

Fuente de verdad del **estado real** del sistema. Se consulta antes de empezar cualquier tarea y se
actualiza tras cada cambio relevante. Si hay discrepancia entre el código y este mapa, manda el
código y el mapa se corrige.

**Última actualización:** 2026-09-23
**Fases completadas:** FASE 0 (andamiaje) · FASE 1 (asistente de instalación) · FASE 2 (autenticación) · FASE 3 (layout y menú) · FASE 4 (inicio, disponibilidad y citas) · FASE 5 (calendario) · FASE 6 (blog y editor WYSIWYG) · FASE 7 (pacientes) · FASE 8 (historias clínicas) · FASE 9 (documentos de protección de datos) · FASE 10 (preguntas frecuentes) · FASE 11 (información pública) · FASE 12 (sistema de temas) · FASE 13 (gestión de imágenes) · FASE 14 (tema del panel y secciones activables) · FASE 15 (configuración avanzada y utilidades) · FASE 16 (web pública) · FASE 17 (reservas públicas) · FASE 18 (blog público y redes)
**Siguiente fase:** ninguna. **Las 18 fases están implementadas.**
**Mejoras posteriores:** M1 página propia por especialidad.

---

## Estado general

| Elemento | Estado |
|---|---|
| Entorno local | ✅ XAMPP 8.2 (PHP 8.2.12) + Composer 2.10.3 · MySQL 8.0.43 preexistente en el 3306 |
| Proyecto Laravel | ✅ `psicocms/` — Laravel 12.69.2 |
| Esquema de base de datos | ✅ 17 migraciones escritas (se aplican al ejecutar el instalador) |
| Modelos Eloquent | ✅ 17 modelos con relaciones y casts |
| Seeders | ✅ Ajustes, categorías, especialidades, FAQs, disponibilidad, plantilla RGPD |
| Assets base | ✅ Font Awesome podado, fuentes WOFF2, imágenes optimizadas, Jodit, FullCalendar |
| Instalador (FASE 1) | ✅ 5 pasos funcionando en `/instalacion` |
| Autenticación (FASE 2) | ✅ Login con email + teléfono + contraseña en `/acceso-psicologa`, panel protegido |
| Panel (FASE 3) | ✅ Layout, menú, barra superior, componentes Blade y secciones enlazadas («En construcción» hasta su fase) |
| Inicio, disponibilidad y citas (FASE 4) | ✅ Resumen con datos reales, configuración semanal por modalidad, vacaciones y gestión completa de citas |
| Calendario (FASE 5) | ✅ FullCalendar 6 con vistas Mes/Semana/Día, agenda del día, alta en modal, detalle, arrastrar con revalidación y sombreado de vacaciones y horas sin consulta |
| Blog y editor (FASE 6) | ✅ Editor Jodit en español reutilizable, CRUD de artículos con imagen, SEO y categorías ordenables |
| Pacientes (FASE 7) | ✅ Listado con filtros, ficha con pestañas, alta y edición manual, borrado suave con recuperación y autocompletado en las citas |
| Historias clínicas (FASE 8) | ✅ Línea de tiempo por paciente, anotaciones con editor y adjuntos privados servidos solo con sesión |
| Documentos legales (FASE 9) | ✅ Plantilla editable del consentimiento y PDF descargable, vacío o relleno con los datos del paciente |
| Preguntas frecuentes (FASE 10) | ✅ CRUD con respuesta con formato, orden arrastrable, interruptor de visibilidad y vista previa en acordeón |
| Información pública (FASE 11) | ✅ Identidad, contacto, sobre mí y SEO en pestañas que guardan sin recargar, más los CRUD de servicios, especialidades y planes |
| Imágenes (FASE 13) | ✅ **6 huecos** de imagen de la web se administran desde el panel: subir la propia, volver a la de ejemplo y editar su texto alternativo |
| Configuración avanzada (FASE 15) | ✅ Frases públicas, redes sociales, email y notificaciones, Mi perfil, buscador general y Ayuda. **El panel queda completo: ninguna sección del menú está ya «en construcción»** |
| Apariencia y secciones (FASE 14) | ✅ Panel en claro u oscuro con 8 colores principales, guardado en la cuenta; 10 interruptores que encienden y apagan partes de la web |
| Web pública (FASE 16) | ✅ Publicada en sus URLs reales, en los dos modos, con SEO completo, `sitemap.xml` y `robots.txt` |
| Blog público (FASE 18) | ✅ Listado paginado, filtro por categoría y página de cada artículo, con compartir, relacionados, visitas y `BlogPosting` |
| Reservas públicas (FASE 17) | ✅ Flujo de tres pasos en `/pedir-cita` con calendario propio, bloqueo contra dobles reservas, alta automática del paciente, confirmación con Google Calendar y `.ics`, y aviso por correo |
| Temas (FASE 12) | ✅ Motor de temas, plantillas compartidas de las 12 secciones, 5 temas con su CSS, pantalla de elección y vista previa con datos reales |

---

## Entorno de desarrollo

- **PHP** `C:\xampp\php\php.exe` (8.2.12). Extensiones activadas a mano en `php.ini`:
  `gd`, `zip`, `intl`, `exif` (`pdo_mysql` ya venía activa).
- **Composer** `C:\xampp\php\composer.bat` (wrapper sobre `composer.phar`).
- Ambos añadidos al PATH de usuario, junto con `C:\xampp\mysql\bin`.
- **Base de datos**: MySQL 8.0.43 que ya estaba instalado como servicio `MYSQL80` en el puerto 3306.
  `root` tiene contraseña (la introduce la usuaria en el paso 1 del instalador).
  El MariaDB que trae XAMPP **no se usa**: el 3306 ya estaba ocupado.
- **Servidor de desarrollo**: `php artisan serve` → http://127.0.0.1:8000
- **Control de versiones**: repositorio git en la raíz `Spec-D-D/`, rama `master` (la configurada por
  defecto en el equipo). Primer commit `6dd0fd2` con las fases 0–3 validadas. Un commit por fase.
  Excluidos: `psicocms/.env`, `psicocms/vendor/` y todo `psicocms/storage/app/` salvo sus
  `.gitignore` (fotos subidas, candado de instalación y **historias clínicas**, que nunca se suben:
  `storage/app/privado/.gitignore` ignora todo su contenido).

---

## Estructura del repositorio

```
Spec-D-D/
├── CLAUDE.md · apuntes.md
├── plan-implementacion.md · tareas.md · prompts.md · project-map.md
├── tema-visual-base/        referencia (NO modificar)
├── dashboard-design/        referencia (NO modificar)
└── psicocms/                proyecto Laravel
    ├── app/
    │   ├── Http/Controllers/Instalacion/{InstaladorController, InstalacionAlmacen, InstaladorFinalizador}
    │   ├── Http/Controllers/Auth/AccesoController.php
    │   ├── Http/Controllers/Panel/{InicioController, GuiaComponentesController,
    │   │                          DisponibilidadController, PeriodoVacacionesController, CitaController,
    │   │                          CalendarioController, ArticuloController, CategoriaBlogController,
    │   │                          PacienteController, HistoriaController, DocumentoController, FaqController,
    │   │                          InformacionController, ServicioController, EspecialidadController, PlanController,
    │   │                          TemaController, ImagenWebController, AparienciaController,
    │   │                          SeccionesController, FraseController, RedController, EmailController,
    │   │                          PerfilController, BuscadorController, AyudaController}
    │   ├── Http/Controllers/VistaPreviaController.php
    │   ├── Http/Controllers/Publico/{PublicoController, SitemapController, ReservaController,
    │   │                              BlogController}.php
    │   ├── Http/Requests/Publico/ReservarCitaRequest.php
    │   ├── Mail/{CorreoDePrueba, NuevaCitaReservada}.php
    │   ├── View/Composers/PublicoComposer.php
    │   ├── Http/Controllers/Panel/Api/{DisponibilidadApiController, SubirImagenController}.php
    │   ├── Http/Middleware/{VerificarInstalacion, BloquearSiInstalado, RedirigirSiAutenticada,
    │   │                     SeccionActiva}
    │   ├── Http/Requests/Instalacion/{BaseDatos, Cuenta, InformacionPublica, Foto, Tema}Request
    │   ├── Http/Requests/Auth/AccesoRequest.php
    │   ├── Http/Requests/Panel/{GuardarDisponibilidad, Modalidad, ModoVacaciones, PeriodoVacaciones,
    │   │                        GuardarCita, CambiarEstadoCita, ConsultarHuecos, RangoCalendario, MoverCita,
    │   │                        GuardarArticulo, GuardarCategoria, EliminarCategoria, OrdenarCategorias,
    │   │                        SubirImagenEditor, GuardarPaciente, GuardarSesion, GuardarPlantilla, GuardarFaq,
    │   │                        OrdenarFaqs, GuardarInformacion, GuardarServicio, GuardarEspecialidad,
    │   │                        GuardarPlan, Ordenar, ActivarTema, GuardarImagenWeb,
    │   │                        GuardarApariencia, GuardarSecciones, GuardarFrases, GuardarRedes,
    │   │                        GuardarEmail, GuardarPerfil, CambiarPassword,
    │   │                        Consentimiento}Request
    │   ├── Rules/HuecoDisponible.php
    │   ├── Console/Commands/DatosPrueba.php   (psicocms:datos-prueba [--borrar])
    │   ├── Models/          17 modelos + Concerns/NormalizaTelefono.php
    │   ├── Services/{AjustesService, InstalacionService, TemaService, DisponibilidadService, CitaService, BlogService,
    │   │                 HistoriaService, PdfService, DocumentoService, ContenidoWebService, ImagenService,
    │   │                 CorreoService, BuscadorService}
    │   ├── Support/{PaginasPublicas, Telefono, MenuPanel, HtmlSeguro, Imagenes, Slug}.php
    │   └── helpers.php      asset_v() · ajuste() · ajuste_activo()
    ├── database/migrations/ 17 + cache + jobs
    ├── database/seeders/{DatabaseSeeder, AjustesSeeder, CatalogosSeeder}
    ├── resources/views/
    │   ├── instalacion/{layout, paso1..paso5}.blade.php
    │   ├── acceso/login.blade.php
    │   ├── components/panel/   22 componentes anónimos (<x-panel.nombre>), incl. badge-estado, badge-modalidad, editor y selector-icono
    │   ├── panel/layouts/app.blade.php
    │   ├── panel/parciales/{menu-lateral, barra-superior, modal-apariencia, sesion-navegador, avisos-globales}.blade.php
    │   ├── panel/inicio/index.blade.php · panel/pendiente.blade.php · panel/guia-componentes.blade.php
    │   ├── panel/disponibilidad/index.blade.php
    │   ├── panel/citas/{index, crear, editar, ver, _formulario, calendario}.blade.php
    │   ├── panel/blog/articulos/{index, crear, editar, _formulario}.blade.php
    │   ├── panel/blog/categorias/index.blade.php
    │   ├── panel/pacientes/{index, crear, editar, ver, _formulario}.blade.php
    │   ├── panel/historias/{index, crear, editar, _formulario, _linea-tiempo}.blade.php
    │   ├── panel/faqs/{index, crear, editar, _formulario}.blade.php
    │   ├── panel/web/informacion.blade.php · panel/web/especialidades.blade.php
    │   ├── panel/web/servicios/{index, crear, editar, _formulario}.blade.php
    │   ├── panel/web/planes/{index, crear, editar, _formulario}.blade.php
    │   ├── panel/config/documentos.blade.php · panel/pacientes/_documentos.blade.php
    │   ├── pdf/documento.blade.php   (hoja de estilos propia para DomPDF)
    │   ├── publico/provisional.blade.php
    │   ├── panel/web/{temas, imagenes}.blade.php
    │   ├── panel/config/{secciones, email}.blade.php
    │   ├── panel/web/{frases, redes}.blade.php
    │   ├── panel/{perfil, buscador, ayuda}/index.blade.php
    │   ├── correos/{_base, prueba, nueva-cita}.blade.php
    │   ├── panel/parciales/modal-apariencia.blade.php
    │   └── themes/
    │       ├── _compartido/layouts/{landing, multipagina}.blade.php
    │       ├── _compartido/parciales/{seo, datos-estructurados, cabecera, menu-movil, pie,
    │       │                              boton-flotante, portada-pagina, aviso-vista-previa}.blade.php
    │       ├── _compartido/paginas/{servicio, blog, blog-articulo}.blade.php
    │       ├── _compartido/parciales/modal-reserva.blade.php
    │       ├── _compartido/secciones/   12 secciones (hero, sobre-mi, servicios, especialidades, pasos,
    │       │                            estadisticas, planes, blog, faq, reservas, contacto, cta)
    │       └── {serenidad,calma,aurora,natura,lumen}/theme.json
    ├── public/
    │   ├── css/{instalacion.css, fuentes.css, acceso.css}
    │   ├── css/panel/{variables, base, layout, componentes, formularios, tablas, modales, inicio, guia-componentes,
    │   │              disponibilidad, citas, calendario, blog, editor, pacientes,
    │   │              historias, documentos, faqs, web, temas, imagenes, apariencia, secciones,
    │   │              frases, redes, email, perfil, buscador, ayuda}.css
    │   ├── css/publico/{base, secciones, reservas, blog}.css
    │   ├── js/instalacion/{paso1,paso2,paso3,paso4,paso5}.js
    │   ├── js/acceso.js
    │   ├── js/panel/{preferencias-iniciales, sesion-navegador, sidebar, modales, toasts, confirmar, interfaz, subida-imagen,
    │   │             disponibilidad, citas-formulario, citas-listado, calendario, editor, blog-articulo, blog-categorias,
    │   │             historias, documentos, faqs, ordenable, formulario-ajax, web, temas, apariencia,
    │   │             frases, ayuda}.js
    │   ├── js/publico/{web, reservas}.js
    │   ├── fonts/           7 WOFF2 (lexend 300-700, castoro regular+italic)
    │   ├── img/             34 imágenes de stock optimizadas
    │   ├── themes/<tema>/{css/theme.css, preview.jpg}
    │   └── vendor/{fontawesome, jodit, fullcalendar}
    ├── storage/app/public/{avatares, blog, editor, pacientes, web}/   (enlazado en public/storage)
    └── storage/app/privado/historias/{paciente_id}/   adjuntos clínicos (FASE 8), nunca en public/
```

---

## Entidades (17 tablas, migraciones escritas)

`psicologas` · `ajustes` · `servicios` · `especialidades` · `planes` · `disponibilidad_config` ·
`disponibilidad_slots` · `periodos_vacaciones` · `pacientes` · `citas` · `sesiones_historia` ·
`historia_adjuntos` · `categorias_blog` · `articulos` · `faqs` · `imagenes_web` ·
`plantillas_documento` (+ `cache`, `jobs` de Laravel).

Coinciden con `plan-implementacion.md` §2. Detalles relevantes implementados:
- `pacientes.telefono` y `psicologas.telefono` se normalizan con un *mutator* que llama a
  `App\Support\Telefono::normalizar()` (solo dígitos, sin prefijo `+34`/`0034`).
- Soft deletes en `pacientes`, `citas` y `sesiones_historia`.
- Índices en `citas(fecha, hora_inicio)`, `citas(estado)`, `articulos(estado, publicado_en)`,
  `pacientes(estado)`, `disponibilidad_slots(modalidad, dia_semana)`.
- `disponibilidad_slots` con UNIQUE `(modalidad, dia_semana, hora_inicio)`.

---

## Rutas implementadas

| Método | URI | Nombre | Middleware |
|---|---|---|---|
| GET | `/instalacion` | — | `sin.instalar` |
| GET | `/instalacion/paso/{paso}` | `instalacion.paso` | `sin.instalar` |
| POST | `/instalacion/probar-conexion` | `instalacion.probar` | `sin.instalar` |
| POST | `/instalacion/paso/1..4` | `instalacion.guardar.1..4` | `sin.instalar` |
| POST | `/instalacion/finalizar` | `instalacion.finalizar` | `sin.instalar` |
| GET | `/acceso-psicologa` | `acceso.formulario` | `instalado`, `invitada` |
| POST | `/acceso-psicologa` | `acceso.entrar` | `instalado`, `invitada` |
| POST | `/salir` | `acceso.salir` | `instalado`, `auth` |
| GET | `/panel-psicologa` | `panel.inicio` | `instalado`, `auth` |
| GET | `/panel-psicologa/componentes` | `panel.componentes` | `instalado`, `auth` · **solo si `APP_ENV=local`** |
| GET | `/panel-psicologa/disponibilidad` | `panel.disponibilidad` | `instalado`, `auth` (`?modalidad=online\|presencial`) |
| POST | `/panel-psicologa/disponibilidad` | `panel.disponibilidad.guardar` | `instalado`, `auth` |
| POST | `/panel-psicologa/disponibilidad/confirmar-huecos` | `panel.disponibilidad.confirmar` | `instalado`, `auth` |
| POST | `/panel-psicologa/disponibilidad/modo-vacaciones` | `panel.disponibilidad.modo-vacaciones` | `instalado`, `auth` (JSON o redirección) |
| POST | `/panel-psicologa/disponibilidad/vacaciones` | `panel.disponibilidad.vacaciones.guardar` | `instalado`, `auth` |
| DELETE | `/panel-psicologa/disponibilidad/vacaciones/{periodo}` | `panel.disponibilidad.vacaciones.eliminar` | `instalado`, `auth` |
| GET | `/panel-psicologa/citas` | `panel.citas.index` | `instalado`, `auth` (`?cuando=&q=&desde=&hasta=&modalidad=&estado=`) |
| GET | `/panel-psicologa/citas/nueva` | `panel.citas.crear` | `instalado`, `auth` (acepta `?fecha=&hora=&modalidad=` y `?paciente=` para precargar) |
| GET | `/panel-psicologa/citas/calendario` | `panel.citas.calendario` | `instalado`, `auth` (`?fecha=` día inicial) |
| POST | `/panel-psicologa/citas` | `panel.citas.guardar` | `instalado`, `auth` |
| GET | `/panel-psicologa/citas/{cita}` | `panel.citas.ver` | `instalado`, `auth` |
| GET | `/panel-psicologa/citas/{cita}/editar` | `panel.citas.editar` | `instalado`, `auth` |
| PUT | `/panel-psicologa/citas/{cita}` | `panel.citas.actualizar` | `instalado`, `auth` |
| PATCH | `/panel-psicologa/citas/{cita}/estado` | `panel.citas.estado` | `instalado`, `auth` (JSON o redirección) |
| DELETE | `/panel-psicologa/citas/{cita}` | `panel.citas.eliminar` | `instalado`, `auth` (soft delete) |
| GET | `/panel-psicologa/api/disponibilidad` | `panel.api.disponibilidad` | `instalado`, `auth` (`?fecha=&modalidad=&cita_id=` → JSON) |
| GET | `/panel-psicologa/api/pacientes/por-telefono` | `panel.api.pacientes.telefono` | `instalado`, `auth` (`?telefono=` → `{existe, nombre, apellidos, nombre_completo}`) |
| GET · PUT | `/panel-psicologa/web/frases` | `panel.web.frases[.guardar]` | `instalado`, `auth` |
| GET · PUT | `/panel-psicologa/web/redes` | `panel.web.redes[.guardar]` | `instalado`, `auth` |
| GET · PUT | `/panel-psicologa/config/email` | `panel.config.email[.guardar]` | `instalado`, `auth` |
| POST | `/panel-psicologa/config/email/probar` | `panel.config.email.probar` | `instalado`, `auth` |
| GET · PUT | `/panel-psicologa/perfil` | `panel.perfil[.guardar]` | `instalado`, `auth` |
| PUT | `/panel-psicologa/perfil/password` | `panel.perfil.password` | `instalado`, `auth` |
| GET | `/panel-psicologa/buscar` | `panel.buscar` | `instalado`, `auth` (`?q=` y `?tipo=`) |
| GET | `/panel-psicologa/ayuda` | `panel.ayuda` | `instalado`, `auth` |
| POST | `/panel-psicologa/api/apariencia` | `panel.apariencia.guardar` | `instalado`, `auth` (JSON) |
| GET | `/panel-psicologa/config/secciones` | `panel.config.secciones` | `instalado`, `auth` |
| PUT | `/panel-psicologa/config/secciones` | `panel.config.secciones.guardar` | `instalado`, `auth` |
| GET | `/panel-psicologa/web/imagenes` | `panel.web.imagenes` | `instalado`, `auth` |
| POST | `/panel-psicologa/web/imagenes/{clave}` | `panel.web.imagenes.guardar` | `instalado`, `auth` |
| DELETE | `/panel-psicologa/web/imagenes/{clave}` | `panel.web.imagenes.restaurar` | `instalado`, `auth` (vuelve a la de ejemplo) |
| GET | `/panel-psicologa/web/temas` | `panel.web.temas` | `instalado`, `auth` |
| POST | `/panel-psicologa/web/temas/activar` | `panel.web.temas.activar` | `instalado`, `auth` (tema + modo) |
| GET | `/vista-previa/{tema}` | `vista.previa` | `instalado`, **`auth`** (`?modo=landing\|multipagina`) |
| GET | `/panel-psicologa/web/informacion` | `panel.web.informacion` | `instalado`, `auth` (`?pestana=identidad\|contacto\|sobre-mi\|seo`) |
| PUT | `/panel-psicologa/web/informacion/{pestana}` | `panel.web.informacion.guardar` | `instalado`, `auth` (AJAX → JSON, o redirección) |
| GET | `/panel-psicologa/web/servicios` | `panel.web.servicios` | `instalado`, `auth` |
| GET | `/panel-psicologa/web/servicios/nuevo` | `panel.web.servicios.crear` | `instalado`, `auth` |
| POST | `/panel-psicologa/web/servicios` | `panel.web.servicios.guardar` | `instalado`, `auth` |
| GET | `/panel-psicologa/web/servicios/{servicio}/editar` | `panel.web.servicios.editar` | `instalado`, `auth` |
| PUT | `/panel-psicologa/web/servicios/{servicio}` | `panel.web.servicios.actualizar` | `instalado`, `auth` |
| DELETE | `/panel-psicologa/web/servicios/{servicio}` | `panel.web.servicios.eliminar` | `instalado`, `auth` (borra también su imagen) |
| PATCH | `/panel-psicologa/api/servicios/orden` | `panel.api.servicios.orden` | `instalado`, `auth` |
| GET | `/panel-psicologa/web/especialidades` | `panel.web.especialidades` | `instalado`, `auth` (`?editar=` id) |
| POST | `/panel-psicologa/web/especialidades` | `panel.web.especialidades.guardar` | `instalado`, `auth` |
| PUT | `/panel-psicologa/web/especialidades/{especialidad}` | `panel.web.especialidades.actualizar` | `instalado`, `auth` |
| DELETE | `/panel-psicologa/web/especialidades/{especialidad}` | `panel.web.especialidades.eliminar` | `instalado`, `auth` |
| PATCH | `/panel-psicologa/api/especialidades/orden` | `panel.api.especialidades.orden` | `instalado`, `auth` |
| GET | `/panel-psicologa/web/planes` | `panel.web.planes` | `instalado`, `auth` |
| GET | `/panel-psicologa/web/planes/nuevo` | `panel.web.planes.crear` | `instalado`, `auth` |
| POST | `/panel-psicologa/web/planes` | `panel.web.planes.guardar` | `instalado`, `auth` |
| GET | `/panel-psicologa/web/planes/{plan}/editar` | `panel.web.planes.editar` | `instalado`, `auth` |
| PUT | `/panel-psicologa/web/planes/{plan}` | `panel.web.planes.actualizar` | `instalado`, `auth` |
| DELETE | `/panel-psicologa/web/planes/{plan}` | `panel.web.planes.eliminar` | `instalado`, `auth` |
| PATCH | `/panel-psicologa/api/planes/orden` | `panel.api.planes.orden` | `instalado`, `auth` |
| GET | `/panel-psicologa/preguntas-frecuentes` | `panel.faqs` | `instalado`, `auth` (`?q=`) |
| GET | `/panel-psicologa/preguntas-frecuentes/nueva` | `panel.faqs.crear` | `instalado`, `auth` |
| POST | `/panel-psicologa/preguntas-frecuentes` | `panel.faqs.guardar` | `instalado`, `auth` |
| GET | `/panel-psicologa/preguntas-frecuentes/{faq}/editar` | `panel.faqs.editar` | `instalado`, `auth` |
| PUT | `/panel-psicologa/preguntas-frecuentes/{faq}` | `panel.faqs.actualizar` | `instalado`, `auth` |
| DELETE | `/panel-psicologa/preguntas-frecuentes/{faq}` | `panel.faqs.eliminar` | `instalado`, `auth` |
| PATCH | `/panel-psicologa/api/faqs/orden` | `panel.api.faqs.orden` | `instalado`, `auth` (`orden[]` → JSON) |
| PATCH | `/panel-psicologa/api/faqs/{faq}/activa` | `panel.api.faqs.activa` | `instalado`, `auth` (alterna visible → JSON) |
| GET | `/panel-psicologa/config/documentos` | `panel.config.documentos` | `instalado`, `auth` |
| PUT | `/panel-psicologa/config/documentos` | `panel.config.documentos.guardar` | `instalado`, `auth` |
| GET | `/panel-psicologa/config/documentos/pdf` | `panel.config.documentos.pdf` | `instalado`, `auth` (plantilla vacía en PDF) |
| GET | `/panel-psicologa/pacientes/{paciente}/documento/{tipo}` | `panel.pacientes.documento` | `instalado`, `auth` (PDF relleno) |
| POST | `/panel-psicologa/pacientes/{paciente}/consentimiento` | `panel.pacientes.consentimiento` | `instalado`, `auth` |
| GET | `/panel-psicologa/historias` | `panel.historias.index` | `instalado`, `auth` (`?q=`) |
| GET | `/panel-psicologa/pacientes/{paciente}/historia` | `panel.pacientes.historia` | `instalado`, `auth` (pestaña de la ficha) |
| GET | `/panel-psicologa/pacientes/{paciente}/historia/nueva` | `panel.historias.crear` | `instalado`, `auth` (acepta `?cita=`) |
| POST | `/panel-psicologa/pacientes/{paciente}/historia` | `panel.historias.guardar` | `instalado`, `auth` |
| GET | `/panel-psicologa/historias/{sesion}/editar` | `panel.historias.editar` | `instalado`, `auth` |
| PUT | `/panel-psicologa/historias/{sesion}` | `panel.historias.actualizar` | `instalado`, `auth` |
| DELETE | `/panel-psicologa/historias/{sesion}` | `panel.historias.eliminar` | `instalado`, `auth` (borrado real + sus ficheros) |
| GET | `/panel-psicologa/historias/adjunto/{adjunto}` | `panel.historias.adjunto` | `instalado`, `auth` (`?descargar=1` para descargar) |
| DELETE | `/panel-psicologa/historias/adjunto/{adjunto}` | `panel.historias.adjunto.eliminar` | `instalado`, `auth` |
| GET | `/panel-psicologa/pacientes` | `panel.pacientes.index` | `instalado`, `auth` (`?q=&estado=&modalidad=&eliminados=1`) |
| GET | `/panel-psicologa/pacientes/nuevo` | `panel.pacientes.crear` | `instalado`, `auth` (acepta `?telefono=&nombre=`) |
| POST | `/panel-psicologa/pacientes` | `panel.pacientes.guardar` | `instalado`, `auth` |
| GET | `/panel-psicologa/pacientes/{paciente}` | `panel.pacientes.ver` | `instalado`, `auth` (`?pestana=datos\|citas\|historia\|documentos`) |
| GET | `/panel-psicologa/pacientes/{paciente}/editar` | `panel.pacientes.editar` | `instalado`, `auth` |
| PUT | `/panel-psicologa/pacientes/{paciente}` | `panel.pacientes.actualizar` | `instalado`, `auth` |
| DELETE | `/panel-psicologa/pacientes/{paciente}` | `panel.pacientes.eliminar` | `instalado`, `auth` (soft delete) |
| POST | `/panel-psicologa/pacientes/{paciente}/restaurar` | `panel.pacientes.restaurar` | `instalado`, `auth` |
| GET | `/panel-psicologa/api/pacientes/buscar` | `panel.api.pacientes.buscar` | `instalado`, `auth` (`?q=` mínimo 2 letras, máx. 8 → JSON) |
| GET | `/panel-psicologa/blog/articulos` | `panel.blog.articulos` | `instalado`, `auth` (`?q=&categoria=&estado=`) |
| GET | `/panel-psicologa/blog/articulos/nuevo` | `panel.blog.articulos.crear` | `instalado`, `auth` |
| POST | `/panel-psicologa/blog/articulos` | `panel.blog.articulos.guardar` | `instalado`, `auth` |
| GET | `/panel-psicologa/blog/articulos/{articulo}/editar` | `panel.blog.articulos.editar` | `instalado`, `auth` |
| PUT | `/panel-psicologa/blog/articulos/{articulo}` | `panel.blog.articulos.actualizar` | `instalado`, `auth` |
| DELETE | `/panel-psicologa/blog/articulos/{articulo}` | `panel.blog.articulos.eliminar` | `instalado`, `auth` (borrado real + su imagen) |
| GET | `/panel-psicologa/blog/categorias` | `panel.blog.categorias` | `instalado`, `auth` (`?editar=` id) |
| POST | `/panel-psicologa/blog/categorias` | `panel.blog.categorias.guardar` | `instalado`, `auth` |
| PUT | `/panel-psicologa/blog/categorias/{categoria}` | `panel.blog.categorias.actualizar` | `instalado`, `auth` |
| DELETE | `/panel-psicologa/blog/categorias/{categoria}` | `panel.blog.categorias.eliminar` | `instalado`, `auth` (`mover_a` opcional) |
| PATCH | `/panel-psicologa/api/blog/categorias/orden` | `panel.api.blog.categorias.orden` | `instalado`, `auth` (`orden[]` → JSON) |
| GET | `/panel-psicologa/api/blog/slug` | `panel.api.blog.slug` | `instalado`, `auth` (`?texto=&ignorar=` → `{slug}`) |
| POST | `/panel-psicologa/api/subir-imagen` | `panel.api.subir-imagen` | `instalado`, `auth`, `throttle:60,1` (imágenes del editor → JSON) |
| GET | `/panel-psicologa/api/calendario/citas` | `panel.api.calendario.citas` | `instalado`, `auth` (`?desde=&hasta=` exclusivo, máx. 100 días → eventos de FullCalendar) |
| GET | `/panel-psicologa/api/calendario/bloqueos` | `panel.api.calendario.bloqueos` | `instalado`, `auth` (`?desde=&hasta=` → tramos de vacaciones como eventos de fondo) |
| PATCH | `/panel-psicologa/api/calendario/citas/{cita}/mover` | `panel.api.calendario.mover` | `instalado`, `auth` (`fecha`, `hora_inicio` → JSON; 422 con el motivo si el hueco no vale) |
| GET | `/` | `publico.inicio` | `instalado` (portada: landing completa o inicio de multipágina) |
| GET | `/sobre-mi` · `/servicios` · `/especialidades` · `/planes` · `/blog` · `/preguntas-frecuentes` · `/pedir-cita` · `/contacto` | `publico.{pagina}` | `instalado` + `seccion:` donde aplica. **En modo landing redirigen 301 a `/#ancla`** |
| GET | `/servicios/{slug}` | `publico.servicio` | `instalado`, `seccion:servicios` (existe en los dos modos) |
| GET | `/especialidades/{slug}` | `publico.especialidad` | `instalado`, `seccion:especialidades` (404 si no tiene contenido) |
| GET | `/blog` | `publico.blog` | `instalado`, `seccion:blog` (9 por página) |
| GET | `/blog/categoria/{slug}` | `publico.blog.categoria` | `instalado`, `seccion:blog` |
| GET | `/blog/{slug}` | `publico.articulo` | `instalado`, `seccion:blog` (404 si no está publicado) |
| GET | `/api/disponibilidad/mes` | `publico.api.mes` | `instalado`, `seccion:reservas`, `throttle:60,1` |
| GET | `/api/disponibilidad/dia` | `publico.api.dia` | `instalado`, `seccion:reservas`, `throttle:60,1` |
| POST | `/pedir-cita` | `publico.reservar` | `instalado`, `seccion:reservas`, `throttle:5,1` (JSON) |
| GET | `/cita/{cita}/calendario.ics` | `publico.cita.ics` | `instalado`, `seccion:reservas`, **`signed`** (2 h) |
| GET | `/sitemap.xml` | `publico.sitemap` | `instalado` (solo lo activo y publicado) |
| GET | `/robots.txt` | `publico.robots` | `instalado` (según «salir en buscadores») |

Alias de middleware registrados en `bootstrap/app.php`: `instalado` → `VerificarInstalacion`,
`sin.instalar` → `BloquearSiInstalado`, `invitada` → `RedirigirSiAutenticada`.
`redirectGuestsTo` envía a `acceso.formulario`. Todo lo que se cree bajo el grupo
`Route::middleware('auth')->prefix('panel-psicologa')->name('panel.')` queda protegido.

---|---|---|
| `web/frases` · `web/redes` · `config/email` · `perfil` · `buscar` · `ayuda` | `panel.web.frases` · `panel.web.redes` · `panel.config.email` · `panel.perfil` · `panel.buscar` · `panel.ayuda` | 15 |

---

## Módulos y servicios

| Servicio | Estado | Qué hace |
|---|---|---|
| `AjustesService` | ✅ | Key-value cacheado (`Cache::rememberForever`). Tolera que la tabla no exista todavía, necesario durante la instalación |
| `InstalacionService` | ✅ | Prueba de conexión PDO con errores traducidos al castellano, `CREATE DATABASE`, reescritura del `.env`, candado `instalado.lock`, conexión en caliente |
| `TemaService` | ✅ | Descubre temas leyendo `resources/views/themes/*/theme.json`, tema y modo activos, `activar()`, `secciones()` (quitando las desactivadas), `vista()` (override del tema → compartida), `layout()` y las URL de preview y de CSS |
| `Telefono` (Support) | ✅ | `normalizar()`, `paraEnlace()`, `paraWhatsapp()`, `formatear()`. Única fuente de verdad del formato de teléfono; el trait `Models\Concerns\NormalizaTelefono` lo aplica al guardar en `Paciente` y `Psicologa` |
| `MenuPanel` (Support) | ✅ | `elementos()` (árbol del menú lateral), `pendientes()` (secciones aún no construidas) y `arbol()` (menú con `activo`/`url` calculados para la petición actual) |
| `DisponibilidadService` | ✅ | **Única fuente de verdad de los huecos** (singleton). `paso()`, `calcularHoras()` (estático; el JS lo replica), `rejillaSemanal()`, `huecosDelDia()`, `estaLibre()`, `motivoNoDisponible()` (texto en lenguaje llano), `diaBloqueado()`, `diasBloqueadosEnRango()` (para la F17), `proximoDiaReservable()`, `franjasSemanales()` y `tramosDeVacaciones()` (F5), `datosFormularioCita()`, `modoVacaciones()` (vigente), `vueltaDeVacaciones()`, `modoVacacionesBloquea()`, `resumenSemanal()`, `guardarConfiguracion()` (transacción), `confirmarHuecos()`, `modalidadesPorReconfigurar()`, `olvidar()` |
| `CitaService` | ✅ | `guardar()` crea o actualiza una cita: si cambia el hueco lo revalida dentro de una transacción con las citas del día bloqueadas (`lockForUpdate`); resuelve el paciente por teléfono normalizado (lo crea, lo reutiliza o lo recupera si estaba borrado). `mover()` (F5) cambia día/hora con la misma revalidación con bloqueo (`comprobarHueco()` compartido) |
| `BlogService` | ✅ | Guardado de artículos (slug único, estado y fecha de publicación, imagen destacada recortada, limpieza del HTML), borrado con su imagen, y categorías: crear, editar, ordenar y borrar moviendo sus artículos |
| `HtmlSeguro` (Support) | ✅ | `limpiar()` deja solo etiquetas y atributos de una lista blanca (fuera `script`, `iframe`, `on*`, `javascript:`…), `h1` pasa a `h2` y `texto()` devuelve el texto sin etiquetas |
| `Imagenes` (Support) | ✅ | `guardarRecortada()` (recorte centrado 16:9 y WebP con GD), `guardar()`, `borrar()` y `url()` (relativa `/storage/...`). Nombre siempre generado con UUID |
| `Slug` (Support) | ✅ | `unico()`: slug libre en la tabla del modelo, añadiendo `-2`, `-3`… |
| `HistoriaService` | ✅ | Guarda anotaciones (limpiando el HTML) y sus adjuntos en el disco `privado` con nombre UUID; borra anotaciones y adjuntos junto con sus ficheros. `DISCO = 'privado'` es la única referencia al disco |
| `PdfService` | ✅ | Genera los PDF con DomPDF (A4, DejaVu Sans para tildes y ñ, sin ejecución de PHP ni recursos remotos) y nombra el archivo con un slug |
| `DocumentoService` | ✅ | La plantilla del consentimiento, la lista de huecos (`PLACEHOLDERS`), su sustitución con los datos reales (escapados) y el aviso de qué datos faltan en la ficha |
| `ContenidoWebService` | ✅ | Lo que necesitan las plantillas públicas: ajustes, servicios, especialidades, planes, FAQ, últimos artículos, datos de contacto listos para enlazar, estadísticas reales, imágenes (subida o de stock) y el enlace de cada sección según el modo |
| `AparienciaPanel` (Support) | ✅ | Los dos temas del panel y los 8 colores con su nombre y su muestra; resuelve la preferencia de la psicóloga con su valor por defecto |
| `SeccionesWeb` (Support) | ✅ | Las 10 partes de la web que se pueden apagar, agrupadas, con su descripción y su consecuencia; traduce el nombre corto de plantilla a su clave de `ajustes`. Lo leen la pantalla, el middleware `SeccionActiva`, `TemaService` y `ContenidoWebService` |
| `PaginasPublicas` (Support) | ✅ | Las 9 páginas de la web: URL, nombre de menú, `h1`, descripción para Google, interruptor del que dependen y qué secciones del tema pintan. De aquí leen las rutas, el menú, el sitemap y los enlaces |
| `PublicoComposer` (View) | ✅ | Inyecta en toda vista `themes.*` los ajustes, el contenido, el tema, el modo y la navegación. Lo que el controlador ya pasó manda, para que la vista previa de temas siga mostrando el tema elegido |
| `ImagenService` | ✅ | Los huecos de imagen de la web: catálogo (nombre, sección, tamaño ideal, forma del recorte), qué se ve en cada uno (la subida o la de ejemplo), texto alternativo, subida, restauración y caché propia |
| `CorreoService` | ✅ | Configura el mailer en marcha con los datos del panel, cifra y descifra la contraseña de aplicación, sabe si el envío está listo y a dónde van los avisos. `enviar()` nunca deja que un fallo de SMTP rompa la acción en curso; `enviarComprobando()` devuelve el motivo para el botón de prueba |
| `BuscadorService` | ✅ | Busca a la vez en pacientes (incluido el teléfono normalizado), citas, anotaciones de sesión, artículos, FAQ y servicios; 5 por tipo, cada uno con su enlace directo |
| `FrasesPublicas` (Support) | ✅ | Las 22 frases de los temas con su grupo, su etiqueta y su texto original. La leen el seeder y la pantalla de frases |
| `RedesSociales` (Support) | ✅ | Las 6 redes con su icono y un ejemplo de enlace. Las leen la pantalla del panel y el pie de la web |

---

## Decisiones técnicas tomadas

| # | Decisión | Motivo |
|---|---|---|
| 1 | Laravel 12 + PHP 8.2, sin Breeze/Jetstream/Livewire | La spec exige CSS y JS nativos |
| 2 | Assets estáticos en `public/`, sin Vite ni npm | Se borraron `vite.config.js`, `package.json` y `resources/{css,js}`. Versionado con `asset_v()` + `filemtime` |
| 3 | Temas: motor común + 5 skins | Añadir un tema = copiar una carpeta con su `theme.json` |
| 4 | FullCalendar 6.1.15 | Descargado a `public/vendor/fullcalendar/` + locale `es` desde jsDelivr (cdnjs no publica los locales de la v6) |
| 5 | Instalador web completo | 5 pasos; crea la BD, escribe el `.env`, migra y siembra |
| 6 | Tabla `ajustes` key-value cacheada | Las fases 11/14/15 añaden claves sin tocar migraciones |
| 7 | **Sesión y caché en fichero, no en BD** | *Desviación consciente del plan §F0.1*: el asistente necesita sesión **antes** de que exista la base de datos. Con `SESSION_DRIVER=database` el paso 1 sería imposible |
| 8 | Guard `web` sobre el provider `psicologas` | Se eliminaron el modelo `User`, su migración, su factory y el broker `users` de `config/auth.php` |
| 9 | Contraseña de la psicóloga hasheada **en el paso 2**, no al final | No queda en claro en el fichero de sesión. El cast `hashed` de Laravel detecta que ya viene cifrada y no la vuelve a cifrar |
| 10 | La contraseña de la BD no se guarda en sesión | Tras el paso 1 ya vive en el `.env`; se elimina del estado del asistente |
| 11 | Disco `privado` en `config/filesystems.php` | Para los adjuntos clínicos de la FASE 8, fuera de `public/` |
| 12 | Especialidades del asistente sustituyen a las del seeder | Si la usuaria escribe las suyas, se borran las de ejemplo; si no escribe ninguna, se quedan las 8 por defecto |
| 13 | Recuperación de contraseña fuera de alcance | Usuaria única. Se eliminó la tabla `password_reset_tokens` |
| 14 | El paso 1 migra con la conexión en memoria y **escribe el `.env` lo último** (y solo si cambia) | `php artisan serve` reinicia el servidor al detectar cambios en el `.env`, y eso cortaba las migraciones a medias dejando tablas huérfanas sin registrar |
| 15 | Casilla «Vaciar la base de datos» en el paso 1 | Si la base elegida ya tiene tablas, el instalador se niega a continuar salvo consentimiento explícito; entonces usa `migrate:fresh`. Nunca borra nada sin que se marque |
| 16 | Autenticación manual con `Auth::login()` tras comprobar los 3 datos | `Auth::attempt()` no cubre un tercer campo. Se busca por email, se compara el teléfono normalizado con `hash_equals` y la contraseña con `Hash::check`. Solo si los tres coinciden se inicia sesión y se regenera el ID de sesión |
| 17 | Hash señuelo cuando el email no existe | La respuesta tarda lo mismo exista o no el email, y el mensaje de error es siempre el mismo: no se puede averiguar qué campo falla |
| 18 | `SESSION_LIFETIME=120` + `SESSION_EXPIRE_ON_CLOSE=true` | Sin marcar «Mantener la sesión iniciada», la sesión muere al cerrar el navegador. Marcándola, la cookie *remember* de Laravel la mantiene. Antes estaba en 7 días fijos, lo que dejaba la casilla sin efecto |
| 19 | Límite de 5 intentos con clave **por IP** (corrección 1; *desviación del plan*, que decía email + IP) | Con email + IP, cambiar el email en cada intento reiniciaba el contador. Hay una sola cuenta, así que se cuenta por dispositivo. Los formularios mal rellenados también cuentan (`failedValidation`). Se avisa de los intentos restantes desde el primer fallo. Al 5º fallo se abre una clave aparte `acceso-bloqueo|IP` de **60 s completos** y el botón muestra la cuenta atrás en ese mismo momento |
| 20 | Error 419 (CSRF caducado) redirige al formulario con aviso | Global en `bootstrap/app.php`. Laravel convierte el `TokenMismatchException` en `HttpException 419` antes de los manejadores, por eso se captura por código de estado |
| 21 | Cierre de sesión al reabrir el navegador hecho en el cliente (corrección 2) | Diagnóstico: el servidor ya enviaba la cookie de sesión sin caducidad (se borra al cerrar el navegador) y sin `remember_web_*` si no se marca la casilla. Pero Edge (12 procesos sin ventana, «Aumento de inicio»), Chrome y Firefox pueden seguir vivos o restaurar la sesión y conservan esa cookie. Solución: `sesion-navegador.js` marca cada pestaña del panel en `sessionStorage`; una página sin marca pregunta por `BroadcastChannel` si hay otra pestaña del panel abierta y, si nadie contesta en 600 ms, envía `POST /salir` con `motivo=navegador_cerrado`. No actúa si la sesión es recordada (`Auth::viaRemember()` o cookie `remember_web_*`) ni en la primera página tras entrar (flash `sesion_nueva`) |
| 22 | Componentes Blade **anónimos** en `resources/views/components/panel/` (*desviación del plan*, que decía `panel/componentes/` + clases) | Es la convención de Laravel y se usan igual (`<x-panel.boton>`). Ninguno necesita lógica que justifique una clase PHP |
| 23 | Menú y secciones pendientes definidos en una sola clase (`MenuPanel`) | Rutas, menú lateral y páginas «En construcción» salen del mismo sitio: no pueden quedar enlaces rotos ni desincronizados |
| 24 | Estado del menú en `<html>`: `.menu-rail` (iconos) y `.menu-abierto` (desplegado encima) | Un único punto de verdad para el CSS. `preferencias-iniciales.js` (síncrono en el `<head>`) aplica el estado antes de pintar para evitar el salto visual; `sidebar.js` lo mantiene al redimensionar |
| 25 | Todos los colores del panel solo en `variables.css`, con nombres por función (`--panel-primario`, `--panel-superficie`…) | La FASE 14 (claro/oscuro + 8 colores) solo tendrá que redefinir variables. Auditado: ningún color fuera de ese archivo |
| 26 | API JS global mínima `window.PsicoCMS` | `PsicoCMS.toast(texto, tipo)` y `PsicoCMS.modales.abrir/cerrar(id)`. Formularios peligrosos: basta `data-confirmar="…"`. Botones de aviso: `data-toast="…"` |
| 27 | Guía de componentes solo en local | `/panel-psicologa/componentes` sirve para validar visualmente las piezas; la ruta no existe con `APP_ENV` distinto de `local` |
| 28 | Reglas de disponibilidad (orden del plan §3) | 1) modo vacaciones, 2) periodo de vacaciones, 3) fecha pasada u hora de hoy ya pasada, 4) día sin huecos marcados, 5) solape con **cualquier** cita no cancelada (online o presencial: la psicóloga es una sola persona). `hora_fin = inicio + duración`; el descanso solo separa inicios |
| 29 | Una sesión solo cabe si termina antes o justo a la hora de salida | Con 09:00–12:00 y 50 min sin descanso: 09:00, 09:50, 10:40 (10:40 + 50 = 11:30). Es lo que ve la usuaria en la rejilla y lo que valida el servidor |
| 30 | El modo vacaciones admite una **fecha de vuelta opcional** (corrección 5, a petición de la usuaria) y bloquea también las citas manuales | Con fecha (`ajustes.modo_vacaciones_hasta`), solo bloquea los días **anteriores** a la vuelta: se puede reservar hoy para el día de la vuelta en adelante, y el modo deja de aplicarse solo al llegar esa fecha. Sin fecha, se mantiene el comportamiento original de `CLAUDE.md` (parar todas las reservas hasta desactivarlo). Afecta igual a web y panel porque todo pasa por `DisponibilidadService::modoVacacionesBloquea()` |
| 31 | Editar una cita **sin moverla** no revalida el hueco | Permite cambiar notas o estado de citas pasadas o de horas que ya no están en la rejilla. La API ofrece siempre la hora actual de la cita como «hora actual» |
| 32 | `requiere_reconfiguracion` se activa cuando cambia duración, descanso o franja, y se quita al volver a guardar sin cambiar el ritmo o con «Mis huecos están bien» | Cumple el «avisar para volver a configurar» de `CLAUDE.md`. Además la rejilla se recalcula en vivo mientras se edita, y al guardar se descartan (y se informa) las horas que ya no encajan |
| 33 | En la F4 el paciente se resuelve por teléfono al crear la cita, **sin renombrarlo nunca** (corrección 4) | `citas.paciente_id` es obligatorio, así que la F4 ya crea/reutiliza pacientes. Si el teléfono ya existe, la cita se añade a ese paciente tal cual: cambiarle el nombre desde una cita renombraba todas sus citas. El formulario avisa en vivo (`panel.api.pacientes.telefono`) y el mensaje final lo confirma. La edición de datos del paciente y el autocompletado siguen siendo de la F7 (`data-buscador-pacientes` preparado) |
| 34 | Datos de prueba con un comando (`psicocms:datos-prueba`) | Resuelve la aparente contradicción entre `CLAUDE.md` («datos de prueba») y el plan («sin datos inventados»): se guardan en la BD, marcados con email `@demo.psicocms`, y se borran con `--borrar` sin tocar nada real. No se ha ejecutado |
| 35 | Periodos de vacaciones que ya han terminado no se listan | Solo se muestran los actuales y futuros; los pasados siguen en la BD (no bloquean nada porque sus fechas ya pasaron) |
| 36 | Calendario **sin redimensionar** (*desviación del plan*, que decía «arrastrar y redimensionar») | La duración de una cita la fija su modalidad (`hora_fin = inicio + duración`, regla 6 del plan §3). Estirarla crearía citas de duración libre que ni la rejilla ni la validación conocen. Arrastrar sí: cambia día y hora |
| 37 | Mover una cita revalida en el servidor con `CitaService::mover()` | Misma transacción con `lockForUpdate` y mismo `motivoNoDisponible()` que el alta. Solo se pueden mover citas pendientes o confirmadas que aún no han pasado (el resto sale sin arrastre y el detalle lo explica). Si el hueco no vale: `info.revert()` + toast con el motivo en lenguaje llano |
| 38 | El alta desde el calendario usa **el mismo** partial `panel.citas._formulario` dentro de un modal | Cero lógica duplicada: huecos de la API, aviso de teléfono y validación de `GuardarCitaRequest`. `citas-formulario.js` escucha el evento `cita:precargar` (día, hora, modalidad). Al pulsar una hora se elige la modalidad cuyo hueco marcado contiene esa hora (online primero) y se ajusta al inicio del hueco. Con errores de validación se vuelve al calendario y el modal se reabre con lo escrito |
| 39 | Campo oculto `volver=calendario` | Crear, editar y eliminar desde el calendario regresan a él, en el día de la cita (`CitaController::volver()`). Sin ese campo, todo redirige igual que en la F4 |
| 40 | Sombreado «fuera de horario» = unión de los huecos marcados online y presencial | `DisponibilidadService::franjasSemanales()` fusiona los tramos [inicio, inicio + duración] de ambas modalidades por día y se pasan a `businessHours` de FullCalendar. Las vacaciones (modo vacaciones vigente y periodos) llegan como eventos de fondo rayados desde `tramosDeVacaciones()` |
| 41 | Horas visibles en Semana/Día = franja configurada más amplia ± 1 h, ampliada con la primera y la última cita existentes | Ninguna cita puede quedar fuera de la vista aunque se haya cambiado el horario después |
| 125 | En modo «una sola página» los enlaces de sección llevan **la dirección delante del ancla** (`/#reservas`, no `#reservas`) | Un ancla suelta busca la sección en la página en la que estás. Desde la página de una especialidad o un servicio, el botón de pedir cita y todo el menú superior no hacían nada. Lo detectó la usuaria |
| 126 | La columna de datos de «Pedir cita» arranca arriba y acompaña al scroll | Estaba centrada contra un formulario mucho más alto, y sobraba el mismo hueco arriba que abajo. Se añade además un hueco de imagen propio (`reservas_foto`), administrable como los demás |
| 127 | `.reservas__foto` necesita `max-width: none` | El reset global `img { max-width: 100% }` la recortaba justo por la derecha, que era el sobrante que se veía. Queda comentado en el CSS para que nadie lo quite |
| 122 | Una especialidad solo tiene página **cuando se le ha escrito contenido** (`tiene_pagina`) | Mismo criterio que con el blog: nada de páginas vacías ni enlaces que no llevan a nada. Se pueden ir rellenando de una en una |
| 123 | Las páginas de detalle existen **también en modo «una sola página»** | Antes `/servicios/{slug}` mostraba la portada en ese modo. La web puede ser una sola página larga y aun así tener páginas propias para lo que necesita espacio; es además lo que más ayuda en buscadores |
| 124 | El `sitemap.xml` lista los detalles también en landing | En ese modo las secciones no tienen URL propia (redirigen a su ancla), pero los servicios, las especialidades y los artículos sí |
| 119 | **Font Awesome pasa de la 6.1.2 a la 6.7.2** | El logo de X no existía antes de la 6.4.2 y el círculo salía en blanco. Comprobado antes de cambiarla: de los 134 iconos que usa el proyecto, la 6.7.2 los tiene todos; el único que desaparece respecto a la anterior (`fa-arrow-turn-right`) no se usa. Mismo peso en disco |
| 120 | `fa-hands-holding-heart` se sustituye por `fa-hand-holding-heart` en el selector de iconos | El primero es de la versión de pago: salía en blanco en las dos versiones. Se detectó al comparar los iconos usados contra el catálogo real |
| 121 | El botón de copiar enlace tiene respaldo por selección (`execCommand`) | El portapapeles moderno solo funciona en sitios seguros; sin él, el botón se quedaba mudo. Ahora copia igual y, si tampoco puede, lo dice en pantalla |
| 115 | El filtro de categorías solo ofrece las que tienen artículos publicados | Un chip que lleva a una página vacía es una promesa rota. La URL directa sigue funcionando y muestra su empty state |
| 116 | Paginación de anterior/siguiente en vez de lista de números | Con 9 por página y el blog de una sola persona, la lista de números añade ruido y se rompe en el móvil |
| 117 | El contador de visitas suma **una por persona y sesión**, con `incrementQuietly` | Recargar no infla la cifra, y al no tocar `updated_at` el `lastmod` del sitemap sigue reflejando cuándo se editó el artículo de verdad |
| 118 | `.etiqueta-pequena` y `.seccion--alterna` pasan a la hoja común | La sección de blog de la portada las usaba desde la F12 sin que existieran: la etiqueta de categoría se veía como texto suelto |
| 110 | La reserva pública **reutiliza `CitaService::guardar()`** (*el plan lo pedía*) | Es donde viven la transacción con `lockForUpdate`, la revalidación del hueco y el alta del paciente. Escribir una segunda versión para la web era la forma segura de acabar permitiendo dobles reservas |
| 111 | El rechazo por hueco ocupado **no repite el mensaje del panel** | Ese mensaje nombra a la otra persona («se solapa con la cita de …»). Cualquiera podría haber sondeado huecos para sacar nombres de pacientes. En la web se responde en genérico y el detalle va al log |
| 112 | Los días bloqueados se traducen a lenguaje de paciente | «No tienes horario online los lunes, añádelo en Disponibilidad» está escrito para la psicóloga; el visitante lee «No paso consulta el lunes 28» |
| 113 | El `.ics` se sirve por **URL firmada de dos horas** | Con una URL normal bastaba cambiar el número para descargar la cita de otra persona: fecha, hora y motivo |
| 114 | La política de privacidad es una ventana, no una página | Recoge lo que exige el RGPD para este formulario (responsable, finalidad, datos y derechos) sin inventar una página legal; el consentimiento completo se firma al empezar terapia (F9) |
| 102 | Una sola fuente para las URL públicas: `PaginasPublicas` | Rutas, menú, sitemap y enlaces internos leen lo mismo. Un cambio de URL no puede dejar enlaces rotos por detrás |
| 103 | En landing, las URL de sección redirigen **301 a la portada con su ancla**, en absoluto | Con un destino relativo (`#ancla`) el navegador se quedaba en la misma dirección y la redirección se repetía. Se detectó comprobando las cabeceras, no el navegador |
| 104 | El `h1` único de las páginas interiores lo pone `portada-pagina`, no las secciones | Las doce secciones siguen con su `h2` y sirven igual en landing (donde el `h1` es el de la portada) y en multipágina |
| 105 | Sin CSS crítico en línea (*desviación §F16*) | Las hojas públicas son pequeñas; partirlas añadiría parpadeo y mantenimiento. Se precargan la fuente principal y la hoja de secciones, que es lo que de verdad retrasa el primer pintado |
| 106 | WebP por sustitución, no con `<picture>` (*desviación §F16*) | `psicocms:optimizar-imagenes` deja la copia `.webp` al lado y el servicio la sirve si existe: una etiqueta por imagen, la original sigue ahí como respaldo. Unos 280 KB menos; las cinco imágenes en las que la WebP salía más grande se quedan como estaban |
| 108 | Las tarjetas del blog **no enlazan a nada** mientras no exista la página del artículo (F18) | La usuaria se topó con un 404 al pulsar una tarjeta. Igual que en el sitemap, se comprueba `Route::has('publico.articulo')`: cuando la F18 cree la ruta, las tarjetas vuelven a enlazar solas |
| 109 | La vista previa de temas enseña **todas las secciones seguidas también en modo «varias páginas»** | Sirve para juzgar el diseño completo del tema, no el reparto en páginas. El aviso de la vista previa lo dice ahora explícitamente, porque se prestaba a confusión: la diferencia entre los dos modos se ve en la web real |
| 107 | El `sitemap.xml` solo lista artículos si existe la ruta del artículo | Mientras el blog público no esté (F18), publicar esas URL sería mandar a Google a páginas que dan 404 |
| 96 | El texto original de cada frase vive en `FrasesPublicas`, no en el seeder | El seeder siembra desde ahí y «Restaurar original» vuelve a lo mismo: no pueden separarse con el tiempo |
| 97 | La contraseña de correo se guarda **cifrada** (`Crypt`) y solo se descifra al enviar | Es una credencial de la cuenta de Google de la psicóloga. En la pantalla nunca se devuelve: se deja en blanco para conservarla |
| 98 | Los errores de SMTP se traducen a lenguaje llano | «535-5.7.8 Username and Password not accepted» no le dice nada a nadie; «Gmail no ha aceptado la contraseña, revisa que sea de aplicación» sí |
| 99 | El buscador resalta partiendo el texto y escapando cada trozo (`<x-panel.resaltado>`) | Marcar coincidencias metiendo HTML sería una puerta abierta a inyectar código desde, por ejemplo, el nombre de un paciente |
| 100 | El botón de la barra superior gana la prop `desactivado` en vez de `@disabled(...)` dentro de la etiqueta | `@disabled()` dentro de un `<x-...>` rompe el compilador de Blade y genera PHP inválido; se detectó al pasar `php -l` a las vistas compiladas |
| 101 | Se retiran `MenuPanel::pendientes()`, `SeccionPendienteController` y la vista «En construcción» | Ya no queda ninguna sección sin construir: mantenerlos sería código muerto que invita a volver a usarlo |
| 89 | Dos ejes independientes en el `<html>`: `data-tema` (claro/oscuro) y `data-color` (8 paletas) | Son 2 + 8 bloques CSS en vez de 16 combinaciones. El tono suave sale de `--panel-primario-rgb` con `rgba()`, así que añadir un color son cuatro líneas |
| 90 | Los ocho colores se oscurecen respecto a los hexadecimales del plan (*desviación §F14*) | Con los tonos originales, el texto blanco sobre el botón no llegaba al contraste mínimo legible. La muestra del selector enseña el tono real que se va a aplicar |
| 91 | En oscuro el color principal se aclara y su texto pasa a ser oscuro | Un azul oscuro sobre fondo oscuro no se lee. Es el patrón habitual de los temas oscuros |
| 92 | El `<html>` lo escribe el servidor desde la base de datos; `localStorage` es solo un espejo | La cuenta es la fuente de verdad (persiste entre navegadores). El espejo evita el destello donde el servidor todavía no escribe los atributos, como el acceso |
| 93 | `SeccionesWeb` es la única lista de interruptores | La pantalla, el middleware, `TemaService` y las plantillas leen de ahí: no pueden discrepar |
| 94 | El botón «Pedir cita» **cambia**, no desaparece, cuando las reservas están apagadas | Si no se puede reservar, lo útil es llamar o escribir por WhatsApp. `ContenidoWebService::accionPrincipal()` decide una sola vez y lo usan cabecera, portada, llamada final y barra del móvil |
| 95 | Apagar una sección **no borra nada** | Los artículos, las FAQ o los planes siguen en el panel; solo dejan de publicarse. Así se puede volver a encenderlos sin perder trabajo |
| 85 | El catálogo de imágenes vive en `ImagenService::CATALOGO`, con la forma del recorte por hueco | Añadir un hueco es añadir una entrada: la pantalla del panel, la validación y la resolución salen de ahí. El logotipo y el retrato se reducen respetando su forma (recortarlos a una proporción fija estropearía un PNG sin fondo); el resto se recorta al recuadro que tiene la plantilla |
| 86 | Se descarta `intervention/image` (*desviación del plan §F13*) | El helper `Imagenes` (GD) ya hacía recorte, reducción y WebP para el blog y los servicios. Añadir la dependencia no aportaba nada |
| 87 | Un fichero referenciado por dos huecos no se borra al restaurar uno solo | El asistente de instalación guarda la misma foto en la portada y en «Sobre mí»: sin esta comprobación, restaurar una dejaría la otra rota |
| 88 | La foto de Información pública ya no pisa la de «Sobre mí» si allí se eligió otra a propósito | Antes las escribía siempre las dos. Ahora «Sobre mí» solo la hereda mientras siga teniendo la misma foto que la portada |
| 79 | CSS público en **tres capas**: `base.css` (reset y tipografía), `secciones.css` (toda la maquetación con variables) y `theme.css` de cada tema (solo variables) | Evita copiar 2.000 líneas por tema. Un tema nuevo son ~60 líneas de variables; arreglar la maquetación se hace una vez y vale para los cinco |
| 80 | Las 47 variables de color de `tema-visual-base` se sustituyen por **roles semánticos** (`--tema-primario`, `--tema-superficie`, `--tema-titulo`…) | Era la condición para que los otros cuatro temas fueran mantenibles, tal y como anticipaba el plan §4.8 |
| 81 | La vista previa se protege con el middleware `auth`, no con un token firmado (*desviación del plan §F12*) | La ruta ya exige sesión iniciada: el token añadiría piezas sin añadir seguridad. Además la vista previa siempre se marca `noindex` y muestra una barra superior que recuerda que el tema no está activado |
| 82 | En modo multipágina la vista previa muestra las secciones seguidas | Las URLs por sección se crean en la F16. El layout ya está separado, así que cuando lleguen esas rutas solo cambia qué secciones recibe cada página |
| 83 | Las plantillas nunca inventan datos | Si no hay servicios, planes, artículos o FAQ, esas secciones sencillamente no se pintan; las cifras del hero salen de datos reales (años de experiencia, especialidades y artículos publicados) |
| 84 | Los colores de la paleta en las tarjetas de tema van en un `style` en línea | Vienen del `theme.json` de cada tema, que es un dato, no una decisión de diseño del panel. Es la única excepción a la regla de no usar estilos en línea |
| 42 | Editor de texto como componente anónimo `<x-panel.editor>` que carga Jodit 4.7.6 desde `public/vendor/jodit/` con `@once` | Cualquier vista lo usa con una línea y el CSS/JS se inserta una sola vez. Idioma `es` (viene en el propio bundle), barra corta y comprensible (párrafo, negrita, listas, alineación, enlace, imagen, deshacer, limpiar, pantalla completa). Si Jodit no cargara, el `textarea` sigue funcionando |
| 43 | El HTML del editor se limpia **siempre en el servidor** (`HtmlSeguro`), nunca se confía en el navegador | Lista blanca de etiquetas y atributos; se quitan `script`, `style`, `iframe`, formularios, eventos `on*` y enlaces `javascript:`; `target="_blank"` recibe `rel="noopener noreferrer"`. Se aplica en `GuardarArticuloRequest` y otra vez en `BlogService` (por si otro código guarda contenido) |
| 44 | Imágenes del editor en `storage/app/public/editor/AAAA/MM` con nombre UUID y **URL relativa** `/storage/...` | El nombre original nunca llega a la ruta. La URL relativa deja el contenido intacto si cambia el dominio (`APP_URL` haría URLs absolutas) |
| 45 | Imagen destacada recortada a 16:9 y guardada en **WebP con GD** (*desviación del plan*, que preveía `intervention/image` en la F13) | GD ya está activo y basta para recortar al centro, limitar a 1600 px de ancho y comprimir. Evita añadir un paquete antes de tiempo; la F13 decidirá si lo necesita para miniaturas |
| 46 | «Programado» es un estado **visible**, no una columna | Un artículo con `estado = publicado` y `publicado_en` en el futuro se muestra como programado en el panel y no aparecerá en la web hasta esa fecha (`scopePublicados` ya lo filtraba). Sin migraciones nuevas |
| 47 | El editor se usa en los textos **con formato**; el motivo y las notas internas de la cita siguen en texto plano | Esos dos se muestran tal cual en el listado, en el calendario y (F15) en el buscador; guardarlos con HTML obligaría a interpretarlo en todos esos sitios sin ninguna ventaja. «Sobre mí», servicios, FAQs, plantillas legales e historias sí llevarán editor en sus fases |
| 48 | Borrar una categoría con artículos pide **a dónde pasan** (otra categoría o ninguna); nunca borra artículos | Ventana propia del panel con el recuento; las categorías vacías usan la confirmación normal. El orden se cambia arrastrando o con flechas (teclado) y se guarda por AJAX |
| 49 | La dirección (slug) del artículo la calcula el servidor (`Slug::unico`) y el formulario la consulta en vivo | Lo que se ve al escribir es exactamente lo que se guardará, incluido el `-2` si ya existe. Si se edita a mano, deja de seguir al título |
| 50 | Ficha del paciente con pestañas por URL (`?pestana=`), no con JavaScript | Cada pestaña es enlazable y compartible, funciona con el botón «atrás» y las citas se pueden paginar dentro de su pestaña |
| 51 | «Última cita», «próxima cita» y «modalidad habitual» se calculan, no se guardan | Relaciones `hasOne()->ofMany()` (última: no cancelada hasta hoy; próxima: pendiente o confirmada desde hoy) y la modalidad de la cita más reciente. Nada que mantener sincronizado cuando cambian las citas |
| 52 | Alta manual con un teléfono repetido **no falla**: ofrece ir a esa ficha (o recuperarla si estaba eliminada) | Es lo que pide el plan §F7. Al crear, el duplicado lo detecta el controlador (busca también entre las eliminadas); al editar, `Rule::unique` ignorando la propia ficha |
| 53 | Borrado suave **con recuperación** desde el segmento «Eliminadas» del listado | Sin esa pantalla, una ficha borrada quedaba fuera de alcance para siempre. El aviso de borrado explica que las citas y la historia no se pierden |
| 54 | El buscador de pacientes manda `paciente_id`, pero **el teléfono sigue siendo el identificador** | Si se elige a alguien y luego se cambia el teléfono a mano, gana lo escrito: así el criterio es el mismo que en las reservas públicas (F17) y no se puede asignar una cita a la ficha equivocada |
| 55 | No hay citas que «vincular retroactivamente» (plan §F7) | `citas.paciente_id` es obligatorio desde la F4 y el teléfono es único, así que nunca ha existido una cita sin ficha. Queda anotado para no buscar un problema inexistente |
| 56 | Pestañas y buscador con sugerencias pasan a las hojas compartidas (`componentes.css` y `formularios.css`) | Los usan ya dos módulos (disponibilidad y ficha del paciente; citas y, más adelante, otros formularios). Se sigue la regla de extraer lo que se repite |
| 57 | Los adjuntos clínicos viven en `storage/app/privado/historias/{paciente}/{uuid}.{ext}` y **solo** se sirven por `panel.historias.adjunto` | Son datos de salud (RGPD). No hay URL pública ni adivinable: sin sesión, la ruta devuelve 302 al login. Se envían con el `Content-Type` guardado, `X-Content-Type-Options: nosniff` y una CSP restrictiva; con `?descargar=1` se descargan con su nombre original |
| 58 | Borrar una anotación la elimina **de verdad**, con sus ficheros (*desviación del plan §4.10*, que prefería borrado suave) | El plan §F8 pide borrar los ficheros del disco al borrar la entrada; con borrado suave, los archivos clínicos seguirían en el servidor sin ninguna pantalla desde la que recuperarlos ni verlos. La confirmación avisa de que no se puede deshacer |
| 59 | La historia clínica tiene URL propia (`/pacientes/{id}/historia`) **y** se ve como pestaña de la ficha | Es lo que pide el plan §F8 sin romper la ficha de la F7: `?pestana=historia` redirige a la URL propia, así que solo hay una dirección para cada historia |
| 60 | Una anotación necesita texto **o** al menos un archivo | Evita anotaciones vacías por un guardado accidental; el aviso lo explica en el propio campo |
| 61 | El nombre del fichero subido nunca se usa en la ruta | Se guarda con UUID y el nombre original solo queda en la base de datos, para mostrarlo y para la descarga |
| 62 | `barryvdh/laravel-dompdf` 3.1 (paquete que el plan ya permitía) con **DejaVu Sans** | Es la fuente que trae DomPDF y cubre tildes, ñ y el símbolo del euro sin incrustar nada más |
| 63 | Numeración de páginas con **contadores CSS**, no con el bloque `<script type="text/php">` de DomPDF | Esa alternativa obliga a activar `isPhpEnabled`, que ejecutaría PHP incrustado en el HTML del documento. Con `counter(page)` se consigue lo mismo sin abrir esa puerta. También quedan desactivados los recursos remotos |
| 64 | Un hueco sin dato se sustituye por una **línea para rellenar a mano**, nunca por su código | El PDF nunca enseña `{{dni}}`: o sale el dato, o sale la línea. La «plantilla vacía» del plan es exactamente eso, el mismo documento sin paciente |
| 65 | Los datos se **escapan** al sustituirlos (`e()`) | Un nombre o una dirección con `<` o `&` no puede romper el documento ni colar etiquetas |
| 66 | La ficha avisa de los datos que faltan antes de descargar (`datosQueFaltan()`) | Compara los huecos que usa la plantilla con lo que hay en la ficha y enlaza a editarla, para no imprimir un documento a medias |
| 68 | El formulario de cita recoge un **email opcional** que solo rellena la ficha si estaba vacía | Los pacientes creados al apuntar una cita se quedaban sin email y el consentimiento lo necesita. Igual que con el nombre (decisión 33), el dato guardado nunca se sobrescribe desde una cita: para cambiarlo se edita su ficha |
| 69 | El arrastrar para ordenar se extrae a `ordenable.js` y lo usan categorías del blog y preguntas frecuentes | Es la segunda lista ordenable: se aplica la regla del plan («si algo se repite dos veces, se extrae»). Basta con `data-lista-ordenable` + `data-url-orden` en la lista y `data-orden-id` en cada fila; el guardado por AJAX y las flechas vienen incluidos. También pasan a `componentes.css` el bloque `.contenido-html` (historias y FAQ) y la clase de arrastre |
| 70 | La vista previa es un acordeón nativo `<details>`/`<summary>` | Sin una línea de JavaScript: funciona con teclado, se puede imprimir y se comporta igual que el que llevará la web pública |
| 71 | Mostrar u ocultar una pregunta se hace desde su propia fila (AJAX) | Es el cambio más frecuente y no merece entrar a editar; la fila se atenúa al instante y la vista previa refleja el estado al recargar |
| 72 | La lista de preguntas **no se pagina** | Para ordenarlas hay que verlas todas a la vez: arrastrar entre páginas no funcionaría. Son pocas por naturaleza |
| 73 | «Información pública» agrupa Identidad, Contacto, Sobre mí y SEO; Servicios, Especialidades y Planes tienen su propia página (*desviación del plan §F11*, que las reunía todas en pestañas) | El menú lateral de la F3 ya tenía cuatro entradas separadas. Respetar el menú evita enlaces que no llevan a lo que dicen, y cada CRUD necesita su propio listado ordenable |
| 74 | `formulario-ajax.js`: guardar sin recargar con un solo atributo | `data-formulario-ajax` en el formulario. El servidor responde `{mensaje}`; si hay errores (422) se pintan bajo cada campo y se enfoca el primero. Si la petición falla, un toast lo dice. Preparado para las fases 14 y 15, que tienen más formularios de este tipo |
| 75 | Las claves nuevas de `ajustes` (`formacion`, `enfoque_terapeutico`, `seo_robots`) **no necesitan migración** | Es la ventaja del key-value que decidimos en la F0: se añaden al seeder para instalaciones nuevas y, en la que ya existe, se crean al guardar |
| 76 | Selector de icono reutilizable (`<x-panel.selector-icono>`) | 16 iconos sugeridos con vista previa, más un campo libre para cualquier icono de Font Awesome. El servidor valida el formato (`fa-…`) para que no se cuele HTML |
| 77 | La foto principal se sube desde Identidad y escribe `imagenes_web` (`hero_retrato` y `sobre_mi_foto`) | Son los dos huecos que ya rellenaba el instalador. La pantalla completa de imágenes llega en la F13 y usará la misma tabla |
| 78 | Solo puede haber **un plan destacado** | Al marcar uno se desmarca el resto dentro de la misma transacción: en la web solo tiene sentido resaltar una opción |
| 67 | El consentimiento se marca desde la pestaña «Documentos» (interruptor + fecha) | Es donde se descarga el papel para firmar. Sigue siendo el mismo dato de la ficha (`pacientes.consentimiento_datos` y `fecha_consentimiento`), editable también desde el formulario del paciente; si se marca sin fecha, se guarda la de hoy |

---

## FASE 0 — Andamiaje (completada)

- Proyecto Laravel 12.69.2 creado en `psicocms/`; scaffolding de Vite/npm eliminado.
- Locale `es`, fallback `es`, faker `es_ES`, timezone `Europe/Madrid`.
- 17 migraciones + 17 modelos con relaciones, casts y scopes (`activos()`, `activas()`, `publicados()`).
- Seeders con los valores por defecto de `ajustes` (identidad, contacto, tema, secciones, redes,
  disponibilidad, email, SEO y 22 frases públicas extraídas de `tema-visual-base`).
- `composer.json`: `name` cambiado a `victorroblesweb/psicocms`, autoload de `app/helpers.php`,
  scripts `setup` y `dev` sin npm.

### Optimización de assets conseguida

| Recurso | Antes | Después |
|---|---|---|
| Font Awesome 6.1.2 | 17,9 MB | **1,0 MB** (solo `all.min.css` + `webfonts/`) |
| Fuentes de texto | ~4,7 MB en TTF (27 caras, Montserrat incluida) | **234 KB** en WOFF2 (7 caras; Montserrat descartada por no usarse) |
| Imágenes de stock | 2,1 MB (35 archivos) | **1,0 MB** (34; `person.jpg` huérfana descartada) |
| — `psicologa.png` | 986 KB | **174 KB**, transparencia conservada |

Conversión hecha con Python + `fontTools`/`brotli` y Pillow.

---

## FASE 1 — Asistente de instalación (completada)

Flujo en `/instalacion`, con estado en sesión y barra de progreso. No se puede saltar a un paso
que no se haya alcanzado (`/instalacion/paso/3` sin haber pasado el 1 redirige al 1).

| Paso | Qué hace |
|---|---|
| 1. Base de datos | Formulario host/puerto/usuario/contraseña/nombre. Botón **Probar conexión** por AJAX con PDO y mensajes de error traducidos (acceso denegado, servidor apagado, host inexistente, timeout). Al continuar: `CREATE DATABASE IF NOT EXISTS`, reescribe el `.env`, `config:clear`, conexión en caliente, `migrate --force` y `db:seed --force`. Si el `.env` no es escribible, muestra el bloque para pegarlo a mano |
| 2. Cuenta | Nombre, apellidos, email, teléfono y contraseña con repetición. Medidor de fuerza y aviso de coincidencia en vivo. Teléfono filtrado a dígitos en cliente y normalizado en servidor |
| 3. Información pública | Eslogan, palabra destacada, nº de colegiada, sobre mí, teléfono/WhatsApp/email de citas, horario, dirección y ciudad. Repetidor de servicios (añadir/quitar filas) y chips de especialidades (Enter o coma). Planes online y presencial con precio y periodo |
| 4. Foto | Zona de subida con clic o arrastrar y soltar, previsualización inmediata, validación de tipo y peso en cliente y servidor. Texto explicando que conviene PNG con el fondo recortado. Se puede omitir |
| 5. Tema | Rejilla con los 5 temas (preview real generada con la paleta de cada uno) y selector landing / multipágina. Al finalizar: vuelca todo en una transacción, escribe `instalado.lock`, autentica con «recordarme» y lleva a `/panel-psicologa` |

Al terminar, `/instalacion` devuelve 404 y el resto de la aplicación deja de redirigir al asistente.

### Verificado en este estado

- `php artisan route:list` lista las 10 rutas esperadas.
- `php -l` sin errores en todo `app/`; `php artisan view:cache` compila todas las vistas Blade.
- `/instalacion/paso/1` responde 200; `/`, `/panel-psicologa` y `/instalacion/paso/3` redirigen al paso 1.
- CSS, JS, fuentes, Font Awesome y previews de temas sirven 200.

**Validado por el usuario el 2026-09-21.** Estado real tras la instalación:

- `storage/app/instalado.lock` creado (16:23:25). `/instalacion` → 404; `/` y `/panel-psicologa` → 200.
- Base `psicocms`: 23 tablas, 19 migraciones registradas.
- `psicologas`: 1 fila, contraseña bcrypt.
- Ajustes: tema `serenidad`, modo `multipagina`, eslogan propio.
- `servicios`: **0** (no se rellenaron) · `especialidades`: 8 (las del seeder) · `planes`: 2 ·
  `imagenes_web`: 2 (`hero_retrato` y `sobre_mi_foto` apuntan a la foto subida).
- Implicación para fases siguientes: la web pública y el panel deben mostrar *empty states*
  cuando no haya servicios.

---

## FASE 2 — Autenticación (completada)

- **`/acceso-psicologa`**: tarjeta centrada sobre degradado suave con la paleta del panel
  (`#3a5a80` + salvia + lavanda), logo, nombre público de la psicóloga, tres campos con icono,
  botón para mostrar/ocultar la contraseña, interruptor «Mantener la sesión iniciada» y enlace
  «Volver a la web». Validación en servidor con mensajes en español (`novalidate` en el form).
- **`AccesoRequest::autenticar()`** concentra la lógica: normaliza email y teléfono, comprueba el
  bloqueo, verifica los tres datos, suma intento o limpia el contador.
- **`AccesoController`**: `entrar()` hace `Auth::login($psicologa, $recordarme)` + `regenerate()` y
  redirige a `intended()` con saludo; `salir()` hace `logout()` + `invalidate()` + `regenerateToken()`.
- **Panel protegido**: `/panel-psicologa` sin sesión → 302 a `/acceso-psicologa`. Con sesión,
  `/acceso-psicologa` → 302 al panel.
- **Panel provisional**: añadido botón «Cerrar sesión» (POST `/salir` con CSRF).

### Verificado en este estado

- `php -l` limpio y `view:cache` compila.
- `/acceso-psicologa` → 200 · `/panel-psicologa` sin sesión → 302 al login · `/` → 200.
- `POST /salir` sin token → 302 de vuelta con aviso (antes daba la página 419).
- `acceso.css` y `acceso.js` sirven 200.

**Validada por el usuario el 2026-09-22** (tras las Correcciones 1): no se entra con dos de tres datos, el bloqueo de 60 s salta en el 5º fallo, «Mantener la sesión iniciada» funciona en ambos sentidos, cerrar sesión funciona y el panel no es accesible sin sesión.

**Aviso:** la sesión que abrió el instalador se creó con «recordarme», así que la usuaria seguirá
dentro hasta que pulse «Cerrar sesión».

### Correcciones 1 (2026-09-21)

1. **El bloqueo no aparecía**: el contador iba por email + IP y los fallos de formato no contaban.
   Ahora va por IP, cuentan todos los fallos y el bloqueo de 60 s con cuenta atrás salta en el 5º.
   Verificado con peticiones reales: 4, 3, 2, 1 intentos restantes → bloqueo de 60 s en el 5º.
2. **La sesión sobrevivía al cierre del navegador**: ver decisión 21. Verificado en servidor:
   `data-recordada` 0/1 según la casilla, `data-nueva` solo en la primera página y
   `POST /salir` con `motivo=navegador_cerrado` cierra la sesión con su aviso.
   La parte de `sessionStorage`/`BroadcastChannel` solo se puede validar en un navegador real.
   - Efecto buscado: sin la casilla, la sesión también termina al cerrar la **última pestaña** del
     panel y abrir el panel en una pestaña nueva. Seguir navegando por la web pública en la
     misma pestaña y volver no la cierra.

---

## FASE 3 — Layout y menú del dashboard (completada)

**Layout** (`panel/layouts/app.blade.php`): menú lateral fijo, barra superior pegajosa y zona de
contenido de hasta 144 rem. En el `<head>`: `preferencias-iniciales.js`, el parcial
`sesion-navegador` (deuda 1b resuelta), fuentes, Font Awesome, las 7 hojas del panel y
`@stack('estilos')`. Scripts con `defer` + `@stack('scripts')`. Al final del `<body>`: toasts,
modal de confirmación, modal de apariencia y `@stack('modales')`. Enlace «Saltar al contenido».

**Menú lateral** (`panel/parciales/menu-lateral.blade.php`, alimentado por `MenuPanel::arbol()`):
logo + marca, botón «Nueva cita», Inicio · Citas ▾ · Pacientes ▾ · Blog ▾ · Disponibilidad ·
Preguntas frecuentes · *Tu web* · Gestión web ▾ · Configuración ▾, y «Ver mi web» al pie.
Los grupos ▾ se abren con animación, recuerdan su estado en `localStorage` y el de la página
actual siempre se muestra abierto con el enlace marcado.

**Comportamiento responsive** (breakpoints del plan):
- ≥ 992 px: menú completo; el botón ☰ lo contrae a iconos y se recuerda.
- 768–991 px: menú en iconos; ☰ lo despliega encima del contenido con velo.
- < 768 px: menú oculto; ☰ lo abre desde la izquierda; velo, Esc o elegir un enlace lo cierran.
- < 480 px: el buscador pasa a icono y los desplegables ocupan el ancho de la pantalla.

**Barra superior** (`panel/parciales/barra-superior.blade.php`): ☰, buscador (GET a
`panel.buscar`, atajo `/`), campana con desplegable y estado vacío, botón de apariencia (abre un
modal que anuncia la FASE 14), Ayuda (enlace con `title`) y menú de usuario con avatar o
iniciales: Mi perfil, Ver mi web, Cerrar sesión.

**Componentes** (`resources/views/components/panel/`): `boton`, `cabecera-pagina`, `tarjeta`,
`tarjeta-estadistica`, `badge`, `estado-vacio`, `aviso` (descartable opcional), `campo`
(text/email/tel/date/password/textarea, icono, ayuda y error de `$errors`), `select`, `toggle`
(envía 0/1), `subida-imagen`, `tabla`, `paginacion` (cualquier `LengthAwarePaginator`,
«Mostrando X–Y de Z»), `filtros` (GET, botón Limpiar), `modal`, `confirmar-borrado`, `toast`.

**Páginas**: inicio provisional (saludo con la fecha, aviso de bienvenida y 6 accesos rápidos,
sin datos inventados), 22 secciones «En construcción» y la guía de componentes (solo local).

**Eliminado**: `panel/provisional.blade.php` (sustituida por el layout real).

### Verificado en este estado

- `php -l` limpio, `view:cache` compila, `route:list` muestra 24 rutas GET bajo `/panel-psicologa`.
- Sin sesión, cualquier URL del panel → 302 al login.
- Con sesión (cuenta temporal creada y borrada después): las 24 páginas → 200, todas con el
  `<meta name="psicocms-sesion">` en el `<head>`, sin errores en el HTML.
- El grupo del menú de la página actual se renderiza abierto (Citas en `/citas/calendario`,
  Gestión web en `/web/temas`) e Inicio marcado en `/panel-psicologa`.
- Paginación de la guía: `?page=3` → «Mostrando 11–15 de 42 pacientes», página 3 marcada.
- Los 15 archivos CSS/JS nuevos sirven 200.
- Auditoría de `CLAUDE.md`: sin `innerHTML`, `var`, `alert/confirm/prompt`, `style=""`,
  `onclick` ni colores fuera de `variables.css`.

**Validada por el usuario el 2026-09-22:** aspecto y funcionamiento correctos, sin correcciones.

---

## FASE 4 — Inicio, disponibilidad y citas (completada y validada el 2026-09-22)

**Inicio** (`panel/inicio/index.blade.php`): saludo con fecha, avisos (sin horarios, vacaciones en
curso, email sin configurar), 4 estadísticas reales enlazadas (citas de hoy con pendientes, pacientes
activos, artículos publicados con borradores, citas del mes), tabla «Citas de hoy» con estado vacío,
botón grande «Nueva cita» y tarjeta «Disponibilidad semanal» con la franja online y presencial de cada día.

**Disponibilidad** (`panel/disponibilidad/index.blade.php` + `disponibilidad.js`): pestañas Online y
Presencial; tarjetas de duración (30/45/50/60 o libre), descanso (interruptor + minutos) y franja
horaria; resumen en vivo («Tus citas online durarán 50 minutos y empezarán cada 60… Caben 11 citas al
día»); rejilla de 7 días que se recalcula al cambiar el ritmo conservando lo que sigue encajando;
clic, arrastre con ratón, fila/columna completa, copiar lunes, marcar todo, limpiar; contador; aviso
si se cambia de pestaña sin guardar. Debajo, **modo vacaciones** (sin recargar, actualiza el aviso
global) y **periodos de vacaciones** lado a lado (avisa de solapes y de citas ya agendadas dentro).

**Citas** (`panel/citas/*` + `citas-formulario.js` + `citas-listado.js`):
- Listado: segmentos Próximas / Pasadas / Todas, filtros (nombre o teléfono, desde, hasta, modalidad,
  estado), 3 tarjetas (hoy, semana, pendientes), 15 por página, estado editable en la propia fila,
  canceladas atenuadas, estados vacíos distintos según el caso.
- Formulario (crear/editar): paciente (nombre, apellidos, teléfono, motivo), modalidad con su duración,
  día (con los días que tienen horario), huecos como botones pedidos a la API (ocupados y pasados
  desactivados), estado y notas internas.
- Detalle: datos de la cita, botones de cambio de estado (cancelar pide confirmación), paciente con
  Llamar/WhatsApp/Email y eliminar con confirmación.

**Avisos globales** (`panel/parciales/avisos-globales.blade.php`, incluido en el layout): modo
vacaciones activo y modalidades con huecos por revisar, en todas las páginas del panel.

**Menú**: «Citas» y «Disponibilidad» salen de `MenuPanel::pendientes()`; «Nueva cita» del menú
lateral y del inicio apuntan a `panel.citas.crear`.

### Verificado en este estado

- `php -l` limpio, `view:cache` compila, 16 rutas nuevas en `route:list`.
- **Reglas del núcleo, 23/23 correctas** en una transacción deshecha (sin datos residuales): los dos
  ejemplos de `CLAUDE.md` (online 50+10 → 09:00, 10:00, 11:00; presencial 50 → 09:00, 09:50, 10:40),
  descarte de horas que no encajan, aviso de reconfiguración, solape entre modalidades, cita cancelada
  que libera el hueco, edición de la propia cita, `CitaService` rechaza el solape, hora de fin sin el
  descanso, mismo teléfono escrito distinto → mismo paciente, periodo de vacaciones y modo vacaciones.
- Sin sesión, las rutas nuevas (incluida la API) → 302 al login.
- Con sesión (cuenta, paciente y cita temporales, borrados después): inicio, disponibilidad (ambas
  pestañas), listado con filtros, crear, crear precargado, ver y editar → 200; cita inexistente → 404;
  API → JSON correcto (incluye la «hora actual» al editar); fecha inválida en la API → 422.
- Formularios inválidos (cita, disponibilidad, periodo) muestran sus errores sin guardar nada.
- Auditoría de `CLAUDE.md` limpia en todo lo nuevo.
- **Estado real de la BD tras las comprobaciones:** 1 psicóloga, 0 pacientes, 0 citas, 0 periodos,
  0 huecos marcados, modo vacaciones desactivado (la usuaria aún no ha configurado su disponibilidad).

### Corrección 2 de la FASE 4 (2026-09-22): «no puedo poner la hora de la cita»

**Diagnóstico:** la usuaria marcó martes y miércoles en la rejilla, pero en la BD seguían 0 huecos y la
configuración no se había tocado desde la instalación, sin errores en el log. El guardado real funciona
(reproducido con una cuenta temporal: *«Disponibilidad online guardada»*). Conclusión: el formulario
**nunca llegó a enviarse**. Causa de diseño: el botón «Guardar» quedaba al final de una rejilla larga y
salir de la página (menú, pestañas) perdía los cambios solo con un toast fácil de pasar por alto.

**Corrección:**
- Barra fija «Tienes cambios sin guardar» con **Guardar** y **Descartar**, visible desde el primer cambio.
- Cualquier enlace que saque de la página con cambios pendientes abre un modal: *Guardar*,
  *Salir sin guardar* o *Seguir editando* (sustituye al toast de las pestañas).
- Formulario de cita: si el día no se puede reservar, el aviso ofrece un botón **«Ir al próximo día con
  horario»** y el enlace **«Ir a Disponibilidad»**. La API devuelve ahora el campo `bloqueo_tipo`.

### Corrección 3 de la FASE 4 (2026-09-22): «pulso Guardar y no pasa nada»

**Causa:** el campo «Minutos de descanso» tenía `min="1" step="5"`. Para el navegador los valores
válidos son 1, 6, 11…, así que el valor 10 lo hacía inválido y **bloqueaba el envío**. Como ese campo
está oculto cuando el descanso está desactivado, el navegador no podía mostrar su aviso: el formulario
simplemente no salía. Las pruebas anteriores enviaban los datos directamente y no pasaban por esa validación.

**Corrección:** `step="1"` en duración y descanso, y `novalidate` en los formularios de disponibilidad,
periodos de vacaciones y citas: valida siempre el servidor, con mensajes en español junto a cada campo.

**Verificado en Chrome real** (sin interfaz, controlado por DevTools, cuenta temporal y datos restaurados
después): 15/15 — entrar, marcar martes y miércoles, casilla suelta, barra visible, formulario válido,
guardar desde la barra (27 huecos en BD), aviso al cambiar de pestaña, guardar desde la ventana,
horas libres en Nueva cita, crear la cita, esa hora sale ocupada después y consola sin errores.

### Corrección 4 de la FASE 4 (2026-09-22): horas en bloque y nombres que se sobrescribían

1. **«Las horas salen 09:00, 09:50, 10:40…»** — No es un fallo: es la regla literal de `CLAUDE.md` para
   50 min **sin descanso**, y la usuaria tenía el descanso desactivado en ambas modalidades. Para bloques
   de hora en hora basta con activar 10 min de descanso (ejemplo online de `CLAUDE.md`). La regla no se
   cambia. Mejora visual: cada hora se muestra como bloque «09:00 – 09:50» con su estado (libre, ocupado,
   ya pasó, hora actual).
2. **«Todas mis citas nuevas salen a nombre del último paciente»** — Fallo real. Las tres citas se
   hicieron con el mismo teléfono (600000000), así que eran del mismo paciente (correcto según
   `CLAUDE.md`), pero `CitaService` le **cambiaba el nombre** con cada cita. Ahora no se renombra nunca;
   el formulario avisa al escribir un teléfono conocido y rellena el nombre si está vacío, y el mensaje
   de guardado lo explica. Datos actuales de la usuaria sin tocar: paciente 14 «Angel Gonzalez» con 3 citas.

**Verificado en Chrome real:** 7/7 — bloque «09:00 – 09:50», aviso con el nombre del paciente, nombre
rellenado, mensaje final, paciente **no** renombrado, sin aviso con teléfono nuevo, consola sin errores.
Cita de prueba borrada (24 citas antes y después).

### Corrección 5 de la FASE 4 (2026-09-22): modo vacaciones con fecha de vuelta

**Petición:** el modo vacaciones lo bloqueaba todo; la usuaria quiere que, estando de vacaciones y
volviendo el lunes, se pueda reservar hoy mismo para el lunes o el martes.

**Cambio (sin romper el uso original):**
- La tarjeta «Modo vacaciones» pide ahora **«Vuelvo a atender el día (opcional)»**. Con fecha, solo se
  bloquean los días anteriores; sin fecha, pausa total como antes. Se guarda sin recargar al activar,
  desactivar o cambiar la fecha; el estado («Reservas pausadas hasta el martes 29 de septiembre») y el
  aviso global se actualizan al momento. Al llegar la fecha de vuelta el modo deja de aplicarse solo.
- La API de huecos devuelve `proximo_dia` (calculado por `proximoDiaReservable()`, mismas reglas que al
  guardar). El botón del formulario de cita pasa a «Ir al próximo día con horas libres» y ya no puede
  proponer un día que siga en vacaciones o esté completo (antes lo calculaba el navegador sin conocer
  vacaciones ni citas). También aparece cuando todos los huecos del día están ocupados.

**Verificado:** reglas del núcleo **31/31** en transacción deshecha (las 24 anteriores + 7 nuevas:
bloquea antes de la vuelta, el día de la vuelta se puede reservar y crear cita, próximo día reservable
= vuelta, sin fecha no hay próximo día, al llegar la fecha deja de aplicarse). **Chrome real 9/9**
(campo visible, estado con fecha, aviso global, guardado en BD, día anterior bloqueado con explicación,
botón al próximo día que lleva a la vuelta con horas libres, desactivar, consola sin errores).
Estado restaurado: modo vacaciones desactivado y sin fecha. Pasada de regresión por todas las páginas: OK.

**Validada por el usuario el 2026-09-22.**

---

## FASE 5 — Calendario (completada y validada el 2026-09-22)

**Página** `/panel-psicologa/citas/calendario` (`panel/citas/calendario.blade.php` + `calendario.js` +
`calendario.css`), siguiendo `calendario-citas-panel-gestion-PsicoCMS.png`:
- Barra propia: título del periodo («Septiembre 2026»), ‹ Hoy ›, segmentos Mes / Semana / Día (la vista se
  recuerda en `localStorage`; en móvil empieza en Día). FullCalendar 6.1.15 desde `public/vendor/fullcalendar/`,
  locale `es`, semana desde el lunes, formato 24 h, indicador de la hora actual.
- Citas coloreadas por modalidad (online azul, presencial salvia), pendientes con borde discontinuo,
  canceladas y «no asistió» atenuadas (canceladas tachadas). Leyenda y pista de uso bajo el calendario.
- Fondo sombreado en las horas sin consulta y rayado en los días de vacaciones (con su nombre).
- **Agenda del día** a la derecha (debajo en pantallas < 1200 px): botón «Nueva cita», fecha, citas del día
  seleccionado con hora, duración, paciente, modalidad y estado; separador «Libre · 2 h» entre citas;
  aviso si ese día es de vacaciones; estado vacío con «Apuntar una cita».
- **Interacciones:** pulsar un día lo selecciona (agenda); pulsar una hora en Semana/Día abre el modal de
  **nueva cita** precargado; pulsar una cita (en el calendario o en la agenda) abre el **detalle**:
  paciente con Llamar/WhatsApp/Email, fecha, hora, modalidad, estado editable sin recargar, origen, motivo y
  notas; botones Editar (vuelve al calendario), Ver ficha de la cita y Eliminar (con confirmación).
- **Arrastrar** una cita la mueve de día u hora; el servidor la revalida y, si el hueco no vale, vuelve a su
  sitio con el motivo en un toast.

**Backend:** `CalendarioController` (`index`, `citas`, `bloqueos`, `mover`), `RangoCalendarioRequest`,
`MoverCitaRequest`, `CitaService::mover()`, `DisponibilidadService::franjasSemanales()`,
`tramosDeVacaciones()` y `datosFormularioCita()` (este último lo usan ahora también las páginas de crear y
editar cita).

**Cambios en piezas existentes (dependencia directa, sin cambiar su comportamiento):**
- `CitaService::guardar()`: la revalidación se extrae a `comprobarHueco()` para compartirla con `mover()`.
- `CitaController`: `guardar`, `actualizar` y `eliminar` aceptan `volver=calendario`; `datosFormulario()` usa
  `datosFormularioCita()`.
- `_formulario.blade.php`: campo oculto `volver` opcional y «Cancelar» que cierra el modal si no hay URL.
- `editar.blade.php`: con `?volver=calendario`, «Volver» y «Cancelar» llevan al calendario.
- `citas-formulario.js`: nuevo evento `cita:precargar` (el resto intacto).
- `variables.css`: `--panel-calendario-fuera` y `--panel-calendario-vacaciones`.
- `MenuPanel::pendientes()`: se elimina «calendario» (quedan 19 secciones pendientes).

### Comprobado en este estado (solo estático, sin pruebas funcionales por indicación de la usuaria)

- `php -l` limpio en todo lo tocado, `view:cache` compila, `route:list` muestra las 4 rutas nuevas.
- `node --check` en `calendario.js` y `citas-formulario.js`.
- Auditoría de `CLAUDE.md` en lo nuevo: sin `innerHTML`, `var`, `alert/confirm/prompt` ni colores fuera de
  `variables.css`.

### Corrección 1 de la FASE 5 (2026-09-22): «Sí, eliminar» no hace nada y bloquea la página

**Causa:** en `modales.js`, al abrir un modal estando otro abierto (detalle de la cita → confirmación de
borrado), `abrir()` cerraba el anterior y a continuación cancelaba su temporizador de ocultado
(`clearTimeout`). El detalle quedaba transparente pero **sin `hidden`**, y como está después en el HTML,
tapaba la ventana de confirmación: los clics iban a él (en el sitio de «Cancelar» está su selector de estado,
de ahí el desplegable) y la página quedaba bloqueada.

**Corrección:** al pasar de un modal a otro, el anterior se oculta al instante. Solo afecta a ese caso; abrir
y cerrar un único modal funciona igual que antes (resto de páginas del panel sin cambios).

**Validada por el usuario el 2026-09-22.**

---

## FASE 6 — Blog y editor WYSIWYG (completada y validada el 2026-09-22)

**Editor** (`<x-panel.editor name=… etiqueta=… :valor=… :alto=…>`, `editor.js`, `editor.css`): Jodit 4.7.6 en
español, altura mínima configurable, imágenes por `POST api/subir-imagen` (arrastrar, pegar o botón), pegado
limpio sin preguntar, contador de palabras y estilos alineados con el panel.

**Artículos** (`panel/blog/articulos/*` + `blog-articulo.js`):
- Listado tipo `gestion-del-blog-psicocms.png`: tarjetas Total / Publicados / Borradores, buscador, filtros por
  categoría y estado (incluye «Programado»), miniatura, categoría, fecha, badge de estado, editar y eliminar,
  10 por página y estados vacíos distintos (sin artículos / sin resultados).
- Formulario en dos columnas: título, dirección con la base `/blog/` delante, resumen con contador, contenido
  con el editor; y al lado publicación (borrador/publicado + fecha, con un texto que explica cuándo se verá),
  categoría, imagen destacada (previsualización 16:9, «Quitar la imagen actual») y SEO con contadores y vista
  previa de Google.
- Al guardar: slug único, resumen automático desde el contenido si se deja vacío, fecha de publicación puesta
  sola al publicar, imagen anterior borrada del disco al reemplazarla y mensaje distinto según el estado.

**Categorías** (`panel/blog/categorias/index.blade.php` + `blog-categorias.js`): lista ordenable arrastrando o
con flechas (se guarda sola), recuento de artículos que enlaza al listado filtrado, alta y edición en la
tarjeta lateral (`?editar=`), y borrado que, si tiene artículos, pide a qué categoría pasan. Aviso del número
de artículos sin categoría.

### Comprobado en este estado (solo estático, sin pruebas funcionales por indicación de la usuaria)

- `php -l` limpio en todo lo nuevo, `view:cache` compila, `route:list` muestra las 13 rutas nuevas.
- `node --check` en `editor.js`, `blog-articulo.js` y `blog-categorias.js`.
- Comprobación aislada del saneado (sin base de datos): `<script>`, `onclick`, `onerror`, `javascript:` y
  `<font>` se eliminan; `h1` pasa a `h2`; solo sobrevive `text-align` de los estilos; las tildes y la ñ se
  conservan; un contenido vacío («<p><br></p>») se guarda como vacío.
- Auditoría de `CLAUDE.md` en lo nuevo: sin `innerHTML`, `var`, `alert/confirm/prompt` ni colores fuera de
  `variables.css`.

**Validada por el usuario el 2026-09-22:** dos artículos creados con imágenes dentro del texto, sin correcciones.

**Ajuste posterior (2026-09-23):** el mínimo de la imagen destacada era de 600 × 300 px y dejaba fuera fotos
pequeñas que la usuaria quería usar. Ahora el mínimo es **320 × 180 px** y, cuando la imagen subida mide menos
de 1200 px de ancho (`ArticuloController::ANCHO_RECOMENDADO`), en lugar de rechazarla se guarda y se muestra un
toast de atención diciendo cuánto mide y que puede verse borrosa. El recorte a 16:9 nunca amplía la imagen, así
que una foto pequeña se guarda pequeña; el aviso es la única consecuencia.

---

## FASE 7 — Pacientes (completada y validada el 2026-09-22)

**Listado** (`panel/pacientes/index.blade.php`), según `gestion-pacientes-psicocms.png`: tarjetas Total /
Con cita este mes / Consultas de hoy; buscador por nombre, teléfono o email; filtros por estado y por
modalidad; columnas paciente (avatar de iniciales y motivo), última cita, próxima cita (enlaza a la cita),
modalidad, estado y acciones (ver, editar, dar cita); 15 por página; estados vacíos distintos según el caso.
Si hay fichas eliminadas aparece el segmento «Activas / Eliminadas» con el botón **Recuperar**.

**Ficha** (`panel/pacientes/ver.blade.php`): cabecera con avatar, estado, modalidad, edad y número de citas,
más Llamar / WhatsApp / Email. Cuatro pestañas enlazables:
- **Datos personales**: contacto, nacimiento y edad, género, DNI, dirección, alta en el sistema; al lado,
  seguimiento (motivo, notas, próxima y última cita), estado del consentimiento y borrado de la ficha.
- **Citas**: todas sus citas paginadas, con cambio de estado sin recargar y botón «Nueva cita» que ya viene
  con sus datos puestos.
- **Historia clínica** y **Documentos**: estados vacíos que explican que llegan en las fases 8 y 9.

**Alta y edición** (`_formulario.blade.php` + `GuardarPacienteRequest`): contacto, datos personales y
seguimiento, con el teléfono normalizado y obligatorio. Si ese teléfono ya está en otra ficha, no se pierde
lo escrito: se avisa y se ofrece abrir esa ficha o recuperarla.

**Autocompletado en las citas** (`api/pacientes/buscar` + `citas-formulario.js`): al escribir dos letras en
«Nombre» aparecen hasta 8 pacientes con su teléfono; se eligen con el ratón o con las flechas y Enter, y se
rellenan nombre, apellidos y teléfono. El campo oculto `paciente_id` se limpia si luego se cambia el teléfono.

**Cambios en piezas existentes (dependencia directa):** `CitaService::resolverPaciente()` acepta el
`paciente_id` del buscador (comprobando que su teléfono coincide); `CitaController::crear` admite
`?paciente=`; el detalle de la cita y el modal del calendario enlazan ya a la ficha (deuda 2e);
`Psicologa` y `Paciente` comparten el trait `NormalizaTelefono`.

### Comprobado en este estado (solo estático, sin pruebas funcionales por indicación de la usuaria)

- `php -l` limpio en todo lo tocado, `view:cache` compila, `route:list` muestra las 9 rutas nuevas.
- `node --check` en `citas-formulario.js` y `calendario.js`.
- Auditoría de `CLAUDE.md` en lo nuevo: sin `innerHTML`, `var`, `alert/confirm/prompt` ni colores fuera de
  `variables.css`.

**Validada por el usuario el 2026-09-22:** todo correcto, sin correcciones.

---

## FASE 8 — Historias clínicas (completada y validada el 2026-09-23)

**Historia de un paciente** (`panel/historias/_linea-tiempo.blade.php`, dentro de su ficha): aviso de que
todo es privado, botón «Anotar sesión» y línea de tiempo descendente. Cada anotación muestra el día en un
bloque lateral, su título (o «Sesión del …»), la cita vinculada si la hay, el texto con formato y sus
archivos: miniatura para las imágenes y tarjeta para los PDF, con descarga individual. 10 por página.
Estado vacío: «Aún no hay sesiones registradas para este paciente».

**Anotación** (`_formulario.blade.php` + `GuardarSesionRequest`): día (no puede ser futuro), cita del
paciente (opcional, validada como suya), título opcional y el texto con el editor de la F6. Debajo, zona de
subida con pulsar o arrastrar que lista los archivos elegidos con su peso y avisa si alguno no vale. Al
editar, los archivos ya guardados salen con miniatura y papelera propia (confirmación aparte, en un
formulario fuera del principal para no anidar formularios).

**Adjuntos**: `HistoriaService` los guarda en el disco `privado` con nombre UUID; `HistoriaController::adjunto`
es la única vía de lectura y exige sesión.

**Sección «Historias clínicas»** (`panel/historias/index.blade.php`): totales (pacientes con historia,
anotaciones guardadas, anotaciones del mes), buscador por nombre o teléfono, y tabla con el número de
anotaciones y la fecha de la última, con acceso directo a la historia o a anotar una sesión.

**Cambios en piezas existentes (dependencia directa):** la pestaña «Historia clínica» de la ficha ya lleva
contenido; `PacienteController::ver` redirige `?pestana=historia` a la URL propia; el detalle de una cita
**completada** muestra «Anotar sesión» con la cita ya vinculada; `Paciente` gana la relación `ultimaSesion`.

### Comprobado en este estado (solo estático, sin pruebas funcionales por indicación de la usuaria)

- `php -l` limpio en todo lo nuevo, `view:cache` compila, `route:list` muestra las 9 rutas nuevas.
- `node --check` en `historias.js`.
- **Criterio de aceptación del plan**: `GET /panel-psicologa/historias/adjunto/1` sin sesión → **302 al login**.
- Auditoría de `CLAUDE.md` en lo nuevo: sin `innerHTML`, `var`, `alert/confirm/prompt` ni colores fuera de
  `variables.css`.

**Validada por el usuario el 2026-09-23:** todo correcto, sin correcciones.

---

## FASE 9 — Documentos de protección de datos (completada y validada el 2026-09-23)

**Plantilla** (`/panel-psicologa/config/documentos`, en el menú «Configuración › Documentos legales»):
título del documento y su texto con el editor de la F6 (viene ya redactado desde la instalación, con la
información del RGPD y la Ley 41/2002). A la derecha, los **datos que se rellenan solos** agrupados en
«Datos del paciente», «Tus datos» y «Otros»: al pulsar uno se inserta donde esté el cursor. Botones para
guardar y para **descargar la plantilla vacía** en PDF.

**PDF** (`resources/views/pdf/documento.blade.php`): A4 con márgenes, cabecera fija con tu nombre y tu
número de colegiada, pie con el título y «Página N de M», y estilos propios para títulos, listas, citas y
tablas. `DocumentoService` sustituye los huecos y `PdfService` genera el archivo.

**Ficha del paciente, pestaña «Documentos»**: tarjeta del consentimiento con el botón «Descargar relleno»,
aviso de los datos que le faltan (con enlace a editar su ficha) y, al lado, el interruptor «Ya lo ha
firmado» con su fecha, más un recordatorio de guardar la hoja escaneada en su historia clínica.

### Comprobado en este estado (solo estático, sin pruebas funcionales por indicación de la usuaria)

- `php -l` limpio en todo lo nuevo, `view:cache` compila, `route:list` muestra las 5 rutas nuevas.
- `node --check` en `documentos.js` y `editor.js`.
- **Criterio de aceptación del plan, comprobado en aislado** (con un paciente de mentira, sin tocar la base
  de datos): el PDF se genera (26 KB, empieza por `%PDF`), no queda ningún `{{hueco}}`, los datos con tildes
  y ñ aparecen bien, sin paciente los huecos salen como líneas y el archivo se nombra con un slug.
- Auditoría de `CLAUDE.md` en lo nuevo: sin `innerHTML`, `var`, `alert/confirm/prompt` ni colores fuera de
  `variables.css` (el PDF es la excepción razonada: DomPDF no entiende las variables CSS del panel, así que
  `pdf/documento.blade.php` lleva sus propios colores embebidos).

### Ajuste durante la validación (2026-09-23): el email a la vista en la ficha

Al descargar un consentimiento, la usuaria vio que le faltaba el email y comprobó que en la ficha solo
aparecía dentro de la pestaña «Datos personales» (y como botón «Email», que abre el gestor de correo).
Ahora la **cabecera de la ficha** muestra teléfono, email y DNI como texto, con enlaces para llamar o
escribir; si no hay email, sale «Sin email» con un enlace para añadirlo. En la pestaña de datos el email
también es un enlace.

### Ajuste durante la validación (2026-09-23): email opcional al apuntar una cita

Como los pacientes creados desde una cita se quedaban sin email (y el consentimiento lo pide), el formulario
de cita tiene ahora un campo **Email** opcional. `CitaService` lo guarda en la ficha **solo si estaba
vacía**: nunca sobrescribe un email ya guardado, igual que nunca renombra al paciente (decisión 33). El
buscador de pacientes y el aviso de teléfono conocido lo rellenan solos.

**Validada por el usuario el 2026-09-23**, con una corrección y dos ajustes (arriba). Descartado, por no
verlo necesario, un botón de «ver un ejemplo relleno» en la pantalla de la plantilla.

---

## FASE 10 — Preguntas frecuentes (completada y validada el 2026-09-23)

**Pantalla** `/panel-psicologa/preguntas-frecuentes` (`panel/faqs/index.blade.php` + `faqs.js` + `faqs.css`),
en dos columnas:
- **Tus preguntas**: contador «N de M visibles», buscador por pregunta o respuesta y lista ordenable. Cada
  fila lleva el asa de arrastre, la pregunta, el principio de la respuesta en texto plano, el interruptor de
  visibilidad (AJAX) y los botones de subir, bajar, editar y eliminar (con confirmación). Estados vacíos
  distintos para «sin preguntas» y «sin resultados».
- **Así se verán en tu web**: acordeón con las preguntas visibles, en el mismo orden, con su respuesta con
  formato. Si no hay ninguna visible, lo dice.

**Alta y edición** (`_formulario.blade.php` + `GuardarFaqRequest`): pregunta, respuesta con el editor de la
F6 (el HTML se limpia con `HtmlSeguro`) e interruptor de visibilidad. Al crear, la pregunta se coloca la
última del orden.

**Datos**: las 5 preguntas de ejemplo que sembró la instalación ya aparecen aquí.

### Comprobado en este estado (solo estático, sin pruebas funcionales por indicación de la usuaria)

- `php -l` limpio en todo lo nuevo, `route:list` muestra las 8 rutas nuevas y las **126 vistas compiladas
  pasan `php -l`** (la comprobación que se añadió tras el error de la F9).
- `node --check` en `faqs.js`, `ordenable.js` y `blog-categorias.js` (recortado).
- Sin sesión, `/preguntas-frecuentes` → 302 al login.
- Auditoría de `CLAUDE.md` en lo nuevo: sin `innerHTML`, `var`, `alert/confirm/prompt` ni colores fuera de
  `variables.css`.

**Validada por el usuario el 2026-09-23:** todo correcto, sin correcciones.

---

## FASE 11 — Información pública (completada y validada el 2026-09-23)

**Información pública** (`/panel-psicologa/web/informacion`, `panel/web/informacion.blade.php`), con cuatro
pestañas enlazables que guardan **sin recargar la página**:
- **Identidad**: nombre público, frase de bienvenida y su palabra destacada, descripción corta, número de
  colegiada y foto principal (se guarda en `imagenes_web`).
- **Contacto**: teléfono de citas, WhatsApp, email, horario, dirección, ciudad, código postal y enlace del
  mapa. Los teléfonos se normalizan igual que en el resto del sistema.
- **Sobre mí**: presentación, formación y enfoque terapéutico con el editor de la F6 (HTML saneado), más los
  años de experiencia.
- **Google y SEO**: título y descripción con su longitud recomendada, código de verificación de Google y
  elección de aparecer o no en buscadores.

**Servicios** (`panel/web/servicios/*`): listado ordenable con icono o imagen, frase corta y estado; alta y
edición con descripción larga, icono, imagen recortada a 4:3 e interruptor de visibilidad.

**Especialidades** (`panel/web/especialidades.blade.php`): listado ordenable y formulario al lado (alta y
edición con `?editar=`), con nombre, descripción, icono y visibilidad. Las 8 que sembró la instalación ya
aparecen aquí.

**Planes y precios** (`panel/web/planes/*`): agrupados por modalidad, con precio, periodo, lista de ventajas
(se añaden y quitan líneas), icono, «destacado» y visibilidad.

### Comprobado en este estado (solo estático, sin pruebas funcionales por indicación de la usuaria)

- `php -l` limpio en todo lo nuevo, `route:list` muestra las 21 rutas nuevas y las **137 vistas compiladas**
  pasan `php -l`.
- `node --check` en `formulario-ajax.js` y `web.js`.
- Auditoría de `CLAUDE.md` en lo nuevo: sin `innerHTML`, `var`, `alert/confirm/prompt` ni colores fuera de
  `variables.css`.

**Validada por el usuario el 2026-09-23:** todo correcto, sin correcciones.

---

## FASE 12 — Sistema de temas (completada y validada)

**Motor**: `TemaService` descubre los temas por su `theme.json`, decide qué secciones se pintan (quitando las
que estén desactivadas en ajustes), resuelve la vista de cada sección (la propia del tema si la sobrescribe,
si no la compartida) y el layout según el modo. `ContenidoWebService` reúne los datos.

**Plantillas** (`resources/views/themes/_compartido/`): dos layouts (una sola página / varias), cinco
parciales (SEO con Open Graph y canonical, cabecera pegajosa con menú y teléfono, menú del móvil, pie con
redes y datos, barra de acciones flotante en el móvil) y doce secciones: hero, sobre mí, servicios,
especialidades, pasos, estadísticas, planes, blog, preguntas frecuentes, reservas, contacto y llamada final.

**Temas**: Serenidad (terracota sobre crema, el equivalente a `tema-visual-base`), Calma (azul y verde agua,
minimalista), Aurora (lavanda con curvas suaves y degradados), Natura (verdes tierra con formas asimétricas)
y Lumen (claro y tipográfico, sin sombras). Cada uno es un `theme.json` más un `theme.css` de variables.

**Pantalla del panel** (`panel/web/temas.blade.php`): tarjetas con la imagen del tema, su paleta, su
descripción, el selector «una sola página / varias páginas», el botón **Vista previa** (abre en pestaña
nueva con el modo elegido) y **Activar** con confirmación. Debajo, el bloque de diseño personalizado que
enlaza a victorroblesweb.es/contacto.

### Comprobado en este estado (solo estático, sin pruebas funcionales por indicación de la usuaria)

- `php -l` limpio, `route:list` con las 3 rutas nuevas y las **158 vistas compiladas** pasan `php -l`.
- **Render en aislado de los 5 temas × 2 modos: 10/10** (solo lectura de la base de datos). Se comprueba que
  cada página sale entera, que carga el CSS de su tema y que no queda ninguna directiva de Blade sin
  procesar.
- `node --check` en `temas.js` y en `js/publico/web.js`.
- Auditoría de `CLAUDE.md` en lo nuevo: sin `innerHTML`, `var`, `alert/confirm/prompt`; los colores del
  panel siguen solo en `variables.css` y los de la web solo en el `theme.css` de cada tema.

**Validada manualmente por la usuaria el 2026-09-23.** Las miniaturas reales de los temas quedan
aplazadas a propósito (deuda conocida nº 4): tiene más sentido generarlas cuando los temas estén
definitivos, para no rehacerlas tras cada ajuste.

---

## FASE 13 — Gestión de imágenes (completada y validada)

**`ImagenService`** es la única fuente de verdad de las imágenes de la web. Su catálogo define, por hueco:
nombre, sección donde se ve, texto de ayuda, tamaño ideal, forma del recorte, ancho máximo guardado, mínimo
aceptado, ancho recomendado y la imagen de ejemplo. Resuelve `url($clave)` (la subida o la de ejemplo) y
`alt($clave, $porDefecto)`, y guarda, restaura e invalida su propia caché.

**Los cinco huecos**: logotipo (cabecera y pie), foto de portada, foto de «Sobre mí», foto de la consulta e
imagen al compartir en redes. El logotipo y el retrato se reducen respetando su forma; los otros tres se
recortan al recuadro de la plantilla. Todo se guarda en WebP dentro de `storage/app/public/web/`.

**Pantalla** `/panel-psicologa/web/imagenes`: tarjetas agrupadas por sección, cada una con la imagen que se
ve ahora (entera, sin recortar en la vista previa), el tamaño ideal, el badge «Tu imagen» o «De ejemplo», la
zona de subida, el texto alternativo cuando aplica y, si hay imagen propia, «Volver a la de ejemplo» con
confirmación.

**Enganches con lo anterior**: las plantillas de los temas ya piden `alt()` al servicio; el asistente de
instalación y la pestaña de Identidad invalidan la caché al cambiar la foto.

### Comprobado en este estado (solo estático, sin pruebas funcionales por indicación de la usuaria)

- `php -l` limpio y las **159 vistas compiladas** pasan `php -l`.
- `route:list`: las 3 rutas nuevas responden bajo `instalado` + `auth`.
- Render de los 5 temas × 2 modos tras el cambio: **10/10**, con las imágenes resueltas por el servicio.
- Comprobación aislada del borrado de un fichero compartido por dos huecos (con claves de prueba, sin tocar
  las filas reales): al restaurar el primero el fichero sobrevive, al restaurar el segundo se borra.
- Auditoría de `CLAUDE.md`: sin `innerHTML`, `var`, `alert/confirm/prompt` ni colores fuera de `variables.css`.

**Validada manualmente por la usuaria el 2026-09-23.**

---

## FASE 14 — Tema del panel y secciones activables (completada y validada)

### Apariencia del panel

El `<html>` lleva `data-tema` (claro/oscuro) y `data-color` (azul, salvia, lavanda, terracota, turquesa,
ciruela, ocre, grafito), que escribe el servidor leyendo `psicologas.tema_panel` y `color_panel`.
`variables.css` define los dos temas y las ocho paletas; el resto de hojas no tiene ni un color suelto.

El botón de la barra superior abre el modal: dos tarjetas con una **miniatura** de cómo queda el panel en
claro y en oscuro, y ocho círculos de color con su nombre. Al elegir, el cambio se ve **al momento** (sin
recargar) y se guarda en la cuenta por `POST /panel-psicologa/api/apariencia`; también queda copiado en
`localStorage` para que no haya destello al abrir otra página.

### Secciones activables

`SeccionesWeb` reúne las diez partes que se pueden apagar, agrupadas en «Lo principal», «Contenido» y
«Contacto», cada una con su descripción y, cuando toca, un aviso de qué pasa al apagarla. La pantalla
`/panel-psicologa/config/secciones` las pinta con el interruptor ya existente y guarda de una vez.

Al apagar una sección: desaparece de la página, de la navegación y del menú del móvil; las redes se quitan
del pie; y el botón **«Pedir cita» pasa a llamar por teléfono** (o WhatsApp, o email) en cabecera, portada,
llamada final y barra del móvil. Nada de esto borra contenido.

`SeccionActiva` queda registrado como alias `seccion` y se engancha a las rutas públicas en la F16, que es
cuando existen (`->middleware('seccion:blog')`).

### Corrección de la F12 detectada aquí

Ningún `theme.json` declaraba la sección `reservas`, así que el interruptor no controlaba nada y el botón
«Pide tu cita» no llegaba a pintarse en ningún tema. Se añade `reservas` a los cinco temas, justo antes de
la llamada final.

### Comprobado en este estado (solo estático, sin pruebas funcionales por indicación de la usuaria)

- `php -l` limpio, `node --check` limpio y las **160 vistas compiladas** pasan `php -l`.
- Las 8 paletas existen en sus dos versiones (clara y oscura) y el modal pinta las 8 muestras.
- El `<html>` del panel sale con `data-tema="claro" data-color="azul"` leídos de la base de datos.
- `/panel-psicologa/config/secciones` renderiza con sesión iniciada (200).
- Apagar el blog lo quita de las secciones de la web y apagar las reservas cambia el botón principal a
  «Llámame»; comprobado en aislado y **dejando los interruptores como estaban**.
- Render de los 5 temas × 2 modos: **10/10**.
- Auditoría de `CLAUDE.md`: ni un color fijo fuera de `variables.css`, sin `innerHTML`, `var` ni
  `alert/confirm/prompt`.

**Validada manualmente por la usuaria el 2026-09-24.**

---

## FASE 15 — Configuración avanzada y utilidades (completada y validada)

**Frases públicas** (`/panel-psicologa/web/frases`): las 22 frases que los temas escriben por su cuenta,
agrupadas en once bloques (Portada, Sobre mí, Servicios, Especialidades, Cómo empezar, Planes, Blog,
Preguntas frecuentes, Llamada final, Pie y Botones sueltos). Cada una enseña su texto original debajo y
tiene un botón **Original** que se desactiva solo cuando ya lo es. Dejar una en blanco la devuelve a su
texto de fábrica.

**Redes sociales** (`/panel-psicologa/web/redes`): Instagram, Facebook, X, LinkedIn, TikTok y YouTube, con
un ejemplo de enlace en cada campo y un botón para abrir el perfil guardado. Avisa si la sección está
apagada y explica dónde está WhatsApp. El pie de la web lee el mismo catálogo.

**Email y notificaciones** (`/panel-psicologa/config/email`): interruptor general, dirección de Gmail,
contraseña de aplicación (cifrada; se deja en blanco para conservarla), nombre del remitente, dirección
alternativa para los avisos, qué notificar y los datos del servidor ya rellenos con los de Gmail. Al lado,
**Enviar email de prueba** y un tutorial desplegable de seis pasos para sacar la contraseña de aplicación
en Google. `CorreoService` monta el mailer en el momento del envío.

**Mi perfil** (`/panel-psicologa/perfil`): nombre y apellidos, email y teléfono privados (con el recordatorio
de que son dos de los tres datos de acceso), avatar recortado en cuadrado y, aparte, el cambio de contraseña
pidiendo la actual.

**Buscador general** (`/panel-psicologa/buscar`): busca a la vez en pacientes, citas, anotaciones de sesión,
artículos, FAQ y servicios. Resultados agrupados por tipo con las coincidencias resaltadas y enlace directo;
filtro para ver solo un tipo; sugerencias cuando aún no se ha buscado y empty state cuando no hay nada. El
teléfono se normaliza, así que «600 11 22 33» encuentra al mismo paciente que «600112233». El atajo `/` ya
existía desde la F3.

**Ayuda** (`/panel-psicologa/ayuda`): manual de trece secciones escrito sin tecnicismos, con índice lateral
pegajoso que marca por dónde se va leyendo y cinco dudas frecuentes desplegables. El botón de la barra
superior abre al pasar por encima un menú rápido a lo más consultado.

**Además**: aviso global «aún no recibes avisos por correo» (el que preveía la F4), y el panel se queda sin
secciones «En construcción»: se retiran `MenuPanel::pendientes()`, su controlador y su vista.

### Comprobado en este estado (solo estático, sin pruebas funcionales por indicación de la usuaria)

- `php -l` limpio, `node --check` limpio y las **168 vistas compiladas** pasan `php -l`.
- Las 8 rutas nuevas responden bajo `instalado` + `auth`.
- Las 6 pantallas nuevas renderizan con sesión iniciada (200), incluida una búsqueda con resultados.
- Buscador comprobado en aislado (solo lectura): un nombre real devuelve resultados en pacientes y citas,
  «terapia» los devuelve en citas y servicios, y una palabra inventada devuelve cero.
- Cifrado de la contraseña de correo comprobado en aislado: no se puede leer a simple vista y se recupera
  idéntica. **No se ha enviado ningún correo.**
- Render de los 5 temas × 2 modos: **10/10** tras unificar el catálogo de redes del pie.
- Auditoría de `CLAUDE.md`: sin `innerHTML`, `var`, `alert/confirm/prompt` ni colores fuera de
  `variables.css`.

**Validada manualmente por la usuaria el 2026-09-24.** El envío de correo queda configurado pero sin
activar: la usuaria prefiere generar su contraseña de aplicación de Google más adelante.

---

## FASE 16 — Web pública (completada y validada)

**Las URLs**: `/` y, en modo multipágina, `/sobre-mi`, `/servicios`, `/servicios/{slug}`, `/especialidades`,
`/planes`, `/blog`, `/preguntas-frecuentes`, `/pedir-cita` y `/contacto`. Cada una pinta las secciones del
tema que le tocan y se salta las que estén apagadas. Las que dependen de un interruptor llevan el middleware
`seccion:` y dan **404** cuando está apagado.

**En modo landing** la portada las muestra todas seguidas con scroll suave, y esas mismas URLs redirigen con
un **301 a `/#ancla`**, de modo que un enlace antiguo nunca se pierde.

**`PublicoComposer`** pone en todas las vistas del tema los ajustes, el contenido, el tema, el modo y la
navegación, sin pisar lo que el controlador ya haya pasado: por eso la vista previa de temas del panel
sigue mostrando el tema que se está previsualizando y no el activo.

**SEO**: `title` y `description` propios por página, canonical, Open Graph con imagen y locale, Twitter
Card, favicon, `h1` único (el de la cabecera de página, con su miga de pan), `alt` en todas las imágenes,
`loading="lazy"` salvo en el retrato de la portada, y JSON-LD con `Person` + `MedicalBusiness` (y `FAQPage`
donde se pintan las preguntas). `sitemap.xml` lista solo lo activo y publicado; `robots.txt` bloquea el
panel, el acceso y el instalador, o la web entera si está marcada como «no salir en buscadores».

**Carga**: precarga de la tipografía principal y de la hoja de secciones, y `psicocms:optimizar-imagenes`
genera la copia WebP de las imágenes de ejemplo (**28 de 33, unos 280 KB menos**) y descarta las que
saldrían más grandes; `ImagenService` sirve la WebP cuando existe y, si no, la original.

**Enlaces del blog**: las tarjetas de artículo no enlazan a ninguna parte mientras la página del artículo no
exista (F18); en cuanto se cree la ruta `publico.articulo` vuelven a enlazar sin tocar la plantilla.

### Comprobado en este estado (solo estático, sin pruebas funcionales por indicación de la usuaria)

- `php -l` limpio, `node --check` limpio y las **172 vistas compiladas** pasan `php -l`.
- Las 11 URLs públicas responden 200, `/servicios/{slug}` responde 200 y un slug inventado da 404.
- **Modo landing comprobado en aislado y devolviendo el modo a como estaba**: las URLs de sección
  responden 301 hacia `/#ancla` en absoluto.
- Modo multipágina: **un solo `h1` por página** y su `title` propio, en las siete páginas comprobadas.
- JSON-LD de la portada: `Person` y `MedicalBusiness` con datos reales; `FAQPage` en preguntas frecuentes.
- `sitemap.xml` con 13 URLs (sin artículos, porque su ruta aún no existe) y `robots.txt` correcto tras
  retirar el fichero estático que traía Laravel y tapaba la ruta.
- La vista previa de temas del panel sigue funcionando con su propio tema y su aviso.
- Render de los 5 temas × 2 modos: **10/10**.

**Validada manualmente por la usuaria el 2026-09-24**, que detectó el 404 de las tarjetas del blog
(resuelto) y la confusión de la vista previa entre los dos modos (aclarada en su aviso).

---

## FASE 17 — Reservas públicas (completada y validada)

**El flujo**, dentro de la sección de reservas (en `/pedir-cita` y también en la portada si la web está en
modo «una sola página»):

1. **Modalidad**: dos tarjetas, online y en consulta, con la duración de la sesión. Solo aparecen las que
   tienen horario configurado; si no hay ninguno, el formulario se sustituye por los botones de teléfono y
   WhatsApp.
2. **Día y hora**: calendario mensual pintado en JavaScript nativo (`document.createElement`, sin
   librerías). Los días bloqueados llegan de `GET /api/disponibilidad/mes` ya tachados, con su motivo, y al
   elegir día `GET /api/disponibilidad/dia` devuelve los huecos; los ocupados salen deshabilitados.
   Se puede navegar hasta cuatro meses vista.
3. **Datos**: nombre, teléfono (solo números, normalizado), motivo opcional y casilla de tratamiento de
   datos, con un enlace que abre la ventana explicándolo. Hay un campo señuelo invisible contra robots.

**Al enviar** (`POST /pedir-cita`, 5 intentos por minuto): `CitaService::guardar()` revalida el hueco dentro
de una transacción con bloqueo, crea o recupera la ficha del paciente por su teléfono normalizado y guarda
la cita con `origen = publica` y `estado = pendiente`. Si alguien se adelantó, responde 409, se refrescan
los huecos del día y se ve el aviso sin perder lo escrito.

**Confirmación**: ventana con el resumen (día, hora, modalidad y lugar), botón para **añadir a Google
Calendar** y descarga **.ics** para Apple Calendar y Outlook, por enlace firmado de dos horas.

**Aviso por correo**: `NuevaCitaReservada` con los datos del paciente y enlace directo a la cita en el
panel. Va envuelto en try/catch y con registro en el log: **un fallo de correo nunca tumba una reserva ya
guardada**. Mientras el correo no esté configurado, simplemente no se envía.

**«¿Dónde estamos?»**, al lado del formulario: dirección, horario, teléfono, email y el mapa incrustado
(que respeta el interruptor «Mapa de la consulta» y se carga en diferido).

### Comprobado en este estado (sin tocar datos reales)

- `php -l` limpio, `node --check` limpio y las **173 vistas compiladas** pasan `php -l`.
- `/pedir-cita` responde 200 y trae los tres pasos, el calendario, el señuelo y las ventanas.
- Los dos endpoints responden y devuelven los días bloqueados con su motivo y los huecos del día.
- **Validación del formulario**, caso a caso: datos correctos aceptados; sin aceptar la privacidad, sin
  teléfono, con fecha pasada y con el señuelo relleno, rechazados.
- **Doble reserva comprobada de verdad dentro de una transacción que se deshace al terminar**: la primera
  cita se guarda (`origen publica`, 09:00–09:50), la segunda del mismo hueco se rechaza, y el mismo teléfono
  escrito como `+34 600 99 88 77` resuelve a la **misma** ficha que `600998877`. Al terminar no quedó ni una
  cita ni un paciente de prueba.
- Render de los 5 temas × 2 modos: **10/10**.
- Auditoría de `CLAUDE.md`: sin `innerHTML`, `var`, `alert/confirm/prompt`; el color del velo de las
  ventanas pasa a ser una variable de cada tema, así que el CSS público no tiene ni un color suelto.

**No se ha enviado ningún correo** (el envío sigue sin configurar, por decisión de la usuaria).

**Validada manualmente por la usuaria el 2026-09-24.**

---

## FASE 18 — Blog público y redes (completada y validada)

**`/blog`**: rejilla de artículos publicados, 9 por página, cada uno con su imagen, su categoría, la fecha y
el extracto. Arriba, los chips de categorías con su contador y la activa destacada; abajo, paginación de
anterior/siguiente. Si no hay nada publicado (o la categoría está vacía), sale un empty state con su icono y
un botón para volver a todos los artículos.

**`/blog/categoria/{slug}`**: el mismo listado filtrado.

**`/blog/{slug}`**: el artículo completo, con miga de pan, fecha, categoría enlazada, **tiempo estimado de
lectura**, imagen destacada, el contenido, los botones de compartir (WhatsApp, X, LinkedIn y copiar enlace)
y tres artículos relacionados —de su misma categoría y, si no llegan a tres, completados con los más
recientes—. Cierra con la llamada a pedir cita. Cada visita suma una vez por persona y sesión.

**SEO**: un solo `h1`, `title` y `description` propios (los del artículo si se rellenaron), `og:type`
`article` y JSON-LD `BlogPosting` enlazado a la ficha `Person` de la psicóloga.

**Se cierran los dos cabos sueltos** que quedaban: las tarjetas del blog de la portada **vuelven a enlazar**
y el `sitemap.xml` **ya lista los artículos**, porque ambos comprobaban si existía la ruta `publico.articulo`.

**Redes en el pie**: ya estaban desde la F15; se comprueba que se pintan solo las rellenas, con
`rel="noopener noreferrer"` y `aria-label`.

### Comprobado en este estado (sin tocar datos reales)

- `php -l` limpio, `node --check` limpio y las **175 vistas compiladas** pasan `php -l`.
- `/blog` 200 · los dos artículos publicados 200 · un slug inventado 404 · `/blog/categoria/ansiedad-y-estres`
  200 · una categoría inventada 404.
- El artículo sale con **un solo `h1`**, su `title` propio y el JSON-LD con `Person`, `MedicalBusiness` y
  `BlogPosting`.
- **El interruptor de Blog manda**, comprobado apagándolo y volviéndolo a encender: `/blog` y el artículo
  pasan de 200 a **404**, el enlace desaparece del menú y el sitemap pasa de 3 URLs de blog a 0.
- Las tarjetas del blog de la portada vuelven a enlazar (6 enlaces en modo «una sola página»).
- El pie pinta la red con `rel="noopener noreferrer"` y `aria-label` (probado con una red y **deshecho**).
- El contador de visitas sube de una en una al abrir un artículo.
- Render de los 5 temas × 2 modos: **10/10**.
- Auditoría de `CLAUDE.md`: sin `innerHTML`, `var`, `alert/confirm/prompt` ni colores fuera de los temas.

### Corregido tras la primera revisión de la usuaria

- **El icono de X salía en blanco**: `fa-x-twitter` no existe en Font Awesome 6.1.2 (llegó en la 6.4.2).
  Se actualiza la librería a la **6.7.2**, comprobando antes que los 134 iconos que usa el proyecto siguen
  estando. De paso, `fa-hands-holding-heart` (de la versión de pago) se cambia por `fa-hand-holding-heart`
  en el selector de iconos del panel, donde también salía vacío.
- **El botón de copiar enlace no hacía nada**: el bloque que marca el enlace de la sección activa terminaba
  con un `return` cuando no hay enlaces de ancla (es decir, en toda la web en modo «varias páginas»), así
  que el código de copiar, que venía detrás, nunca llegaba a ejecutarse. Ahora ese bloque es condicional y
  el botón, además, tiene respaldo por selección para navegadores sin portapapeles.

**Validada manualmente por la usuaria el 2026-09-24**, que detectó el icono de X en blanco y el botón de
copiar mudo (ambos resueltos).

---

## M1 — Página propia por especialidad (mejora posterior, completada y validada)

Acordada con la usuaria tras ver el proyecto terminado. De las dos opciones que planteó, la descripción
breve bajo cada especialidad **ya estaba construida** desde la F11 (el campo existe en el panel y la web lo
pinta; simplemente estaba sin rellenar), así que se implementa la otra: **cada especialidad puede tener su
propia página**.

**Datos**: `especialidades` gana `slug`, `contenido`, `meta_titulo` y `meta_descripcion`. Las ocho que ya
existían recibieron su dirección (`/especialidades/terapia-de-ansiedad`…) sin tocar nada más.

**Panel**: al editar una especialidad, el formulario pasa a ocupar el ancho de la pantalla y aparece el
editor de su página, con la dirección que tendrá y, si ya tiene contenido, un enlace para verla.

**Web**: `/especialidades/{slug}` con el icono, el nombre como `h1`, la descripción como entradilla, el
contenido y una llamada a pedir cita; debajo, el resto de especialidades que ya tengan página. La tarjeta de
la sección **solo enlaza cuando hay contenido escrito**.

**Arreglos que salieron al validarla**: en modo «una sola página», el botón de pedir cita y el menú
superior no funcionaban desde estas páginas nuevas, porque los enlaces eran anclas sueltas; ahora llevan la
dirección delante. Y en «Pedir cita», la columna de los datos se centraba contra un formulario mucho más
alto: ahora arranca arriba, acompaña al scroll y estrena una foto propia administrable desde el panel.

**Corrección de la F16 que salió aquí**: `/servicios/{slug}` mostraba la portada cuando la web está en modo
«una sola página». Ahora las páginas de detalle existen en los dos modos y el `sitemap.xml` las lista también
en landing.

### Comprobado en este estado (sin tocar datos reales)

- `php -l` limpio y las **176 vistas compiladas** pasan `php -l`.
- **Con la web en su modo real («una sola página»)**: sin contenido, `/especialidades/terapia-de-ansiedad`
  da **404** y la tarjeta no enlaza; al escribirle contenido (dentro de una transacción que se deshace),
  la página responde **200** con un solo `h1` y su título, la tarjeta pasa a enlazar, la descripción aparece
  en la portada y la URL entra en el `sitemap.xml`. Al terminar, la especialidad volvió a quedar vacía.
- Portada, `/servicios/terapia-individual`, `/blog` y el panel siguen respondiendo; `/pedir-cita` responde
  301 hacia su ancla, que es lo correcto en este modo.
- Render de los 5 temas × 2 modos: **10/10**.

**Validada manualmente por la usuaria el 2026-09-24.** Escribió las ocho páginas y renombró las
especialidades para separarlas de los servicios.

---

## Deuda conocida y avisos para fases siguientes

1. ~~`redirectGuestsTo` pendiente~~ → **resuelto en la FASE 2**.
1b. ~~Incluir `sesion-navegador` en el layout~~ → **resuelto en la FASE 3**. Toda página nueva
   del panel debe extender `panel.layouts.app` para conservarlo.
2. `publico/provisional.blade.php` sigue siendo un marcador temporal hasta la FASE 16
   (`panel/provisional.blade.php` ya se eliminó en la FASE 3).
2b. ~~«Nueva cita» e inicio provisional~~ → **resuelto en la FASE 4**.
2d. ~~FASE 5: calendario sobre `DisponibilidadService` y el partial del formulario~~ → **resuelto en la FASE 5**
   (modal con `panel.citas._formulario`, mover con `CitaService::mover()`).
2e. ~~FASE 7: autocompletado de pacientes y enlaces a su ficha~~ → **resuelto en la FASE 7**
   (`api/pacientes/buscar`, enlace a la ficha desde el detalle de la cita y desde el calendario).
2f. **FASE 17**: la reserva pública debe usar `HuecoDisponible`, `DisponibilidadService::diasBloqueadosEnRango()`
   y `CitaService` (o su misma transacción con bloqueo).
2c. El modal de apariencia (`panel/parciales/modal-apariencia.blade.php`) solo informa; la FASE 14
   lo convierte en el selector real de claro/oscuro + color.
3. ~~Las plantillas de los temas~~ → **resueltas en la FASE 12**. La web pública en sus propias URLs, el
   `sitemap.xml`, el `robots.txt` y el JSON-LD son trabajo de la FASE 16; el formulario de reservas, de la F17.
4. Los `preview.jpg` de la pantalla de temas **siguen siendo los mockups esquemáticos** de la F0. Ahora que
   los temas se pueden ver de verdad, conviene sustituirlos por capturas reales de cada vista previa.
5. El paso 3 del **instalador** sigue usando `<textarea>` para «sobre mí» (no carga el CSS ni el JS del
   panel). La FASE 11 lo editará con `<x-panel.editor>` desde «Información pública».
6. ~~FASE 8: pestaña «Historia clínica» y sección del menú~~ → **resuelto en la FASE 8**.
7. ~~FASE 9: plantilla editable y PDF relleno~~ → **resuelto en la FASE 9**. `PdfService` queda disponible
   para cualquier otro PDF que haga falta más adelante.
8. **FASE 18**: el blog público usará `Articulo::publicados()`, `estado_visible`, `imagen_url` y las rutas
   `/blog/{slug}` y `/blog/categoria/{slug}` que ya se muestran como vista previa en el panel.
