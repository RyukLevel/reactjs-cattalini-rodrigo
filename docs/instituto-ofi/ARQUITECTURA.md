# Instituto Ofi: plan de arquitectura digital

> **Borrador v0.3** · 13/12/2026
> Instituto de inglés en Barranqueras, Chaco, con más de 25 años de trayectoria. Prepara alumnos desde el nivel inicial (nivel 0) hasta exámenes internacionales.

## 1. Resumen

| Canal | Qué hacemos | Herramienta | Quién publica |
|---|---|---|---|
| **Web** | Diseño del sitio e información institucional | WordPress en Hostinger (dominio ya existente) | Vos, o me pedís contenido listo para publicar |
| **Canva** | Calendario de cumpleaños del mes, cumpleaños individuales y publicaciones informativas | Canva + planilla de cumpleaños | Vos (o yo, si se conecta Canva) |
| **Instagram** | Me pasás imagen + idea de texto y se publica | Instagram profesional + Meta Business Suite | Ver opciones en la sección 5 |
| **Bot WhatsApp** | Responde horarios, fechas, importes, direcciones, etc. | Base de conocimiento propia + WhatsApp | Separado de todo al principio |

```mermaid
flowchart LR
    P[(Planilla de<br/>cumpleaños)] --> C[Canva<br/>plantillas]
    C -->|imagen| IG[Instagram]
    C -->|imagen| W[WordPress<br/>web]
    K[(Base de conocimiento<br/>del bot)] --> B[Bot WhatsApp]
    W -. "más adelante" .-> K
    W -->|botón| B
    IG -->|link en bio| W
```

El bot arranca **aislado**, con su propia base de conocimiento. La línea punteada es la conexión futura: que también lea lo que se publica en la web.

---

## 2. Cómo trabajamos juntos

| Vos me pasás | Yo te devuelvo |
|---|---|
| Tema o novedad ("arrancan las inscripciones 2027") | Texto para la web + texto para Instagram + mensaje para WhatsApp |
| Imagen + idea de texto | Copy final para Instagram (texto, emojis, hashtags, llamado a la acción) y alt text |
| Lista de cumpleaños del mes | Planilla lista para Canva (creación masiva) + textos de saludo |
| Pedido de página nueva para la web | Estructura y contenido de la página, listos para pegar en el editor de WordPress |
| Datos actualizados (cuotas, horarios) | Base de conocimiento del bot actualizada |

---

## 3. Web (WordPress)

### 3.1 Situación actual: WordPress autoalojado en Hostinger
Al ser un WordPress instalado en un hosting propio (Hostinger), **se pueden instalar temas y plugins sin restricciones**. Se administra desde el panel de Hostinger (**hPanel**) y desde el escritorio de WordPress (`tudominio/wp-admin`).

**Antes de tocar el diseño, revisar en hPanel:**
- [ ] **Copia de seguridad**: descargar o generar un backup completo (archivos + base de datos) antes de cambiar el tema. Ver qué frecuencia de backups automáticos incluye el plan.
- [ ] **SSL (https)** activo en el dominio.
- [ ] **Versión de PHP** actualizada (8.1 o superior) y WordPress, tema y plugins al día.
- [ ] **Entorno de pruebas (staging)**: si el plan lo incluye, rediseñar ahí y publicar cuando esté listo, sin que la web real quede "en obra". Si no lo incluye, usar un plugin de modo mantenimiento mientras se trabaja.
- [ ] **Correo con el dominio**: ver si el plan incluye cuentas de email (`info@` / `secretaria@`). Sirven para la web, para Canva y para verificar el negocio en Meta (WhatsApp e Instagram).
- [ ] **Usuarios de WordPress**: que haya un usuario administrador a nombre del Instituto y, si alguien más carga contenido, con rol *Editor* (no administrador).

**Datos que me faltan:** qué tema usa hoy y si hay páginas o contenido publicado que haya que conservar. Con la URL del sitio puedo revisar lo que se ve públicamente.

