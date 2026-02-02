<footer class="bg-dark text-white pt-5 pb-4">
    <div class="container">
        
        <div class="row text-center align-items-center justify-content-center mb-5">
            <div class="col-md-4 d-flex align-items-center justify-content-center gap-2 mb-3 mb-md-0">
                <i class="bi bi-envelope-fill text-primary fs-5"></i>
                <span class="text-white-50">info@mbequipamiento.com.ar</span>
            </div>
            
            <div class="col-md-4 d-flex align-items-center justify-content-center gap-2 footer-divider mb-3 mb-md-0">
                <i class="bi bi-clock-fill text-primary fs-5"></i>
                <span class="text-white-50">Lunes-Viernes de 8:00-17:00 hs</span>
            </div>
            
            <div class="col-md-4 d-flex align-items-center justify-content-center gap-3">
                <a href="https://www.instagram.com/mbequipamiento/" target="_blank" rel="noopener noreferrer" class="text-white text-decoration-none hover-primary">
                    <i class="bi bi-instagram fs-4"></i>
                </a>
                <a href="https://www.facebook.com/mbequipamientocba/" target="_blank" rel="noopener noreferrer" class="text-white text-decoration-none hover-primary">
                    <i class="bi bi-facebook fs-4"></i>
                </a>
                <span class="fw-bold text-white-50">@mbequipamiento</span>
            </div>
        </div>

        <hr class="border-secondary opacity-25 mb-5">

        <div class="row gy-4">
            <div class="col-md-4">
                <div class="d-flex align-items-center mb-3">
                    <h4 class="fw-bold mb-0 me-2">MB.</h4>
                    <i class="bi bi-music-note-beamed text-primary fs-3 icono-latido"></i>
                </div>
                <p class="small text-white-50">Soluciones integrales para eventos en Córdoba.</p>
            </div>

            <div class="col-md-4">
                <h5 class="fw-bold mb-3">Navegación</h5>
                <ul class="list-unstyled text-white-50">
                    <li><a href="inicio" class="text-white-50 text-decoration-none">Inicio</a></li>
                    <li><a href="nosotros" class="text-white-50 text-decoration-none">Nosotros</a></li>
                    <li><a href="servicios" class="text-white-50 text-decoration-none">Servicios</a></li>
                    <li><a href="contacto" class="text-white-50 text-decoration-none">Contacto</a></li>
                </ul>
            </div>

            <div class="col-md-4">
                <h5 class="fw-bold mb-3">Ubicación</h5>
                <ul class="list-unstyled text-white-50">
                    <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> Rio Ceballos, Córdoba</li>
                </ul>
            </div>
        </div>
        
        <div class="border-top border-secondary mt-4 pt-4 text-center small text-white-50 opacity-50">
            &copy; 2026 MB Equipamiento.
        </div>
    </div>
</footer>

<div id="chat-widget" class="chat-widget">
    <span class="chat-tooltip">¡Hola! ¿Te ayudo? 👋</span>
    <button id="chat-toggle" class="chat-btn">
        <div class="lila-avatar">IA</div>
    </button>
    <div class="chat-window" id="chat-window">
        <div class="chat-header">
            <div class="d-flex align-items-center gap-2">
                <div class="lila-avatar">L</div> 
                <div class="d-flex flex-column">
                    <span class="fw-bold">Lila 🤖</span>
                    <span class="small opacity-75" style="font-size: 11px;">En línea ahora</span>
                </div>
            </div>
            <button id="chat-close" class="btn-close btn-close-white small"></button>
        </div>
        <div class="chat-body" id="chat-body">
            <div class="bot-msg">
                ¡Hola! Soy <b>Lila</b>, tu asistente virtual en MB. 💜 <br>
                ¿En qué puedo ayudarte hoy?
            </div>
            <div class="chat-options">
                <button class="option-btn" onclick="responder('presupuesto')">💸 Quiero pedir presupuesto</button>
                <button class="option-btn" onclick="responder('envios')">🚚 ¿Hacen envíos?</button>
                <button class="option-btn" onclick="responder('ubicacion')">📍 ¿Dónde están ubicados?</button>
                <button class="option-btn" onclick="responder('contacto')">📞 Quiero hablar con un humano</button>
            </div>
        </div>
    </div>
</div>

<div class="eq-overlay active">
    <div class="eq-bar"></div>
    <div class="eq-bar"></div>
    <div class="eq-bar"></div>
    <div class="eq-bar"></div>
    <div class="eq-bar"></div>
</div>

