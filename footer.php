<?php
/**
 * Alma Buena — 404.php
 *
 * Página de error 404. Mantiene la estética del tema:
 * pantalla completa, fondo oscuro, paleta bordeaux.
 * No rompe el layout scroll-snap del resto del sitio.
 *
 * @package AlmaBuena
 */

get_header();
$img = get_template_directory_uri() . '/images';
?>

  <section class="screen" id="error404" data-s="error404"
           style="background:#0d0d0d; flex-direction:column; gap:0;">

    <div class="img-wrap" style="display:flex; flex-direction:column;
         align-items:center; justify-content:center; background:#0d0d0d;">

      <!-- Logo reutilizando imagen del menú como fondo atenuado -->
      <img
        src="<?php echo esc_url( $img ); ?>/menu.png"
        alt=""
        aria-hidden="true"
        style="position:absolute;inset:0;width:100%;height:100%;
               object-fit:fill;opacity:.08;pointer-events:none;"
      />

      <!-- Contenido 404 centrado -->
      <div style="position:relative;z-index:10;text-align:center;
                  padding:40px 32px; color:#f5e6d3; font-family:Georgia,serif;">

        <p style="font-size:clamp(72px,18vw,120px); font-weight:700;
                  color:#5c1a1a; line-height:1; margin:0 0 8px;">
          404
        </p>

        <p style="font-size:clamp(18px,4vw,26px); letter-spacing:.12em;
                  text-transform:uppercase; margin:0 0 6px; opacity:.9;">
          <?php esc_html_e( 'Página no encontrada', 'alma-buena' ); ?>
        </p>

        <p style="font-size:clamp(13px,3vw,16px); letter-spacing:.06em;
                  opacity:.55; margin:0 0 48px;">
          <?php esc_html_e( 'La página que buscás no existe o fue movida.', 'alma-buena' ); ?>
        </p>

        <!-- Botón volver al inicio — mismo estilo que los hotspots del prototipo -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
           style="display:inline-block; padding:14px 36px;
                  border:1.5px solid rgba(245,230,211,.55);
                  border-radius:100px; color:#f5e6d3;
                  font-family:Georgia,serif; font-size:14px;
                  letter-spacing:.18em; text-transform:uppercase;
                  text-decoration:none; transition:background 200ms, color 200ms;"
           onmouseover="this.style.background='#5c1a1a';this.style.borderColor='#5c1a1a';"
           onmouseout="this.style.background='transparent';this.style.borderColor='rgba(245,230,211,.55)';">
          <?php esc_html_e( 'Volver al inicio', 'alma-buena' ); ?>
        </a>

      </div><!-- /contenido -->
    </div><!-- /img-wrap -->

  </section>

<?php get_footer(); ?>