### 3.2 Mapa del sitio propuesto

1. **Inicio**
   - Banner: "Más de 25 años enseñando inglés en Barranqueras"
   - Accesos rápidos: Cursos · Exámenes internacionales · Inscripciones · WhatsApp
   - Bloque de confianza: años de trayectoria, alumnos aprobados en exámenes, testimonios
   - Últimas novedades
2. **Nosotros**: historia (25+ años), equipo docente, metodología, instalaciones.
3. **Cursos**: una tarjeta o página por segmento:
   - Niños
   - Adolescentes
   - Adultos (desde nivel 0)
   - Clases particulares / apoyo escolar (si se ofrecen)
4. **Exámenes internacionales**: qué exámenes se preparan (p. ej. Cambridge English: A2 Key, B1 Preliminary, B2 First, C1 Advanced, u otros: **confirmar cuáles**), para qué sirve cada uno, edades, fechas de examen y resultados de alumnos.
5. **Inscripciones**: pasos, documentación, fechas, formulario de preinscripción y botón de WhatsApp.
6. **Novedades**: entradas de blog con las publicaciones informativas (las mismas de Instagram).
7. **Galería**: actos, entregas de certificados, eventos.
8. **Contacto**: dirección + Google Maps, horarios de secretaría, teléfono, email, redes.
9. **Preguntas frecuentes**.
10. **Política de privacidad**.

### 3.3 Diseño

- **Identidad**: tomar logo y colores actuales del Instituto. Si no hay manual de marca, lo definimos y queda cargado igual en WordPress y en Canva.
- **Tono**: cercano y profesional, con trayectoria pero actual. Guiños en inglés en los títulos ("Welcome!", "Our courses").
- **Tema sugerido**: un tema de bloques liviano y flexible (Twenty Twenty-Five, Kadence o Astra), editable desde el editor visual de WordPress.
- **Mobile primero**: la mayoría del tráfico va a llegar desde Instagram y WhatsApp, en el celular.

### 3.4 Plugins recomendados

| Función | Opción |
|---|---|
| Botón flotante de WhatsApp | Joinchat |
| Formulario de preinscripción / contacto | WPForms Lite o Contact Form 7 |
| SEO | Yoast SEO o Rank Math |
| Estadísticas | Site Kit by Google (Analytics + Search Console) |
| Copias de seguridad | UpdraftPlus |
| Seguridad | Wordfence |
| Velocidad / caché | LiteSpeed Cache (Hostinger usa servidores LiteSpeed; suele venir instalado) |
| Optimización de imágenes | La función de imágenes de LiteSpeed Cache (WebP) o Converter for Media |
| Modo mantenimiento (mientras se rediseña) | LightStart / WP Maintenance Mode |

Hostinger suele instalar sus propios plugins de ayuda. No hacen falta para este plan; se pueden dejar o desactivar. **Menos plugins = web más rápida y segura:** instalar solo los de esta lista y mantenerlos actualizados.

Fuera de WordPress: dar de alta o reclamar la ficha de **Google Business Profile** (Google Maps) con dirección, horarios, fotos y link a la web. Para un instituto local es lo que más consultas trae.

### 3.5 Publicar en WordPress desde acá (opcional, más adelante)
WordPress tiene una API que permite crear entradas y subir imágenes con una **contraseña de aplicación** (se genera en *Usuarios → Perfil*; en Hostinger funciona porque el sitio es autoalojado y tiene https). Lo ideal es crear un usuario aparte con rol *Autor* o *Editor* solo para esto, así se puede revocar sin afectar tu cuenta. Si más adelante querés que yo publique directo como borrador para que vos lo revises y apruebes, se configura esa credencial de forma segura en el entorno, sin pegarla en el chat. Mientras tanto, te entrego el contenido listo para pegar.

---

## 4. Canva

### 4.1 Plantillas a diseñar

