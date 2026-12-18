# Formulario de preinscripción · Our Future Institute

Se arma en **Google Forms** (gratis): forms.google.com, con la cuenta del instituto. Tiempo estimado: 5 a 10 minutos.
Su objetivo es uno solo: **no perderle la pista a nadie que se interese**. No es la inscripción formal (esa se hace en el instituto con DNI e importe).

## Paso 1 · Crear el formulario

1. Entrá a forms.google.com → **Formulario en blanco**.
2. **Título:** `Preinscripción 2027 · Our Future Institute`
3. **Descripción** (pegar tal cual):

```
Dejanos tus datos y te contactamos apenas abramos las inscripciones, en febrero de 2027. Esto no es una inscripción formal: es para que no te pierdas la información.

Our Future Institute · Av. Laprida 5298, Barranqueras, Chaco.
```

## Paso 2 · Preguntas (en este orden)

| # | Pregunta (texto exacto) | Tipo | ¿Obligatoria? | Configuración |
|---|---|---|---|---|
| 1 | Nombre y apellido | Respuesta corta | Sí | Si es para un menor, poné el nombre del adulto responsable. |
| 2 | Teléfono de WhatsApp | Respuesta corta | Sí | ⋮ → Validación de respuesta → *Expresión regular* → *Coincide con* → `^[0-9]{10}$`. Mensaje de error: "Escribí 10 números, con código de área y sin 0 ni 15. Ejemplo: 3625123456." |
| 3 | Correo electrónico | Respuesta corta | Sí | ⋮ → Validación de respuesta → *Texto* → *Correo electrónico*. Mensaje de error: "Revisá el correo: tiene que ser algo como nombre@mail.com." |
| 4 | Edad de la persona que quiere cursar | Respuesta corta | Sí | ⋮ → Validación de respuesta → *Número* → *Entre* 3 y 99. Mensaje de error: "Escribí la edad en números, por ejemplo 12." |
| 5 | ¿Qué te interesa? | Casillas de verificación | No | Opciones: `Curso de inglés` · `Examen internacional (Cambridge / Oxford)` · `Clases particulares` · `Todavía no lo sé` |
| 6 | ¿Cómo nos conociste? | Desplegable | No | Opciones: `Instagram` · `Facebook` · `Web` · `Recomendación` · `Pasé por el instituto` · `Otro` |
| 7 | Autorización de datos | Casilla de verificación | Sí | Opción única: `Acepto que Our Future Institute use estos datos solo para contactarme por la inscripción.` |

Las preguntas 5 y 6 son opcionales a propósito, para no cansar a quien completa. La 6 se conecta con las métricas: sabés qué canal trae más gente.

> **Importante:** la validación no viene activada. Hay que prenderla pregunta por pregunta desde los tres puntos (⋮) de cada una, abajo a la derecha. Solo funciona en preguntas de *Respuesta corta* o *Párrafo*.
> Si no aparece esa opción, alternativa para la edad: *Desplegable* con rangos (`6 a 8`, `9 a 12`, `13 a 17`, `18 o más`).

## Paso 3 · Mensaje de confirmación

En **Configuración → Presentación → Mensaje de confirmación** (pegar tal cual):

```
¡Gracias! 🎉 Recibimos tus datos. Apenas abramos las inscripciones, en febrero de 2027, te contactamos. Si querés, guardá nuestro WhatsApp: https://wa.me/5493625144491
```

Opciones recomendadas en esa misma pantalla:
- Desactivar "Mostrar enlace para enviar otra respuesta".
- Activar "Limitar a 1 respuesta" **solo si** pedís inicio de sesión de Google. No conviene: aleja a quien no tiene cuenta. Dejarlo desactivado.

## Paso 4 · Que las respuestas lleguen a una planilla

1. Pestaña **Respuestas** → ícono de **Google Sheets** → *Crear una hoja de cálculo nueva*.
2. Nombre sugerido: `Preinscripciones 2027 · Ofi`.
3. Activar **notificaciones por correo** (Respuestas → ⋮ → *Recibir notificaciones por correo electrónico*). Así sabés cuando llega alguien nuevo.

## Paso 5 · Obtener el link y usarlo

1. Botón **Enviar** → ícono de link → tildar **Acortar URL** → Copiar.
2. Reemplazar `[LINK DEL FORMULARIO]` en el mensaje de Meta (Facebook / Instagram) y en el de WhatsApp.
3. Probar: abrir el link desde el celular, completarlo con un dato de prueba y verificar que aparece en la planilla. Después borrar esa fila.

## Paso 6 · Uso del formulario cuando abran las inscripciones

- Contactar a cada persona de la planilla por WhatsApp (los atajos `/inscripciones`, `/requisitos` y `/costos` ya cubren eso).
- Agregar una columna a la planilla: `Contactado (sí/no)` y `Se inscribió (sí/no)`. Se conecta con `seguimiento-consultas.xlsx`.

## Datos personales (Ley 25.326)

- La pregunta 7 deja constancia del consentimiento.
- Si la preinscripción es de un menor, lo completa un adulto responsable.
- Los datos se guardan en la cuenta de Google del instituto: restringir quién tiene acceso a la planilla.
- La política de privacidad de la web debe mencionar que se recolectan estos datos y para qué. Es un pendiente de la web.
