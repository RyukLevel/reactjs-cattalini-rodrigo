# Respuestas rápidas · WhatsApp Business (Instituto Ofi)

Borrador v0.1. Cómo se cargan en el celular: WhatsApp Business → Más opciones (⋮) → Herramientas para la empresa → **Respuestas rápidas** → Añadir.

- **Atajo**: lo que escribe la persona que atiende. Se escribe `/` seguido del atajo (ej. `/costos`).
- **Mensaje**: el texto completo que se pega. Copiarlo tal cual está en el recuadro.
- Todo lo que dice `PENDIENTE` hay que completar **antes** de cargarlo. Si falta un dato, no cargar ese atajo todavía.
- Los datos salen de `base-conocimiento.md`. Si un dato cambia, se corrige en los dos lados.

## Mensajes automáticos (se configuran en Herramientas para la empresa)

### Mensaje de ausencia (activar mientras el instituto esté en receso)

```
¡Hola! 👋 Gracias por escribir a *Our Future Institute*.

🏖️ Estamos de receso hasta *febrero de 2027*.

Dejanos tu consulta en un mensaje y te respondemos apenas volvamos. A partir de febrero atendemos de *17 a 20 hs*.
```

### Mensaje de bienvenida (activar cuando el instituto vuelva)

```
¡Hola! 👋 Soy parte del equipo de *Our Future Institute*, instituto de inglés de Barranqueras con más de 25 años de trayectoria.

Contanos qué querés saber:
• Inscripciones
• Costos
• Requisitos
• Cursos y edades
• Exámenes internacionales
• Dirección y horarios
• Clases de apoyo

En breve te respondemos. 🙌
```

## Respuestas rápidas

| Atajo | Se usa cuando preguntan por |
|---|---|
| `/inscripciones` | Cuándo y cómo inscribirse |
| `/costos` | Cuánto sale |
| `/requisitos` | Qué hay que presentar |
| `/cursos` | Qué cursos hay y desde qué edad |
| `/examenes` | Cambridge y Oxford |
| `/apoyo` | Clases particulares (por hora) |
| `/direccion` | Dónde queda |
| `/horarios` | Horario de atención |
| `/receso` | Si el instituto está cerrado |
| `/gracias` | Cierre de la conversación |

### `/inscripciones`

> Cambiar este texto cuando abran las inscripciones (ver nota al final).

```
Las inscripciones 2027 comienzan en *febrero de 2027*. 📅

Para inscribirte vas a necesitar:
• Fotocopia de DNI
• El importe de la inscripción

Si querés, te cuento los requisitos o los cursos. ¡Escribinos!
```

### `/costos`

> No cargar hasta tener los importes. Mientras tanto, usar este texto:

```
Los valores 2027 los informamos al abrir las inscripciones, en *febrero*. 🙌
Escribinos a partir de ese momento y te pasamos el detalle.
```

> Cuando estén los importes, reemplazar por:

```
💰 *Valores vigentes desde PENDIENTE*
• Inscripción: PENDIENTE
• Cuota mensual: PENDIENTE
• Medios de pago: PENDIENTE
```

### `/requisitos`

```
Para inscribirte tenés que presentarte en el instituto con:
• Fotocopia de *DNI*
• El *importe de la inscripción*

Dirección: Av. Laprida 5298, Barranqueras. Atendemos de 17 a 20 hs.
```

### `/cursos`

```
Enseñamos inglés desde el *nivel 0* hasta la preparación de *exámenes internacionales*.

Se puede empezar *desde los 6 años*. El curso y el horario se definen al momento de inscribirse, según el nivel de cada alumno. 🎓
```

### `/examenes`

```
Preparamos para exámenes internacionales de *Cambridge* y *Oxford*.

Si querés saber niveles, fechas o aranceles, contanos la edad y el nivel del alumno y te informamos. 📚
```

> Completar el detalle de niveles y fechas cuando esté definido.

### `/apoyo`

```
Ofrecemos *clases particulares de inglés*, por hora. 📖

El horario se coordina con cada alumno según su disponibilidad. Contanos la edad y qué necesita reforzar y armamos la propuesta.
```

> Cuando se defina el valor, agregar al final: `💰 Valor por hora: PENDIENTE (vigente desde PENDIENTE)`.

### `/direccion`

```
📍 *Our Future Institute*
Av. Laprida 5298, Barranqueras, Chaco
https://www.google.com/maps?q=Av.+Laprida+5298+Barranqueras+Chaco
```

### `/horarios`

```
🕒 Atendemos de *17 a 20 hs*, desde febrero de 2027.
```

### `/receso`

```
El instituto está de receso hasta *febrero de 2027*. 🏖️
Dejanos tu consulta y te respondemos apenas volvamos.
```

### `/gracias`

```
¡Gracias por escribirnos! Cualquier duda, acá estamos. 😊
*Our Future Institute*
```

## Métricas: cómo medir las consultas

**Qué mide la app por sí sola** (Herramientas para la empresa → *Estadísticas*): mensajes enviados, entregados, leídos y recibidos. Sirve para ver el movimiento general, pero **no dice de qué tema consultan ni cuántas veces se usó cada atajo**.

**Para saber de qué consultan, usamos etiquetas.** Es una función gratuita de la app: se le pone una etiqueta de color a cada chat.

| Etiqueta | Se usa cuando la consulta es sobre |
|---|---|
| Inscripción | Cuándo y cómo inscribirse |
| Costos | Cuánto sale |
| Cursos | Cursos y edades |
| Exámenes | Cambridge y Oxford |
| Apoyo | Clases particulares |
| Ubicación | Dirección y horarios |
| Inscripto | La persona ya se inscribió |
| Web | Llegó desde el botón de la web |

Una persona puede tener más de una etiqueta. Al terminar la semana, se filtran los chats por etiqueta y se cuenta cuántos hay.

**Registro semanal.** Una planilla simple (Google Sheets o Excel), una fila por semana:

| Semana | Consultas nuevas | Inscripción | Costos | Cursos | Exámenes | Apoyo | Ubicación | Se inscribieron | Desde la web |
|---|---|---|---|---|---|---|---|---|---|
| 01/02 | | | | | | | | | |

Con 4 o 5 semanas ya se ve qué preguntan más, cuántas consultas terminan en inscripción y si conviene sumar o cambiar atajos.

**Medir la web.** Para saber cuántos llegan desde la web, el botón de WhatsApp del sitio puede abrir el chat con un texto ya escrito, por ejemplo "Hola, vengo de la web". Ese texto permite etiquetar *Web* de inmediato. Si más adelante querés contar cuántos hacen clic en el botón, se puede registrar con Google Analytics (el plan ya contemplaba Site Kit). Ese cambio lo hago en el tema de WordPress y lo vemos aparte.

## Qué actualizar cuando cambie el calendario

| Cuándo | Qué hacer |
|---|---|
| Vuelta del receso (febrero) | Desactivar el mensaje de ausencia por receso. Activar la bienvenida. Revisar `/horarios` y `/receso`. |
| Abren las inscripciones | Editar `/inscripciones` (decir "ya están abiertas") y `/costos` (cargar importes). |
| Cierran las inscripciones | Editar `/inscripciones` con la fecha de cierre o la lista de espera. |
| Cambian los importes | Editar `/costos` y la fecha "vigente desde". |

## Pendientes antes de cargar todo

- [ ] Importe de la inscripción y cuotas
- [ ] Día exacto de apertura de inscripciones
- [ ] Detalle de exámenes Cambridge y Oxford (niveles y fechas)
- [ ] Valor por hora de las clases particulares
- [ ] Referencias para llegar al instituto (opcional)
