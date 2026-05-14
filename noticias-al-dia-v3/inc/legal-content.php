<?php
/**
 * Contenido de páginas legales — Noticias Al Día v3
 * Jurisdicción: Latinoamérica
 * Última actualización: 2026
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function nad3_legal_year() {
    return date( 'Y' );
}

/* ═══════════════════════════════════════════
   POLÍTICA DE PRIVACIDAD
═══════════════════════════════════════════ */
function nad3_privacy_content() {
    $year = nad3_legal_year();
    ob_start(); ?>
    <div class="legal-section-content">
        <p class="legal-updated">Última actualización: enero de <?php echo $year; ?></p>

        <p>En <strong>Noticias Al Día</strong> (<a href="https://noticiasaldiaoficial.com">noticiasaldiaoficial.com</a>) nos comprometemos a proteger tu privacidad. Esta Política de Privacidad explica qué información recopilamos, cómo la usamos y cuáles son tus derechos.</p>

        <h3>1. Responsable del tratamiento</h3>
        <p>El responsable del tratamiento de tus datos personales es <strong>Noticias Al Día</strong>, portal de noticias digital accesible en <a href="https://noticiasaldiaoficial.com">noticiasaldiaoficial.com</a>. Puedes contactarnos en: <a href="mailto:info@noticiasaldiaoficial.com">info@noticiasaldiaoficial.com</a></p>

        <h3>2. Información que recopilamos</h3>
        <p>Podemos recopilar los siguientes tipos de información:</p>
        <ul>
            <li><strong>Datos de navegación:</strong> Dirección IP, tipo de navegador, páginas visitadas, tiempo de permanencia, referente de la visita. Esta información es recopilada automáticamente a través de cookies y tecnologías similares.</li>
            <li><strong>Datos proporcionados voluntariamente:</strong> Nombre y correo electrónico cuando dejas un comentario o utilizas el formulario de contacto.</li>
            <li><strong>Datos de publicidad:</strong> A través de Google AdSense, podemos recopilar información sobre tus intereses para mostrarte publicidad relevante.</li>
        </ul>

        <h3>3. Uso de la información</h3>
        <p>Utilizamos la información recopilada para:</p>
        <ul>
            <li>Proporcionar y mejorar nuestros servicios editoriales.</li>
            <li>Analizar el tráfico y el comportamiento de los usuarios en nuestro sitio.</li>
            <li>Mostrar publicidad personalizada a través de Google AdSense.</li>
            <li>Responder a tus consultas y comentarios.</li>
            <li>Cumplir con obligaciones legales aplicables.</li>
        </ul>

        <h3>4. Google AdSense y publicidad</h3>
        <p>Utilizamos Google AdSense (ID: <strong>ca-pub-6942075930087198</strong>) para mostrar anuncios en nuestro sitio. Google, como proveedor externo, utiliza cookies para mostrar anuncios basados en tus visitas anteriores a nuestro sitio y a otros sitios web.</p>
        <p>Puedes optar por no recibir publicidad personalizada de Google visitando: <a href="https://www.google.com/settings/ads" target="_blank" rel="noopener">Configuración de anuncios de Google</a>. También puedes optar por no utilizar las cookies de un proveedor externo visitando: <a href="http://www.aboutads.info/choices/" target="_blank" rel="noopener">aboutads.info/choices</a></p>

        <h3>5. Cookies</h3>
        <p>Utilizamos cookies propias y de terceros. Para más información, consulta nuestra <a href="#cookies" class="legal-tab-link" data-tab="cookies">Política de Cookies</a>.</p>

        <h3>6. Compartir información con terceros</h3>
        <p>No vendemos, intercambiamos ni transferimos tu información personal a terceros, excepto en los siguientes casos:</p>
        <ul>
            <li><strong>Proveedores de servicio:</strong> Google Analytics, Google AdSense y otros servicios que nos ayudan a operar el sitio, sujetos a sus propias políticas de privacidad.</li>
            <li><strong>Obligación legal:</strong> Cuando sea requerido por ley o autoridad competente.</li>
        </ul>

        <h3>7. Retención de datos</h3>
        <p>Conservamos los datos personales durante el tiempo necesario para los fines descritos en esta política, o según lo exija la ley aplicable. Los comentarios y datos de contacto se conservan mientras sean relevantes para la prestación del servicio.</p>

        <h3>8. Tus derechos</h3>
        <p>De acuerdo con la legislación de protección de datos aplicable en tu país de residencia, puedes tener derecho a:</p>
        <ul>
            <li>Acceder a los datos personales que tenemos sobre ti.</li>
            <li>Solicitar la rectificación de datos inexactos.</li>
            <li>Solicitar la eliminación de tus datos personales.</li>
            <li>Oponerte al tratamiento de tus datos.</li>
            <li>Solicitar la portabilidad de tus datos.</li>
        </ul>
        <p>Para ejercer cualquiera de estos derechos, contáctanos en: <a href="mailto:info@noticiasaldiaoficial.com">info@noticiasaldiaoficial.com</a></p>

        <h3>9. Seguridad</h3>
        <p>Implementamos medidas técnicas y organizativas razonables para proteger tu información contra acceso no autorizado, pérdida o alteración. Sin embargo, ningún sistema de transmisión de datos por Internet es completamente seguro.</p>

        <h3>10. Sitios web de terceros</h3>
        <p>Nuestro sitio puede contener enlaces a sitios web de terceros. No somos responsables de las prácticas de privacidad de esos sitios y te recomendamos revisar sus políticas de privacidad.</p>

        <h3>11. Menores de edad</h3>
        <p>Nuestros servicios no están dirigidos a menores de 13 años. No recopilamos conscientemente información personal de menores. Si eres padre o tutor y crees que tu hijo nos ha proporcionado información personal, contáctanos para eliminarla.</p>

        <h3>12. Cambios a esta política</h3>
        <p>Podemos actualizar esta Política de Privacidad periódicamente. La fecha de la última actualización aparece al inicio de este documento. Te recomendamos revisarla regularmente.</p>

        <h3>13. Contacto</h3>
        <p>Si tienes preguntas sobre esta Política de Privacidad, contáctanos en: <a href="mailto:info@noticiasaldiaoficial.com">info@noticiasaldiaoficial.com</a></p>
    </div>
    <?php
    return ob_get_clean();
}

