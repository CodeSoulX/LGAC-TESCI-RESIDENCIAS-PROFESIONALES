<?php
require_once __DIR__ . '/includes/config.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Términos y condiciones de uso del portal del Cuerpo Académico LGAC · CCAI.">
    <title>Términos y Condiciones · CCAI LGAC</title>
    <link rel="icon" type="image/svg+xml" href="<?= htmlspecialchars(LOGO_URL, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="stylesheet" href="assets/css/main.css?v=<?= filemtime(__DIR__ . '/assets/css/main.css') ?>">
</head>

<body class="portal-home">
    <?php require __DIR__ . '/includes/portal_header.php'; ?>

    <main class="terms-page">
        <div class="portal-wrap">
            <a class="terms-back" href="index.php">← Volver al portal</a>
            <article class="terms-card">
                <header class="terms-heading">
                    <span class="portal-kicker">Portal del Cuerpo Académico LGAC</span>
                    <h1>Términos y Condiciones</h1>
                    <p>Vigentes desde el 27 de octubre de 2026</p>
                </header>

                <section class="terms-section" aria-labelledby="terms-identity">
                    <h2 id="terms-identity">Responsable y contacto</h2>
                    <p><strong>Responsable institucional:</strong> TIC´s Aplicadas a la Ingeniería</p>
                    <p><strong>Contacto institucional y de privacidad:</strong> Av. Nopaltepec s/n, Col. La Perla, C.P. 54540, Cuautitlán Izcalli, Estado de México; <a href="mailto:investigación@cuautitlan.tecnm.mx">investigación@cuautitlan.tecnm.mx (se va a cambiar a un correo electrónico diferente) </a>.</p>
                </section>

                <section class="terms-section" aria-labelledby="terms-acceptance">
                    <h2 id="terms-acceptance">1. Aceptación y alcance</h2>
                    <p>Estos términos regulan el uso del portal del Cuerpo Académico LGAC de CCAI, destinado a difundir publicaciones, proyectos y actividades académicas, y a permitir que docentes autorizados gestionen su perfil y sus publicaciones. El portal ofrece consulta pública y paneles de acceso restringido para docentes y administración.</p>
                    <p>Al usar el portal o acceder a un panel, la persona usuaria acepta estos términos. Si no está de acuerdo, debe abstenerse de utilizarlo. El Aviso de Privacidad aplicable informa por separado el tratamiento de datos personales y complementa estos términos.</p>
                </section>

                <section class="terms-section" aria-labelledby="terms-accounts">
                    <h2 id="terms-accounts">2. Cuentas y roles de usuario</h2>
                    <p>La administración habilita las cuentas de docentes y administra el portal. Cada persona usuaria debe mantener sus credenciales confidenciales, no compartirlas y avisar sin demora al contacto institucional indicado en esta página si sospecha de un uso no autorizado. La persona titular es responsable de la actividad realizada desde su cuenta, salvo que haya reportado oportunamente el incidente.</p>
                    <p>Las cuentas son personales y su acceso puede suspenderse cuando dejen de estar autorizadas o se usen en contravención de estos términos.</p>
                </section>

                <section class="terms-section" aria-labelledby="terms-use">
                    <h2 id="terms-use">3. Uso aceptable y confidencialidad</h2>
                    <p>El portal debe utilizarse únicamente para su propósito académico e institucional. Se prohíbe intentar acceder a cuentas, datos o funciones sin autorización; interferir con el funcionamiento del portal; o cargar contenido ilícito, malicioso o que infrinja derechos de terceros.</p>
                    <p>Antes de cargar publicaciones, imágenes o documentos, la persona usuaria debe contar con los derechos y autorizaciones necesarios. No debe incluir datos personales, información confidencial ni material de acceso restringido de terceros, salvo que tenga autorización y una base legítima para hacerlo.</p>
                    <p>El contenido se muestra públicamente solo cuando se habilita su visibilidad en el portal. Al habilitarla, la persona usuaria autoriza a CCAI a alojar, reproducir y comunicar ese contenido por medio del portal, de forma no exclusiva y únicamente para su difusión académica mientras permanezca publicado. La titularidad del contenido no se transfiere. La persona usuaria puede solicitar que deje de mostrarse mediante el contacto institucional indicado en esta página, sujeto a las obligaciones legales y de conservación aplicables.</p>
                </section>

                <section class="terms-section" aria-labelledby="terms-data">
                    <h2 id="terms-data">4. Seguridad y protección de datos</h2>
                    <p>El portal trata datos de cuenta y perfil —como nombre, apellidos, correo institucional, grado, especialidad, biografía, fotografía y credenciales—, además de publicaciones y archivos que se carguen. Para la operación y protección de las sesiones puede tratar datos técnicos como dirección IP y navegador. Las áreas protegidas utilizan cookies técnicas de sesión para mantener la autenticación. El aviso de cookies guarda una preferencia durante seis meses para recordar que se consultó; no se usan cookies de analítica ni publicidad. Las publicaciones, perfiles y archivos configurados como visibles pueden ser consultados por cualquier persona.</p>
                    <p>CCAI debe proteger la confidencialidad e integridad de la información mediante controles de acceso y medidas de seguridad proporcionales a los riesgos, y limitar el acceso a quienes lo necesiten para sus funciones. Las personas usuarias deben mantener exactos sus datos y cargar únicamente información pertinente y autorizada.</p>
                    <p>Las solicitudes de acceso, rectificación, cancelación u oposición, así como las demás solicitudes que reconozca la legislación aplicable, pueden dirigirse a la unidad responsable de privacidad mediante los canales oficiales de CCAI. El Aviso de Privacidad debe especificar finalidades, fundamento, conservación, transferencias que correspondan y el procedimiento completo para ejercer derechos, conforme a la normativa mexicana aplicable a la institución.</p>
                    <p>Estos compromisos reflejan principios de gestión de seguridad y privacidad asociados con ISO/IEC 27001 e ISO/IEC 27701, en la medida en que se hayan implementado en la operación del portal. No constituyen una declaración de certificación ni sustituyen el Aviso de Privacidad.</p>
                </section>

                <section class="terms-section" aria-labelledby="terms-service">
                    <h2 id="terms-service">5. Disponibilidad y calidad del servicio</h2>
                    <p>CCAI procurará mantener el portal funcional y corregir fallas, pero puede interrumpir temporalmente el acceso para mantenimiento, actualizaciones o atención de incidentes. No se ofrece un nivel de disponibilidad continuo ni un tiempo de respuesta garantizado. Las fallas o problemas de acceso pueden reportarse al contacto institucional indicado en esta página.</p>
                    <p>La revisión de incidentes, atención de solicitudes y mejora del servicio seguirán los procesos institucionales que correspondan. Esto expresa un enfoque de calidad y mejora continua relacionado con ISO 9001, sin afirmar certificación ni un nivel de servicio no establecido.</p>
                </section>

                <section class="terms-section" aria-labelledby="terms-liability">
                    <h2 id="terms-liability">6. Limitación de responsabilidad y modificaciones al Aviso</h2>
                    <p>Las personas usuarias responden por la legalidad, exactitud y permisos del contenido que cargan. CCAI podrá retirar contenido o restringir cuentas cuando sea necesario para proteger el portal, a terceros o el cumplimiento de obligaciones aplicables.</p>
                    <p>El portal depende de redes y servicios técnicos que pueden presentar interrupciones. En la medida permitida por la ley, CCAI no garantiza disponibilidad ininterrumpida ni responde por perjuicios derivados de interrupciones fuera de su control o del uso no autorizado de credenciales que no se haya reportado oportunamente. Nada de estos términos limita derechos o responsabilidades que no puedan excluirse legalmente.</p>
                    <p>CCAI podrá actualizar estos términos para reflejar cambios del portal o de las obligaciones aplicables. La versión vigente y su fecha se publicarán en esta página; cuando un cambio requiera aceptación, se solicitará antes de continuar usando la función afectada. Cualquier modificación al Aviso de Privacidad se publicará en el propio aviso y se comunicará conforme a la legislación aplicable.</p>
                </section>
            </article>
        </div>
    </main>

    <?php require __DIR__ . '/includes/portal_footer.php'; ?>
</body>

</html>
