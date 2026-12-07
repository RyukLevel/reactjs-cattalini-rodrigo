# Instituto Ofi: plan de arquitectura digital

> Estado: **borrador v0.1** (07/12/2026). Documento de trabajo para decidir qué necesitamos antes de construir.

## 1. Objetivo

Armar un ecosistema digital simple, barato de mantener y administrable por personas no técnicas, con cuatro piezas:

| Pieza | Rol | Quién la usa a diario |
|---|---|---|
| **Canva** | Fábrica de diseños (posts, historias, banners, flyers) | Comunicación / dirección |
| **Web** | Información oficial e imágenes: la "fuente de verdad" | Público, familias, alumnos |
| **Instagram** | Difusión de imágenes institucionales | Comunicación |
| **Bot de WhatsApp** | Responder consultas frecuentes y derivar a una persona | Público, secretaría |

Idea central: **se diseña una vez en Canva, se publica en Instagram y en la web, y el bot responde con la misma información que tiene la web.**

## 2. Diagrama general

```mermaid
flowchart LR
    subgraph Base["Cuentas base (a nombre del Instituto)"]
        G[Email institucional<br/>+ dominio]
        M[Meta Business Portfolio]
    end

    C[Canva<br/>Brand Kit + plantillas] -->|exporta / programa| IG[Instagram<br/>cuenta profesional]
    C -->|exporta imágenes| W[Web<br/>institutoofi.com.ar]
    D[(Contenido central<br/>cursos, horarios, FAQ)] --> W
    D --> B[Bot WhatsApp]
    IG -->|link en bio| W
    W -->|botón WhatsApp| B
    B -->|"hablar con una persona"| S[Secretaría]
    M --- IG
    M --- B
    G --- C
    G --- M
```

## 3. Cuentas base (fase 0, lo primero de todo)

Todo debe quedar **a nombre del Instituto**, no de una persona, para no perder accesos si alguien se va.

