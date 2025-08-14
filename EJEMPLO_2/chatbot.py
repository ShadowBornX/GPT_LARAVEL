from openai import OpenAI

class Chatbot:
    def __init__(self, api_key):
        self.client = OpenAI(api_key=api_key)
        self.historial = [
            {"role": "system", "content": "Eres un asistente amigable y útil. Experto en examenes de estres y psicología."}
        ]

    def enviar_mensaje(self, mensaje_usuario):
        # Agregar mensaje del usuario al historial
        self.historial.append({"role": "user", "content": mensaje_usuario})

        # Enviar la conversación completa al modelo
        respuesta = self.client.chat.completions.create(
            model="gpt-3.5-turbo",
            messages=self.historial
        )

        # Obtener respuesta del asistente
        mensaje_ia = respuesta.choices[0].message.content

        # Guardar respuesta de la IA en el historial
        self.historial.append({"role": "assistant", "content": mensaje_ia})

        return mensaje_ia
