<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Chatbot - Asistente de Estrés y Psicología')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #e0e7ff;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --chat-bg: #f8fafc;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .chat-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .chat-header {
            background: var(--primary-color);
            color: white;
            padding: 1.5rem;
        }

        .chat-body {
            height: 500px;
            overflow-y: auto;
            background: var(--chat-bg);
            padding: 1rem;
        }

        .message {
            margin-bottom: 1rem;
            animation: fadeInUp 0.3s ease;
        }

        .message-user {
            text-align: right;
        }

        .message-bot {
            text-align: left;
        }

        .message-bubble {
            display: inline-block;
            max-width: 70%;
            padding: 0.75rem 1rem;
            border-radius: 18px;
            word-wrap: break-word;
        }

        .message-user .message-bubble {
            background: var(--primary-color);
            color: white;
        }

        .message-bot .message-bubble {
            background: white;
            color: #333;
            border: 1px solid #e5e7eb;
        }

        .message-time {
            font-size: 0.75rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }

        .chat-input {
            background: white;
            padding: 1rem;
            border-top: 1px solid #e5e7eb;
        }

        .typing-indicator {
            display: none;
            text-align: left;
            margin-bottom: 1rem;
        }

        .typing-dots {
            background: white;
            border-radius: 18px;
            padding: 0.75rem 1rem;
            display: inline-block;
            border: 1px solid #e5e7eb;
        }

        .typing-dots span {
            height: 8px;
            width: 8px;
            background: #6b7280;
            border-radius: 50%;
            display: inline-block;
            margin: 0 2px;
            animation: typing 1.4s infinite;
        }

        .typing-dots span:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dots span:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing {
            0%, 60%, 100% {
                transform: translateY(0);
            }
            30% {
                transform: translateY(-10px);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background: #4338ca;
            border-color: #4338ca;
        }

        .status-indicator {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
        }

        .scroll-to-bottom {
            display: none;
            position: absolute;
            bottom: 80px;
            right: 20px;
            z-index: 10;
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Status Indicator -->
    <div class="status-indicator">
        <div id="statusBadge" class="badge bg-secondary">
            <i class="fas fa-circle me-1"></i>
            Verificando...
        </div>
    </div>

    <div class="container-fluid">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    
    <script>
        // Configurar Axios
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;

        // Verificar estado del servicio al cargar
        document.addEventListener('DOMContentLoaded', function() {
            verificarEstadoServicio();
            setInterval(verificarEstadoServicio, 30000); // Verificar cada 30 segundos
        });

        function verificarEstadoServicio() {
            axios.get('/chatbot/estado')
                .then(response => {
                    const badge = document.getElementById('statusBadge');
                    if (response.data.fastapi_disponible) {
                        badge.className = 'badge bg-success';
                        badge.innerHTML = '<i class="fas fa-circle me-1"></i>Conectado';
                    } else {
                        badge.className = 'badge bg-danger';
                        badge.innerHTML = '<i class="fas fa-circle me-1"></i>Desconectado';
                    }
                })
                .catch(error => {
                    const badge = document.getElementById('statusBadge');
                    badge.className = 'badge bg-danger';
                    badge.innerHTML = '<i class="fas fa-circle me-1"></i>Error';
                });
        }
    </script>

    @stack('scripts')
</body>
</html>