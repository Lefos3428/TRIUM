<?php
session_start(); // Pour éviter erreurs SESSIONS

ob_start(); // Pour éviter erreur COOKIES

require_once 'configs/chemins.class.php';
require_once Chemins::CONFIGS . 'mysql_config.class.php';
require_once Chemins::CONTROLEURS . 'ControleurMembres.class.php';
$vue = ['hero', 'about', 'dates', 'blog', 'contact'];
require_once Chemins::VUES_PERMANENTES . 'v_header.inc.php';
for ($i = 0; $i < count($vue); $i++) {
  require_once Chemins::VUES . "v_" . $vue[$i] . ".inc.php";
}
require_once Chemins::VUES_PERMANENTES . 'v_footer.inc.php';
?>
