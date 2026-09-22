# Prompts — PsicoCMS

Registro ordenado de los prompts del usuario.

---

## Prompt 1 — 2026-09-21

```
Crea un plan de implementación detallado para que un agente de ia (claude code con claude sonnet)
sea capaz de desarrollar el proyecto y todas las funcionalidades descritas en el fichero @CLAUDE.md
Por ahora no crees codigo, solo crea el plan de implementación completo.
```

**Resultado:** se analizó `tema-visual-base/` y `dashboard-design/`, se cerraron 4 decisiones
técnicas con el usuario (motor de temas común + 5 skins, FullCalendar 6, instalador web completo,
assets estáticos sin Vite) y se generó `plan-implementacion.md` con 19 fases (F0 + las 18 de
`CLAUDE.md`), modelo de datos completo, convenciones transversales y plan de verificación.
Se crearon además `tareas.md` y `prompts.md`. No se escribió código.

---

## Prompt 2 — 2026-09-21

```
Procede a hacer la FASE 1.

Contexto:
- Especificacioon en @CLAUDE.md (fuente de verdad funcional)
- Plan de implementacion en @plan-implementacion.md (orden de ejecucion obligatoria)
- Estado actual del sistema en @project-map.md (fuente de verdad de estado real)
- Debes seguir el plan de implementacion estrictamente, sin replantearlo.

Jerarquia de conflicto:
1. @CLAUDE.md (que construir)
2. @plan-implementacion (como construirlo)
3. @project-map.md (estado actual del sistema)

Reglas de ejecucion:
- Consulta primero @project-map.md antes de empezar cualquier tarea.
- Ejecuta las tareas en orden exacto, sin saltarte ninguna.
- No entres en modo de planificacion, analisis global ni rediseño.
- No realices pruebas tu mismo: implementa y avisame cuando esté listo para validar.
- Solo pregunta si existe un bloqueo tecnico real que impida continuar.

Reglas SDD obligatorias:
- Despues de cada cambio relevante, actualiza @project-map.md con:
- cambios realizados
- nuevos modulos / rutas / entidades
- decisiones tecnicas tomadas
- impacto en el sistema

Control de consistencia:
- No inventes estado en @project-map.md
- Si hay discrepancia entre código y mapa, el codigo tiene prioridad y el map debe correjirse.

Alcance:
- Manten los cambios dentro de la fase actual.
- No modifiques funcionalidades fuera del scope de la fase que estamos desarrollando,
  salvo dependencia directa.

Salida esperada:
- Marca cada sub-tarea como completada.
- Al finalizar la fase:
    - resume lo implementado
    - sincroniza completamente @project-map.md con el estado real del sistema
    - marca la fase como completada (en el map, en las tareas y en el plan de implementacion)
```

**Nota de ejecución:** `project-map.md` indicaba "Fase completada: ninguna / Siguiente: FASE 0".
La FASE 0 (andamiaje) es dependencia directa de la FASE 1, así que se ejecuta primero.

**Bloqueo técnico detectado al arrancar:** la máquina no tenía entorno PHP en Windows
(`php`, `composer` y `mysql` no estaban en el PATH). WSL (kali-linux) sí tiene PHP 8.4.16 y
Composer 2.9.5, pero le faltan `pdo_mysql`, `dom/xml` y `gd`, y `sudo` pide contraseña.