| Plantilla | Formato | Uso |
|---|---|---|
| **Calendario de cumpleaños del mes** | Post 1080×1350 + Historia 1080×1920 | Primer día hábil de cada mes |
| **Cumpleaños individual** | Historia 1080×1920 (y opcional post 1080×1350) | El día del cumpleaños |
| **Informativo general** | Post 1080×1350 | Inscripciones, feriados, fechas de examen, eventos |
| **Informativo urgente** | Historia 1080×1920 | Suspensión de clases, cambios de último momento |
| **Logro / certificación** | Post 1080×1350 | Alumnos que aprobaron exámenes internacionales |
| **Imagen destacada para la web** | 1200×630 | Encabezado de cada novedad en WordPress |

Todas con la misma base: logo, paleta, tipografías y algún detalle en inglés ("Happy Birthday!", "Important notice", "Congratulations!").

### 4.2 Cumpleaños con creación masiva (*Bulk Create*)
Canva permite generar muchos diseños a partir de una planilla. Es una función de Canva Pro / Teams o de planes educativos: hay que confirmar qué plan tienen.

1. Plantilla de cumpleaños individual con campos `{nombre}`, `{fecha}` y `{curso}`.
2. Planilla del mes (CSV o Excel). Yo te la armo a partir de la lista que me pases.
3. Canva genera una imagen por alumno en un paso.

**Planilla base** (`cumpleanos.csv`):

```csv
nombre,fecha,curso,publicar_foto
Sofía M.,03/01,Kids 2,no
Juan P.,15/01,Teens 1,si
```

### 4.3 Cuidados con los datos de alumnos (muchos son menores)
- Usar **nombre e inicial del apellido**, nunca nombre completo junto a la foto de un menor.
- Publicar foto **solo con autorización escrita de uso de imagen** de madre, padre o tutor (columna `publicar_foto`). Sin autorización, el diseño va sin foto.
- Recomendación: sumar la autorización de imagen a la **ficha de inscripción 2027**.

### 4.4 ¿Puedo diseñar yo en Canva?
Hoy no tengo acceso a la cuenta de Canva. Hay dos caminos:
- **Vos diseñás** con las plantillas y yo te paso textos y planillas listas.
- **Conectar Canva** como conector en claude.ai (si está disponible para tu cuenta). Con eso podría generar diseños a partir de las plantillas para que vos los revises.

---

## 5. Instagram

**Flujo deseado:** me pasás imagen + texto → se publica.

### Opciones

| Opción | Cómo funciona | Esfuerzo | Recomendado para |
|---|---|---|---|
| **A. Yo redacto, vos publicás** | Me pasás imagen e idea; te devuelvo el texto final con hashtags; lo publicás o programás en Meta Business Suite | Nulo, se puede empezar hoy | **Arrancar ya** |
| **B. Publicación automática por API** | Con la API oficial de Instagram (Graph API), una cuenta profesional, una app de Meta y un token. La imagen tiene que estar en una URL pública: puede subirse a la biblioteca de medios de WordPress y publicarse desde ahí | Configuración técnica inicial | Cuando el volumen lo justifique |
| **C. Automatización no-code** | Make o Zapier: subís la imagen a una carpeta de Drive con el texto y se publica sola | Media, con costo mensual | Si querés independencia total |

### Configuración necesaria (para cualquier opción)
- [ ] Cuenta de Instagram en modo **profesional** (Empresa → Educación).
- [ ] Vinculada a una **Página de Facebook** del Instituto en el **Meta Business Portfolio**.
- [ ] Bio: "Instituto de inglés · +25 años · Barranqueras, Chaco · Desde nivel 0 hasta exámenes internacionales" + link a la web.
- [ ] Historias destacadas: Inscripciones · Cursos · Exámenes · Cumples · Ubicación.

### Formato de pedido sugerido (para pasarme cada publicación)
```
Imagen: [adjunta]
Tipo: post / historia / carrusel
Idea: "Abrimos inscripciones 2027, cupos limitados"
Fecha de publicación: 15/02
Llamado a la acción: escribir por WhatsApp
```

---

