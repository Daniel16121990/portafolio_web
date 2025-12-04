<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daniel Perez | Informático Industrial & Hacker</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700;900&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'hacker-black': '#050505',
                        'hacker-dark': '#0a0a0a',
                        'hacker-green': '#00ff41',
                        'hacker-green-dim': '#008F11',
                        'hacker-cyan': '#00f3ff',
                    },
                    fontFamily: {
                        'mono': ['"Share Tech Mono"', 'monospace'],
                        'orbitron': ['"Orbitron"', 'sans-serif'],
                    },
                    backgroundImage: {
                        'grid-pattern': "linear-gradient(to right, #00ff411a 1px, transparent 1px), linear-gradient(to bottom, #00ff411a 1px, transparent 1px)",
                    }
                }
            }
        }
    </script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-hacker-black text-gray-300 font-mono overflow-x-hidden selection:bg-hacker-green selection:text-black">

    <!-- Canvas Background for Matrix/Particles -->
    <canvas id="bgCanvas" class="fixed top-0 left-0 w-full h-full z-0 opacity-20 pointer-events-none"></canvas>

    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 bg-hacker-black/80 backdrop-blur-md border-b border-hacker-green/20">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-2xl font-orbitron font-bold text-hacker-green tracking-wider glitch-hover" data-text="DANIEL_PEREZ">
                DANIEL_PEREZ
            </a>
            <div class="hidden md:flex space-x-8">
                <a href="#home" class="hover:text-hacker-cyan transition-colors duration-300">./INICIO</a>
                <a href="#about" class="hover:text-hacker-cyan transition-colors duration-300">./SOBRE_MI</a>
                <a href="#skills" class="hover:text-hacker-cyan transition-colors duration-300">./SKILLS</a>
                <a href="#projects" class="hover:text-hacker-cyan transition-colors duration-300">./PROYECTOS</a>
                <a href="#contact" class="hover:text-hacker-cyan transition-colors duration-300">./CONTACTO</a>
            </div>
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="md:hidden text-hacker-green text-2xl focus:outline-none z-50 relative w-10 h-10 flex items-center justify-center cursor-pointer pointer-events-auto">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu Overlay (Moved to body for better stacking) -->
    <div id="mobile-menu" class="fixed inset-0 bg-hacker-black/95 backdrop-blur-xl z-[60] transform translate-x-full transition-transform duration-300 md:hidden flex flex-col justify-center items-center space-y-8">
        <a href="#home" class="mobile-link text-2xl font-orbitron text-white hover:text-hacker-green transition-colors">./INICIO</a>
        <a href="#about" class="mobile-link text-2xl font-orbitron text-white hover:text-hacker-green transition-colors">./SOBRE_MI</a>
        <a href="#skills" class="mobile-link text-2xl font-orbitron text-white hover:text-hacker-green transition-colors">./SKILLS</a>
        <a href="#projects" class="mobile-link text-2xl font-orbitron text-white hover:text-hacker-green transition-colors">./PROYECTOS</a>
        <a href="#contact" class="mobile-link text-2xl font-orbitron text-white hover:text-hacker-green transition-colors">./CONTACTO</a>
        
        <button id="close-menu-btn" class="absolute top-6 right-6 text-hacker-green text-3xl">
            <i class="fas fa-times"></i>
        </button>
    </div>


    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Main Content -->
    <main class="relative z-10">
        <!-- Hero Section -->
        <section id="home" class="min-h-screen flex items-center justify-center relative pt-20 overflow-hidden">
            <div class="container mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
                <div class="space-y-6 z-10">
                    <div class="inline-block px-3 py-1 border border-hacker-green/50 rounded text-hacker-green text-sm tracking-widest bg-hacker-black/50 backdrop-blur">
                        SYSTEM_STATUS: ONLINE
                    </div>
                    <h1 class="text-4xl md:text-7xl font-orbitron font-bold leading-tight">
                        <span class="block text-white">HOLA, SOY</span>
                        <span class="block text-hacker-green glitch-text" data-text="DANIEL PEREZ">DANIEL PEREZ</span>
                    </h1>
                    <h2 class="text-2xl md:text-3xl text-hacker-cyan font-bold h-10">
                        <span id="typing-text"></span><span class="cursor-blink">_</span>
                    </h2>
                    <p class="text-lg max-w-lg leading-relaxed text-gray-400">
                        Informático Industrial especializado en desarrollo web, robótica y seguridad. 
                        Construyendo el puente entre el hardware y el software.
                    </p>
                    <div class="flex gap-4 pt-4">
                        <a href="#projects" class="px-8 py-3 bg-hacker-green/10 border border-hacker-green text-hacker-green font-bold hover:bg-hacker-green hover:text-black transition-all duration-300 clip-path-button">
                            VER PROYECTOS
                        </a>
                        <a href="#contact" class="px-8 py-3 border border-hacker-cyan text-hacker-cyan font-bold hover:bg-hacker-cyan hover:text-black transition-all duration-300 clip-path-button">
                            CONTACTAR
                        </a>
                    </div>
                </div>
                
                <div class="relative flex justify-center items-center">
                    <div class="w-80 h-80 md:w-96 md:h-96 relative">
                        <div class="absolute inset-0 border-2 border-hacker-green/30 rounded-full animate-spin-slow"></div>
                        <div class="absolute inset-4 border border-hacker-cyan/30 rounded-full animate-spin-reverse"></div>
                        <div class="absolute inset-8 rounded-full overflow-hidden border-2 border-hacker-green/50 shadow-[0_0_20px_rgba(0,255,65,0.2)] z-10">
                            <img src="imagenes/yo.jpeg" alt="Daniel Perez" class="w-full h-full object-cover opacity-90 grayscale hover:grayscale-0 transition-all duration-500">
                        </div>
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-hacker-black via-transparent to-transparent"></div>
                    </div>
                </div>
            </div>
            
            <!-- Scroll Indicator -->
            <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
                <i class="fas fa-chevron-down text-hacker-green text-2xl"></i>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-12 md:py-20 bg-hacker-dark/50 relative">
            <div class="container mx-auto px-6">
                <h2 class="text-2xl md:text-4xl font-orbitron text-white mb-8 md:mb-12 border-l-4 border-hacker-green pl-4 break-words">
                    ./SOBRE_MI
                </h2>
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div class="bg-hacker-black/50 p-8 border border-hacker-green/20 rounded-lg backdrop-blur-sm hover:border-hacker-green/50 transition-colors duration-300">
                        <p class="text-gray-300 leading-relaxed mb-6">
                            Soy <span class="text-hacker-green font-bold">Daniel Abraham Perez Larico</span>, un apasionado Informático Industrial. Mi mundo gira en torno a la convergencia de la tecnología web y el hardware físico.
                        </p>
                        <p class="text-gray-300 leading-relaxed mb-6">
                            Tengo experiencia en seguridad privada, monitoreo de alarmas y CCTV, lo que me da una perspectiva única sobre sistemas seguros y robustos. Me encanta crear soluciones que integran <span class="text-hacker-cyan">Arduino</span>, bases de datos y aplicaciones web modernas.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-400 font-mono">
                            <li><i class="fas fa-terminal text-hacker-green mr-2"></i>Ubicación: [Tu Ciudad/País]</li>
                            <li><i class="fas fa-terminal text-hacker-green mr-2"></i>Email: [Tu Email]</li>
                            <li><i class="fas fa-terminal text-hacker-green mr-2"></i>Estado: Disponible para proyectos</li>
                        </ul>
                    </div>
                    
                    <!-- Skills Chart -->
                    <div class="bg-hacker-black/50 p-6 border border-hacker-cyan/20 rounded-lg backdrop-blur-sm">
                        <h3 class="text-xl font-orbitron text-hacker-cyan mb-6 text-center">CORE_COMPETENCIES</h3>
                        <canvas id="skillsChart"></canvas>
                    </div>
                </div>
            </div>
        </section>

        <!-- Skills Detail Section -->
        <section id="skills" class="py-12 md:py-20 relative">
            <div class="container mx-auto px-6">
                <h2 class="text-2xl md:text-4xl font-orbitron text-white mb-8 md:mb-12 border-l-4 border-hacker-cyan pl-4 break-words">
                    ./HABILIDADES_TÉCNICAS
                </h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <!-- Skill Items -->
                    <div class="p-4 border border-gray-800 bg-hacker-black/40 hover:border-hacker-green hover:bg-hacker-green/5 transition-all duration-300 group text-center">
                        <i class="fab fa-php text-4xl text-gray-500 group-hover:text-hacker-green mb-3 transition-colors"></i>
                        <h3 class="font-orbitron text-gray-300 group-hover:text-white">PHP</h3>
                    </div>
                    <div class="p-4 border border-gray-800 bg-hacker-black/40 hover:border-hacker-green hover:bg-hacker-green/5 transition-all duration-300 group text-center">
                        <i class="fab fa-js text-4xl text-gray-500 group-hover:text-hacker-green mb-3 transition-colors"></i>
                        <h3 class="font-orbitron text-gray-300 group-hover:text-white">JavaScript</h3>
                    </div>
                    <div class="p-4 border border-gray-800 bg-hacker-black/40 hover:border-hacker-green hover:bg-hacker-green/5 transition-all duration-300 group text-center">
                        <i class="fas fa-database text-4xl text-gray-500 group-hover:text-hacker-green mb-3 transition-colors"></i>
                        <h3 class="font-orbitron text-gray-300 group-hover:text-white">MySQL</h3>
                    </div>
                    <div class="p-4 border border-gray-800 bg-hacker-black/40 hover:border-hacker-green hover:bg-hacker-green/5 transition-all duration-300 group text-center">
                        <i class="fas fa-microchip text-4xl text-gray-500 group-hover:text-hacker-green mb-3 transition-colors"></i>
                        <h3 class="font-orbitron text-gray-300 group-hover:text-white">Arduino</h3>
                    </div>
                    <div class="p-4 border border-gray-800 bg-hacker-black/40 hover:border-hacker-cyan hover:bg-hacker-cyan/5 transition-all duration-300 group text-center">
                        <i class="fab fa-html5 text-4xl text-gray-500 group-hover:text-hacker-cyan mb-3 transition-colors"></i>
                        <h3 class="font-orbitron text-gray-300 group-hover:text-white">HTML5/CSS3</h3>
                    </div>
                    <div class="p-4 border border-gray-800 bg-hacker-black/40 hover:border-hacker-cyan hover:bg-hacker-cyan/5 transition-all duration-300 group text-center">
                        <i class="fab fa-windows text-4xl text-gray-500 group-hover:text-hacker-cyan mb-3 transition-colors"></i>
                        <h3 class="font-orbitron text-gray-300 group-hover:text-white">VB.NET</h3>
                    </div>
                    <div class="p-4 border border-gray-800 bg-hacker-black/40 hover:border-hacker-cyan hover:bg-hacker-cyan/5 transition-all duration-300 group text-center">
                        <i class="fas fa-brain text-4xl text-gray-500 group-hover:text-hacker-cyan mb-3 transition-colors"></i>
                        <h3 class="font-orbitron text-gray-300 group-hover:text-white">AI Tools</h3>
                    </div>
                    <div class="p-4 border border-gray-800 bg-hacker-black/40 hover:border-hacker-cyan hover:bg-hacker-cyan/5 transition-all duration-300 group text-center">
                        <i class="fab fa-github text-4xl text-gray-500 group-hover:text-hacker-cyan mb-3 transition-colors"></i>
                        <h3 class="font-orbitron text-gray-300 group-hover:text-white">GitHub</h3>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section id="projects" class="py-12 md:py-20 bg-hacker-dark/50">
            <div class="container mx-auto px-6">
                <h2 class="text-2xl md:text-4xl font-orbitron text-white mb-8 md:mb-12 border-l-4 border-hacker-green pl-4 break-words">
                    ./PROYECTOS_DESTACADOS
                </h2>
                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Project 1 -->
                    <div class="group relative bg-hacker-black border border-gray-800 hover:border-hacker-green transition-all duration-300 rounded-lg">
                        <div class="h-48 bg-gray-900 relative overflow-hidden">
                            <div class="absolute inset-0 bg-hacker-green/10 group-hover:bg-transparent transition-all duration-300"></div>
                            <!-- Icon/Image placeholder -->
                            <div class="flex items-center justify-center h-full">
                                <i class="fas fa-car text-5xl text-gray-700 group-hover:text-hacker-green transition-colors"></i>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-orbitron text-white mb-2 group-hover:text-hacker-green transition-colors">Alcoholímetro Digital</h3>
                            <p class="text-gray-400 text-sm mb-4">App Android + MySQL + Arduino + VB.NET. Sistema completo de medición y registro.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs px-2 py-1 border border-hacker-green/30 text-hacker-green rounded">Arduino</span>
                                <span class="text-xs px-2 py-1 border border-hacker-green/30 text-hacker-green rounded">Android</span>
                                <span class="text-xs px-2 py-1 border border-hacker-green/30 text-hacker-green rounded">MySQL</span>
                            </div>
                            <a href="#" class="inline-block text-hacker-cyan hover:text-white text-sm font-bold">VER CÓDIGO <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>

                    <!-- Project 2 -->
                    <div class="group relative bg-hacker-black border border-gray-800 hover:border-hacker-green transition-all duration-300 rounded-lg">
                        <div class="h-48 bg-gray-900 relative overflow-hidden">
                            <div class="absolute inset-0 bg-hacker-green/10 group-hover:bg-transparent transition-all duration-300"></div>
                            <div class="flex items-center justify-center h-full">
                                <i class="fas fa-video text-5xl text-gray-700 group-hover:text-hacker-green transition-colors"></i>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-orbitron text-white mb-2 group-hover:text-hacker-green transition-colors">Sistema de Seguridad CCTV</h3>
                            <p class="text-gray-400 text-sm mb-4">Control mediante comandos AT y cámaras. Monitoreo remoto y alertas.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs px-2 py-1 border border-hacker-green/30 text-hacker-green rounded">CCTV</span>
                                <span class="text-xs px-2 py-1 border border-hacker-green/30 text-hacker-green rounded">AT Commands</span>
                            </div>
                            <a href="#" class="inline-block text-hacker-cyan hover:text-white text-sm font-bold">VER CÓDIGO <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>

                    <!-- Project 3 -->
                    <div class="group relative bg-hacker-black border border-gray-800 hover:border-hacker-green transition-all duration-300 rounded-lg">
                        <div class="h-48 bg-gray-900 relative overflow-hidden">
                            <div class="absolute inset-0 bg-hacker-green/10 group-hover:bg-transparent transition-all duration-300"></div>
                            <div class="flex items-center justify-center h-full">
                                <i class="fas fa-microphone text-5xl text-gray-700 group-hover:text-hacker-green transition-colors"></i>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-orbitron text-white mb-2 group-hover:text-hacker-green transition-colors">Control por Voz & Sensores</h3>
                            <p class="text-gray-400 text-sm mb-4">Lectura de temperatura y control por voz mediante comandos AT.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs px-2 py-1 border border-hacker-green/30 text-hacker-green rounded">IoT</span>
                                <span class="text-xs px-2 py-1 border border-hacker-green/30 text-hacker-green rounded">Voice Rec</span>
                            </div>
                            <a href="#" class="inline-block text-hacker-cyan hover:text-white text-sm font-bold">VER CÓDIGO <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="experience" class="py-12 md:py-20 relative">
            <div class="container mx-auto px-6">
                <h2 class="text-2xl md:text-4xl font-orbitron text-white mb-8 md:mb-12 border-l-4 border-hacker-green pl-4 break-words">
                    ./EXPERIENCIA_LABORAL
                </h2>
                <div class="relative border-l-2 border-hacker-green/30 ml-4 md:ml-10 space-y-12">
                    <!-- Experience Item 1 -->
                    <div class="relative pl-8 md:pl-12">
                        <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-hacker-black border-2 border-hacker-green"></div>
                        <div class="bg-hacker-black/50 p-6 border border-gray-800 rounded-lg backdrop-blur-sm hover:border-hacker-green transition-colors">
                            <span class="text-hacker-green text-sm font-mono mb-2 block">2023 - Presente</span>
                            <h3 class="text-xl font-orbitron text-white mb-1">Desarrollador & Seguridad</h3>
                            <h4 class="text-hacker-cyan text-sm mb-4">Freelance / Proyectos Propios</h4>
                            <p class="text-gray-400">Desarrollo de sistemas integrales de seguridad y automatización. Implementación de soluciones IoT con Arduino y monitoreo web.</p>
                        </div>
                    </div>

                    <!-- Experience Item 2 -->
                    <div class="relative pl-8 md:pl-12">
                        <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-hacker-black border-2 border-hacker-cyan"></div>
                        <div class="bg-hacker-black/50 p-6 border border-gray-800 rounded-lg backdrop-blur-sm hover:border-hacker-cyan transition-colors">
                            <span class="text-hacker-cyan text-sm font-mono mb-2 block">2021 - 2023</span>
                            <h3 class="text-xl font-orbitron text-white mb-1">Seguridad Privada & CCTV</h3>
                            <h4 class="text-hacker-cyan text-sm mb-4">Empresa de Seguridad</h4>
                            <p class="text-gray-400">Monitoreo activo de alarmas y sistemas de circuito cerrado. Gestión de protocolos de seguridad y respuesta a incidentes.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-12 md:py-20 bg-hacker-dark/50">
            <div class="container mx-auto px-6">
                <h2 class="text-2xl md:text-4xl font-orbitron text-white mb-8 md:mb-12 border-l-4 border-hacker-green pl-4 break-words">
                    ./INICIAR_CONEXIÓN
                </h2>
                <div class="max-w-2xl mx-auto bg-hacker-black/80 p-8 border border-hacker-green/30 rounded-lg backdrop-blur-md">
                    <form class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-hacker-green text-sm mb-2 font-mono">INPUT: NOMBRE</label>
                                <input type="text" class="w-full bg-hacker-dark border border-gray-700 text-white p-3 focus:border-hacker-green focus:outline-none transition-colors" placeholder="Tu Nombre">
                            </div>
                            <div>
                                <label class="block text-hacker-green text-sm mb-2 font-mono">INPUT: EMAIL</label>
                                <input type="email" class="w-full bg-hacker-dark border border-gray-700 text-white p-3 focus:border-hacker-green focus:outline-none transition-colors" placeholder="tu@email.com">
                            </div>
                        </div>
                        <div>
                            <label class="block text-hacker-green text-sm mb-2 font-mono">INPUT: MENSAJE</label>
                            <textarea class="w-full bg-hacker-dark border border-gray-700 text-white p-3 h-32 focus:border-hacker-green focus:outline-none transition-colors" placeholder="Escribe tu mensaje..."></textarea>
                        </div>
                        <button type="submit" class="w-full py-4 bg-hacker-green/10 border border-hacker-green text-hacker-green font-bold hover:bg-hacker-green hover:text-black transition-all duration-300 clip-path-button">
                            ENVIAR_DATOS >
                        </button>
                    </form>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-hacker-black border-t border-gray-800 py-8 relative z-10">
        <div class="container mx-auto px-6 text-center">
            <div class="flex justify-center space-x-6 mb-6">
                <a href="#" class="text-gray-400 hover:text-hacker-green text-2xl transition-colors"><i class="fab fa-github"></i></a>
                <a href="#" class="text-gray-400 hover:text-hacker-cyan text-2xl transition-colors"><i class="fab fa-linkedin"></i></a>
                <a href="#" class="text-gray-400 hover:text-hacker-green text-2xl transition-colors"><i class="fab fa-instagram"></i></a>
            </div>
            <p class="text-gray-600 font-mono text-sm">
                &copy; 2025 Daniel Perez. <span class="text-hacker-green">System.Exit(0)</span>
            </p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
