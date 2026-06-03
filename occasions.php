<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Occasions â€” Autocentrum Den Haag</title>
  <link rel="stylesheet" href="/autocentrum/style.css?v=2">
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="page-hero">
  <div class="breadcrumb"><a href="/autocentrum/index.php">Home</a><span class="sep">/</span><span>Occasions</span></div>
  <h1>Onze Occasions</h1>
  <p>Bekijk ons actuele aanbod van betrouwbare occasions. Alle auto's zijn gekeurd en rijklaar afgeleverd.</p>
</div>

<div class="filter-bar">
  <select><option>Alle merken</option><option>BMW</option><option>Mercedes-Benz</option><option>Audi</option><option>Volkswagen</option><option>Toyota</option></select>
  <select><option>Alle brandstof</option><option>Benzine</option><option>Diesel</option><option>Elektrisch</option><option>Hybride</option></select>
  <select><option>Alle prijzen</option><option>tot â‚¬ 10.000</option><option>â‚¬ 10.000 â€“ â‚¬ 15.000</option><option>â‚¬ 15.000 â€“ â‚¬ 20.000</option><option>â‚¬ 20.000+</option></select>
  <select><option>Alle jaren</option><option>2020+</option><option>2018â€“2020</option><option>2015â€“2018</option><option>voor 2015</option></select>
</div>

<?php
$occasions = [
  ['ðŸš—','Mercedes-Benz C-Klasse','2016','123.456 km','Benzine','â‚¬ 14.950,â€“'],
  ['ðŸš™','BMW 3-Serie','2018','98.765 km','Benzine','â‚¬ 18.950,â€“'],
  ['ðŸš˜','Audi A4','2017','110.234 km','Diesel','â‚¬ 17.950,â€“'],
  ['ðŸš—','Volkswagen Passat','2019','87.000 km','Diesel','â‚¬ 21.500,â€“'],
  ['ðŸš™','Toyota Camry','2020','54.000 km','Hybride','â‚¬ 26.950,â€“'],
  ['ðŸš˜','Skoda Octavia','2018','102.000 km','Benzine','â‚¬ 13.750,â€“'],
];
?>

<div class="section">
  <div class="occasions-grid">
    <?php foreach ($occasions as $o): ?>
    <div class="occasion-card">
      <div class="occasion-img"><div class="occasion-img-placeholder"><?= $o[0] ?></div></div>
      <div class="occasion-body">
        <h3><?= $o[1] ?></h3>
        <div class="occasion-meta">
          <span><?= $o[2] ?></span>
          <span><?= $o[3] ?></span>
          <span><?= $o[4] ?></span>
        </div>
        <div class="occasion-price"><?= $o[5] ?></div>
        <a href="/autocentrum/contact.php" class="btn-dark">Bekijk Auto &rarr;</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>