/* ═══════════════════════════════════════════
   TÉRMINOS DE USO
═══════════════════════════════════════════ */
function nad3_terms_content() {
    $year = nad3_legal_year();
    ob_start(); ?>
    <div class="legal-section-content">
        <p class="legal-updated">Última actualización: enero de <?php echo $year; ?></p>

        <p>Al acceder y utilizar <strong>Noticias Al Día</strong> (<a href="https://noticiasaldiaoficial.com">noticiasaldiaoficial.com</a>), aceptas los siguientes Términos y Condiciones de Uso. Si no estás de acuerdo con alguno de estos términos, te pedimos que no uses el sitio.</p>

        <h3>1. Aceptación de los términos</h3>
        <p>El uso continuado de este sitio web constituye la aceptación plena de los presentes Términos de Uso, así como de la Política de Privacidad y la Política de Cookies de <strong>Noticias Al Día</strong>.</p>

        <h3>2. Descripción del servicio</h3>
        <p><strong>Noticias Al Día</strong> es un portal de noticias digital que publica contenido informativo sobre deportes, política, virales y tendencias. El contenido es de carácter informativo y no constituye asesoramiento profesional de ningún tipo.</p>

        <h3>3. Propiedad intelectual</h3>
        <p>Todo el contenido publicado en este sitio —incluyendo textos, imágenes, gráficos, logotipos, diseño y código fuente— es propiedad de <strong>Noticias Al Día</strong> o de sus respectivos autores y proveedores de contenido, y está protegido por las leyes de propiedad intelectual aplicables.</p>
        <p>Queda expresamente prohibido:</p>
        <ul>
            <li>Reproducir, copiar, distribuir o publicar el contenido sin autorización escrita previa.</li>
            <li>Usar el contenido con fines comerciales sin permiso.</li>
            <li>Modificar o crear obras derivadas del contenido.</li>
            <li>Utilizar técnicas de scraping automatizado sobre el sitio.</li>
        </ul>

        <h3>4. Uso aceptable</h3>
        <p>Al usar este sitio, te comprometes a:</p>
        <ul>
            <li>No utilizar el sitio para ningún propósito ilegal o no autorizado.</li>
            <li>No publicar contenido ofensivo, difamatorio, acosador o que viole derechos de terceros en los comentarios.</li>
            <li>No intentar acceder de forma no autorizada a ninguna parte del sitio o sus sistemas.</li>
            <li>No distribuir spam, malware u otro contenido dañino.</li>
            <li>No interferir con el funcionamiento normal del sitio.</li>
        </ul>

        <h3>5. Contenido de usuarios</h3>
        <p>Si publicas comentarios u otro contenido en el sitio, nos otorgas una licencia no exclusiva, gratuita y mundial para usar, mostrar y distribuir dicho contenido en el sitio. Eres responsable del contenido que publicas y garantizas que no viola derechos de terceros.</p>
        <p>Nos reservamos el derecho de eliminar cualquier comentario o contenido de usuario que consideremos inapropiado, ofensivo o que incumpla estos términos, sin previo aviso.</p>

        <h3>6. Exactitud de la información</h3>
        <p>Nos esforzamos por publicar información precisa y actualizada. Sin embargo, no garantizamos la exactitud, integridad o actualidad del contenido. El uso de la información publicada es bajo tu propia responsabilidad.</p>

        <h3>7. Limitación de responsabilidad</h3>
        <p><strong>Noticias Al Día</strong> no será responsable por:</p>
        <ul>
            <li>Daños directos o indirectos derivados del uso o imposibilidad de uso del sitio.</li>
            <li>Errores u omisiones en el contenido publicado.</li>
            <li>Interrupciones temporales del servicio por mantenimiento o causas técnicas.</li>
            <li>Contenido de sitios web de terceros enlazados desde este sitio.</li>
        </ul>

        <h3>8. Publicidad</h3>
        <p>Este sitio muestra anuncios publicitarios a través de Google AdSense y puede participar en otros programas de afiliados. Los anuncios son proporcionados por terceros y no constituyen respaldo de los productos o servicios anunciados.</p>

        <h3>9. Disponibilidad del servicio</h3>
        <p>Nos reservamos el derecho de modificar, suspender o interrumpir el servicio en cualquier momento, con o sin previo aviso. No seremos responsables ante ti ni ante terceros por dichas modificaciones.</p>

        <h3>10. Modificaciones a los términos</h3>
        <p>Podemos modificar estos Términos de Uso en cualquier momento. Las modificaciones entrarán en vigor al ser publicadas en el sitio. El uso continuado del sitio tras la publicación de los cambios implica la aceptación de los nuevos términos.</p>

        <h3>11. Ley aplicable</h3>
        <p>Estos Términos de Uso se rigen por las leyes aplicables en el territorio donde opera el sitio. Cualquier disputa derivada del uso de este sitio se resolverá conforme a la legislación local aplicable.</p>

        <h3>12. Contacto</h3>
        <p>Para consultas sobre estos Términos de Uso, contáctanos en: <a href="mailto:info@noticiasaldiaoficial.com">info@noticiasaldiaoficial.com</a></p>
    </div>
    <?php
    return ob_get_clean();
}

