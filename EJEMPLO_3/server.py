import logging
import os
from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from chatbot import Chatbot
from dotenv import load_dotenv

# Cargar variables de entorno
load_dotenv()

logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)
# Configura tu API Key
API_KEY = os.getenv("OPENAI_API_KEY")
bot = Chatbot(api_key=API_KEY)

# Crear app FastAPI
app = FastAPI(title="Chatbot con Historial", version="1.0")

# 🔹 Configuración de CORS
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],  # Puedes poner aquí el dominio de Laravel si quieres restringirlo
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)


class Mensaje(BaseModel):
    texto: str

@app.post("/consulta")
def consulta_chatbot(mensaje: Mensaje):
    logger.info(f"📥 Mensaje recibido en FastAPI: {mensaje.texto}")
    respuesta = bot.enviar_mensaje(mensaje.texto)
    logger.info(f"📤 Respuesta enviada desde FastAPI: {respuesta}")
    return {"respuesta": respuesta}

