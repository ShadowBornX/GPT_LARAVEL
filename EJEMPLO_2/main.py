from chatbot import Chatbot

API_KEY = "TU_API_KEY_AQUI"  # Reemplaza con tu clave de API
bot = Chatbot(api_key=API_KEY)

print("Chatbot con historial de conversación. Escribe 'salir' para terminar.")

while True:
    mensaje = input("Tú: ")
    if mensaje.lower() in ["salir", "exit"]:
        print("Chat finalizado.")
        break

    respuesta = bot.enviar_mensaje(mensaje)
    print("IA:", respuesta)