## 6. Bot de WhatsApp

### 6.1 Enfoque: separado primero, conectado después

```mermaid
flowchart LR
    E1["Etapa 1<br/>Base de conocimiento<br/>+ WhatsApp Business App"] --> E2["Etapa 2<br/>Bot con menú<br/>(API oficial)"] --> E3["Etapa 3<br/>Bot con IA<br/>conectado a la web"]
```

| Etapa | Qué es | Requisitos | Costo |
|---|---|---|---|
| **1. Base + respuestas rápidas** | Armamos la base de conocimiento (horarios, fechas, importes, direcciones). En la app WhatsApp Business se cargan el mensaje de bienvenida, el de ausencia y respuestas rápidas (`/horarios`, `/cuotas`, `/direccion`) | Celular con WhatsApp Business | $0 |
| **2. Bot con menú** | Menú automático: *1) Cursos y horarios · 2) Cuotas e inscripción · 3) Exámenes internacionales · 4) Dirección · 5) Hablar con secretaría* | API oficial de WhatsApp vía plataforma (Botmaker, Wati, ManyChat…) o desarrollo propio; verificación del negocio en Meta | Abono de la plataforma + mensajes de Meta |
| **3. Bot con IA** | Entiende preguntas en lenguaje libre ("¿mi hijo de 8 años en qué curso entra?") y responde **solo** con la base de conocimiento; si no sabe, deriva a secretaría | Etapa 2 + servicio propio con un modelo de IA | Uso de la API de IA (bajo para este volumen) |

### 6.2 Qué significa que el bot "aprenda más"
El bot no aprende solo. "Aprender" significa:
1. **Ampliar la base de conocimiento**: sumar datos nuevos o conectarla a la web para que tome novedades y páginas automáticamente.
2. **Revisar las preguntas sin respuesta**: el bot registra lo que no supo contestar; cada tanto lo revisamos y agregamos la respuesta a la base.

Así se mantiene el control: el bot nunca inventa importes ni fechas.

### 6.3 Reglas importantes
- **Importes con fecha de vigencia**: en Argentina las cuotas cambian seguido. Cada importe lleva "vigente desde" y alguien responsable de actualizarlo.
- **Siempre una salida a una persona** ("Hablar con secretaría").
- **Número**: idealmente una línea dedicada del Instituto. Si en la etapa 2 se quiere usar el mismo número de hoy, verificar si Meta permite usarlo a la vez en la app y en la API para ese número.
- **Nada de herramientas no oficiales** (whatsapp-web.js, Baileys, etc.): WhatsApp puede bloquear el número.
- **Privacidad (Ley 25.326)**: el bot guarda teléfonos y consultas, así que se informa en la política de privacidad.

### 6.4 Plantilla de la base de conocimiento
Este archivo es el corazón del bot y lo podemos empezar a completar ya. Sirve igual para las respuestas rápidas de la etapa 1.

```markdown
# Base de conocimiento: Instituto Ofi
Última actualización: __/__/____ · Responsable: ________

## Institución
- Nombre: Instituto Ofi
- Trayectoria: más de 25 años
- Dirección: ________, Barranqueras, Chaco
- Cómo llegar / referencias: ________
- Google Maps: ________
- Teléfono / WhatsApp: ________
- Email: ________
- Web: ________
- Instagram: @________

## Horarios de secretaría
- Lunes a viernes: __:__ a __:__
- Sábados: ________

## Ciclo lectivo 2027
- Inscripciones: desde __/__ hasta __/__
- Inicio de clases: __/__
- Receso de invierno: __/__ al __/__
- Fin de clases: __/__

## Cursos
| Curso | Edad / perfil | Días y horarios | Duración clase |
|---|---|---|---|
| Kids 1 | 6-7 años | ________ | ________ |
| ... | | | |
| Adultos inicial (nivel 0) | +18 | ________ | ________ |

## Exámenes internacionales
| Examen | Nivel | Edad sugerida | Fecha de examen | Fecha límite de inscripción | Arancel |
|---|---|---|---|---|---|
| ________ | | | | | |

## Importes (vigentes desde __/__/____)
- Matrícula: $________
- Cuota mensual por curso: ________
- Descuentos (hermanos, pago anticipado, etc.): ________
- Medios de pago: ________
- Vencimiento de cuota / recargo: ________

## Inscripción
- Requisitos y documentación: ________
- Pasos: ________
- ¿Hay prueba de nivel? ________

## Preguntas frecuentes
- ¿Desde qué edad pueden empezar? ________
- ¿Qué pasa si falto a una clase? ________
- ¿Dan certificado? ________
- ¿Hay clases particulares? ________
- ¿Puedo empezar a mitad de año? ________

## Derivación a secretaría
- Mensaje: "Te comunico con secretaría, te responden en el horario de atención."
```

