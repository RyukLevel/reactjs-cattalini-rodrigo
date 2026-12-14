# Evaluación: SEO, profesionalismo y velocidad — ourfuture.com.ar

Fecha: 14/12/2026 · Tema OFI 2026 v2.1.0 · Medido con Lighthouse 12 sobre el sitio real (modo "Próximamente" activo, con acceso de vista previa).

## 1. Velocidad

| | Móvil antes | Móvil después | Escritorio antes | Escritorio después |
|---|---|---|---|---|
| Rendimiento | 83 | **98** | 92 | **97** |
| Accesibilidad | 100 | 100 | 100 | 100 |
| Buenas prácticas | 96 | **100** | 96 | **100** |
| SEO | 92 | 92* | 92 | 92* |
| Primer contenido (FCP) | 3,3 s | **1,7 s** | 1,2 s | **0,8 s** |
| Contenido principal (LCP) | 3,4 s | **2,1 s** | 1,3 s | **1,1 s** |
| Speed Index | 4,6 s | **2,7 s** | 1,5 s | **1,0 s** |

\* El único punto de SEO que falla es `robots.txt`: mientras el sitio está en "Próximamente", Hostinger responde esa dirección con la página de espera. Se corrige solo al publicar el sitio.

### Problemas corregidos
- **Google Fonts bloqueaba la carga** (~1,7 s en móvil). Ahora las tipografías se sirven desde el propio sitio, recortadas a los caracteres del español (21 KB + 2 KB) y precargadas.
- **Script de emojis de WordPress** y etiquetas sobrantes del `<head>`: eliminados.
- Sin errores en consola.

### Pendiente (desde el panel)
- Caché del navegador de LiteSpeed: ya está activa con 1 año (verificado: los archivos responden `max-age=31557600`).
- Al publicar el sitio, LiteSpeed empieza a cachear páginas: la respuesta del servidor bajará de ~500 ms.
- Imágenes destacadas de las novedades: subirlas en JPG/WebP de ~1200 px (hoy "Inscripciones 2027" usa Escudo.png).

## 2. SEO

### Agregado por el tema
- Meta description (inicio, novedades, categorías y cada entrada usa su extracto). Editable en *Personalizar → Datos del instituto → Descripción para Google y redes*.
- Vista previa al compartir en WhatsApp/Facebook (Open Graph) con imagen propia.
- Datos estructurados del instituto (EducationalOrganization/LocalBusiness) con dirección, teléfono, email y redes que se carguen en Personalizar.
- Ícono del sitio (escudo) si no se eligió otro.
- Ya estaba bien: `lang="es"`, canonical, sitemap (`/wp-sitemap.xml`), un solo H1, jerarquía de títulos.

### Para hacer
1. **Título del sitio**: en *Ajustes → Generales*, poner como descripción corta "Instituto de inglés en Barranqueras, Chaco". El título actual es largo y no menciona la ciudad.
2. **Borrar contenido de demostración** (entradas en latín, categoría "Guide", páginas de la plantilla anterior). Google lo indexa y resta seriedad.
3. Completar el **texto alternativo** de las imágenes destacadas.
4. Al publicar: dar de alta **Google Search Console**, enviar el sitemap y crear/actualizar el **Perfil de Empresa de Google** (Maps) con la misma dirección y teléfono.
5. Escribir novedades con regularidad (fechas de inscripción, resultados de exámenes, eventos).
6. Opcional: un plugin de SEO (Rank Math o Yoast). Si se instala, el tema le cede automáticamente las etiquetas.

## 3. Qué falta para que el sitio sea profesional

**Imprescindible antes de publicar**
- Teléfono/WhatsApp y email reales cargados en *Personalizar → Datos del instituto*.
- Eliminar páginas y entradas de demostración.
- Política de privacidad (Ley 25.326): creada como borrador en Páginas; completar titular y CUIT y publicar.
- Fotos reales del instituto, aulas y alumnos (con autorización) en lugar de solo íconos.

**Muy recomendable**
- Página de cada curso: edades, niveles, días y horarios, modalidad, materiales.
- Equipo docente con foto y formación.
- Testimonios de alumnos/familias y resultados de exámenes internacionales.
- Preguntas frecuentes (inscripción, cuotas, nivelación, certificados).
- Pasos claros de inscripción.
- Email con dominio propio (ej. info@ourfuture.com.ar).

**Complementos**
- Google Analytics o similar (y aviso de cookies si se agrega).
- Página 404 propia.
- Enlace al Instagram en el encabezado o en la sección de contacto.