- [ ] **Dominio**: p. ej. `institutoofi.com.ar` (se registra en [nic.ar](https://nic.ar), pide CUIT/CUIL del titular) o `.com`/`.edu.ar` según corresponda. `.edu.ar` es solo para instituciones educativas reconocidas: confirmar si aplica.
- [ ] **Email institucional**: `info@`, `secretaria@`, `comunicacion@`. Opciones: Google Workspace (Google ofrece *Workspace for Education* gratis para instituciones elegibles), Zoho Mail (tiene plan gratuito) o el correo del hosting.
- [ ] **Gestor de contraseñas compartido** (Bitwarden, 1Password) y **verificación en dos pasos** en todas las cuentas.
- [ ] **Meta Business Portfolio** (ex Business Manager): agrupa la Página de Facebook, Instagram y WhatsApp. Es necesario para programar publicaciones, para la API de WhatsApp y para verificar el negocio. Tener a mano: razón social, CUIT, domicilio, teléfono y web.
- [ ] **Página de Facebook** del Instituto (aunque no se use mucho, Meta la necesita para vincular Instagram y WhatsApp).
- [ ] **Google Business Profile** (ficha en Google Maps) apuntando a la web y al WhatsApp.

## 4. Canva

**Para qué:** que cualquier persona del equipo produzca piezas con la identidad del Instituto sin depender de un diseñador.

Qué configurar:
- **Plan**: verificar si el Instituto califica para *Canva for Education* (gratis para escuelas primarias/secundarias y docentes) o *Canva for Nonprofits* (gratis para ONG). Si no, *Canva Pro / Teams* (pago). El Brand Kit y la programación en redes requieren plan pago o uno de esos programas.
- **Brand Kit**: logo (versiones color, blanco, negro), paleta, tipografías.
- **Plantillas base**:
  - Post feed Instagram: 1080 × 1350 (4:5)
  - Historia / Reel: 1080 × 1920 (9:16)
  - Banner web (hero): 1920 × 800 aprox.
  - Imagen para compartir en WhatsApp / redes (Open Graph): 1200 × 630
  - Flyer A4 para imprimir
- **Carpetas**: `01 Marca` · `02 Plantillas` · `03 Instagram/AAAA-MM` · `04 Web` · `05 Impresos`.
- **Planificador de contenido** de Canva o Meta Business Suite para programar publicaciones en Instagram.

## 5. Web

**Para qué:** información oficial (quiénes somos, oferta, inscripciones, contacto) y galería/novedades.

### Secciones mínimas (MVP)
1. **Inicio**: banner, propuesta breve, accesos rápidos.
2. **Nosotros**: historia, equipo, misión.
3. **Oferta / Cursos / Niveles**: una ficha por curso (descripción, duración, horarios, requisitos).
4. **Inscripciones**: pasos, fechas, documentación, formulario o link.
5. **Novedades + Galería**: imágenes institucionales (las mismas que salen de Canva / Instagram).
6. **Contacto**: dirección + mapa, horarios, email, **botón de WhatsApp** (`https://wa.me/549XXXXXXXXXX`).
7. **Preguntas frecuentes**: la misma base que usará el bot.
8. **Política de privacidad**.

### Opciones técnicas

| Opción | Pros | Contras | Costo |
|---|---|---|---|
| **A. React + Vite estático** (lo que ya sabemos usar en este repo) | Control total, reutilizamos conocimiento, hosting gratis | Cada cambio de texto pasa por código, salvo que sumemos un CMS | Hosting $0 (Netlify / Vercel / Cloudflare Pages) + dominio |
| **B. Astro + CMS liviano (Decap CMS o similar)** | Muy rápido y bueno para SEO; panel web para que secretaría edite novedades y cursos sin tocar código | Algo nuevo para aprender | $0 + dominio |
| **C. Constructor (Canva Sites, Wix, WordPress.com)** | Lo arma cualquiera, sin código | Menos control, plantillas genéricas, costo mensual, difícil de integrar con el bot | Plan mensual |

**Recomendación:** **B** si el contenido lo van a actualizar personas no técnicas (lo más probable). **A** si el equipo técnico se encarga de todo y queremos ir rápido con lo conocido. En ambos casos el contenido (cursos, horarios, FAQ) vive en archivos `JSON`/`Markdown` dentro del repo, y **el bot lee ese mismo contenido**: una sola fuente de verdad.

### Complementos
- **Analítica**: Google Analytics 4 (gratis) o Plausible / Umami (más simples y respetuosos de la privacidad).
- **SEO básico**: títulos y descripciones por página, `sitemap.xml`, imagen Open Graph, alta en Google Search Console.
- **Imágenes**: exportar desde Canva y optimizar a WebP (ideal < 300 KB por imagen).
- **Feed de Instagram en la web** (opcional): la API "Basic Display" de Instagram fue discontinuada en diciembre de 2024. Hoy se hace con la Instagram Graph API (requiere cuenta profesional) o con un widget de terceros. Alternativa más simple: publicar la misma imagen en "Novedades".

## 6. Instagram

- Convertir a **cuenta profesional** (tipo *Empresa*) y **vincularla a la Página de Facebook** dentro del Meta Business Portfolio.
- **Bio**: qué es el Instituto, ubicación, link a la web (o a una página `/links` propia en la web en lugar de Linktree).
- **Highlights**: Inscripciones · Cursos · Eventos · Ubicación · FAQ.
- **Programación**: Meta Business Suite (gratis) o el planificador de Canva.
- **Calendario editorial sugerido**: 2-3 posts por semana y historias frecuentes, con pilares de contenido (vida institucional, oferta académica, logros, fechas clave, inscripciones).
- **Respuesta automática a mensajes directos**: Meta Business Suite permite respuestas automáticas y preguntas frecuentes en los DM, y puede derivar a WhatsApp.

## 7. Bot de WhatsApp

Es la pieza con más decisiones. Hay tres niveles, y conviene **avanzar por etapas**:

### Nivel 1: WhatsApp Business App (gratis, inmediato)
- Mensaje de bienvenida, mensaje de ausencia, respuestas rápidas, etiquetas, catálogo (sirve para mostrar cursos).
- **No es un bot real**: no tiene menú con opciones ni lógica, pero cubre bastante al principio.

### Nivel 2: Bot con plataforma no-code sobre la API oficial
- Plataformas (BSP) como Botmaker, Wati, ManyChat, Respond.io, Twilio o 360dialog.
- Menú: *1) Cursos y horarios · 2) Inscripciones · 3) Costos · 4) Ubicación · 5) Hablar con una persona*.
- Bandeja compartida para que varias personas de secretaría atiendan el mismo número.
- Costo: abono mensual de la plataforma + lo que cobra Meta por mensaje.

### Nivel 3: Bot propio sobre WhatsApp Cloud API (Meta, directo)
- Un servicio propio (Node.js) que recibe los mensajes por *webhook* y responde.
- Usa el **mismo contenido de la web** (cursos, FAQ) y opcionalmente un modelo de IA para entender preguntas en lenguaje natural, siempre con derivación a una persona.
- Hosting del servicio: Cloud Run, Render, Railway o funciones serverless (Vercel / Netlify / Cloudflare Workers).
- Más flexible y barato a escala, pero requiere mantenimiento técnico.

### Requisitos de la API oficial (niveles 2 y 3)
- **Meta Business Portfolio verificado** (CUIT, documentación, web con datos que coincidan).
- **Número de teléfono**: idealmente una línea dedicada del Instituto. Meta hoy permite en algunos casos usar el mismo número en la app y en la API ("coexistencia"); hay que confirmar disponibilidad y condiciones al momento de configurarlo.
- **Plantillas de mensaje aprobadas por Meta** para escribirle primero a alguien (recordatorios, avisos). Responder dentro de las 24 h desde el último mensaje de la persona no requiere plantilla.
- **Precios**: Meta cobra por mensaje de plantilla según la categoría (marketing, utilidad, autenticación) y el país; responder consultas que inicia la persona es gratis. Revisar la tabla vigente de Meta para Argentina antes de presupuestar.

