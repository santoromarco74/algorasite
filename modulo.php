<?php
// Modulo di contatto, condiviso da foliarium.php (demo) e contatti.php.
// Richiede $provenienza impostata prima dell'include ('demo' o 'contatti'):
// serve soltanto a riportare qui l'utente se l'invio non riesce, e non
// viene salvata nel database.
?>
<form action="invia-contatto.php" method="POST">
  <input type="hidden" name="provenienza" value="<?= $provenienza ?>">
  <div class="form-row">
    <div class="form-group">
      <label for="nome">Nome e cognome</label>
      <input type="text" id="nome" name="nome" autocomplete="name" maxlength="100" required>
    </div>
    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" autocomplete="email" maxlength="100" required>
    </div>
    <div class="form-group">
      <label for="ente">Ente o studio (facoltativo)</label>
      <input type="text" id="ente" name="ente" autocomplete="organization" maxlength="100">
    </div>
    <div class="form-group">
      <label for="tipo">Categoria (facoltativa)</label>
      <select id="tipo" name="tipo">
        <option value="">Seleziona</option>
        <option>Archivio di Stato</option>
        <option>Archivio storico comunale</option>
        <option>Studio notarile</option>
        <option>Genealogista professionista</option>
        <option>Fondazione culturale</option>
        <option>Università / Centro di ricerca</option>
        <option>Altro</option>
      </select>
    </div>
  </div>
  <div class="form-group">
    <label for="messaggio"><?= $provenienza === 'demo' ? 'Descrivi brevemente la tua esigenza' : 'Messaggio' ?></label>
    <textarea id="messaggio" name="messaggio" required<?= $provenienza === 'demo' ? ' placeholder="Per esempio: gestiamo l\'archivio catastale di 15 comuni e vogliamo renderlo consultabile."' : '' ?>></textarea>
  </div>
  <div class="form-consenso">
    <input type="checkbox" id="consenso" name="consenso" value="1" required>
    <label for="consenso">Ho letto l'<a href="privacy.php">informativa privacy</a> e acconsento al trattamento dei miei dati personali per ricevere una risposta a questa richiesta.</label>
  </div>
  <button type="submit" class="form-submit"><?= $provenienza === 'demo' ? 'Richiedi la demo' : 'Invia il messaggio' ?></button>
  <p class="form-note">Rispondiamo entro 24 ore lavorative, senza impegno.</p>
</form>
