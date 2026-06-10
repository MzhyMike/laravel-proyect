<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SK8 LIFE - Noticias Oficiales | Cultura y Evolución en El Salvador</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        * {
            font-family: 'Inter', 'Helvetica Neue', sans-serif;
        }
        @keyframes fadeSlideUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-on-scroll {
            animation: fadeSlideUp 0.6s ease forwards;
        }
        .swiper-button-next, .swiper-button-prev {
            color: #dc2626 !important;
            background: rgba(0,0,0,0.7);
            padding: 24px 16px;
            border-radius: 0;
        }
        .swiper-pagination-bullet-active {
            background: #dc2626 !important;
        }
    </style>
</head>
<body class="bg-black text-white font-sans selection:bg-red-600 selection:text-white">

    <!-- ÚNICO BOTÓN: VOLVER AL INICIO -->
    <a href="/" class="fixed top-6 left-6 z-50 bg-black border-2 border-red-600 text-white px-5 py-3 hover:bg-red-600 hover:border-white hover:text-black transition-all duration-300 shadow-2xl flex items-center gap-2 font-bold uppercase text-sm tracking-wider group">
        <i class="fas fa-arrow-left group-hover:translate-x-[-4px] transition-transform"></i>
         VOLVER AL INICIO
    </a>

    <article>
        <!-- HEADER DEL POST - IDENTIDAD SK8 LIFE -->
        <header class="w-full min-h-[70vh] bg-black relative flex items-center justify-center text-center overflow-hidden">
            <img src="https://images.unsplash.com/photo-1564982752979-3f7bc974d29a?w=1600&h=900&fit=crop" class="absolute inset-0 w-full h-full object-cover opacity-25 brightness-50" alt="Skate action">
            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent"></div>
            <div class="relative z-10 px-6 max-w-5xl py-20">
                <div class="flex justify-center gap-3 mb-6 flex-wrap">
                    <span class="bg-red-600 text-white px-5 py-2 font-black uppercase tracking-wider text-sm border-2 border-white shadow-lg"><i class="fas fa-skating mr-2"></i> SK8 LIFE</span>
                    <span class="bg-black text-white px-5 py-2 font-black uppercase tracking-wider text-sm border-2 border-red-600 shadow-lg">COMUNICADO</span>
                </div>
                <!-- Reemplazo de "ARTÍCULO DE EJEMPLO" por el nombre de la empresa y enfoque -->
                <h1 class="text-white text-5xl md:text-7xl lg:text-8xl font-black uppercase italic mt-4 leading-none max-w-5xl mx-auto drop-shadow-2xl tracking-tighter">
                    SK8 LIFE EL SALVADOR
                </h1>
                <div class="flex justify-center gap-4 mt-8">
                    <div class="w-20 h-1 bg-red-600"></div>
                    <div class="w-10 h-1 bg-white"></div>
                    <div class="w-20 h-1 bg-red-600"></div>
                </div>
                <div class="flex justify-center items-center gap-6 mt-6 text-sm text-gray-300">
                    <span><i class="far fa-calendar-alt text-red-600 mr-2"></i> {{ date('d/m/Y') }}</span>
                    <span><i class="far fa-clock text-red-600 mr-2"></i> 4 min lectura</span>
                    <span><i class="fas fa-building text-red-600 mr-2"></i> SK8 LIFE CORPORATIVO</span>
                </div>
            </div>
        </header>

        <!-- CONTENIDO PRINCIPAL DEL POST -->
        <div class="max-w-4xl mx-auto py-16 px-6">
            <!-- BAJADA / EXTRACTO DE LA NOTICIA MODIFICADO: Reemplazo de "Breve resumen del contenido" -->
            <div class="bg-gradient-to-r from-red-900/20 to-black border-l-8 border-red-600 p-8 mb-16 shadow-2xl">
                <p class="text-xl md:text-2xl font-bold italic leading-relaxed text-gray-200">
                    <i class="fas fa-quote-left text-red-600 mr-3 text-3xl align-middle"></i> 
                    SK8 LIFE se consolida como la marca líder de la cultura urbana en El Salvador, impulsando la infraestructura de spots locales, patrocinando talento de alto rendimiento nacional y lanzando su nueva línea exclusiva de hardware profesional y plataformas digitales para este 2026.
                </p>
            </div>

            <!-- CARRUSEL DE IMÁGENES DE SK8 LIFE -->
            <div class="mb-16">
                <div class="flex items-center gap-3 mb-4 border-b-2 border-red-600 pb-2 inline-block">
                    <i class="fas fa-camera text-red-600 text-xl"></i>
                    <span class="text-sm font-bold uppercase tracking-wider">MOMENTOS SK8 LIFE</span>
                </div>
                <div class="swiper mySwiper rounded-none border-2 border-red-600 shadow-2xl">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide relative">
                            <img src="https://static.wixstatic.com/media/399ede_3f5c26e3d329400f90fa8a99b9d43c8d~mv2_d_4229_3590_s_4_2.png/v1/fill/w_640,h_546,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/399ede_3f5c26e3d329400f90fa8a99b9d43c8d~mv2_d_4229_3590_s_4_2.png" class="w-full h-[420px] object-cover" alt="Team SK8 LIFE">
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6">
                                <p class="text-white font-bold text-lg">Team SK8 LIFE en entrenamiento</p>
                                <p class="text-gray-300 text-sm">Nuevos talentos se unen a la familia</p>
                            </div>
                        </div>
                        <div class="swiper-slide relative">
                            <img src="https://scontent.fsal1-1.fna.fbcdn.net/v/t39.30808-6/485984854_9775942665771380_1746955580922034633_n.jpg?stp=dst-jpg_tt6&cstp=mx1440x1150&ctp=s640x640&_nc_cat=107&ccb=1-7&_nc_sid=3a1ebe&_nc_ohc=HWHSKx2Nu4kQ7kNvwEKYLW1&_nc_oc=AdrhG671IMaHVuai_EIpcraA59R5AEzaTaJ8Nq_geulObeblJnLx2HFBj8wypx1DfaM&_nc_zt=23&_nc_ht=scontent.fsal1-1.fna&_nc_gid=h_VnbzGRGhRHbDUcqoYvPA&_nc_ss=7b289&oh=00_Af8FVqhpXWx3CHzMVVvD0-pCFH_SF4_M8idun51Jiphwkg&oe=6A2D8061" class="w-full h-[420px] object-cover" alt="SK8 LIFE operaciones">
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6">
                                <p class="text-white font-bold text-lg">Centro de operaciones SK8 LIFE</p>
                                <p class="text-gray-300 text-sm">Logística y distribución nacional</p>
                            </div>
                        </div>
                        <div class="swiper-slide relative">
                            <img src="https://porttada.com/uploads/Social/Skate4.png" class="w-full h-[420px] object-cover" alt="Evento SK8 LIFE">
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6">
                                <p class="text-white font-bold text-lg">Evento comunitario SK8 LIFE</p>
                                <p class="text-gray-300 text-sm">Más de 200 skaters participaron</p>
                            </div>
                        </div>
                        <div class="swiper-slide relative">
                            <img src="https://m.media-amazon.com/images/I/81zQgJDmkcL._AC_UF894,1000_QL80_.jpg" class="w-full h-[420px] object-cover" alt="Productos SK8 LIFE">
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6">
                                <p class="text-white font-bold text-lg">Nuevos diseños de decks SK8 LIFE</p>
                                <p class="text-gray-300 text-sm">Edición limitada 2026</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>

            <!-- DATOS Y LOGROS DE SK8 LIFE -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-20">
                <div class="text-center border-2 border-red-600 p-6 bg-black/50 backdrop-blur hover:border-white transition-all">
                    <i class="fas fa-users text-red-600 text-4xl mb-3"></i>
                    <div class="text-3xl md:text-4xl font-black text-white" id="counterAthletes">0</div>
                    <div class="text-xs uppercase tracking-wider font-bold text-gray-400 mt-1">SKATERS EN TEAM</div>
                </div>
                <div class="text-center border-2 border-red-600 p-6 bg-black/50 backdrop-blur hover:border-white transition-all">
                    <i class="fas fa-calendar-check text-red-600 text-4xl mb-3"></i>
                    <div class="text-3xl md:text-4xl font-black text-white" id="counterEvents">0</div>
                    <div class="text-xs uppercase tracking-wider font-bold text-gray-400 mt-1">EVENTOS REALIZADOS</div>
                </div>
                <div class="text-center border-2 border-red-600 p-6 bg-black/50 backdrop-blur hover:border-white transition-all">
                    <i class="fas fa-map-marked-alt text-red-600 text-4xl mb-3"></i>
                    <div class="text-3xl md:text-4xl font-black text-white" id="counterSpots">0</div>
                    <div class="text-xs uppercase tracking-wider font-bold text-gray-400 mt-1">SPOTS MAPEADOS</div>
                </div>
                <div class="text-center border-2 border-red-600 p-6 bg-black/50 backdrop-blur hover:border-white transition-all">
                    <i class="fas fa-hand-peace text-red-600 text-4xl mb-3"></i>
                    <div class="text-3xl md:text-4xl font-black text-white" id="counterCommunity">0</div>
                    <div class="text-xs uppercase tracking-wider font-bold text-gray-400 mt-1">COMUNIDAD ACTIVA</div>
                </div>
            </div>

            <!-- CONTENIDO PRINCIPAL DE LA NOTICIA (SK8 LIFE) -->
            <div class="prose prose-lg prose-invert max-w-none leading-relaxed space-y-8">
                <h2 class="text-3xl font-black uppercase italic mt-8 mb-4 border-l-4 border-red-600 pl-4">SK8 LIFE FORTALECE SU PRESENCIA NACIONAL</h2>
                
                <p class="text-gray-300">SK8 LIFE, la empresa líder en skateboarding de El Salvador, anuncia una serie de logros significativos en su trayectoria. Con más de 5 años de experiencia en el mercado local, la compañía ha logrado posicionarse como un referente ineludible en el desarrollo integral de la cultura callejera y el skate competitivo del país.</p>
                
                <p class="text-gray-300">El equipo profesional de SK8 LIFE continúa expandiéndose. Actualmente, 14 skaters de alto rendimiento forman parte de nuestra familia oficial, representando la marca en competencias nacionales e internacionales de gran calibre. <strong>Miguel Castillo</strong>, <strong>Mía Flores</strong> y <strong>Carlos "Cebra"</strong> son solo algunos de los talentos insignias que llevan el nombre de SK8 LIFE y de El Salvador a lo más alto de los podios.</p>
                
                <div class="bg-zinc-900 p-8 my-8 border-l-4 border-red-600">
                    <h3 class="font-black text-xl uppercase mb-4 flex items-center gap-2"><i class="fas fa-chart-line text-red-600"></i> LOGROS RECIENTES DE SK8 LIFE</h3>
                    <ul class="space-y-3">
                        <li><i class="fas fa-check-circle text-red-600 mr-3"></i> <strong>+15 spots oficiales</strong> mapeados y acondicionados en todo El Salvador.</li>
                        <li><i class="fas fa-check-circle text-red-600 mr-3"></i> <strong>12 eventos comunitarios</strong> masivos realizados con éxito durante la temporada 2024-2025.</li>
                        <li><i class="fas fa-check-circle text-red-600 mr-3"></i> <strong>Alianza estratégica internacional</strong> con marcas de hardware de skate de primera línea global.</li>
                        <li><i class="fas fa-check-circle text-red-600 mr-3"></i> <strong>Programa de becas activas</strong> y equipamiento gratuito para jóvenes talentos de escasos recursos.</li>
                    </ul>
                </div>

                <h3 class="text-2xl font-black uppercase italic mt-8 mb-4">NUEVOS PROYECTOS E INNOVACIONES</h3>
                
                <p class="text-gray-300">Con la llegada de este nuevo ciclo, SK8 LIFE está terminando de desarrollar un ecosistema digital masivo que unirá a la comunidad como nunca antes. A través de tecnología accesible, optimizaremos la interacción, descubrimientos de locaciones para patinar y centralizaremos el crecimiento de los atletas locales.</p>
                
                <div class="grid md:grid-cols-2 gap-4 my-6">
                    <div class="bg-black p-5 border border-red-600">
                        <span class="font-black text-red-600 block text-lg"> APP SK8 LIFE DIGITAL</span>
                        <p class="text-sm text-gray-400 mt-1">Próximo lanzamiento: Geolocalizador de spots, red comunitaria y alertas de eventos en tiempo real en Centroamérica.</p>
                    </div>
                    <div class="bg-black p-5 border border-red-600">
                        <span class="font-black text-red-600 block text-lg"> SKATE TOUR EL SALVADOR</span>
                        <p class="text-sm text-gray-400 mt-1">Circuito oficial federado y amateur que recorrerá los 14 departamentos del país en busca del próximo Pro Skater.</p>
                    </div>
                </div>

                <p class="text-gray-300 mt-6">Desde SK8 LIFE reafirmamos nuestro compromiso inquebrantable con el crecimiento del skateboarding en El Salvador. Seguiremos invirtiendo esfuerzos en brindar tablas, accesorios y ropa de la más alta calidad profesional, fomentando espacios seguros para patinar y apoyando el talento local emergente.</p>
                
                <p class="text-gray-300 italic border-t border-gray-800 pt-6 mt-6">Comunicado oficial · SK8 LIFE Corporativo · Año 2026</p>
            </div>

            <!-- PERFIL DEL TEAM SK8 LIFE - CON TIKTOK EN MIGUEL CASTILLO -->
            <div class="mt-20 pt-10 border-t-2 border-red-600">
                <h2 class="text-3xl md:text-4xl font-black uppercase italic mb-8 text-center">SKATERS DEL TEAM SK8 LIFE</h2>
                <div class="grid md:grid-cols-3 gap-8">
                    
                    <!-- MIGUEL CASTILLO - CON ENLACE A TIKTOK -->
                    <div class="text-center group">
                        <a href="https://www.tiktok.com/@sk8kid9/video/7633957612538596628" target="_blank" rel="noopener noreferrer">
                            <div class="w-32 h-32 mx-auto bg-red-600 rounded-full flex items-center justify-center text-4xl font-black border-4 border-white group-hover:scale-110 transition-transform cursor-pointer hover:bg-red-700">
                                MC
                            </div>
                        </a>
                        <h3 class="font-black mt-4 text-xl">
                            <a href="https://www.tiktok.com/@sk8kid9/video/7633957612538596628" target="_blank" rel="noopener noreferrer" class="hover:text-red-600 transition">
                                Miguel Castillo <i class="fab fa-tiktok text-sm ml-1 text-gray-400 hover:text-red-600"></i>
                            </a>
                        </h3>
                        <p class="text-red-500 text-sm font-bold uppercase">PRO SKATER · 8 AÑOS</p>
                        <p class="text-gray-500 text-xs mt-1">Especialidad: Street / Tre Flip</p>
                    </div>
                    
                    <!-- MÍA FLORES -->
                    <div class="text-center group">
                        <a href="https://www.tiktok.com/@rhinnableu/video/7644074682924141845?is_from_webapp=1&sender_device=pc" target="_blank" rel="noopener noreferrer">
                            <div class="w-32 h-32 mx-auto bg-red-600 rounded-full flex items-center justify-center text-4xl font-black border-4 border-white group-hover:scale-110 transition-transform cursor-pointer hover:bg-red-700">
                                MF
                            </div>
                        </a>
                        <h3 class="font-black mt-4 text-xl">
                            <a href="https://www.tiktok.com/@rhinnableu/video/7644074682924141845?is_from_webapp=1&sender_device=pc" target="_blank" rel="noopener noreferrer" class="hover:text-red-600 transition">
                                Mía Flores <i class="fab fa-tiktok text-sm ml-1 text-gray-400 hover:text-red-600"></i>
                            </a>
                        </h3>
                        <p class="text-red-500 text-sm font-bold uppercase">PRO SKATER · 5 AÑOS</p>
                        <p class="text-gray-500 text-xs mt-1">Pionera del skate femenino en SV</p>
                    </div>
                    
                    <!-- CARLOS "CEBRA" -->
                     <div class="text-center group">
                        <a href="https://www.tiktok.com/@cbskskate/video/7513719958497512760?is_from_webapp=1&sender_device=pc" target="_blank" rel="noopener noreferrer">
                            <div class="w-32 h-32 mx-auto bg-red-600 rounded-full flex items-center justify-center text-4xl font-black border-4 border-white group-hover:scale-110 transition-transform cursor-pointer hover:bg-red-700">
                                CA
                            </div>
                        </a>
                        <h3 class="font-black mt-4 text-xl">
                            <a href="https://www.tiktok.com/@cbskskate/video/7513719958497512760?is_from_webapp=1&sender_device=pc" target="_blank" rel="noopener noreferrer" class="hover:text-red-600 transition">
                                CARLOS "CEBRA" <i class="fab fa-tiktok text-sm ml-1 text-gray-400 hover:text-red-600"></i>
                            </a>
                        </h3>
                        <p class="text-red-500 text-sm font-bold uppercase">PRO SKATER · 10 AÑOS</p>
                        <p class="text-gray-500 text-xs mt-1">Rey de los rails y ledges</p>
                    </div>
                </div>
            </div>

            <!-- PIE DE NOTICIA -->
            <div class="mt-16 pt-8 border-t border-gray-800 text-center">
                <p class="text-gray-600 text-xs mt-6">SK8 LIFE · Cultura y evolución del skate en El Salvador</p>
            </div>
        </div>
    </article>

    <!-- FOOTER CORPORATIVO SK8 LIFE -->
    <footer class="bg-black border-t-4 border-red-600 py-12 px-6 mt-10">
        <div class="max-w-6xl mx-auto text-center">
            <div class="flex justify-center gap-6 mb-6">
                <i class="fab fa-instagram text-gray-500 hover:text-red-600 text-2xl transition cursor-pointer"></i>
                <i class="fab fa-tiktok text-gray-500 hover:text-red-600 text-2xl transition cursor-pointer"></i>
                <i class="fab fa-youtube text-gray-500 hover:text-red-600 text-2xl transition cursor-pointer"></i>
                <i class="fab fa-facebook text-gray-500 hover:text-red-600 text-2xl transition cursor-pointer"></i>
            </div>
            <p class="text-gray-600 text-sm uppercase tracking-wider">© 2026 SK8 LIFE · TODOS LOS DERECHOS RESERVADOS</p>
            <p class="text-gray-700 text-xs mt-2">San Salvador, El Salvador · Cultura Skate desde 2020</p>
            <div class="mt-4 flex justify-center gap-4 text-xs text-gray-600">
                <a href="/" class="hover:text-red-600">Inicio</a>
            </div>
        </div>
    </footer>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Inicializar carrusel
        const swiper = new Swiper('.mySwiper', {
            loop: true,
            autoplay: {
                delay: 4500,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            speed: 800,
        });

        // Contadores animados
        function animateCounter(elementId, start, end, duration) {
            let element = document.getElementById(elementId);
            if (!element) return;
            let startTime = null;
            function step(currentTime) {
                if (!startTime) startTime = currentTime;
                let progress = Math.min((currentTime - startTime) / duration, 1);
                let value = Math.floor(progress * (end - start) + start);
                element.innerText = value.toLocaleString();
                if (progress < 1) requestAnimationFrame(step);
                else element.innerText = end.toLocaleString();
            }
            requestAnimationFrame(step);
        }

        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                animateCounter('counterAthletes', 0, 14, 1600);
                animateCounter('counterEvents', 0, 12, 1500);
                animateCounter('counterSpots', 0, 15, 1400);
                animateCounter('counterCommunity', 0, 580, 1800);
                observer.disconnect();
            }
        }, { threshold: 0.3 });
        
        const statsSection = document.querySelector('.grid-cols-2.md\\:grid-cols-4');
        if (statsSection) observer.observe(statsSection);
    </script>
</body>
</html>