**No usar** librerías no oficiales (whatsapp-web.js, Baileys, etc.) para un número institucional: violan los términos de WhatsApp y el número puede ser bloqueado.

### Flujo base del bot

```mermaid
flowchart TD
    A[Mensaje entrante] --> B{¿Horario de atención?}
    B -- Sí/No --> C[Saludo + menú]
    C --> D[Cursos y horarios]
    C --> E[Inscripciones]
    C --> F[Costos]
    C --> G[Ubicación y contacto]
    C --> H[Hablar con una persona]
    D & E & F & G --> I{¿Resolvió?}
    I -- No --> H
    H --> J[Notificación a secretaría<br/>o bandeja compartida]
```

## 8. Flujo de trabajo del contenido

1. Se define el tema en el **calendario editorial**.
2. Se diseña en **Canva** con plantilla y Brand Kit.
3. Se programa en **Instagram** (Canva o Meta Business Suite).
4. Si es información relevante (inscripción, evento, nuevo curso), se carga también en la **web** (Novedades o ficha del curso).
5. Si cambia un dato (horario, fecha, requisito), se actualiza **solo en el contenido central** y la web y el bot quedan sincronizados.

## 9. Aspectos legales y de cuidado

- **Ley 25.326 (Protección de Datos Personales)**: política de privacidad en la web; el bot y los formularios guardan datos personales (nombre, teléfono), así que hay que decir para qué se usan.
- **Imágenes de alumnos**: obtener **autorización escrita de uso de imagen**, y de madres, padres o tutores en el caso de menores, antes de publicar en web o Instagram. Definir qué no se publica (nombres completos junto a fotos de menores, uniformes con datos, etc.).
- **Derechos de imágenes y tipografías**: usar los recursos con licencia de Canva o fotos propias.

## 10. Hoja de ruta propuesta

| Fase | Contenido | Resultado |
|---|---|---|
| **0. Fundamentos** | Dominio, email, gestor de contraseñas, Meta Business Portfolio, Página de Facebook, relevar marca | Cuentas a nombre del Instituto |
| **1. Marca + Instagram** | Canva (plan + Brand Kit + plantillas), Instagram profesional, calendario editorial | Publicando con identidad consistente |
| **2. Web MVP** | Secciones mínimas, contenido central (cursos/FAQ), deploy, Analytics, Search Console, Google Business Profile | Web online con dominio propio |
| **3. WhatsApp nivel 1** | WhatsApp Business App con bienvenida, ausencia y respuestas rápidas; botón en la web y link en Instagram | Atención ordenada sin desarrollo |
| **4. Bot (nivel 2 o 3)** | Verificación de Meta, elección de plataforma o desarrollo propio, menú + derivación | Bot respondiendo FAQ 24/7 |
| **5. Mejoras** | IA en el bot, formulario de inscripción conectado, métricas, feed de IG en la web | Optimización |

Las fases 1, 2 y 3 pueden avanzar en paralelo una vez cerrada la fase 0.

## 11. Qué necesitamos reunir (checklist de insumos)

- [ ] Logo en buena calidad (idealmente vectorial: SVG / AI / PDF) y, si existe, manual de marca
- [ ] Colores y tipografías institucionales
- [ ] Textos: historia, misión, oferta (cursos/niveles), horarios, requisitos de inscripción, costos (si se publican)
- [ ] Lista de las 15-20 preguntas más frecuentes que hoy llegan por WhatsApp o teléfono (es la base del bot)
- [ ] Fotos institucionales con autorización de uso
- [ ] Datos legales: razón social, CUIT, domicilio (para dominio y verificación de Meta)
- [ ] Número de teléfono que se usará para WhatsApp
- [ ] Accesos actuales: ¿ya existe Instagram, Facebook, dominio o email?
- [ ] Responsables: quién diseña, quién publica, quién atiende WhatsApp, quién mantiene la web

## 12. Preguntas abiertas para decidir

1. ¿Qué tipo de institución es el Instituto Ofi (nivel educativo, cursos, terciario, ONG)? Define si accedemos a Canva for Education / Nonprofits, Workspace for Education y dominio `.edu.ar`.
2. ¿Ya existen cuentas (Instagram, Facebook, dominio, email)? ¿A nombre de quién están?
3. ¿Quién va a actualizar la web: el equipo técnico o personal administrativo? Define la opción A o B.
4. ¿Cuántas consultas por WhatsApp llegan por día y cuántas personas las atienden? Define el nivel de bot.
5. ¿Presupuesto mensual disponible para herramientas (Canva, plataforma de bot, mensajes de Meta)?
6. ¿Dónde vive el código? Este repositorio tiene un proyecto anterior (tienda de consolas del curso de React); propongo **crear un repositorio nuevo** para la web del Instituto (p. ej. `instituto-ofi-web`) y dejar este documento como punto de partida.
