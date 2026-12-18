<?php $baza_cale = $baza_cale ?? ''; ?>
  <footer class="subsol">
    <div class="container subsol-rand">
      <p>&copy; 2026 Aripi românești · Marius Gabriel Ion, grupa 951 GID</p>
      <p>
        <a href="<?= e($baza_cale) ?>despre.php">Despre</a> ·
        <a href="<?= e($baza_cale) ?>contact.php">Contact</a> ·
        <a href="<?= e($baza_cale) ?>confidentialitate.php">Confidențialitate</a> ·
        <button type="button" id="schimba-cookie" class="subsol-link-btn">Preferințe cookie-uri</button>
      </p>
    </div>
  </footer>

  <section id="banner-cookie" class="banner-cookie" aria-labelledby="banner-cookie-titlu" hidden>
    <h2 id="banner-cookie-titlu">Preferințe pentru cookie-uri și stocare locală</h2>
    <p>Site-ul folosește cookie-uri esențiale de sesiune (autentificare și protecție CSRF). Preferințele opționale de statistică locală se activează doar cu acordul dvs. Detalii în <a href="<?= e($baza_cale) ?>confidentialitate.php">Politica de confidențialitate</a>.</p>
    <div class="banner-butoane">
      <button type="button" id="cookie-accept">Accept opționale</button>
      <button type="button" id="cookie-refuz">Refuz opționale</button>
    </div>
  </section>
</body>
</html>
