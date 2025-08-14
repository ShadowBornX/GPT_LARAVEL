# Chatbot con OpenAI API (Detección de Números Primos)

Este proyecto implementa un chatbot en Python que utiliza la API de **OpenAI** para interactuar con el modelo **ChatGPT** y responder de forma amigable, con especialidad en detectar si un número es primo.

## 🚀 Características
- Conversa con ChatGPT desde la terminal.
- El asistente está configurado para detectar si un número es primo.
- Posibilidad de detener la conversación escribiendo `salir` o `exit`.
- Fácil de configurar y ejecutar.

## 📋 Requisitos
- Python 3.10.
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

    Chatbot con inteligencia de ChatGPT
    Tú: 17
    IA: Sí, 17 es un número primo.
    Tú: 18
    IA: No, 18 no es primo porque es divisible entre 2 y 3.
    Tú: salir

## 📂 Estructura del proyecto
chatbot/
├── main.py             # Script principal
├── requirements.txt    # Dependencias del proyecto
└── README.md           # Documentación