<script>
    /* ===========================
       1. LÓGICA DE TRANSICIÓN (EQ)
       =========================== */
    document.addEventListener("DOMContentLoaded", () => {
        const overlay = document.querySelector('.eq-overlay');
        const links = document.querySelectorAll('a');

        // A. ENTRADA (Al cargar la página)
        // El overlay empieza con 'active' (cubriendo).
        // Apenas carga, le agregamos 'finished' para que las barras se vayan para arriba.
        if (overlay) {
            setTimeout(() => {
                overlay.classList.add('finished');
                overlay.classList.remove('active'); // Limpieza
            }, 100); 
        }

        // B. SALIDA (Al hacer clic en un link)
        links.forEach(link => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                const target = link.getAttribute('target');
                const esLinkValido = href && !href.startsWith('#') && !href.startsWith('mailto:') && !href.startsWith('tel:') && !href.startsWith('javascript:') && target !== '_blank';

                if (esLinkValido) {
                    e.preventDefault();

                    // 1. Reseteamos las barras abajo (sin animación para que sea instantáneo)
                    if (overlay) {
                        overlay.classList.remove('finished'); 
                        
                        // Forzamos un 'reflow' para que el navegador capte el cambio
                        void overlay.offsetWidth; 

                        // 2. Activamos la subida (Efecto Ola)
                        overlay.classList.add('active');
                    }

                    // 3. Esperamos el tiempo de la animación más larga (0.2s delay + 0.5s duración = 0.7s aprox)
                    // Pero lo cortamos antes (0.6s) para que sea ágil
                    setTimeout(() => {
                        window.location.assign(href);
                    }, 600);
                }
            });
        });
    });

    /* ===========================
       2. LÓGICA DEL CHAT (Sin cambios)
       =========================== */
    const chatToggle = document.getElementById('chat-toggle');
    const chatWindow = document.getElementById('chat-window');
    const chatClose = document.getElementById('chat-close');
    const chatBody = document.getElementById('chat-body');

    if(chatToggle) {
        chatToggle.addEventListener('click', () => {
            if (chatWindow.style.display === 'flex') {
                chatWindow.style.display = 'none';
            } else {
                chatWindow.style.display = 'flex';
            }
        });
    }

    if(chatClose) {
        chatClose.addEventListener('click', () => { 
            chatWindow.style.display = 'none'; 
        });
    }

    function responder(opcion) {
        let textoUsuario = "";
        let respuestaBot = "";

        if(opcion === 'presupuesto') {
            textoUsuario = "💸 Quiero pedir presupuesto";
            respuestaBot = "¡Genial! Para pasarte un número exacto, necesito saber fecha y equipos. <br><br>👉 Escribinos al <a href='https://wa.me/5493518521530' target='_blank' style='color:#6f42c1; font-weight:bold;'>WhatsApp</a> y te respondo al toque.";
        } else if(opcion === 'envios') {
            textoUsuario = "🚚 ¿Hacen envíos?";
            respuestaBot = "¡Sí, claro! Vamos a todos lados: Mendiolaza, Villa Allende, Córdoba Capital y alrededores. Llevamos, armamos y desarmamos. 💪";
        } else if(opcion === 'ubicacion') {
            textoUsuario = "📍 ¿Dónde están ubicados?";
            respuestaBot = "Nuestra base está en <b>Rio Ceballos</b>. Trabajamos principalmente con envíos, pero si necesitás venir, coordinamos una cita previa. 📅";
        } else if(opcion === 'contacto') {
            textoUsuario = "📞 Quiero hablar con un humano";
            respuestaBot = "¡Entendido! Te paso con mis compañeros humanos. <br><br>Hacé clic acá: <a href='https://wa.me/5493518521530' target='_blank' style='color:#6f42c1; font-weight:bold;'>Abrir WhatsApp</a>";
        }

        let userDiv = document.createElement('div');
        userDiv.className = 'user-msg';
        userDiv.innerHTML = textoUsuario;
        if(chatBody) chatBody.appendChild(userDiv);
        if(chatBody) chatBody.scrollTop = chatBody.scrollHeight;

        setTimeout(() => {
            let botDiv = document.createElement('div');
            botDiv.className = 'bot-msg';
            botDiv.innerHTML = respuestaBot;
            if(chatBody) chatBody.appendChild(botDiv);
            if(chatBody) chatBody.scrollTop = chatBody.scrollHeight;
        }, 600);
    }
</script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        /* LÓGICA DE CONTADORES (STATS) */
        const statsSection = document.querySelector('.stats-section');
        let activated = false; // Candado para que no se ejecute dos veces

        if (statsSection) {
            // El observador detecta cuando llegás a la sección haciendo scroll
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !activated) {
                        
                        const counters = document.querySelectorAll('.counter');
                        
                        counters.forEach(counter => {
                            // Obtenemos el número final
                            const target = +counter.getAttribute('data-target');
                            const duration = 2000; // Tarda 2 segundos
                            const increment = target / (duration / 16); // Cálculo de velocidad
                            let current = 0;

                            const updateCounter = () => {
                                current += increment;
                                if (current < target) {
                                    // Detecta si lleva % o +
                                    const suffix = counter.parentElement.innerText.includes('%') ? '%' : '+';
                                    counter.innerText = Math.ceil(current) + suffix;
                                    requestAnimationFrame(updateCounter);
                                } else {
                                    // Final
                                    const suffix = counter.parentElement.innerText.includes('%') ? '%' : '+';
                                    counter.innerText = target + suffix;
                                }
                            };
                            updateCounter();
                        });

                        activated = true; // Bloqueamos para que no repita
                    }
                });
            }, { threshold: 0.5 }); // Se activa cuando ves el 50% de la sección

            observer.observe(statsSection);
        }
    });
</script>