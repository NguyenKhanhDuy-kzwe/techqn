<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TechQN | Máy tính và phụ kiện</title>
  <link rel="stylesheet" href="Public/assets/css/icons.css?v=19">
  <link rel="stylesheet" href="Public/assets/css/final.css?v=19">
</head>
<body>
  <?php require __DIR__ . '/header.php'; ?>
  <main class="container qn-home-layout">
    <div class="qn-hero-grid">
      <aside class="qn-categories">
        <h2>Danh mục sản phẩm</h2>
        <?php foreach ([
          'DM01' => ['laptop', 'Laptop'],
          'DM02' => ['monitor', 'PC - Máy tính bàn'],
          'DM03' => ['keyboard', 'Bàn phím'],
          'DM04' => ['headphones', 'Tai nghe'],
        ] as $id => [$icon, $label]): ?>
          <a href="index.php?page=products&amp;categoryId=<?= $id ?>" class="<?= $id === 'DM01' ? 'is-featured' : '' ?>">
            <i class="qn-icon qn-<?= $icon ?>"></i><?= e($label) ?><span>›</span>
          </a>
        <?php endforeach; ?>
      </aside>

      <section class="qn-hero">
        <img class="qn-hero-bg" src="Public/assets/images/banner.png" alt="Build PC Gaming TechQN" onerror="this.src='Public/assets/images/pc.jpg'">
        <div class="qn-hero-overlay">
          <a class="qn-cta" href="index.php?page=products">MUA NGAY</a>
        </div>
      </section>

      <div class="qn-promo-stack">
        <a class="qn-promo-card" href="index.php?page=products&amp;categoryId=DM01">
          <div>
            <h3>ƯU ĐÃI<br>SINH VIÊN</h3>
          </div>
          <i class="qn-icon qn-laptop"></i>
        </a>
        <a class="qn-promo-card" href="index.php?page=products&amp;categoryId=DM03">
          <div>
            <h3>PHỤ KIỆN<br>CHÍNH HÃNG</h3>
          </div>
          <i class="qn-icon qn-keyboard"></i>
        </a>
      </div>
    </div>

    <?php if (!empty($homeProducts)): ?>
      <section class="qn-hotsale-wrap">
        <div class="qn-section-head">
          <div class="qn-hotsale-title">
            <h2><span>HOT</span> SALE CUỐI TUẦN</h2>
            <div class="qn-countdown" id="qnSaleTimer">
              <span class="dot"></span>
              <strong id="cdDays">00</strong> :
              <strong id="cdHours">05</strong> :
              <strong id="cdMins">08</strong> :
              <strong id="cdSecs">21</strong>
              <small>CÒN LẠI</small>
            </div>
          </div>
          <a href="index.php?page=products">Xem tất cả ›</a>
        </div>
        <div class="shop-grid">
          <?php foreach ($homeProducts as $p): ?>
            <article class="shop-card product-tile dark-tile">
              <a href="index.php?page=detail&amp;id=<?= urlencode($p['productId']) ?>">
                <img src="<?= e($p['imagePath']) ?>" alt="<?= e($p['productName']) ?>">
                <h3><?= e($p['productName']) ?></h3>
              </a>
              <strong><?= number_format((float)$p['price'], 0, ',', '.') ?> đ</strong>
              <?php require __DIR__ . '/product-actions.php'; ?>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>
  </main>
  <?php require __DIR__ . '/footer.php'; ?>
  <script>
  (function () {
    let totalSeconds = (5 * 3600) + (8 * 60) + 21;
    const dEl = document.getElementById('cdDays');
    const hEl = document.getElementById('cdHours');
    const mEl = document.getElementById('cdMins');
    const sEl = document.getElementById('cdSecs');
    if (!hEl) return;
    setInterval(() => {
      if (totalSeconds > 0) totalSeconds--;
      const d = Math.floor(totalSeconds / 86400);
      const h = Math.floor((totalSeconds % 86400) / 3600);
      const m = Math.floor((totalSeconds % 3600) / 60);
      const s = totalSeconds % 60;
      dEl.textContent = String(d).padStart(2, '0');
      hEl.textContent = String(h).padStart(2, '0');
      mEl.textContent = String(m).padStart(2, '0');
      sEl.textContent = String(s).padStart(2, '0');
    }, 1000);
  })();
  </script>
</body>
</html>
