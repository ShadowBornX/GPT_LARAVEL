# Chatbot con OpenAI API (Historial de Conversación)

Este proyecto implementa un chatbot en Python que utiliza la API de **OpenAI** y el modelo **ChatGPT** para mantener una conversación con historial, actuando como un experto en exámenes de estrés y psicología.

## 🚀 Características
- Conversa con ChatGPT desde la terminal.
- El asistente tiene un historial de conversación, lo que le permite recordar interacciones previas.
- Está configurado para actuar como un experto en exámenes de estrés y psicología.
- Posibilidad de detener la conversación escribiendo `salir` o `exit`.
- Fácil de configurar y ejecutar.

## 📋 Requisitos
- Python 3.10 o superior.
- Una clave de API de OpenAI válida.
- Dependencia: `openai`

## 📦 Instalación
1. **Instalar dependencias**
   ```bash
   pip install -r requirements.txt

2. **Configurar clave de API**

 - Abre el archivo main.py.
 - Reemplaza:
   **client = OpenAI(api_key="TU_API_KEY_AQUI")**
 - por tu clave real de API obtenida en OpenAI Dashboard.

## ▶️ Uso

1. **Ejecuta el chatbot en la terminal**
    ```bash
    python main.py

2. **Comienza a interactuar con el chatbot**

    Chatbot con historial de conversación. Escribe 'salir' para terminar.
    Tú: Hola, ¿qué tal?
    IA: Hola, estoy aquí para ayudarte. Soy experto en temas de estrés y psicología. ¿En qué puedo asistirte hoy?
    Tú: ¿Cómo puedo manejar el estrés en el trabajo?
    IA: El manejo del estrés en el trabajo implica varias estrategias...
    Tú: salir
    Chat finalizado.

## 📂 Estructura del proyecto
chatbot/
├── main.py             # Script principal
├── requirements.txt    # Dependencias del proyecto
└── README.md           # Documentación