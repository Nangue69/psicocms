# PsicoCMS

Un gestor de contenidos para psicólogas y psicólogos que trabajan por su cuenta. Resuelve el
día a día entero de una consulta: la web pública que te trae pacientes y el panel privado donde
gestionas citas, fichas, historias clínicas y todo lo que se publica.

Está pensado para alguien que **no es informático**. No hay que tocar ficheros de configuración
ni saber qué es una base de datos: un asistente lo deja instalado en cinco pasos y a partir de
ahí todo se hace desde el panel.

---

## Qué hace

### La web pública

- **Portada, sobre mí, servicios, especialidades, precios, blog, preguntas frecuentes y contacto.**
- **Cinco temas visuales** a elegir, cada uno en dos formatos: una sola página larga con scroll, o
  varias páginas navegables. Se cambia con un clic y se puede previsualizar antes.
- **Reserva de citas en tres pasos**: el paciente elige modalidad (online o en consulta), día y hora
  sobre un calendario que solo ofrece huecos reales, y deja su nombre y su teléfono. Recibe la
  confirmación con un botón para añadir la cita a Google Calendar o descargarla en `.ics`.
- **Blog** con artículos paginados, categorías, artículos relacionados y botones de compartir.
- Botones de llamar, WhatsApp y email siempre a mano, con barra flotante en el móvil.
- **SEO cuidado**: títulos y descripciones por página, Open Graph, datos estructurados
  (`Person`, `MedicalBusiness`, `FAQPage`, `BlogPosting`), `sitemap.xml` y `robots.txt` propios.

### El panel privado

- **Citas**: listado con filtros y calendario tipo agenda, con arrastrar y soltar.
- **Disponibilidad**: duración de las sesiones, descanso entre ellas, franja horaria y una rejilla
  semanal donde marcas tus huecos a golpe de clic. Configuración independiente para online y
  presencial. Modo vacaciones y periodos de vacaciones por fechas.
- **Pacientes**: ficha completa; quien reserva desde la web se da de alta solo. El teléfono es el
  identificador, así que `+34 600 11 22 33` y `600112233` son siempre la misma persona.
- **Historias clínicas**: anotación por sesión con editor de texto y adjuntos (fotos y PDF).
- **Documentos**: plantilla de consentimiento informado editable y descarga en PDF con los datos
  del paciente ya rellenos.
- **Blog, preguntas frecuentes, servicios, especialidades y precios**, cada uno con su gestión.
- **Imágenes, frases públicas, redes sociales y secciones activables**: casi todo lo que se ve en
  la web se puede cambiar o apagar sin tocar código.
- **Buscador general** que mira a la vez en pacientes, citas, historias, artículos y servicios.
- **Apariencia del panel**: claro u oscuro y ocho colores principales, guardado en tu cuenta.
- **Ayuda** integrada: un manual en lenguaje llano, sección por sección.

---

## Cómo está hecho

| | |
|---|---|
| Backend | PHP 8.2+ · Laravel 12 |
| Base de datos | MySQL o MariaDB |
| Frontend | HTML5, CSS3 y JavaScript nativos |
| Dependencias de frontend | Ninguna: **sin npm, sin Vite, sin frameworks de JS** |

