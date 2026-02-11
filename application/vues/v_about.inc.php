<section id="about" class="container">
      <h2>À propos</h2>
      <div class="about">
        <div class="text">
          <p>TRIUM est un groupe pop-rock acoustique basé en Aveyron. Nous partageons une seule passion : la musique. Notre répertoire, vivant et varié, va des années 80 jusqu'aux titres actuels.</p>

          <h3>Les membres</h3>
          <ul>
            <?php
            $controleurMembres = new ControleurMembres();
            $membres = $controleurMembres->afficherLesMembres();
            foreach ($membres as $membre): ?>
              <li><strong><?= htmlspecialchars($membre->nomMembre) ?></strong> — <?= htmlspecialchars($membre->instruments ?? '') ?></li>
            <?php endforeach; ?>
          </ul>

          <p>Nous proposons environ 2h30 de reprises, idéales pour cafés-concerts, apéro-concerts, comités des fêtes, campings et soirées privées.</p>

          <p>Notre objectif : vous offrir une soirée chaleureuse, professionnelle et pleine d'énergie pour vous faire danser et sourire.</p>
        </div>
      </div>
    </section>