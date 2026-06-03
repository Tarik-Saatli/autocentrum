<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inkoop â€” Autocentrum Den Haag</title>
  <link rel="stylesheet" href="/autocentrum/style.css?v=2">
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="page-hero">
  <div class="breadcrumb"><a href="/autocentrum/index.php">Home</a><span class="sep">/</span><span>Inkoop</span></div>
  <h1>Uw Auto Verkopen?</h1>
  <p>Wij kopen alle merken en modellen op â€” in elke staat. Eerlijke taxatie, direct uitbetaald.</p>
</div>

<div class="section">
  <div class="section-tag">Hoe werkt het?</div>
  <div class="section-title">In 4 stappen uw auto verkopen</div>
  <div class="inkoop-steps">
    <div class="inkoop-step"><div class="step-num">1</div><h3>Aanvragen</h3><p>Vul het formulier in of bel ons. Wij reageren dezelfde dag nog.</p></div>
    <div class="inkoop-step"><div class="step-num">2</div><h3>Taxatie</h3><p>Wij taxeren uw auto eerlijk op basis van de marktwaarde.</p></div>
    <div class="inkoop-step"><div class="step-num">3</div><h3>Bod ontvangen</h3><p>U ontvangt binnen 24 uur een scherp en vrijblijvend bod.</p></div>
    <div class="inkoop-step"><div class="step-num">4</div><h3>Direct uitbetaald</h3><p>Akkoord? Wij regelen alles en betalen direct uit.</p></div>
  </div>

  <div style="background:var(--light);border:1px solid var(--border);border-radius:12px;padding:40px;max-width:640px;">
    <h3 style="font-size:22px;font-weight:700;margin-bottom:24px;">Uw auto aanmelden</h3>
    <form>
      <div class="form-row">
        <div class="form-group"><label>Naam</label><input type="text" placeholder="Jan de Vries"></div>
        <div class="form-group"><label>Telefoon</label><input type="tel" placeholder="06 00 00 00 00"></div>
      </div>
      <div class="form-group"><label>Kenteken</label><input type="text" placeholder="AB-123-C"></div>
      <div class="form-row">
        <div class="form-group"><label>Merk</label><input type="text" placeholder="BMW"></div>
        <div class="form-group"><label>Model</label><input type="text" placeholder="3-Serie"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>Bouwjaar</label><input type="number" placeholder="2018"></div>
        <div class="form-group"><label>Kilometerstand</label><input type="number" placeholder="98000"></div>
      </div>
      <div class="form-group"><label>Opmerkingen</label><textarea placeholder="Eventuele schade, APK geldigheid etc."></textarea></div>
      <button type="submit" class="btn-primary" style="width:100%;justify-content:center;padding:14px;">Aanvraag Versturen</button>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>