---

## 7. Calendario de contenido sugerido

| Momento | Contenido |
|---|---|
| **Cada mes (día 1)** | Calendario de cumpleaños del mes |
| **Cada día con cumpleaños** | Historia individual |
| **Diciembre – febrero** | Inscripciones abiertas, cursos para cada edad, nivel 0 para adultos |
| **Marzo** | Inicio de clases, bienvenida |
| **Según fechas de examen** | Inscripción a exámenes internacionales, preparación, resultados y felicitaciones |
| **Fechas especiales** | Día del Maestro (11/09), Día del Estudiante (21/09), Halloween y Thanksgiving como contenido cultural en inglés |
| **Cierre de año** | Acto o entrega de certificados, galería |
| **Todo el año** | Tips de inglés ("Word of the week"), testimonios, la historia de los 25+ años |

Cada publicación informativa importante va también a **Novedades** en la web.

---

## 8. Hoja de ruta

| Paso | Tarea | Depende de |
|---|---|---|
| **1** | Completar la base de conocimiento (sección 6.4) | Datos del Instituto |
| **2** | Cargar respuestas rápidas y bienvenida en WhatsApp Business | Paso 1 |
| **3** | Definir identidad (logo, colores, tipografías) | Logo actual |
| **4** | Plantillas de Canva: cumpleaños mensual, individual e informativo | Paso 3 |
| **5** | Instagram profesional + Página de Facebook + Meta Business Portfolio | Accesos |
| **6** | Diseño de la web en WordPress: mapa del sitio, páginas y contenido | Paso 3 + datos del paso 1 |
| **7** | Google Business Profile | Dirección y horarios |
| **8** | Evaluar publicación automática en Instagram (opción B o C) | Paso 5 |
| **9** | Bot etapa 2 (menú) | Verificación de Meta |
| **10** | Bot etapa 3 (IA + conexión con la web) | Paso 9 |

Los pasos 1-2, 3-4 y 5 pueden avanzar en paralelo.

---

## 9. Lo que necesito de vos

- [ ] **Web**: URL del sitio, tema actual y qué contenido hay que conservar. Plan de Hostinger contratado (para saber si incluye staging, backups y correo).
- [ ] **Marca**: logo en la mejor calidad disponible (ideal SVG o PNG con fondo transparente) y colores actuales.
- [ ] **Cursos**: lista de cursos y niveles con edades y horarios.
- [ ] **Exámenes**: cuáles preparan (Cambridge, Trinity, TOEFL, IELTS…) y en qué fechas se rinden.
- [ ] **Importes 2027**: matrícula, cuotas, aranceles de examen y medios de pago.
- [ ] **Dirección y horarios** de secretaría.
- [ ] **Cumpleaños**: lista de alumnos con fecha y curso, y quién tiene autorización de imagen.
- [ ] **Canva**: ¿qué plan tienen? (gratis, Pro, Teams)
- [ ] **Instagram**: usuario actual y si ya es cuenta profesional.
- [ ] **WhatsApp**: ¿el número actual ya usa WhatsApp Business?
- [ ] **Las 10-15 preguntas que más se repiten** hoy por WhatsApp.
