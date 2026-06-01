<?php
/**
 * Alma Buena — front-page.php
 *
 * Plantilla de portada. WordPress la usa con prioridad máxima
 * cuando se configura una página estática como inicio
 * (Ajustes → Lectura → "Tu página de inicio muestra: Una página estática").
 *
 * Renderiza las 20 pantallas del catálogo scroll-snap
 * fielmente al prototipo original.
 *
 * @package AlmaBuena
 */

get_header();
$img = get_template_directory_uri() . '/images';
?>

  <!-- 01 MENÚ PRINCIPAL -->
  <section class="screen" id="landing" data-s="landing">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/menu.png" alt="Alma Buena Indumentaria — Menú Principal" loading="eager"/>
      <!-- ENCONTRÁ TU OUTFIT: top:584 left:71 w:309 h:55 / 440x956 -->
      <div class="hs" data-go="categorias"     style="top:61.088%;left:16.136%;width:70.227%;height:5.753%"></div>
      <!-- Pagos: top:877 left:17 w:99 h:37 -->
      <div class="hs" data-go="pagos"          style="top:91.736%;left:3.864%;width:22.500%;height:3.870%"></div>
      <!-- Sobre nosotras: top:879 left:145 w:148 h:35 -->
      <div class="hs" data-go="sobre-nosotras" style="top:91.946%;left:32.955%;width:33.636%;height:3.661%"></div>
      <!-- Contacto: top:879 left:327 w:94 h:35 -->
      <div class="hs" data-go="contacto"       style="top:91.946%;left:74.318%;width:21.364%;height:3.661%"></div>
    </div>
    <button class="v-arr v-dn bounce" data-go="categorias" aria-label="Ver categorías">
      <svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
    </button>
  </section>

  <!-- 02 CATEGORÍAS -->
  <section class="screen" id="categorias" data-s="categorias">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/categorias.png" alt="Categorías" loading="lazy"/>
      <!-- Buzos: top:536 left:68 w:305 h:32 -->
      <div class="hs" data-go="buzo1"       style="top:56.066%;left:15.455%;width:69.318%;height:3.347%"></div>
      <!-- Pantalones: top:579 left:68 w:305 h:33 -->
      <div class="hs" data-go="pantalon1"   style="top:60.565%;left:15.455%;width:69.318%;height:3.452%"></div>
      <!-- Conjuntos: top:629 left:66 w:307 h:28 -->
      <div class="hs" data-go="conjuntos1"  style="top:65.795%;left:15.000%;width:69.773%;height:2.929%"></div>
      <!-- Accesorios: top:674 left:66 w:307 h:29 -->
      <div class="hs" data-go="accesorios1" style="top:70.502%;left:15.000%;width:69.773%;height:3.033%"></div>
      <!-- Menú principal: top:879 left:135 w:174 h:35 -->
      <div class="hs" data-go="landing"     style="top:91.946%;left:30.682%;width:39.545%;height:3.661%;border-radius:100px"></div>
    </div>
    <button class="v-arr v-up" data-go="landing" aria-label="Menú principal"><svg viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg></button>
    <button class="v-arr v-dn" data-go="buzo1"   aria-label="Buzos"><svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg></button>
  </section>

  <!-- 03 BUZO 1 -->
  <section class="screen" id="buzo1" data-s="buzo1">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/buzo1.png" alt="Buzo rugby Bordeaux/Navy — $43.000" loading="lazy"/>
      <!-- prev ←: top:890 left:41 w:27 h:35 -->
      <div class="hs" data-go="categorias" style="top:93.096%;left:9.318%;width:6.136%;height:3.661%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:886 left:146 w:157 h:39 -->
      <div class="hs" data-go="landing"    style="top:92.678%;left:33.182%;width:35.682%;height:4.079%;border-radius:100px"></div>
      <!-- next →: top:891 left:367 w:37 h:34 -->
      <div class="hs" data-go="buzo2"      style="top:93.201%;left:83.409%;width:8.409%;height:3.556%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 04 BUZO 2 -->
  <section class="screen" id="buzo2" data-s="buzo2">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/buzo2.png" alt="Buzo Victory Negro — $36.700" loading="lazy"/>
      <!-- prev ←: top:889 left:41 w:30 h:39 -->
      <div class="hs" data-go="buzo1"    style="top:92.991%;left:9.318%;width:6.818%;height:4.079%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:887 left:148 w:154 h:41 -->
      <div class="hs" data-go="landing"  style="top:92.782%;left:33.636%;width:35.000%;height:4.288%;border-radius:100px"></div>
      <!-- next →: top:892 left:362 w:43 h:36 -->
      <div class="hs" data-go="sweater1" style="top:93.305%;left:82.273%;width:9.773%;height:3.766%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 05 SWEATER 1 -->
  <section class="screen" id="sweater1" data-s="sweater1">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/sweater1.png" alt="Sweater Studios Navy/Bordo — $43.000" loading="lazy"/>
      <!-- prev ←: top:893 left:34 w:41 h:30 -->
      <div class="hs" data-go="buzo2"    style="top:93.410%;left:7.727%;width:9.318%;height:3.138%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:891 left:146 w:160 h:32 -->
      <div class="hs" data-go="landing"  style="top:93.201%;left:33.182%;width:36.364%;height:3.347%;border-radius:100px"></div>
      <!-- next →: top:889 left:369 w:34 h:34 -->
      <div class="hs" data-go="sweater2" style="top:92.991%;left:83.864%;width:7.727%;height:3.556%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 06 SWEATER 2 -->
  <section class="screen" id="sweater2" data-s="sweater2">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/sweater2.png" alt="Sweater Drip Bordeaux — $50.000" loading="lazy"/>
      <!-- prev ←: top:894 left:37 w:34 h:30 -->
      <div class="hs" data-go="sweater1"  style="top:93.515%;left:8.409%;width:7.727%;height:3.138%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:891 left:141 w:162 h:33 -->
      <div class="hs" data-go="landing"   style="top:93.201%;left:32.045%;width:36.818%;height:3.452%;border-radius:100px"></div>
      <!-- next →: top:894 left:366 w:38 h:30 -->
      <div class="hs" data-go="pantalon1" style="top:93.515%;left:83.182%;width:8.636%;height:3.138%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 07 PANTALÓN 1 -->
  <section class="screen" id="pantalon1" data-s="pantalon1">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/pantalon1.png" alt="Pantalón Box" loading="lazy"/>
      <!-- prev ←: top:886 left:38 w:34 h:41 -->
      <div class="hs" data-go="sweater2"  style="top:92.678%;left:8.636%;width:7.727%;height:4.289%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:885 left:142 w:164 h:42 -->
      <div class="hs" data-go="landing"   style="top:92.573%;left:32.273%;width:37.273%;height:4.393%;border-radius:100px"></div>
      <!-- next →: top:888 left:368 w:34 h:39 -->
      <div class="hs" data-go="pantalon2" style="top:92.887%;left:83.636%;width:7.727%;height:4.079%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 08 PANTALÓN 2 -->
  <section class="screen" id="pantalon2" data-s="pantalon2">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/pantalon2.png" alt="Pantalón Taupe/Blanco — $25.000" loading="lazy"/>
      <!-- prev ←: top:889 left:33 w:40 h:38 -->
      <div class="hs" data-go="pantalon1" style="top:92.991%;left:7.500%;width:9.091%;height:3.975%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:891 left:145 w:160 h:36 -->
      <div class="hs" data-go="landing"   style="top:93.201%;left:32.955%;width:36.364%;height:3.766%;border-radius:100px"></div>
      <!-- next →: top:890 left:368 w:34 h:37 -->
      <div class="hs" data-go="pantalon3" style="top:93.096%;left:83.636%;width:7.727%;height:3.870%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 09 PANTALÓN 3 -->
  <section class="screen" id="pantalon3" data-s="pantalon3">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/pantalon3.png" alt="Pantalón Navy/Azul/Blanco — $28.000" loading="lazy"/>
      <!-- prev ←: top:887 left:34 w:38 h:36 -->
      <div class="hs" data-go="pantalon2" style="top:92.782%;left:7.727%;width:8.636%;height:3.766%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:890 left:145 w:159 h:33 -->
      <div class="hs" data-go="landing"   style="top:93.096%;left:32.955%;width:36.136%;height:3.452%;border-radius:100px"></div>
      <!-- next →: top:884 left:368 w:37 h:39 -->
      <div class="hs" data-go="pantalon4" style="top:92.469%;left:83.636%;width:8.409%;height:4.079%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 10 PANTALÓN 4 -->
  <section class="screen" id="pantalon4" data-s="pantalon4">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/pantalon4.png" alt="Pantalón 4 — Alma Buena" loading="lazy"/>
      <!-- prev ←: top:883 left:32 w:46 h:45 -->
      <div class="hs" data-go="pantalon3"  style="top:92.364%;left:7.273%;width:10.455%;height:4.707%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:890 left:144 w:163 h:38 -->
      <div class="hs" data-go="landing"    style="top:93.096%;left:32.727%;width:37.045%;height:3.975%;border-radius:100px"></div>
      <!-- next →: top:884 left:367 w:35 h:44 -->
      <div class="hs" data-go="conjuntos1" style="top:92.469%;left:83.409%;width:7.955%;height:4.603%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 11 CONJUNTOS 1 -->
  <section class="screen" id="conjuntos1" data-s="conjuntos1">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/conjuntos1.png" alt="Conjunto Tracksuit Marrón/Crema — $43.000" loading="lazy"/>
      <!-- prev ←: top:883 left:28 w:46 h:42 -->
      <div class="hs" data-go="pantalon4"  style="top:92.364%;left:6.364%;width:10.455%;height:4.393%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:890 left:142 w:169 h:35 -->
      <div class="hs" data-go="landing"    style="top:93.096%;left:32.273%;width:38.409%;height:3.661%;border-radius:100px"></div>
      <!-- next →: top:884 left:362 w:45 h:41 -->
      <div class="hs" data-go="conjuntos2" style="top:92.469%;left:82.273%;width:10.227%;height:4.289%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 12 CONJUNTOS 2 -->
  <section class="screen" id="conjuntos2" data-s="conjuntos2">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/conjuntos2.png" alt="Conjunto 2 — Alma Buena" loading="lazy"/>
      <!-- prev ←: top:884 left:30 w:45 h:43 -->
      <div class="hs" data-go="conjuntos1" style="top:92.469%;left:6.818%;width:10.227%;height:4.497%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:891 left:146 w:159 h:36 -->
      <div class="hs" data-go="landing"    style="top:93.201%;left:33.182%;width:36.136%;height:3.766%;border-radius:100px"></div>
      <!-- next →: top:884 left:360 w:45 h:43 -->
      <div class="hs" data-go="conjuntos3" style="top:92.469%;left:81.818%;width:10.227%;height:4.497%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 13 CONJUNTOS 3 -->
  <section class="screen" id="conjuntos3" data-s="conjuntos3">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/conjuntos3.png" alt="Conjunto 3 — Alma Buena" loading="lazy"/>
      <!-- prev ←: top:888 left:40 w:37 h:33 -->
      <div class="hs" data-go="conjuntos2" style="top:92.887%;left:9.091%;width:8.409%;height:3.452%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:892 left:141 w:167 h:35 -->
      <div class="hs" data-go="landing"    style="top:93.305%;left:32.045%;width:37.955%;height:3.661%;border-radius:100px"></div>
      <!-- next →: top:891 left:364 w:41 h:36 -->
      <div class="hs" data-go="conjuntos4" style="top:93.201%;left:82.727%;width:9.318%;height:3.766%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 14 CONJUNTOS 4 -->
  <section class="screen" id="conjuntos4" data-s="conjuntos4">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/conjuntos4.png" alt="Conjunto 4 — Alma Buena" loading="lazy"/>
      <!-- prev ←: top:893 left:37 w:35 h:27 -->
      <div class="hs" data-go="conjuntos3"  style="top:93.410%;left:8.409%;width:7.955%;height:2.824%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:888 left:141 w:168 h:40 -->
      <div class="hs" data-go="landing"     style="top:92.887%;left:32.045%;width:38.182%;height:4.184%;border-radius:100px"></div>
      <!-- next →: top:891 left:365 w:38 h:29 -->
      <div class="hs" data-go="accesorios1" style="top:93.201%;left:82.955%;width:8.636%;height:3.033%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 15 ACCESORIOS 1 -->
  <section class="screen" id="accesorios1" data-s="accesorios1">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/accesorios1.png" alt="Bufandas Otoño Invierno — $15.000" loading="lazy"/>
      <!-- prev ←: top:884 left:30 w:44 h:50 -->
      <div class="hs" data-go="conjuntos4"  style="top:92.469%;left:6.818%;width:10.000%;height:5.230%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:892 left:146 w:155 h:31 -->
      <div class="hs" data-go="landing"     style="top:93.305%;left:33.182%;width:35.227%;height:3.243%;border-radius:100px"></div>
      <!-- next →: top:887 left:366 w:35 h:36 -->
      <div class="hs" data-go="accesorios2" style="top:92.782%;left:83.182%;width:7.955%;height:3.766%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 16 ACCESORIOS 2 -->
  <section class="screen" id="accesorios2" data-s="accesorios2">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/accesorios2.png" alt="Orejeras Crema/Negro — $20.000" loading="lazy"/>
      <!-- prev ←: top:886 left:31 w:42 h:37 -->
      <div class="hs" data-go="accesorios1" style="top:92.678%;left:7.045%;width:9.545%;height:3.870%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:892 left:143 w:165 h:31 -->
      <div class="hs" data-go="landing"     style="top:93.305%;left:32.500%;width:37.500%;height:3.243%;border-radius:100px"></div>
      <!-- next →: top:886 left:358 w:46 h:45 -->
      <div class="hs" data-go="accesorios3" style="top:92.678%;left:81.364%;width:10.455%;height:4.707%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 17 ACCESORIOS 3 -->
  <section class="screen" id="accesorios3" data-s="accesorios3">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/accesorios3.png" alt="Gorros Pompón — $15.000" loading="lazy"/>
      <!-- prev ←: top:884 left:30 w:46 h:44 -->
      <div class="hs" data-go="accesorios2" style="top:92.469%;left:6.818%;width:10.455%;height:4.603%;min-width:44px;min-height:44px"></div>
      <!-- Menú principal: top:888 left:146 w:159 h:40 -->
      <div class="hs" data-go="landing"     style="top:92.887%;left:33.182%;width:36.136%;height:4.184%;border-radius:100px"></div>
      <!-- next →: top:887 left:363 w:48 h:41 -->
      <div class="hs" data-go="pagos"       style="top:92.782%;left:82.500%;width:10.909%;height:4.289%;min-width:44px;min-height:44px"></div>
    </div>
  </section>

  <!-- 18 MÉTODOS DE PAGO -->
  <section class="screen" id="pagos" data-s="pagos">
    <div class="img-wrap">
      <img class="bg"    src="<?php echo esc_url( $img ); ?>/sobre.png" alt="fondo" loading="lazy"/>
      <img class="layer" src="<?php echo esc_url( $img ); ?>/pagos.png" alt="Métodos de Pago" loading="lazy"/>
      <!-- Menú principal: top:888 left:138 w:163 h:40 -->
      <div class="hs" data-go="landing" style="top:92.887%;left:31.364%;width:37.045%;height:4.184%;border-radius:100px"></div>
    </div>
    <button class="v-arr v-up" data-go="accesorios3" aria-label="Anterior">
      <svg viewBox="0 0 24 24" style="stroke:rgba(255,255,255,.9)"><polyline points="18 15 12 9 6 15"/></svg>
    </button>
    <button class="v-arr v-dn" data-go="sobre-nosotras" aria-label="Siguiente">
      <svg viewBox="0 0 24 24" style="stroke:rgba(255,255,255,.9)"><polyline points="6 9 12 15 18 9"/></svg>
    </button>
  </section>

  <!-- 19 SOBRE NOSOTRAS -->
  <section class="screen" id="sobre-nosotras" data-s="sobre-nosotras">
    <div class="img-wrap">
      <img class="bg" src="<?php echo esc_url( $img ); ?>/sobre.png" alt="Sobre Nosotras — Marisa y Marti" loading="lazy"/>
      <!-- Menú principal: top:888 left:138 w:163 h:40 -->
      <div class="hs" data-go="landing" style="top:92.887%;left:31.364%;width:37.045%;height:4.184%;border-radius:100px"></div>
    </div>
    <button class="v-arr v-up" data-go="pagos"    aria-label="Anterior"><svg viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg></button>
    <button class="v-arr v-dn" data-go="contacto" aria-label="Siguiente"><svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg></button>
  </section>

  <!-- 20 CONTACTO -->
  <section class="screen" id="contacto" data-s="contacto">
    <div class="img-wrap">
      <img class="bg"    src="<?php echo esc_url( $img ); ?>/sobre.png"    alt="fondo" loading="lazy"/>
      <img class="layer" src="<?php echo esc_url( $img ); ?>/contacto.png" alt="Nuestros Contactos" loading="lazy"/>
      <!-- Menú principal: top:888 left:138 w:163 h:42 -->
      <div class="hs" data-go="landing" style="top:92.887%;left:31.364%;width:37.273%;height:4.393%;border-radius:100px"></div>
    </div>
    <button class="v-arr v-up" data-go="sobre-nosotras" aria-label="Anterior">
      <svg viewBox="0 0 24 24" style="stroke:rgba(255,255,255,.9)"><polyline points="18 15 12 9 6 15"/></svg>
    </button>
  </section>

<?php get_footer(); ?>
