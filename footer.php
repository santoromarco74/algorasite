<footer class="pie">
  <div class="w">
    <div class="pie-colonne">
      <div>
        <a href="index.php" class="logo">
          <?php readfile(__DIR__ . '/img/marchi/algora-marchio.svg'); ?>
          <span>Algora Studio</span>
        </a>
        <p>Software per domini precisi, costruito con chi lo usa ogni giorno.</p>
      </div>
      <div>
        <h2>Studio</h2>
        <ul>
          <li><a href="chi-siamo.php">Chi siamo</a></li>
          <li><a href="chi-siamo.php#approccio">Il nostro approccio</a></li>
          <li><a href="chi-siamo.php#valori">Valori</a></li>
        </ul>
      </div>
      <div>
        <h2>Prodotti</h2>
        <ul>
          <li><a href="foliarium.php">Foliarium</a></li>
          <li><a href="foliarium.php#prezzi">Prezzi</a></li>
          <li><a href="caso-studio.php">Caso studio Savona</a></li>
        </ul>
      </div>
      <div>
        <h2>Contatti</h2>
        <ul>
          <li><a href="contatti.php#demo">Richiedi una demo</a></li>
          <li><a href="contatti.php#domande">Domande frequenti</a></li>
          <li><a href="mailto:info@algorastudio.it">info@algorastudio.it</a></li>
        </ul>
      </div>
    </div>
    <div class="pie-fondo">
      <p>© 2026 Algora Studio, Marco Santoro · P.IVA 01925090092 · Savona, Liguria</p>
      <ul>
        <li><a href="privacy.php">Privacy</a></li>
        <li><a href="privacy.php#cookie">Cookie</a></li>
        <li><a href="archivio.php">Area riservata</a></li>
      </ul>
      <?php /* Le due immagini sono ospitate sul sito, non richiamate da w3.org:
               un'immagine remota comunicherebbe l'IP del visitatore a un
               dominio terzo a ogni pagina (vedi no_zip/LEGGIMI_badge.md). */ ?>
      <div class="badge">
        <a href="https://validator.w3.org/nu/?doc=https%3A%2F%2Falgorastudio.it%2F"><img src="img/badge/valid-html5.png" width="79" height="31" alt="HTML valido" loading="lazy"></a>
        <a href="https://jigsaw.w3.org/css-validator/check/referer"><img src="img/badge/valid-css.png" width="88" height="31" alt="CSS valido" loading="lazy"></a>
      </div>
    </div>
  </div>
</footer>
