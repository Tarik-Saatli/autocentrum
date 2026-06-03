<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact — Autocentrum Den Haag</title>
  <link rel="stylesheet" href="/autocentrum/style.css?v=3">
</head>
<body>
<?php include 'includes/nav.php'; ?>
<?php
$success = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!empty($_POST['naam']) && !empty($_POST['email']) && !empty($_POST['bericht'])) { $success = true; }
  else { $error = 'Vul alle verplichte velden in.'; }
}
?>
<div class="page-hero">
  <div class="breadcrumb"><a href="/autocentrum/index.php">Home</a><span class="sep">/</span><span>Contact</span></div>
  <h1>Contact</h1>
  <p>Neem gerust contact met ons op. Wij staan voor u klaar.</p>
</div>
<div class="section">
  <div class="contact-grid">
    <div>
      <div class="section-tag">Onze Gegevens</div>
      <h2 style="font-size:24px;font-weight:700;margin-bottom:24px;">Autocentrum Den Haag</h2>
      <div class="contact-info-items">
        <div class="contact-info-item"><div class="ico">📍</div><div><div class="lbl">Adres</div><div class="val">Waterpas 92H<br>2495AM Den Haag</div></div></div>
        <div class="contact-info-item"><div class="ico">📞</div><div><div class="lbl">Telefoon</div><div class="val"><a href="tel:0634915487">06 34 91 54 87</a></div></div></div>
        <div class="contact-info-item"><div class="ico">💬</div><div><div class="lbl">WhatsApp</div><div class="val"><a href="https://wa.me/31634915487">+31 6 34 91 54 87</a></div></div></div>
        <div class="contact-info-item"><div class="ico">✉️</div><div><div class="lbl">E-mail</div><div class="val"><a href="mailto:asolmazzz@hotmail.com">asolmazzz@hotmail.com</a></div></div></div>
        <div class="contact-info-item"><div class="ico">🕐</div><div><div class="lbl">Openingstijden</div><div class="val">Maandag t/m Vrijdag<br>09:00 – 18:00</div></div></div>
      </div>
    </div>
    <div class="contact-form-box">
      <h3>Stuur ons een bericht</h3>
      <?php if ($success): ?>
        <div style="background:#f0fdf4;border:1px solid #86efac;border-radius:8px;padding:14px 18px;margin-bottom:20px;color:#166534;font-weight:600;">✅ Bedankt! Wij nemen zo snel mogelijk contact met u op.</div>
      <?php elseif ($error): ?>
        <div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:8px;padding:14px 18px;margin-bottom:20px;color:#9a3412;font-weight:600;">⚠️ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="POST">
        <div class="form-row">
          <div class="form-group"><label>Naam *</label><input type="text" name="naam" placeholder="Uw naam" value="<?= htmlspecialchars($_POST['naam'] ?? '') ?>" required></div>
          <div class="form-group"><label>Telefoon</label><input type="tel" name="telefoon" placeholder="06 00 00 00 00" value="<?= htmlspecialchars($_POST['telefoon'] ?? '') ?>"></div>
        </div>
        <div class="form-group"><label>E-mail *</label><input type="email" name="email" placeholder="uw@email.nl" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required></div>
        <div class="form-group">
          <label>Onderwerp</label>
          <select name="onderwerp">
            <option>Auto Reparatie</option><option>Auto Inkoop</option><option>Auto Verkoop</option><option>Onderhoud</option><option>Anders</option>
          </select>
        </div>
        <div class="form-group"><label>Bericht *</label><textarea name="bericht" placeholder="Hoe kunnen wij u helpen?"><?= htmlspecialchars($_POST['bericht'] ?? '') ?></textarea></div>
        <button type="submit" class="btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:15px;">Verstuur Bericht</button>
      </form>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>