/* ═══════════════════════════════════════════
   POLÍTICA DE COOKIES
═══════════════════════════════════════════ */
function nad3_cookies_content() {
    $year = nad3_legal_year();
    ob_start(); ?>
    <div class="legal-section-content">
        <p class="legal-updated">Última actualización: enero de <?php echo $year; ?></p>

        <p><strong>Noticias Al Día</strong> utiliza cookies y tecnologías similares para mejorar tu experiencia de navegación y mostrar publicidad relevante. Esta política explica qué son las cookies, cómo las usamos y cómo puedes controlarlas.</p>

        <h3>1. ¿Qué son las cookies?</h3>
        <p>Las cookies son pequeños archivos de texto que se almacenan en tu dispositivo (computadora, tablet o teléfono) cuando visitas un sitio web. Permiten que el sitio recuerde tus preferencias y mejore tu experiencia de navegación.</p>

        <h3>2. Tipos de cookies que utilizamos</h3>

        <h4>2.1 Cookies técnicas (esenciales)</h4>
        <p>Son necesarias para el funcionamiento básico del sitio. Sin ellas, el sitio no puede funcionar correctamente. No requieren tu consentimiento.</p>
        <table class="legal-table">
            <thead><tr><th>Cookie</th><th>Finalidad</th><th>Duración</th></tr></thead>
            <tbody>
                <tr><td>wordpress_*</td><td>Sesión de WordPress (solo para admins)</td><td>Sesión</td></tr>
                <tr><td>wp-settings-*</td><td>Preferencias del panel de WordPress</td><td>1 año</td></tr>
            </tbody>
        </table>

        <h4>2.2 Cookies analíticas</h4>
        <p>Nos ayudan a entender cómo los usuarios interactúan con el sitio para mejorar su funcionamiento.</p>
        <table class="legal-table">
            <thead><tr><th>Cookie</th><th>Proveedor</th><th>Finalidad</th><th>Duración</th></tr></thead>
            <tbody>
                <tr><td>_ga</td><td>Google Analytics</td><td>Distinguir usuarios únicos</td><td>2 años</td></tr>
                <tr><td>_gid</td><td>Google Analytics</td><td>Distinguir usuarios</td><td>24 horas</td></tr>
                <tr><td>_gat</td><td>Google Analytics</td><td>Limitar tasa de solicitudes</td><td>1 minuto</td></tr>
            </tbody>
        </table>

        <h4>2.3 Cookies de publicidad (Google AdSense)</h4>
        <p>Google AdSense (ID: <strong>ca-pub-6942075930087198</strong>) utiliza cookies para mostrar anuncios relevantes basados en tus intereses y visitas previas.</p>
        <table class="legal-table">
            <thead><tr><th>Cookie</th><th>Proveedor</th><th>Finalidad</th><th>Duración</th></tr></thead>
            <tbody>
                <tr><td>__gads</td><td>Google</td><td>Publicidad y frecuencia de anuncios</td><td>2 años</td></tr>
                <tr><td>IDE</td><td>Google DoubleClick</td><td>Anuncios personalizados</td><td>1 año</td></tr>
                <tr><td>DSID</td><td>Google</td><td>Identificación de usuario para anuncios</td><td>2 semanas</td></tr>
                <tr><td>NID</td><td>Google</td><td>Preferencias y anuncios</td><td>6 meses</td></tr>
            </tbody>
        </table>

        <h3>3. Cookies de redes sociales</h3>
        <p>Al compartir contenido en redes sociales o al usar botones de compartir, estas plataformas pueden instalar sus propias cookies:</p>
        <ul>
            <li><strong>Facebook:</strong> Para funcionalidades de compartir y seguimiento. <a href="https://www.facebook.com/policy/cookies/" target="_blank" rel="noopener">Ver política de Facebook</a></li>
            <li><strong>Twitter/X:</strong> Para funcionalidades de compartir. <a href="https://twitter.com/en/privacy" target="_blank" rel="noopener">Ver política de Twitter</a></li>
            <li><strong>YouTube:</strong> Al reproducir videos incrustados. <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Ver política de Google</a></li>
        </ul>

        <h3>4. Cómo controlar las cookies</h3>
        <p>Puedes controlar y/o eliminar las cookies según desees. Puedes eliminar todas las cookies que ya están en tu dispositivo y puedes configurar la mayoría de los navegadores para que no las acepten.</p>

        <h4>En tu navegador:</h4>
        <ul>
            <li><strong>Chrome:</strong> Configuración → Privacidad y seguridad → Cookies y otros datos de sitios</li>
            <li><strong>Firefox:</strong> Opciones → Privacidad y seguridad → Cookies y datos del sitio</li>
            <li><strong>Safari:</strong> Preferencias → Privacidad → Gestionar datos de sitios web</li>
            <li><strong>Edge:</strong> Configuración → Privacidad, búsqueda y servicios → Cookies</li>
        </ul>

        <h4>Para publicidad de Google:</h4>
        <p><a href="https://www.google.com/settings/ads" target="_blank" rel="noopener">Configuración de anuncios de Google</a> — Para optar por no recibir publicidad personalizada.</p>
        <p><a href="http://www.aboutads.info/choices/" target="_blank" rel="noopener">AdChoices</a> — Para gestionar las preferencias de publicidad en línea.</p>

        <h3>5. Impacto de desactivar cookies</h3>
        <p>Si desactivas las cookies, algunas funcionalidades del sitio pueden verse afectadas. Los anuncios seguirán apareciendo, pero no serán personalizados según tus intereses.</p>

        <h3>6. Cambios a esta política</h3>
        <p>Podemos actualizar esta Política de Cookies periódicamente. Te recomendamos revisarla regularmente.</p>

        <h3>7. Contacto</h3>
        <p>Para preguntas sobre el uso de cookies, contáctanos en: <a href="mailto:info@noticiasaldiaoficial.com">info@noticiasaldiaoficial.com</a></p>
    </div>
    <?php
    return ob_get_clean();
}

