<header class="institutional-header">
    <div class="portal-wrap institutional-top">
        <div class="institutional-brand">
            <img class="institutional-logo" src="<?= htmlspecialchars(LOGO_URL, ENT_QUOTES, 'UTF-8') ?>" alt="">
            <div class="institutional-name">
                <strong>Cuerpo Académico</strong>
                <span>TIC aplicadas a la Ingeniería</span>
            </div>
        </div>
        <button class="portal-menu-toggle" type="button" aria-expanded="false" aria-controls="portal-shortcuts">
            <span class="sr-only">Abrir menú de navegación</span>
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 6h18M3 12h18M3 18h18" />
            </svg>
        </button>
        <nav class="portal-shortcuts" id="portal-shortcuts" aria-label="Accesos principales">
            <div class="portal-wrap">
                <a class="portal-shortcut" href="<?= BASE_URL ?>/Proyectos">
                    <span class="portal-shortcut-icon" aria-hidden="true"><svg viewBox="0 0 32 32">
                            <path d="M2.3 24V4.5a2 2 0 0 1 2-2h8.2l3.1 3.8H27a2 2 0 0 1 2 2v4.2" />
                            <path d="M7.6 10h20.2a1.8 1.8 0 0 1 1.7 2.4l-4.9 12.3a1.8 1.8 0 0 1-1.7 1.1H3.8a1.8 1.8 0 0 1-1.7-2.4l4-11.9A2 2 0 0 1 7.6 10Z" />
                        </svg></span>
                    <span><strong>Proyectos</strong><small>Trabajo en colaboración</small></span>
                </a>
                <a class="portal-shortcut" href="<?= BASE_URL ?>/Recursos">
                    <span class="portal-shortcut-icon" aria-hidden="true"><svg viewBox="0 0 32 32">
                            <path d="M8 3h11l8 8v18H8z" />
                            <path d="M19 3v9h8M13 18h9M13 23h9" />
                        </svg></span>
                    <span><strong>Recursos</strong><small>Artículos y Imagenes</small></span>
                </a>
                <a class="portal-shortcut" href="<?= BASE_URL ?>/Nosotros">
                    <span class="portal-shortcut-icon" aria-hidden="true"><svg viewBox="0 0 32 32">
                            <circle cx="16.5" cy="13.2" r="3.6" />
                            <path d="M18.5 16.6c-1.4 1.6-3.4 2.5-5.7 2.7l-1.5.1c-2.6.2-4.6 2.4-4.6 5v2.7c0 .7.6 1.3 1.3 1.3h11.3" />
                            <circle cx="23" cy="21.2" r="3.8" />
                            <path d="M23 20.7v2.3" />
                            <circle cx="23" cy="19.1" r=".35" />
                        </svg></span>
                    <span><strong>Sobre Nosotros</strong><small>¡Conócenos!</small></span>
                </a>
               
                <a class="portal-shortcut" href="<?= BASE_URL ?>/Integrantes">
                    <span class="portal-shortcut-icon" aria-hidden="true"><svg viewBox="0 0 32 32">
                            <circle cx="16" cy="9" r="4" />
                            <circle cx="6" cy="13" r="3" />
                            <circle cx="26" cy="13" r="3" />
                            <path d="M8 26v-2a8 8 0 0 1 16 0v2zM1.5 25v-2a5 5 0 0 1 6-4.9M30.5 25v-2a5 5 0 0 0-6-4.9" />
                        </svg></span>
                    <span><strong>Integrantes</strong><small>Conoce a nuestro equipo</small></span>
                </a>
            </div>
        </nav>
    </div>
</header>
<script src="<?= BASE_URL ?>/assets/js/portal-navigation.js?v=<?= filemtime(__DIR__ . '/../assets/js/portal-navigation.js') ?>" defer></script>
<script src="<?= BASE_URL ?>/assets/js/theme-toggle.js?v=<?= filemtime(__DIR__ . '/../assets/js/theme-toggle.js') ?>" defer></script>
<section class="portal-intro">
    <div class="portal-wrap portal-intro-row">
        <div>
            <span class="portal-kicker">Tecnológico de Estudios Superiores de Cuautitlán Izcalli</span>
            <h1>Cuerpo Académico <span>TIC'S aplicadas a la Ingeniería</span></h1>
            <p>Investigación, docencia e innovación tecnológica para un mejor futuro.</p>
        </div>
    </div>
</section>