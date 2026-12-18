# Bot de WhatsApp · Instituto Ofi (Our Future Institute)

Borrador v0.2 · Texto del bot: **respuestas fijas, sin IA**.
Regla de oro: todo lo que dice `PENDIENTE` lo completa el instituto. Nunca se inventa un dato.

## 0. Cómo se usa este archivo

- Cada **bloque** de la sección 5 es un mensaje que el bot envía.
- Los datos se escriben **una sola vez** en la sección 1 y se reutilizan en los mensajes.
- Los mensajes que cambian con el calendario (receso, inscripción, costos) se activan con los interruptores de la sección 2.
- Formato WhatsApp: `*negrita*`, `_cursiva_`. Cada mensaje corto: ideal menos de 600 caracteres.

## 1. Datos del instituto (única fuente de verdad)

| Dato | Valor |
|---|---|
| Nombre | Our Future Institute (Instituto Ofi) |
| Trayectoria | Más de 25 años |
| Dirección | Av. Laprida 5298, Barranqueras, Chaco |
| Referencias para llegar | PENDIENTE |
| Mapa | https://www.google.com/maps?q=Av.+Laprida+5298+Barranqueras+Chaco (confirmar que ubica bien el instituto) |
| Horario de secretaría | 17 a 20 hs (desde febrero 2027) |
| Web | ourfuture.com.ar |
| Instagram | PENDIENTE |
| Email | PENDIENTE |

## 2. Interruptores (lo que cambia a lo largo del año)

| Interruptor | Valor actual | Qué activa |
|---|---|---|
| Receso | **SÍ** (hasta febrero 2027) | SÍ = se agrega el aviso de receso a la bienvenida y se usa el mensaje de receso en "Hablar con una persona" |
| Estado de inscripciones | **ANTES** | ANTES = mensaje 2A / DESPUÉS = mensaje 2B |
| Apertura de inscripciones | Febrero 2027 (día exacto: PENDIENTE) | Se usa en el mensaje 2A |
| Costos vigentes desde | PENDIENTE | Se usa en el mensaje 2B |

## 3. Datos para los mensajes

**Cursos (mensaje 1).** No se publican edades por curso ni horarios: el curso se determina una vez inscripto el alumno. Solo se informa que se puede empezar **desde los 6 años**, desde el nivel 0 hasta exámenes internacionales.

**Exámenes (mensaje 3).** Cambridge y Oxford. Detalle (cuáles, niveles, fechas): PENDIENTE.

**Requisitos de inscripción (mensaje 2).**
- Fotocopia de DNI.
- Importe de la inscripción (monto: PENDIENTE).
- ¿Prueba de nivel?: PENDIENTE
- Autorización de uso de imagen: PENDIENTE (se recomienda incluirla en la ficha)

**Costos (solo si el interruptor de inscripción está en DESPUÉS).**

| Concepto | Importe |
|---|---|
| Inscripción | PENDIENTE |
| Cuota mensual | PENDIENTE |
| Medios de pago | PENDIENTE |

## 4. Aviso de receso

Si el interruptor "Receso" está en SÍ, el bot agrega esta línea a la bienvenida:

> 🏖️ El instituto está de receso hasta febrero de 2027. Podés dejar tu consulta y te respondemos cuando volvamos.

## 5. Mensajes del bot

### Bienvenida (se envía al primer mensaje de la persona)

```
¡Hola! 👋 Soy el asistente de *Our Future Institute*, el instituto de inglés de Barranqueras con más de 25 años de trayectoria.

🏖️ El instituto está de receso hasta febrero de 2027, pero te puedo adelantar información.

Elegí una opción escribiendo el número:

1️⃣ Cursos
2️⃣ Inscripción y requisitos
3️⃣ Exámenes internacionales
4️⃣ Dirección y horarios
5️⃣ Hablar con una persona
```

### Mensaje 1 · Cursos

```
Enseñamos inglés desde el *nivel 0* hasta la preparación de *exámenes internacionales*.

Podés empezar *desde los 6 años*. El curso y el horario se definen al momento de inscribirse, según el nivel de cada alumno.

Escribí *0* para volver al menú o *5* para hablar con una persona.
```

### Mensaje 2A · Inscripción (interruptor en ANTES)

```
Las inscripciones 2027 todavía no están abiertas. 📅

Comienzan en *febrero de 2027*. A partir de ahí podés escribirnos y te pasamos los costos y cupos.

Para inscribirte vas a necesitar:
• Fotocopia de DNI
• El importe de la inscripción

Escribí *0* para volver al menú o *5* para hablar con una persona.
```

### Mensaje 2B · Inscripción (interruptor en DESPUÉS)

```
Inscripciones abiertas ✅

*Para inscribirte*, presentate en el instituto con:
• Fotocopia de DNI
• Importe de la inscripción: PENDIENTE

*Costos* (vigentes desde PENDIENTE):
• Cuota mensual: PENDIENTE
• Medios de pago: PENDIENTE

Escribí *5* si querés que una persona te acompañe, o *0* para volver al menú.
```

### Mensaje 3 · Exámenes internacionales

```
Preparamos a nuestros alumnos para exámenes internacionales de *Cambridge* y *Oxford*.

Para conocer niveles, fechas y aranceles, escribí *5* y una persona te informa. Escribí *0* para volver al menú.
```

### Mensaje 4 · Dirección y horarios

```
📍 *Dónde estamos*
Av. Laprida 5298, Barranqueras, Chaco
Mapa: https://www.google.com/maps?q=Av.+Laprida+5298+Barranqueras+Chaco

🕒 *Horario de secretaría*
17 a 20 hs (desde febrero de 2027)

Escribí *0* para volver al menú.
```

### Mensaje 5 · Hablar con una persona (con receso)

```
Dejanos tu consulta en un solo mensaje y te respondemos apenas volvamos. 🙌

El instituto está de receso hasta febrero de 2027. Desde entonces atendemos de 17 a 20 hs.
```

### Mensaje 5 · Hablar con una persona (sin receso)

```
Perfecto, te paso con secretaría. 🙌
Atendemos de 17 a 20 hs. Contanos tu consulta en un solo mensaje así te respondemos más rápido.
```

### Mensaje cuando no entiende

```
No logré entender tu mensaje 😅
Escribí el *número* de la opción que buscás (1 a 5), o *5* para hablar con una persona.
```

## 6. Preguntas frecuentes reales (completar con las de la secretaría)

Cada una se convierte en una respuesta fija o en una palabra clave del bot.

1. PENDIENTE
2. PENDIENTE
3. PENDIENTE
