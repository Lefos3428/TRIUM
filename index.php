<?php
require_once 'configs/chemins.class.php';
$vue = ['hero', 'about', 'dates', 'blog', 'contact'];
require_once Chemins::VUES_PERMANENTES . 'v_header.inc.php';
for ($i = 0; $i < count($vue); $i++) {
  require_once Chemins::VUES . "v_" . $vue[$i] . ".inc.php";
}
require_once Chemins::VUES_PERMANENTES . 'v_footer.inc.php';
?>
