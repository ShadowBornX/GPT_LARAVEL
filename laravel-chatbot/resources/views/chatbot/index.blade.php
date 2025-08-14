@extends('layouts.app')

@section('title', 'Chatbot - Asistente de Estrés y Psicología')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-8 col-lg-6">
        <div class="chat-container">
            <!-- Header del Chat -->
            <div class="chat-header text-center">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-1">
                            <i class="fas fa-brain me-2"></i>
                            AsistenteBot
                        </h4>
                        <small class="opacity-75">Experto en estrés y psicología</small>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-link text-white p-0" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" onclick="limpiarHistorial()">
                                <i class="fas fa-trash me-2"></i>Limpiar historial
                            </a></li>
                            <li><a class="dropdown-item" href="#" onclick="location.reload()">
                                <i class="fas fa-refresh me-2"></i>Recargar
                            </a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Cuerpo del Chat -->
            <div class="chat-body position-relative" id="chatBody">
                <!-- Mensaje de bienvenida -->
                <div class="message message-bot">
                    <div class="message-bubble">
                        <i class="fas fa-heart text-danger me-1"></i>
                        ¡Hola! Soy tu asistente especializado en estrés y psicología. 
                        Estoy aquí para ayudarte. ¿En qué puedo asistirte hoy?
                    </div>
                    <div class="message-time">Ahora</div>
                </div>

                <!-- Historial de conversaciones -->
                @foreach($conversaciones as $conversacion)
                <div class="message message-user">
                    <div class="message-bubble">
                        {{ $conversacion->mensaje_usuario }}
                    </div>
                    <div class="message-time">{{ $conversacion->fecha_envio->format('H:i') }}</div>
                </div>
                <div class="message message-bot">
                    <div class="message-bubble">
                        {!! nl2br(e($conversacion->respuesta_bot)) !!}
                    </div>
                    <div class="message-time">{{ $conversacion->fecha_envio->format('H:i') }}</div>
                </div>
                @endforeach

                <!-- Indicador de escribiendo -->
                <div class="typing-indicator" id="typingIndicator">
                    <div class="typing-dots">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>

                <!-- Botón scroll to bottom -->
                <button class="btn btn-primary btn-sm rounded-circle scroll-to-bottom" 
                        id="scrollButton" onclick="scrollToBottom()">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>

            <!-- Input del Chat -->
            <div class="chat-input">
                <form id="chatForm" class="d-flex gap-2">
                    <input type="text" 
                           class="form-control" 
                           id="messageInput" 
                           placeholder="Escribe tu mensaje aquí..."
                           maxlength="1000"
                           autocomplete="off">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
                <small class="text-muted mt-1 d-block">
                    <i class="fas fa-info-circle me-1"></i>
                    Este chatbot puede ayudarte con temas de estrés y bienestar mental
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Toast para notificaciones -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="notificationToast" class="toast" role="alert">
        <div class="toast-header">
            <i class="fas fa-bell text-primary me-2"></i>
            <strong class="me-auto">Notificación</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body" id="toastMessage">
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    const chatBody = document.getElementById('chatBody');
    const typingIndicator = document.getElementById('typingIndicator');
    const scrollButton = document.getElementById('scrollButton');

    // Auto focus en el input
    messageInput.focus();

    // Scroll inicial al final
    scrollToBottom();

    // Mostrar/ocultar botón de scroll
    chatBody.addEventListener('scroll', function() {
        const isAtBottom = chatBody.scrollTop + chatBody.clientHeight >= chatBody.scrollHeight - 50;
        scrollButton.style.display = isAtBottom ? 'none' : 'block';
    });

    // Enviar mensaje
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        enviarMensaje();
    });

    // Enviar con Enter
    messageInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            enviarMensaje();
        }
    });

    function enviarMensaje() {
        const mensaje = messageInput.value.trim();
        
        if (!mensaje) return;

        // Deshabilitar input
        messageInput.disabled = true;
        chatForm.querySelector('button').disabled = true;

        // Agregar mensaje del usuario
        agregarMensaje(mensaje, 'user');
        
        // Limpiar input
        messageInput.value = '';

        // Mostrar indicador de escribiendo
        mostrarTyping();

        // Enviar a Laravel
        axios.post('/chatbot/enviar', { mensaje: mensaje })
            .then(response => {
                if (response.data.success) {
                    agregarMensaje(response.data.data.respuesta_bot, 'bot', response.data.data.fecha_envio);
                } else {
                    throw new Error(response.data.error || 'Error desconocido');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                let errorMessage = 'Lo siento, hubo un problema. Por favor intenta nuevamente.';
                
                if (error.response?.data?.error) {
                    errorMessage = error.response.data.error;
                }
                
                agregarMensaje(errorMessage, 'bot', null, true);
                mostrarNotificacion('Error al enviar mensaje', 'danger');
            })
            .finally(() => {
                ocultarTyping();
                messageInput.disabled = false;
                chatForm.querySelector('button').disabled = false;
                messageInput.focus();
            });
    }

    function agregarMensaje(texto, tipo, hora = null, esError = false) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message message-${tipo}`;
        
        const bubbleDiv = document.createElement('div');
        bubbleDiv.className = `message-bubble ${esError ? 'bg-danger text-white' : ''}`;
        
        if (esError) {
            bubbleDiv.innerHTML = `<i class="fas fa-exclamation-triangle me-1"></i>${texto}`;
        } else {
            bubbleDiv.innerHTML = texto.replace(/\n/g, '<br>');
        }
        
        const timeDiv = document.createElement('div');
        timeDiv.className = 'message-time';
        timeDiv.textContent = hora || new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
        
        messageDiv.appendChild(bubbleDiv);
        messageDiv.appendChild(timeDiv);
        
        // Insertar antes del indicador de typing
        chatBody.insertBefore(messageDiv, typingIndicator);
        
        scrollToBottom();
    }

    function mostrarTyping() {
        typingIndicator.style.display = 'block';
        scrollToBottom();
    }

    function ocultarTyping() {
        typingIndicator.style.display = 'none';
    }

    function mostrarNotificacion(mensaje, tipo = 'primary') {
        const toastElement = document.getElementById('notificationToast');
        const toastMessage = document.getElementById('toastMessage');
        
        toastMessage.textContent = mensaje;
        toastElement.className = `toast border-${tipo}`;
        
        const toast = new bootstrap.Toast(toastElement);
        toast.show();
    }
});

function scrollToBottom() {
    const chatBody = document.getElementById('chatBody');
    chatBody.scrollTop = chatBody.scrollHeight;
}

function limpiarHistorial() {
    if (!confirm('¿Estás seguro de que quieres limpiar todo el historial?')) {
        return;
    }

    axios.delete('/chatbot/limpiar')
        .then(response => {
            if (response.data.success) {
                // Limpiar visualmente el chat (excepto mensaje de bienvenida)
                const messages = document.querySelectorAll('.message:not(:first-child)');
                messages.forEach(msg => msg.remove());
                
                mostrarNotificacion('Historial limpiado correctamente', 'success');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarNotificacion('Error al limpiar historial', 'danger');
        });
}
</script>
@endpush