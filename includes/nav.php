<?php $current = basename($_SERVER['PHP_SELF'], '.php'); ?>
<nav>
  <div class="nav-inner">
    <a href="/autocentrum/index.php" class="nav-logo">
      <svg viewBox="0 0 32 32" fill="none">
        <rect width="32" height="32" rx="4" fill="#E8601C"/>
        <path d="M6 20 L10 12 L22 12 L26 20" stroke="#fff" stroke-width="2" stroke-linejoin="round"/>
        <circle cx="10" cy="21" r="2.5" fill="#fff"/>
        <circle cx="22" cy="21" r="2.5" fill="#fff"/>
      </svg>
      <div class="nav-logo-text">
        <div class="top">AUTOCENTRUM</div>
        <div class="bottom">DEN HAAG</div>
      </div>
    </a>
    <div class="nav-links">
      <a href="/autocentrum/index.php" class="<?= $current==='index'?'active':'' ?>">Home</a>
      <a href="/autocentrum/over-ons.php" class="<?= $current==='over-ons'?'active':'' ?>">Over Ons</a>
      <a href="/autocentrum/diensten.php" class="<?= $current==='diensten'?'active':'' ?>">Onze Diensten</a>
      <a href="/autocentrum/blog.php" class="<?= $current==='blog'?'active':'' ?>">Blog</a>
      <a href="/autocentrum/contact.php" class="<?= $current==='contact'?'active':'' ?>">Contact</a>
    </div>
    <div class="nav-right">
      <div class="nav-phone">
        <span>📞</span>
        <div>
          <span>Bel ons</span>
          <div class="number">06 34 91 54 87</div>
        </div>
      </div>
      <a href="https://wa.me/31634915487" class="btn-wa">💬 WhatsApp</a>
    </div>
  </div>
</nav>
