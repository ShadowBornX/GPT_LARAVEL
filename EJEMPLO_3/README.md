# Chatbot con OpenAI API (Servidor FastAPI)

Este proyecto implementa un chatbot en Python que utiliza la API de **OpenAI** y el modelo **ChatGPT**. La funcionalidad del chatbot está expuesta a través de un servidor web usando el framework FastAPI, permitiendo su fácil integración con otras aplicaciones.

El asistente está configurado para actuar como un experto en exámenes de estrés y psicología, y mantiene el historial de conversación para respuestas contextuales.

## 🚀 Características
- API RESTful: Proporciona un endpoint /consulta para interactuar con el chatbot.
- Historial de Conversación: El bot recuerda las interacciones previas dentro de la misma sesión.
- Asistente Especializado: Configurado como un experto en estrés y psicología.
- Fácil de Integrar: Ideal para usar como backend de una aplicación web, móvil o de escritorio.
- Configuración Segura: Utiliza un archivo .env para gestionar la clave de API.

## 📋 Requisitos
- Python 3.10 o superior.
- Una clave de API de OpenAI válida.
- Dependencia: `openai, fastapi, uvicorn, openai, python-dotenv, pydantic`

## 📦 Instalación
1. **Instalar dependencias**
   ```bash
   pip install -r requirements.txt

2. **Configurar clave de API**

 - Abre el archivo .env
 - Reemplaza:
    OPENAI_API_KEY=**"TU_API_KEY_AQUI"**
 - por tu clave real de API obtenida en OpenAI Dashboard.

## ▶️ Uso

1. **Ejecuta el servidor FastAPI**
    ```bash
    python -m uvicorn server:app --reload --port 9000

    El servidor se iniciará y estará accesible en http://127.0.0.1:9000. La opción --reload reinicia el servidor automáticamente cuando detecta cambios en los archivos.

2. **Interactúa con el chatbot a través del endpoint**
    ```bash
    curl -X POST "http://127.0.0.1:9000/consulta" -H "Content-Type: application/json" -d '{ "texto": "ESCRIBE TU CONSULTA AQUI" }'

**Desde POSTMAN**
    - Enviando una solicitud POST a http://127.0.0.1:9000/consulta
    - En el cuerpo de la solicitud, selecciona JSON y escribe tu consulta.
      {
        "texto": "ESCRIBE TU CONSULTA AQUI"
      }
    - En la cabecera, selecciona JSON como tipo de contenido.
      Key: Content-Type
      Value: application/json
    - Haz clic en Enviar.

## 📂 Estructura del proyecto
chatbot/
├── main.py             # Script principal con el servidor FastAPI
├── chatbot.py          # Lógica de la clase Chatbot
├── requirements.txt    # Dependencias del proyecto
└── .env          