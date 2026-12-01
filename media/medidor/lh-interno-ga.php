<?php
/**
 * Plugin Name: LevanteHUB · Google Analytics sin tus visitas
 * Description: Marca como tráfico interno (traffic_type=internal) las visitas del dueño, su equipo y los agentes: editores conectados, navegadores marcados con ?interno=1 y navegadores automáticos. Así el filtro «Internal Traffic» de Analytics las quita y solo queda el tráfico real. En aluacatering.es además envía los datos a la propiedad ALUA de la cuenta LevanteHUB.
 * Version: 1.0 (1-dic-2026)
 */
if (!defined('ABSPATH')) exit;
add_action('wp_head', function () {
    if (is_admin()) return;
    $logged = is_user_logged_in() ? 'true' : 'false';
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    $extra = $host === 'aluacatering.es' ? 'G-MN5P4VRYWK' : '';
    ?>
<script>
(function(){
  var interno = <?php echo $logged; ?>;
  try {
    var q = new URLSearchParams(location.search).get('interno');
    if (q === '1') localStorage.setItem('lh_interno', '1');
    if (q === '0') localStorage.removeItem('lh_interno');
    if (localStorage.getItem('lh_interno') === '1') interno = true;
  } catch (e) {}
  if (navigator.webdriver || /HeadlessChrome|Playwright|Puppeteer|Selenium|Lighthouse|Claude|Anthropic/i.test(navigator.userAgent)) interno = true;
  window.dataLayer = window.dataLayer || [];
  window.gtag = window.gtag || function(){ dataLayer.push(arguments); };
  if (interno) gtag('set', { traffic_type: 'internal' });
  var extra = '<?php echo $extra; ?>';
  if (extra) {
    var s = document.createElement('script'); s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + extra;
    document.head.appendChild(s);
    gtag('js', new Date());
    gtag('config', extra, interno ? { traffic_type: 'internal' } : {});
  }
})();
</script>
<?php
}, 1);
