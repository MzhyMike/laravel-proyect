<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - SK8 LIFE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800;14..32,900&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            font-family: 'Space Mono', 'Inter', monospace;
        }
        
        body {
            background: #0a0a0a;
            overflow-x: hidden;
        }
        
        /* Animación de entrada para elementos */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes glitch-border {
            0% { border-color: #dc2626; }
            50% { border-color: #ffffff; }
            100% { border-color: #dc2626; }
        }
        
        @keyframes pulse-red {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4);
            }
            50% {
                box-shadow: 0 0 0 15px rgba(220, 38, 38, 0);
            }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-3px); }
            75% { transform: translateX(3px); }
        }
        
        @keyframes blinkCursor {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }
        
        /* Clases de animación */
        .animate-fade-up {
            animation: fadeInUp 0.6s ease forwards;
        }
        
        .animate-fade-left {
            animation: fadeInLeft 0.6s ease forwards;
        }
        
        .animate-fade-right {
            animation: fadeInRight 0.6s ease forwards;
        }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
        
        /* Efecto glitch en hover */
        .glitch-border-hover:hover {
            animation: glitch-border 0.3s ease-in-out;
        }
        
        /* Línea de código tipo terminal con cursor parpadeante */
        .code-line {
            position: relative;
            display: inline-block;
        }
        
        .code-line::before {
            content: ">";
            color: #dc2626;
            margin-right: 12px;
            font-weight: bold;
            animation: blinkCursor 1s step-end infinite;
        }
        
        /* Input estilo terminal con animación */
        .terminal-input {
            background: transparent;
            border: none;
            border-bottom: 2px solid #dc2626;
            outline: none;
            color: white;
            font-family: 'Space Mono', monospace;
            font-size: 0.9rem;
            padding: 12px 0;
            transition: all 0.3s ease;
        }
        
        .terminal-input:focus {
            border-bottom-color: white;
            letter-spacing: 1px;
            transform: translateX(4px);
        }
        
        .terminal-input::placeholder {
            color: #4a4a4a;
            font-family: 'Space Mono', monospace;
        }
        
        /* Botón estilo comando con animaciones */
        .cmd-btn {
            background: transparent;
            border: 2px solid #dc2626;
            color: white;
            font-family: 'Space Mono', monospace;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 12px 28px;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .cmd-btn:hover {
            background: #dc2626;
            color: black;
            border-color: white;
            transform: translateX(4px);
            box-shadow: -8px 8px 0px 0px rgba(220,38,38,0.5);
        }
        
        .cmd-btn:active {
            transform: translateX(2px) translateY(2px);
            box-shadow: -4px 4px 0px 0px rgba(220,38,38,0.5);
        }
        
        /* Tarjeta de info estilo terminal con animación */
        .info-card {
            border-left: 4px solid #dc2626;
            background: #0f0f0f;
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            opacity: 0;
            animation: fadeInRight 0.5s ease forwards;
        }
        
        .info-card:hover {
            border-left-color: white;
            transform: translateX(8px) translateY(-4px);
            background: #181818;
            box-shadow: -8px 8px 20px rgba(0,0,0,0.5);
        }
        
        /* Animación de partículas de fondo */
        .particle {
            position: fixed;
            background: #dc2626;
            border-radius: 50%;
            opacity: 0;
            pointer-events: none;
            z-index: 0;
        }
        
        /* Efecto de escritura para el título */
        @keyframes typewriter {
            from { width: 0; }
            to { width: 100%; }
        }
        
        .typewriter-text {
            display: inline-block;
            overflow: hidden;
            white-space: nowrap;
            animation: typewriter 1.5s steps(30) forwards;
        }
        
        /* Icono de redes con animación */
        .social-icon {
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            display: inline-block;
        }
        
        .social-icon:hover {
            transform: translateY(-5px) scale(1.15);
            color: #dc2626 !important;
        }
        
        /* Loading spinner animado */
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .spinner {
            animation: spin 0.8s linear infinite;
        }
    </style>
</head>
<body class="bg-black text-white">

    <!-- BOTÓN VOLVER CON ANIMACIÓN -->
    <a href="/" class="fixed top-6 left-6 z-50 bg-black border-2 border-red-600 text-white px-5 py-3 hover:bg-red-600 hover:border-white hover:text-black transition-all duration-300 shadow-2xl flex items-center gap-2 font-bold uppercase text-xs tracking-widest group animate-fade-left">
        <i class="fas fa-arrow-left group-hover:translate-x-[-4px] transition-transform duration-300"></i>
         VOLVER AL INICIO 
    </a>

    <!-- HEADER MINIMALISTA CON ANIMACIÓN -->
    <header class="pt-32 pb-16 px-6 relative z-10">
        <div class="max-w-6xl mx-auto">
            <div class="flex items-center gap-3 mb-6 animate-fade-up">
                <div class="w-12 h-px bg-red-600"></div>
                <span class="text-red-600 font-mono text-sm tracking-wider animate-pulse">// CONTACT</span>
                <div class="flex-1 h-px bg-gray-800"></div>
            </div>
            <h1 class="text-6xl md:text-8xl font-black uppercase tracking-tighter leading-none animate-fade-up delay-100">
                <span class="text-white">SK8</span>
                <span class="text-red-600 animate-pulse">LIFE</span>
            </h1>
            <div class="mt-4 flex items-center gap-4 animate-fade-up delay-200">
                <p class="text-gray-500 font-mono text-sm">[ COMUNICACIÓN OFICIAL ]</p>
                <div class="w-20 h-px bg-gray-700"></div>
            </div>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="max-w-6xl mx-auto px-6 py-10 relative z-10">
        <div class="grid md:grid-cols-2 gap-12">
            
            <!-- COLUMNA IZQUIERDA: FORMULARIO -->
            <div class="animate-fade-left">
                <div class="mb-8">
                    <p class="code-line text-gray-300 mb-2">Escríbenos directamente</p>
                    <div class="w-16 h-px bg-red-600 mt-2 animate-pulse"></div>
                </div>
                
                <form action="{{ url('/contacto/enviar') }}" method="POST" class="space-y-8" id="contactForm">
                    @csrf
                    
                    <!-- Campo Nombre -->
                    <div class="group">
                        <label class="block text-xs text-red-600 font-mono mb-2 tracking-wider transition-all duration-300 group-focus-within:text-white">NOMBRE_COMPLETO</label>
                        <input type="text" name="nombre" required
                               class="terminal-input w-full"
                               placeholder="tu_nombre"
                               id="nombreInput">
                    </div>
                    
                    <!-- Campo Email -->
                    <div class="group">
                        <label class="block text-xs text-red-600 font-mono mb-2 tracking-wider transition-all duration-300 group-focus-within:text-white">EMAIL</label>
                        <input type="email" name="email" required
                               class="terminal-input w-full"
                               placeholder="usuario@sk8life.com">
                    </div>
                    
                    <!-- Campo Asunto -->
                    <div class="group">
                        <label class="block text-xs text-red-600 font-mono mb-2 tracking-wider transition-all duration-300 group-focus-within:text-white">ASUNTO</label>
                        <input type="text" name="asunto" required
                               class="terminal-input w-full"
                               placeholder="[ motivo_del_contacto ]">
                    </div>
                    
                    <!-- Campo Mensaje -->
                    <div class="group">
                        <label class="block text-xs text-red-600 font-mono mb-2 tracking-wider transition-all duration-300 group-focus-within:text-white">MENSAJE</label>
                        <textarea name="mensaje" rows="5" required
                                  class="terminal-input w-full resize-none"
                                  placeholder="// Escribe tu mensaje aquí..."></textarea>
                    </div>
                    
                    <!-- Botón Enviar -->
                    <div class="pt-4">
                        <button type="submit" class="cmd-btn w-full md:w-auto" id="submitBtn">
                            <i class="fas fa-paper-plane mr-2"></i> ENVIAR MENSAJE
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- COLUMNA DERECHA: INFORMACIÓN DE CONTACTO -->
            <div>
                <div class="mb-8 animate-fade-right">
                    <p class="code-line text-gray-300 mb-2">Datos de contacto</p>
                    <div class="w-16 h-px bg-red-600 mt-2 animate-pulse"></div>
                </div>
                
                <div class="space-y-6">
                    <!-- Email -->
                    <div class="info-card p-5" style="animation-delay: 0.1s">
                        <div class="flex items-start gap-4">
                            <i class="fas fa-envelope text-red-600 text-xl mt-1 transition-all duration-300 group-hover:scale-110"></i>
                            <div>
                                <p class="text-xs text-red-600 font-mono tracking-wider mb-1">EMAIL OFICIAL</p>
                                <a href="mailto:hola@sk8life.com" class="text-white hover:text-red-600 transition font-mono">
                                    hola@sk8life.com
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Teléfono / WhatsApp -->
                    <div class="info-card p-5" style="animation-delay: 0.2s">
                        <div class="flex items-start gap-4">
                            <i class="fab fa-whatsapp text-red-600 text-xl mt-1 transition-all duration-300 group-hover:scale-110"></i>
                            <div>
                                <p class="text-xs text-red-600 font-mono tracking-wider mb-1">WHATSAPP / TELÉFONO</p>
                                <a href="https://wa.me/50370000000" class="text-white hover:text-red-600 transition font-mono">
                                    +503 7000-0000
                                </a>
                                <p class="text-gray-500 text-xs mt-1 font-mono"> disponible 9:00 - 18:00 </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Ubicación -->
                    <div class="info-card p-5" style="animation-delay: 0.3s">
                        <div class="flex items-start gap-4">
                            <i class="fas fa-map-marker-alt text-red-600 text-xl mt-1 transition-all duration-300 group-hover:scale-110"></i>
                            <div>
                                <p class="text-xs text-red-600 font-mono tracking-wider mb-1">UBICACIÓN</p>
                                <p class="text-white font-mono">
                                    San Salvador, El Salvador<br>
                                    <span class="text-gray-500 text-xs">Centroamérica</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Horarios -->
                    <div class="info-card p-5" style="animation-delay: 0.4s">
                        <div class="flex items-start gap-4">
                            <i class="fas fa-clock text-red-600 text-xl mt-1 transition-all duration-300 group-hover:scale-110"></i>
                            <div>
                                <p class="text-xs text-red-600 font-mono tracking-wider mb-1">HORARIO DE ATENCIÓN</p>
                                <p class="text-white font-mono text-sm">
                                    Lunes a Viernes: 9:00 - 18:00<br>
                                    Sábados: 10:00 - 14:00
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- REDES SOCIALES CON ANIMACIÓN -->
                <div class="mt-12 pt-8 border-t border-gray-800 animate-fade-up delay-300">
                    <p class="text-xs text-red-600 font-mono tracking-wider mb-6"> REDES SOCIALES</p>
                    <div class="flex gap-6">
                        <a href="#" class="social-icon text-gray-500 hover:text-red-600 transition text-2xl">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon text-gray-500 hover:text-red-600 transition text-2xl">
                            <i class="fab fa-tiktok"></i>
                        </a>
                        <a href="#" class="social-icon text-gray-500 hover:text-red-600 transition text-2xl">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="social-icon text-gray-500 hover:text-red-600 transition text-2xl">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="social-icon text-gray-500 hover:text-red-600 transition text-2xl">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>
                
                <!-- FRASE CIERRE CON ANIMACIÓN -->
                <div class="mt-12 p-5 bg-red-600/10 border-l-4 border-red-600 animate-fade-up delay-400 hover:bg-red-600/20 transition-all duration-300">
                    <p class="text-gray-300 font-mono text-sm italic">
                        "SKATE OR DIE — Estamos listos para escucharte. Respondemos en menos de 24 horas."
                    </p>
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER INDUSTRIAL -->
    <footer class="border-t border-red-600/30 mt-20 py-12 px-6 relative z-10">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-center md:text-left animate-fade-up">
                    <p class="text-red-600 font-mono text-xs tracking-wider">SK8 LIFE CORP</p>
                    <p class="text-gray-600 text-xs font-mono mt-1">© {{ date('Y') }} · TODOS LOS DERECHOS RESERVADOS</p>
                </div>
                <div class="flex gap-8 animate-fade-up delay-100">
                    <a href="/" class="text-gray-500 hover:text-red-600 text-xs font-mono transition">INICIO</a>
                </div>
            </div>
            <div class="text-center mt-8 animate-fade-up delay-200">
                <p class="text-gray-700 text-[10px] font-mono tracking-wider">
                    BASED IN EL SALVADOR / LOCAL TIME {{ date('H:i') }}
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Efecto de carga al enviar formulario
        const form = document.getElementById('contactForm');
        const submitBtn = document.getElementById('submitBtn');
        
        if (form) {
            form.addEventListener('submit', function(e) {
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner spinner mr-2"></i> ENVIANDO...';
                submitBtn.disabled = true;
                
                // Si hay error en validación del servidor, restaurar botón
                setTimeout(() => {
                    // Esto es solo visual, el formulario se envía normalmente
                }, 100);
            });
        }
        
        // Efecto de typing en placeholder (animación decorativa)
        const nombreInput = document.getElementById('nombreInput');
        if (nombreInput) {
            const placeholders = ['tu_nombre', 'ej: andres_rivas', 'skater_name'];
            let i = 0;
            setInterval(() => {
                if (document.activeElement !== nombreInput) {
                    i = (i + 1) % placeholders.length;
                    nombreInput.placeholder = placeholders[i];
                }
            }, 3000);
        }
        
        // Partículas de fondo dinámicas (opcional)
        function createParticle() {
            const particle = document.createElement('div');
            particle.classList.add('particle');
            const size = Math.random() * 3 + 1;
            particle.style.width = size + 'px';
            particle.style.height = size + 'px';
            particle.style.left = Math.random() * window.innerWidth + 'px';
            particle.style.top = Math.random() * window.innerHeight + 'px';
            particle.style.animation = `fadeInUp ${Math.random() * 3 + 2}s ease-out forwards`;
            document.body.appendChild(particle);
            
            setTimeout(() => {
                particle.remove();
            }, 5000);
        }
        
        // Generar partículas cada cierto tiempo (descomentar si se quiere)
        // setInterval(createParticle, 3000);
    </script>
</body>
</html>