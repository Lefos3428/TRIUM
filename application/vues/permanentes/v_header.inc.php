<?php
require_once 'configs/chemins.class.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Groupe Pop Rock - Acoustic Cover</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= Chemins::STYLES ?>style.css">
</head>
<body>
  <div id="fb-root"></div>
    <script async defer crossorigin="anonymous"
      src="https://connect.facebook.net/fr_FR/sdk.js#xfbml=1&version=v18.0">
    </script>
  <header class="site-header">
    <div class="container header-inner">
      <img src="<?= Chemins::IMAGES ?>trium.jpg" alt="Logo du Groupe" class="group-logo">
      <nav class="main-nav" aria-label="Navigation principale">
        <ul>
          <li><a href="#about">À propos</a></li>
          <li><a href="#dates">Dates</a></li>
          <li><a href="#actualites">Actualités</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </nav>
    </div>
  </header>