/* ═══════════════════════════════════════════
   ACERCA DE
═══════════════════════════════════════════ */
function nad3_about_content() {
    ob_start(); ?>
    <div class="legal-section-content">

        <div class="about-hero-text">
            <p class="about-lead">Somos un portal de noticias digital comprometido con la información oportuna, veraz e imparcial para la comunidad hispanohablante.</p>
        </div>

        <h3>Nuestra misión</h3>
        <p><strong>Noticias Al Día</strong> nació con el propósito de mantener informadas a las comunidades hispanohablantes con noticias de impacto, cubiertas con rapidez y responsabilidad. Creemos en el periodismo como servicio público.</p>
        <p>Publicamos las 24 horas del día para que siempre tengas la información más reciente sobre lo que ocurre en el mundo, con especial atención a deportes, política, virales y tendencias.</p>

        <h3>Lo que cubrimos</h3>
        <div class="about-categories">
            <div class="about-cat-item">
                <strong>Deportes</strong>
                <p>Fútbol, béisbol, baloncesto y todos los deportes que apasionan a nuestra comunidad. Resultados, transferencias, análisis y más.</p>
            </div>
            <div class="about-cat-item">
                <strong>Política</strong>
                <p>Cobertura imparcial de los hechos políticos más relevantes de América Latina y el mundo. Sin sesgos, con datos.</p>
            </div>
            <div class="about-cat-item">
                <strong>Virales</strong>
                <p>Las historias que conmueven, sorprenden y conectan a las personas. Contenido que genera conversación.</p>
            </div>
            <div class="about-cat-item">
                <strong>Tendencias</strong>
                <p>Lo que está en boca de todos: cultura, entretenimiento, tecnología y todo lo que marca el momento.</p>
            </div>
        </div>

        <h3>Nuestros principios editoriales</h3>
        <ul>
            <li><strong>Veracidad:</strong> Verificamos la información antes de publicarla. Cuando cometemos errores, los corregimos de forma transparente.</li>
            <li><strong>Oportunidad:</strong> La rapidez importa, pero nunca a expensas de la precisión.</li>
            <li><strong>Independencia:</strong> Nuestra línea editorial no está condicionada por intereses publicitarios o políticos.</li>
            <li><strong>Responsabilidad:</strong> Somos conscientes del impacto que tiene la información y actuamos con ética profesional.</li>
            <li><strong>Transparencia:</strong> Indicamos claramente las fuentes de nuestra información y distinguimos entre noticias y opinión.</li>
        </ul>

        <h3>Correcciones y rectificaciones</h3>
        <p>Si detectas un error en alguno de nuestros artículos, te invitamos a escribirnos a <a href="mailto:info@noticiasaldiaoficial.com">info@noticiasaldiaoficial.com</a>. Nos comprometemos a revisar y corregir los errores verificados de forma oportuna y transparente.</p>

        <h3>Publicidad</h3>
        <p>Noticias Al Día se financia a través de publicidad digital, principalmente mediante Google AdSense. La publicidad que aparece en el sitio no influye en nuestra cobertura editorial. Los artículos patrocinados, si los hubiera, estarán claramente identificados como tal.</p>

        <h3>Síguenos</h3>
        <div class="about-social-links">
            <a href="https://www.facebook.com/NoticiasAlDiaOficial/" target="_blank" rel="noopener noreferrer" class="about-social-btn">Facebook</a>
            <a href="https://x.com/Noticiasaldia__" target="_blank" rel="noopener noreferrer" class="about-social-btn">Twitter / X</a>
            <a href="https://www.instagram.com/noticiasaldia_/" target="_blank" rel="noopener noreferrer" class="about-social-btn">Instagram</a>
            <a href="https://www.youtube.com/@noticiasaldiaoficial" target="_blank" rel="noopener noreferrer" class="about-social-btn">YouTube</a>
            <a href="https://www.tiktok.com/@noticiasaldia_" target="_blank" rel="noopener noreferrer" class="about-social-btn">TikTok</a>
        </div>

        <h3>Contacto editorial</h3>
        <p>Para envío de comunicados, notas de prensa o propuestas editoriales: <a href="mailto:info@noticiasaldiaoficial.com">info@noticiasaldiaoficial.com</a></p>
    </div>
    <?php
    return ob_get_clean();
}

