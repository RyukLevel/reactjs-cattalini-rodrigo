# Bot de WhatsApp · Instituto Ofi (Our Future Institute)

Borrador v0.1 · Texto del bot: **respuestas fijas, sin IA**.
Regla de oro: todo lo que dice `PENDIENTE` lo completa el instituto. Nunca se inventa un dato.

## 0. Cómo se usa este archivo

- Cada **bloque** de abajo es un mensaje que el bot envía.
- Los datos se escriben **una sola vez** en la sección 1 y se reutilizan en los mensajes.
- Los mensajes de **inscripción y costos** tienen dos versiones (ANTES / DESPUÉS). Se activa la que corresponda cambiando el interruptor de la sección 2.
- Formato WhatsApp: `*negrita*`, `_cursiva_`. Cada mensaje corto: ideal menos de 600 caracteres.

## 1. Datos del instituto (única fuente de verdad)

| Dato | Valor |
|---|---|
| Nombre | Our Future Institute (Instituto Ofi) |
| Trayectoria | Más de 25 años |
| Ciudad | Barranqueras, Chaco |
| Dirección | PENDIENTE |
| Referencias para llegar | PENDIENTE |
| Link de Google Maps | PENDIENTE |
| Horario de secretaría | PENDIENTE |
| Web | ourfuture.com.ar |
| Instagram | PENDIENTE |
| Email | PENDIENTE |

## 2. Interruptores (lo que cambia a lo largo del año)

| Interruptor | Valor actual | Qué activa |
|---|---|---|
| Estado de inscripciones | **ANTES** | ANTES = mensaje 2A / DESPUÉS = mensaje 2B |
| Fecha de apertura de inscripciones | PENDIENTE (__/__/2027) | Se usa en el mensaje 2A |
| Costos vigentes desde | PENDIENTE | Se usa en el mensaje 2B |

## 3. Cursos y edades (para el mensaje 1)

| Segmento | Edades | Niveles | Días y horarios |
|---|---|---|---|
| Niños | PENDIENTE | PENDIENTE | PENDIENTE |
| Adolescentes | PENDIENTE | PENDIENTE | PENDIENTE |
| Adultos (desde nivel 0) | PENDIENTE | PENDIENTE | PENDIENTE |
| Preparación de exámenes internacionales | PENDIENTE | PENDIENTE | PENDIENTE |

Costos (se usan solo si el interruptor está en DESPUÉS):

| Concepto | Importe |
|---|---|
| Matrícula | PENDIENTE |
| Cuota mensual niños | PENDIENTE |
| Cuota mensual adolescentes | PENDIENTE |
| Cuota mensual adultos | PENDIENTE |
| Medios de pago | PENDIENTE |

## 4. Requisitos de inscripción (para el mensaje 2)

- Documentación: PENDIENTE
- Pasos: PENDIENTE
- ¿Hay prueba de nivel?: PENDIENTE
- Autorización de uso de imagen: PENDIENTE (se recomienda incluirla en la ficha)

## 5. Mensajes del bot

### Bienvenida (se envía al primer mensaje de la persona)

```
¡Hola! 👋 Soy el asistente de *Our Future Institute*, el instituto de inglés de Barranqueras con más de 25 años de trayectoria.

Elegí una opción escribiendo el número:

1️⃣ Cursos y edades
2️⃣ Inscripción y requisitos
3️⃣ Exámenes internacionales
4️⃣ Dirección y horarios
5️⃣ Hablar con una persona
```

### Mensaje 1 · Cursos y edades

```
Tenemos cursos para todas las edades, desde el nivel 0 hasta exámenes internacionales:

👧 *Niños*: PENDIENTE
🧑 *Adolescentes*: PENDIENTE
👩 *Adultos* (desde nivel 0): PENDIENTE

Días y horarios: PENDIENTE

Escribí *0* para volver al menú o *5* para hablar con una persona.
```

### Mensaje 2A · Inscripción (interruptor en ANTES)

```
Las inscripciones 2027 todavía no están abiertas. 📅

Comienzan el *PENDIENTE (fecha)*. A partir de ese día podés escribirnos y te pasamos los requisitos, costos y cupos.

Escribí *0* para volver al menú o *5* para hablar con una persona.
```

### Mensaje 2B · Inscripción (interruptor en DESPUÉS)

```
Inscripciones abiertas ✅

*Requisitos*: PENDIENTE
*Pasos*: PENDIENTE

*Costos* (vigentes desde PENDIENTE):
• Matrícula: PENDIENTE
• Cuota mensual: PENDIENTE
• Medios de pago: PENDIENTE

Escribí *5* si querés que una persona te acompañe en la inscripción, o *0* para volver al menú.
```

### Mensaje 3 · Exámenes internacionales

```
Preparamos a nuestros alumnos para exámenes internacionales: PENDIENTE (cuáles).

Fechas de examen e inscripción: PENDIENTE

Escribí *5* para consultar con una persona, o *0* para volver al menú.
```

### Mensaje 4 · Dirección y horarios

```
📍 *Dónde estamos*
PENDIENTE (dirección), Barranqueras, Chaco
Referencia: PENDIENTE
Mapa: PENDIENTE

🕒 *Horario de secretaría*
PENDIENTE

Escribí *0* para volver al menú.
```

### Mensaje 5 · Hablar con una persona

```
Perfecto, te paso con secretaría. 🙌
Te responden en el horario de atención: PENDIENTE.

Mientras tanto, podés contarnos tu consulta en un solo mensaje así te responden más rápido.
```

### Mensaje cuando no entiende

```
No logré entender tu mensaje 😅
Escribí el *número* de la opción que buscás (1 a 5), o *5* para hablar con una persona.
```

### Mensaje fuera de horario (opcional)

```
Gracias por escribir a *Our Future Institute*. En este momento la secretaría no está atendiendo.
Horario: PENDIENTE. Te respondemos apenas volvamos. 🙌
```

## 6. Preguntas frecuentes reales (completar con las de la secretaría)

Cada una se convierte en una respuesta fija o en una palabra clave del bot.

1. PENDIENTE
2. PENDIENTE
3. PENDIENTE