Los únicos paquetes de terceros son [DomPDF](https://github.com/barryvdh/laravel-dompdf) para los
PDF y, ya descargados en `public/vendor/`, [Font Awesome](https://fontawesome.com),
[Jodit](https://xdsoft.net/jodit/) (editor de texto) y [FullCalendar](https://fullcalendar.io)
(calendario del panel).

Las hojas de estilo están separadas por zonas y **ningún módulo define colores sueltos**: todo sale
de variables, que es lo que permite cambiar el tema del panel o de la web sin tocar nada más.

---

## Instalación

**Necesitas:** PHP 8.2 o superior con las extensiones `gd`, `zip`, `intl` y `exif`; MySQL o
MariaDB; y [Composer](https://getcomposer.org).

```bash
git clone <la-url-de-este-repositorio>
cd psicocms
composer install
php artisan serve --port=8000
```

Abre `http://127.0.0.1:8000` y el **asistente de instalación** se encarga del resto:

1. **Base de datos** — pones los datos de conexión y él crea la base de datos, escribe el `.env`
   y monta las tablas.
2. **Tu cuenta** — nombre, email, teléfono y contraseña. Con esos tres datos entrarás al panel.
3. **Tu información** — eslogan, nº de colegiada, contacto, servicios, especialidades y precios.
4. **Tu foto.**
5. **Tu tema visual.**

Al terminar aterrizas en el panel, en `/panel-psicologa`.

### Para probarlo con datos de ejemplo

```bash
php artisan psicocms:datos-prueba      # pacientes, citas y artículos de muestra
php artisan psicocms:datos-prueba --borrar
```

---

## Seguridad

Esto gestiona **datos de salud**, así que hay decisiones que no son opcionales:

- **Las historias clínicas y sus adjuntos viven fuera de la carpeta pública**, en
  `storage/app/privado/`. Se sirven solo a través de un controlador que comprueba la sesión: pegar
  la dirección de un adjunto sin haber entrado devuelve el formulario de acceso, nunca el fichero.
- **La contraseña se guarda con bcrypt**, no cifrada: ni con acceso a la base de datos se puede leer.
- **El acceso pide tres datos** (email, teléfono y contraseña) y está limitado a cinco intentos por
  minuto. El mensaje de error nunca dice cuál de los tres ha fallado.
- **La contraseña del correo se guarda cifrada** y solo se descifra en el momento de enviar.
- **Los enlaces a los `.ics` de una cita van firmados y caducan en dos horas**, para que nadie pueda
  descargar la cita de otra persona cambiando el número de la dirección.
- **Las reservas se validan dentro de una transacción con bloqueo**: dos personas no pueden quedarse
  con el mismo hueco, por simultáneas que sean.
- Todo el HTML que llega del editor se limpia antes de guardarlo.

**Al desplegar en un servidor**, dos cosas importantes:

1. Que el servidor sirva **únicamente la carpeta `public/`**. Si expones la raíz del proyecto, las
   historias clínicas quedan al alcance de cualquiera.
2. Que exista `storage/app/instalado.lock`. Sin él, `/instalacion` queda abierto y cualquiera
   podría reinstalar el sistema y crearse la cuenta de administración.

---

## Estructura

```
psicocms/
├── app/
│   ├── Http/Controllers/   Instalacion · Auth · Panel · Publico
│   ├── Services/           La lógica de verdad: disponibilidad, citas, temas, imágenes,
│   │                       contenido, correo, buscador, PDF, historias, blog
│   ├── Support/            Catálogos y utilidades: páginas, secciones, frases, teléfono…
│   └── Models/
├── resources/views/
│   ├── panel/              El panel privado
│   └── themes/             Los temas: _compartido (layouts, secciones, parciales) + 5 skins
├── public/
│   ├── css/panel/ · css/publico/ · js/
│   ├── themes/{tema}/css/  Cada tema solo redefine variables
│   └── img/                Imágenes de ejemplo (ver CREDITOS.md)
└── storage/app/privado/    Historias clínicas. Nunca accesible desde internet
```

Dos piezas concentran la lógica delicada y conviene conocerlas antes de tocar nada:

- **`DisponibilidadService`** es la única fuente de verdad sobre qué huecos existen. El formulario
  público, el alta manual, el calendario y el panel preguntan todos aquí. No se recalcula en ningún
  otro sitio, a propósito.
- **`CitaService`** guarda las citas con su transacción y su bloqueo, venga la cita de donde venga.

### Documentación del proyecto

En la raíz hay tres ficheros que cuentan cómo se construyó esto:

- **`plan-implementacion.md`** — el plan completo, con las desviaciones que se aplicaron en cada fase
  y por qué.
- **`project-map.md`** — el estado real del sistema: módulos, rutas, servicios, decisiones técnicas
  y deuda conocida.
- **`tareas.md`** — el avance fase a fase.

---

## Créditos

- Las **fotos de ejemplo** son de [Unsplash](https://unsplash.com) y están pensadas para
  sustituirse desde el panel. El detalle de cada una, en
  [`psicocms/public/img/CREDITOS.md`](psicocms/public/img/CREDITOS.md).
- El **diseño de la web pública** partió de una maqueta de referencia de
  [Víctor Robles Web](https://victorroblesweb.es), que **no se incluye en este repositorio** por ser
  material suyo. La aplicación no la necesita: los cinco temas están reescritos desde cero sobre
  variables CSS propias.
- La carpeta **`dashboard-design/`** son los bocetos en los que se inspiró el panel.

---

## Licencia

[MIT](LICENSE). Puedes usarlo, modificarlo y montar tu propia consulta con él.

La licencia cubre **el código de PsicoCMS**, no el material de terceros citado arriba, que se rige
por sus propias condiciones.