**Resuelto:** se instaló XAMPP 8.2 (PHP 8.2.12) con winget y Composer 2.10.3, y se activaron
`gd`, `zip`, `intl` y `exif` en `php.ini`. Se detectó además que ya existía un **MySQL 8.0.43**
como servicio de Windows ocupando el 3306 (estaba en `C:\Program Files\MySQL\`, por eso no
apareció en la primera búsqueda); es el que se usará. La contraseña de `root` la introduce la
usuaria en el paso 1 del asistente, así que no hizo falta pedirla para poder continuar.

**Resultado:** completadas la FASE 0 (andamiaje) y la FASE 1 (asistente de instalación).
Detalle completo en `project-map.md`.

---

## Prompt 3 — 2026-09-21

```
Me sale esto y no me deja seguir: Hay un archivo de entorno configurado, pero la inyección de
variables de entorno en la terminal está desactivada. Active "python.terminal.useEnvFile" para
usar variables de entorno de archivos .env en las terminales. como hago para activarlo?
```

**Resultado:** aviso de la extensión de Python de VS Code, sin relación con el proyecto. Se explicó
que no hace falta activarlo y que el instalador se usa desde el navegador.

---

## Prompt 4 — 2026-09-21

```
Desde el navegador me da este error: [...] No se han podido preparar las tablas: SQLSTATE[42S01]:
Base table or view already exists: 1050 Table 'cache' already exists [...]
```

**Causa:** `php artisan serve` reinicia el servidor cuando cambia el `.env`. El paso 1 escribía el
`.env` antes de migrar, así que el reinicio cortaba las migraciones a mitad y dejaba tablas creadas
sin registrar (`migrations` y `cache`, vacías). Al reintentar chocaba con ellas.

**Corrección:** el paso 1 ahora migra con la conexión en memoria y escribe el `.env` al final (y solo
si cambia). Además detecta si la base elegida ya tiene tablas y ofrece una casilla para vaciarla
con `migrate:fresh`, sin borrar nada sin consentimiento.

---

## Prompt 5 — 2026-09-21

```
Apareció esto: Paso 2 de 5 40% Crea tu cuenta de acceso [...] Relleno y sigo?
```

**Resultado:** confirmado que el paso 1 funcionó; explicación de los pasos restantes.

---

## Prompt 6 — 2026-09-21

```
asta aquí me dejö seguir. Supongo que ahora viene la siguiente fase.
```

**Resultado:** verificada la instalación en base de datos y rutas. FASE 1 marcada como validada.

---

## Prompt 7 — 2026-09-21

```
Procede a hacer la FASE 2 con la misma especificación:
[mismo bloque de contexto, jerarquía de conflicto, reglas de ejecución, reglas SDD, control de
consistencia, alcance y salida esperada que el Prompt 2]
```

**Resultado:** FASE 2 implementada: login en `/acceso-psicologa` con los tres datos obligatorios,
«Mantener la sesión iniciada», límite de 5 intentos por minuto con cuenta atrás, cierre de sesión
y `/panel-psicologa` protegido. Pendiente de validación manual. Detalle en `project-map.md`.

---

## Prompt 8 — 2026-09-21 (Correcciones 1, `fixes.md`)

```
## Correcciones 1
- El punto número 3. "Falla 5 veces seguidas: el botón se bloquea y muestra una cuenta atrás de 60
  segundos. Desde el tercer fallo te avisa de los intentos que te quedan." no se bloquea con 5
  intentos y no se muestra ninguna cuenta atras de 60 segundos. Tampoco avisa nada desde el tercer fallo.
- Por otro lado, en el punto 5. "«Mantener la sesión iniciada»: Sin marcarla, al cerrar el navegador
  entero y volver a abrirlo te pedirá entrar otra vez. Marcándola, seguirás dentro.", Marcando la
  casilla o no, siempre sim sales del navegador y entras de nuevo estas dentro con la sesion iniciada.

Procede a corregir / arreglar / mejorar los problemas "Correciones 1", detallados en el fichero @fixes.md
Hazlo con mucho cuidado y no rompas funcionalidades ya existentes y no toques código que no tenga
que ver con los arreglos que estás tratando.
```

**Nota:** el `fixes.md` del disco solo contenía el texto de plantilla; se trabajó con el texto del prompt.

**Resultado:**
1. Límite de intentos: contador por IP (antes email + IP, que se reiniciaba al cambiar el email),
   los fallos de formato cuentan, aviso desde el primer fallo y bloqueo de 60 s completos con cuenta
   atrás en el 5º fallo.
2. Sesión: el servidor ya lo hacía bien (cookie sin caducidad, sin `remember_web_*`), pero Edge
   seguía vivo en segundo plano. Nuevo script `sesion-navegador.js` que cierra la sesión no
   recordada al reabrir el navegador.

---

## Prompt 9 — 2026-09-22

```
Procede a hacer la FASE 3. Toma en cuenta eso del layout apuntado en project-map.md
[mismo bloque de contexto, jerarquía de conflicto, reglas de ejecución, reglas SDD, control de
consistencia, alcance y salida esperada que el Prompt 2]
```

**Resultado:** FASE 3 implementada: layout del panel con el parcial `sesion-navegador` en el
`<head>` (deuda resuelta), menú lateral con grupos desplegables y responsive, barra superior,
18 componentes Blade, 7 scripts, página de inicio provisional, 22 secciones «En construcción» y
guía de componentes en local. Pendiente de validación visual. Detalle en `project-map.md`.

---

## Prompt 10 — 2026-09-22

```
como hago para validar el login de la fase 2?
```

**Resultado:** guía paso a paso para validar el acceso (FASE 2 + Correcciones 1).

---

## Prompt 11 — 2026-09-22

```
estoy un poco confuso en cuanto a este paso: Pulsa tu avatar y luego Cerrar sesión. Después escribe a mano http://127.0.0.1:8000/panel-psicologa. [...] puedes explicarmelo mejor?
```

**Resultado:** explicación detallada del paso 6 de la validación del acceso.

---

## Prompt 12 — 2026-09-22

```
Entonces todo esta correcto. En cuanto al panel de la fase 3, a mi entender se ve muy bien.
No he visto nada que se tenga que corregir.
```

**Resultado:** FASE 2 y FASE 3 marcadas como validadas en `tareas.md` y `project-map.md`.

---

## Prompt 13 — 2026-09-22

```
Si, podemos empezar a usar el Git
```

**Resultado:** repositorio git creado en la raíz del proyecto (rama `master`), con `.gitignore` raíz y
protección explícita de `storage/app/privado/`. Primer commit `6dd0fd2` con las fases 0 a 3. Se
comprobó antes que no entran el `.env`, `vendor/`, la foto subida, el candado ni datos clínicos.