/* ═══════════════════════════════════════════
   CONTACTO
═══════════════════════════════════════════ */
function nad3_contact_content() {
    ob_start(); ?>
    <div class="legal-section-content">

        <p class="about-lead">Estamos disponibles para atender tus consultas, correcciones, propuestas y cualquier otro mensaje.</p>

        <div class="contact-grid">
            <div class="contact-info">
                <h3>Información de contacto</h3>

                <div class="contact-item">
                    <strong>Correo electrónico general:</strong>
                    <a href="mailto:info@noticiasaldiaoficial.com">info@noticiasaldiaoficial.com</a>
                </div>
                <div class="contact-item">
                    <strong>Asuntos legales y privacidad:</strong>
                    <a href="mailto:info@noticiasaldiaoficial.com">info@noticiasaldiaoficial.com</a>
                </div>
                <div class="contact-item">
                    <strong>Noticias y comunicados de prensa:</strong>
                    <a href="mailto:info@noticiasaldiaoficial.com">info@noticiasaldiaoficial.com</a>
                </div>
                <div class="contact-item">
                    <strong>Publicidad:</strong>
                    <a href="mailto:info@noticiasaldiaoficial.com">info@noticiasaldiaoficial.com</a>
                </div>

                <h3 style="margin-top:28px;">Redes sociales</h3>
                <div class="contact-social">
                    <a href="https://www.facebook.com/NoticiasAlDiaOficial/" target="_blank" rel="noopener noreferrer" class="contact-social-link">
                        <strong>Facebook</strong> — @NoticiasAlDiaOficial
                    </a>
                    <a href="https://x.com/Noticiasaldia__" target="_blank" rel="noopener noreferrer" class="contact-social-link">
                        <strong>Twitter / X</strong> — @Noticiasaldia__
                    </a>
                    <a href="https://www.instagram.com/noticiasaldia_/" target="_blank" rel="noopener noreferrer" class="contact-social-link">
                        <strong>Instagram</strong> — @noticiasaldia_
                    </a>
                    <a href="https://www.youtube.com/@noticiasaldiaoficial" target="_blank" rel="noopener noreferrer" class="contact-social-link">
                        <strong>YouTube</strong> — @noticiasaldiaoficial
                    </a>
                    <a href="https://www.tiktok.com/@noticiasaldia_" target="_blank" rel="noopener noreferrer" class="contact-social-link">
                        <strong>TikTok</strong> — @noticiasaldia_
                    </a>
                </div>

                <div class="contact-note">
                    <p>Respondemos todos los correos en un plazo máximo de 48 horas hábiles. Para consultas urgentes, te recomendamos contactarnos también por redes sociales.</p>
                </div>
            </div>

            <div class="contact-form-wrap">
                <h3>Envíanos un mensaje</h3>
                <?php
                if ( shortcode_exists( 'contact-form-7' ) || shortcode_exists( 'wpforms' ) ) {
                    // Si hay CF7 o WPForms instalado
                    echo '<p><em>Por favor utiliza el formulario de contacto instalado en tu sitio.</em></p>';
                } else {
                    // Formulario HTML básico via mailto
                    ?>
                    <form class="legal-contact-form" action="mailto:info@noticiasaldiaoficial.com" method="post" enctype="text/plain">
                        <div class="form-group">
                            <label for="contact-name">Nombre *</label>
                            <input type="text" id="contact-name" name="nombre" required placeholder="Tu nombre completo">
                        </div>
                        <div class="form-group">
                            <label for="contact-email">Correo electrónico *</label>
                            <input type="email" id="contact-email" name="email" required placeholder="tu@email.com">
                        </div>
                        <div class="form-group">
                            <label for="contact-subject">Asunto *</label>
                            <select id="contact-subject" name="asunto" required>
                                <option value="">Selecciona un asunto...</option>
                                <option value="consulta">Consulta general</option>
                                <option value="correccion">Corrección de noticia</option>
                                <option value="prensa">Nota de prensa</option>
                                <option value="publicidad">Publicidad</option>
                                <option value="legal">Asunto legal / DMCA</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="contact-msg">Mensaje *</label>
                            <textarea id="contact-msg" name="mensaje" rows="6" required placeholder="Escribe tu mensaje aquí..."></textarea>
                        </div>
                        <button type="submit" class="form-submit">Enviar mensaje</button>
                        <p class="form-note">* Campos obligatorios. Al enviar aceptas nuestra <a href="#privacidad" class="legal-tab-link" data-tab="privacidad">Política de Privacidad</a>.</p>
                    </form>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
