from openai import OpenAI

# Inicializa el cliente
client = OpenAI(api_key="TU_API_KEY_AQUI")  # Reemplaza con tu clave de API

# Función para consultar a ChatGPT
def consultar_chatgpt(mensaje):
    respuesta = client.chat.completions.create(
        model="gpt-3.5-turbo",  # o "gpt-4"
        messages=[
            {"role": "system", "content": "Eres un asistente amigable y útil. Exerto en detectar si un numero es primo"},
            {"role": "user", "content": mensaje}
        ]
    )
    return respuesta.choices[0].message.content

# Función principal del chatbot
def chatbot_con_api():
    print("Chatbot con inteligencia de ChatGPT")
    while True:
        mensaje = input("Tú: ")
        if mensaje.lower() in ['salir', 'exit']:
            break
        respuesta = consultar_chatgpt(mensaje)
        print("IA:", respuesta)

# Ejecutar el chatbot
chatbot_con_api()
