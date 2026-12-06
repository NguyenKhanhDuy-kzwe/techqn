<?php
$money = fn($v) => number_format((float)$v, 0, ',', '.') . ' đ';
$sum = isset($items) ? array_sum(array_map(fn($i) => (float)$i['price'] * $i['quantity'], $items)) : 0;
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>TechQN | <?= e(match($screen) { 'products' => 'Sản phẩm', 'detail' => ($product['productName'] ?? 'Chi tiết sản phẩm'), 'cart' => 'Giỏ hàng', default => 'Đặt hàng' }) ?></title>
  <link rel="stylesheet" href="Public/assets/css/icons.css?v=19">
  <link rel="stylesheet" href="Public/assets/css/final.css?v=19">
</head>
<body>
  <?php require __DIR__ . '/header.php'; ?>
  <main class="container shop56">
    <?php if (!empty($error)): ?>
      <p class="shop-error" role="alert"><?= e($error) ?></p>
    <?php endif; ?>

    <?php if ($screen === 'products'): ?>
<h1>Danh sách sản phẩm</h1>
      <form class="shop-filter" method="get">
        <input type="hidden" name="page" value="products">
        <input name="keyword" placeholder="Tìm sản phẩm…" value="<?= e($keyword) ?>">
        <select name="categoryId">
          <option value="">Tất cả danh mục</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= e($c['categoryId']) ?>" <?= $filters['categoryId'] === $c['categoryId'] ? 'selected' : '' ?>><?= e($c['categoryName']) ?></option>
          <?php endforeach; ?>
        </select>
        <select name="brand">
          <option value="">Tất cả thương hiệu</option>
          <?php foreach ($brands as $b): ?>
            <option <?= $filters['brand'] === $b ? 'selected' : '' ?>><?= e($b) ?></option>
          <?php endforeach; ?>
        </select>
        <input type="number" min="0" name="minPrice" placeholder="Giá từ" value="<?= e($filters['minPrice']) ?>">
        <input type="number" min="0" name="maxPrice" placeholder="Giá đến" value="<?= e($filters['maxPrice']) ?>">
        <button type="submit">Lọc / Tìm kiếm</button>
        <a href="index.php?page=products">Xóa bộ lọc</a>
      </form>
      <p><?= count($products) ?> sản phẩm được tìm thấy</p>
      <div class="shop-grid">
        <?php foreach ($products as $p): ?>
          <article class="shop-card product-tile">
            <a href="index.php?page=detail&amp;id=<?= urlencode($p['productId']) ?>">
              <img loading="lazy" src="<?= e($p['imagePath']) ?>" alt="<?= e($p['productName']) ?>">
              <h3><?= e($p['productName']) ?></h3>
            </a>
            <strong><?= $money($p['price']) ?></strong>
            <?php require __DIR__ . '/product-actions.php'; ?>
          </article>
        <?php endforeach; ?>
      </div>

    <?php elseif ($screen === 'detail'): ?>
<div class="shop-detail">
        <img src="<?= e($product['imagePath']) ?>" alt="<?= e($product['productName']) ?>">
        <section>
          <h1><?= e($product['productName']) ?></h1>
          <h2><?= $money($product['price']) ?></h2>
          <p><strong>Thương hiệu:</strong> <?= e($product['brand'] ?: 'Chính hãng') ?> · <strong>Tồn kho:</strong> <?= e($product['stockQuantity']) ?> sản phẩm</p>

          <?php $canBuyDetail = (int)$product['stockQuantity'] > 0 && (!$user || ($user['permission'] ?? '') === 'customer'); ?>
          <?php if ($canBuyDetail): ?>
            <form class="detail-buy-form" method="post">
              <input type="hidden" name="csrf" value="<?= e(Auth::token()) ?>">
              <label>Số lượng
                <input type="number" name="quantity" min="1" max="<?= e($product['stockQuantity']) ?>" value="1" required>
              </label>
              <button type="submit" class="btn-detail-cart" name="action" value="cart"><i class="qn-icon qn-cart"></i>Thêm vào giỏ hàng</button>
              <button type="submit" class="btn-detail-buy" name="action" value="buy">Mua ngay</button>
            </form>
          <?php elseif ((int)$product['stockQuantity'] <= 0): ?>
            <p class="shop-error">Sản phẩm hiện đang tạm hết hàng.</p>
          <?php endif; ?>

          <p><?= nl2br(e($product['description'])) ?></p>
        </section>
      </div>

      <h2>Thông số kỹ thuật</h2>
      <?php if ($specs):
      $specLabels = [
        'cpu' => 'Vi xử lý (CPU)',
        'ram' => 'Bộ nhớ RAM',
        'storage' => 'Ổ cứng lưu trữ',
        'graphicsCard' => 'Card đồ họa (GPU)',
        'gpu' => 'Card đồ họa (GPU)',
        'display' => 'Màn hình',
        'screenSize' => 'Kích thước màn hình',
        'webcam' => 'Camera / Webcam',
        'bluetooth' => 'Kết nối Bluetooth',
        'battery' => 'Dung lượng pin',
        'weight' => 'Trọng lượng',
        'operatingSystem' => 'Hệ điều hành',
        'os' => 'Hệ điều hành',
        'ports' => 'Cổng kết nối',
        'mainboard' => 'Bo mạch chủ (Mainboard)',
        'psu' => 'Nguồn máy tính (PSU)',
        'caseType' => 'Vỏ máy tính (Case)',
        'cooling' => 'Tản nhiệt',
        'switchType' => 'Loại Switch',
        'keycap' => 'Chất liệu Keycap',
        'layout' => 'Bố cục phím (Layout)',
        'connection' => 'Chuẩn kết nối',
        'backlight' => 'Đèn nền LED',
        'driverSize' => 'Kích thước màng loa (Driver)',
        'frequencyResponse' => 'Dải tần số',
        'microphone' => 'Micro đàm thoại',
        'noiseCancelling' => 'Chống ồn',
      ];
      ?>
        <table class="spec-table">
          <?php foreach ($specs as $k => $v): ?>
            <tr>
              <th><?= e($specLabels[$k] ?? ucfirst((string)$k)) ?></th>
              <td><?= e($v) ?></td>
            </tr>
          <?php endforeach; ?>
        </table>
      <?php else: ?>
        <p>Đang cập nhật thông số kỹ thuật.</p>
      <?php endif; ?>

      <h2>Đánh giá sản phẩm (<?= count($reviews) ?>)</h2>
      <?php if ($reviews): ?>
        <p>Điểm trung bình: <strong><?= number_format(array_sum(array_column($reviews, 'rating')) / count($reviews), 1) ?> / 5</strong></p>
      <?php endif; ?>
      <?php foreach ($reviews as $r): ?>
        <article class="shop-card">
          <strong>
            <?php for ($star = 1; $star <= 5; $star++): ?>
              <i class="qn-icon qn-star <?= $star <= (int)$r['rating'] ? 'filled' : '' ?>" aria-hidden="true"></i>
            <?php endfor; ?>
            <span class="rating-number"><?= e($r['rating']) ?>/5</span>
          </strong>
          <p><?= e($r['comment']) ?></p>
          <?php if ($cid === (int)$r['customerId']): ?>
            <form method="post">
              <input type="hidden" name="csrf" value="<?= e(Auth::token()) ?>">
              <input type="hidden" name="reviewId" value="<?= e($r['reviewId']) ?>">
              <button type="submit" name="action" value="deleteReview">Xóa đánh giá</button>
            </form>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
      <?php if ($cid): ?>
        <form method="post" class="shop-shipping">
          <input type="hidden" name="csrf" value="<?= e(Auth::token()) ?>">
          <label>Điểm đánh giá
            <select name="rating" required>
              <option value="">Chọn số sao</option>
              <?php for ($n = 5; $n >= 1; $n--): ?>
                <option value="<?= $n ?>"><?= str_repeat("★", $n) ?> (<?= $n ?>/5)</option>
              <?php endfor; ?>
            </select>
          </label>
          <label>Nhận xét
            <textarea name="comment" required maxlength="1000" placeholder="Chia sẻ trải nghiệm sử dụng sản phẩm của bạn..."></textarea>
          </label>
          <button type="submit" name="action" value="review">Gửi đánh giá</button>
        </form>
      <?php endif; ?>

    <?php elseif ($screen === 'cart'): ?>
      <h1>Giỏ hàng của bạn</h1>
      <?php if (!$items): ?>
        <div class="shop-card empty-cart-box">
          <p>Giỏ hàng của bạn hiện đang trống.</p>
          <a class="shop-button" href="index.php?page=products">Khám phá sản phẩm ngay</a>
        </div>
      <?php else: ?>
        <div class="cart-toolbar" id="cartToolbar" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
          <label class="cart-check-label">
            <input type="checkbox" id="selectAllCart">
            <span>Chọn tất cả (<span id="totalCartItems"><?= count($items) ?></span> sản phẩm)</span>
          </label>
          <button
            type="submit"
            form="cartCheckoutForm"
            name="action"
            value="remove_selected"
            id="btnRemoveSelected"
            disabled
            class="btn-danger-soft"
          >Xóa đã chọn (<span id="removeSelectedCount">0</span>)</button>
        </div>

        <div id="cartItemsContainer">
          <?php foreach ($items as $i):
            $lineTotal = (float)$i['price'] * (int)$i['quantity'];
          ?>
            <article class="shop-line" data-product-id="<?= e($i['productId']) ?>" data-price="<?= e((string)$i['price']) ?>" data-max="<?= e((string)($i['stockQuantity'] ?? 99)) ?>">
              <label class="cart-item-check" title="Chọn sản phẩm này">
                <input
                  type="checkbox"
                  class="cart-item-checkbox"
                  name="selected[]"
                  form="cartCheckoutForm"
                  value="<?= e($i['productId']) ?>"
                  data-subtotal="<?= e((string)$lineTotal) ?>"
                >
              </label>
              <img src="<?= e($i['imagePath']) ?>" alt="<?= e($i['productName']) ?>">
              <div>
                <a href="index.php?page=detail&amp;id=<?= urlencode($i['productId']) ?>"><strong><?= e($i['productName']) ?></strong></a>
                <p>
                  <?= $money($i['price']) ?> × <span class="line-qty-text"><?= (int)$i['quantity'] ?></span>
                  = <strong class="line-subtotal-text" style="color:var(--price);"><?= $money($lineTotal) ?></strong>
                </p>
              </div>
              <form method="post" class="cart-auto-form" style="display:flex;align-items:center;gap:8px;">
                <input type="hidden" name="csrf" value="<?= e(Auth::token()) ?>">
                <input type="hidden" name="productId" value="<?= e($i['productId']) ?>">
                <div class="qty-stepper" style="display:inline-flex;align-items:center;border:1px solid var(--line,#dbe3ef);border-radius:10px;overflow:hidden;background:#fff;">
                  <button type="button" class="btn-qty-minus" aria-label="Giảm số lượng" style="width:32px;height:36px;border:0;background:#f8fafc;color:#0f172a;font-weight:700;cursor:pointer;">−</button>
                  <input
                    type="number"
                    class="cart-qty-input"
                    name="quantity"
                    min="1"
                    max="<?= e($i['stockQuantity'] ?? 99) ?>"
                    value="<?= e($i['quantity']) ?>"
                    required
                    style="width:48px;height:36px;border:0;text-align:center;font-weight:700;margin:0;padding:0;"
                  >
                  <button type="button" class="btn-qty-plus" aria-label="Tăng số lượng" style="width:32px;height:36px;border:0;background:#f8fafc;color:#0f172a;font-weight:700;cursor:pointer;">+</button>
                </div>
                <button type="submit" name="action" value="remove" class="btn-cart-remove" formnovalidate>Xóa</button>
              </form>
            </article>
          <?php endforeach; ?>
        </div>

        <form id="cartCheckoutForm" method="post" class="cart-checkout-bar">
          <input type="hidden" name="csrf" value="<?= e(Auth::token()) ?>">
          <div class="cart-summary-info">
            <span>Đã chọn: <strong id="selectedCount">0</strong> sản phẩm</span>
            <span class="cart-total-price">Tổng tạm tính: <strong id="selectedTotal">0 đ</strong></span>
          </div>
          <button type="submit" name="action" value="checkout_selected" id="btnCheckoutSelected" disabled>Tiến hành đặt hàng</button>
        </form>

        <script>
        (function () {
          const selectAll = document.getElementById('selectAllCart');
          const countEl = document.getElementById('selectedCount');
          const totalEl = document.getElementById('selectedTotal');
          const totalCartItemsEl = document.getElementById('totalCartItems');
          const btnCheckout = document.getElementById('btnCheckoutSelected');
          const btnRemoveSelected = document.getElementById('btnRemoveSelected');
          const removeSelectedCountEl = document.getElementById('removeSelectedCount');
          const checkoutForm = document.getElementById('cartCheckoutForm');
          const container = document.getElementById('cartItemsContainer');
          const toolbar = document.getElementById('cartToolbar');

          function getCheckboxes() {
            return Array.from(document.querySelectorAll('.cart-item-checkbox'));
          }

          function renderEmptyIfNeeded() {
            if (getCheckboxes().length === 0) {
              if (toolbar) toolbar.remove();
              if (checkoutForm) checkoutForm.remove();
              if (container) {
                container.innerHTML = '<div class="shop-card empty-cart-box"><p>Giỏ hàng của bạn hiện đang trống.</p><a class="shop-button" href="index.php?page=products">Khám phá sản phẩm ngay</a></div>';
              }
            }
          }

          function refreshSummary() {
            const checkboxes = getCheckboxes();
            let count = 0;
            let total = 0;
            checkboxes.forEach(cb => {
              if (cb.checked) {
                count++;
                total += parseFloat(cb.dataset.subtotal || '0');
              }
            });
            if (countEl) countEl.textContent = String(count);
            if (totalEl) totalEl.textContent = total.toLocaleString('vi-VN') + ' đ';
            if (btnCheckout) btnCheckout.disabled = (count === 0);
            if (btnRemoveSelected) {
              btnRemoveSelected.disabled = (count === 0);
              btnRemoveSelected.style.opacity = (count === 0) ? '0.45' : '1';
              btnRemoveSelected.style.cursor = (count === 0) ? 'not-allowed' : 'pointer';
            }
            if (removeSelectedCountEl) removeSelectedCountEl.textContent = String(count);
            if (selectAll) {
              selectAll.checked = (checkboxes.length > 0 && count === checkboxes.length);
            }
            if (totalCartItemsEl) {
              totalCartItemsEl.textContent = String(checkboxes.length);
            }
          }

          if (selectAll) {
            selectAll.addEventListener('change', function () {
              getCheckboxes().forEach(cb => { cb.checked = selectAll.checked; });
              refreshSummary();
            });
          }

          if (btnRemoveSelected && checkoutForm) {
            btnRemoveSelected.addEventListener('click', async function (e) {
              e.preventDefault();
              const checked = getCheckboxes().filter(cb => cb.checked);
              if (checked.length === 0) return;

              const fd = new FormData(checkoutForm);
              fd.set('action', 'remove_selected');
              checked.forEach(cb => fd.append('selected[]', cb.value));

              btnRemoveSelected.disabled = true;
              try {
                const res = await fetch('index.php?page=cart', {
                  method: 'POST',
                  headers: { 'X-Requested-With': 'XMLHttpRequest' },
                  body: fd
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                  alert(data.error || 'Không thể xóa các sản phẩm đã chọn.');
                  refreshSummary();
                  return;
                }
                checked.forEach(cb => {
                  const row = cb.closest('.shop-line');
                  if (row) row.remove();
                });
                refreshSummary();
                renderEmptyIfNeeded();
              } catch (err) {
                checkoutForm.submit();
              }
            });
          }

          document.querySelectorAll('#cartItemsContainer .shop-line').forEach(line => {
            const form = line.querySelector('.cart-auto-form');
            const input = line.querySelector('.cart-qty-input');
            const minusBtn = line.querySelector('.btn-qty-minus');
            const plusBtn = line.querySelector('.btn-qty-plus');
            const removeBtn = line.querySelector('.btn-cart-remove');
            const cb = line.querySelector('.cart-item-checkbox');
            const qtyText = line.querySelector('.line-qty-text');
            const subText = line.querySelector('.line-subtotal-text');
            const maxQty = parseInt(line.dataset.max || '99', 10);
            const unitPrice = parseFloat(line.dataset.price || '0');
            let lastValidQty = parseInt(input.value, 10) || 1;
            let timer = null;

            cb.addEventListener('change', refreshSummary);

            function applyLocalPreview(qty) {
              const subtotal = unitPrice * qty;
              qtyText.textContent = String(qty);
              subText.textContent = subtotal.toLocaleString('vi-VN') + ' đ';
              cb.dataset.subtotal = String(subtotal);
              refreshSummary();
            }

            async function syncQuantity(qty) {
              const fd = new FormData(form);
              fd.set('action', 'update');
              fd.set('quantity', String(qty));
              try {
                const res = await fetch('index.php?page=cart', {
                  method: 'POST',
                  headers: { 'X-Requested-With': 'XMLHttpRequest' },
                  body: fd
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                  alert(data.error || 'Không thể cập nhật số lượng.');
                  input.value = String(lastValidQty);
                  applyLocalPreview(lastValidQty);
                  return;
                }
                lastValidQty = qty;
                if (data.item) {
                  input.value = String(data.item.quantity);
                  applyLocalPreview(data.item.quantity);
                }
              } catch (err) {
                input.value = String(lastValidQty);
                applyLocalPreview(lastValidQty);
              }
            }

            function triggerUpdate(newQty) {
              let q = parseInt(newQty, 10);
              if (isNaN(q) || q < 1) q = 1;
              if (q > maxQty) q = maxQty;
              input.value = String(q);
              applyLocalPreview(q);
              clearTimeout(timer);
              timer = setTimeout(() => syncQuantity(q), 200);
            }

            minusBtn.addEventListener('click', () => {
              const cur = parseInt(input.value, 10) || 1;
              if (cur > 1) triggerUpdate(cur - 1);
            });

            plusBtn.addEventListener('click', () => {
              const cur = parseInt(input.value, 10) || 1;
              if (cur < maxQty) triggerUpdate(cur + 1);
            });

            input.addEventListener('change', () => triggerUpdate(input.value));

            if (removeBtn) {
              removeBtn.addEventListener('click', async (e) => {
                e.preventDefault();
                const fd = new FormData(form);
                fd.set('action', 'remove');
                try {
                  const res = await fetch('index.php?page=cart', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd
                  });
                  const data = await res.json();
                  if (res.ok && data.ok) {
                    line.remove();
                    refreshSummary();
                    renderEmptyIfNeeded();
                  }
                } catch (err) {
                  form.submit();
                }
              });
            }
          });

          refreshSummary();
        })();
        </script>
      <?php endif; ?>

    <?php else: ?>
<h1><?= !empty($direct) ? 'Mua ngay' : 'Đặt hàng' ?></h1>
      <?php if ($orderId): ?>
        <div class="shop-card">
          <p role="status" class="profile-success">Đặt hàng thành công! Mã đơn hàng: <strong><?= e($orderId) ?></strong>. Trạng thái: Chờ xác nhận.</p>
          <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:14px;">
            <a class="shop-button" href="index.php?page=orders">Xem lịch sử đơn hàng</a>
          </div>
        </div>
      <?php elseif (!$items): ?>
        <div class="shop-card">
          <p>Bạn chưa chọn sản phẩm nào trong giỏ hàng để đặt mua.</p>
          <a class="shop-button" href="index.php?page=cart">Quay lại giỏ hàng chọn sản phẩm</a>
        </div>
      <?php else: ?>
        <div class="shop-detail">
          <form method="post" class="shop-shipping">
            <input type="hidden" name="csrf" value="<?= e(Auth::token()) ?>">
            <?php
            $defaults = [
              'receiverName' => trim(($customer['lastName'] ?? '') . ' ' . ($customer['firstName'] ?? '')),
              'receiverPhone' => $customer['phone'] ?? '',
              'receiverEmail' => $customer['email'] ?? '',
              'houseNumber' => $customer['address'] ?? '',
            ];
            foreach ([
              'receiverName' => 'Họ tên người nhận',
              'receiverPhone' => 'Số điện thoại',
              'receiverEmail' => 'Email',
              'province' => 'Tỉnh / Thành phố',
              'city' => 'Quận / Huyện',
              'ward' => 'Phường / Xã',
              'houseNumber' => 'Số nhà, tên đường',
              'note' => 'Ghi chú giao hàng (không bắt buộc)',
            ] as $k => $label): ?>
              <label><?= e($label) ?>
                <input name="<?= e($k) ?>" value="<?= e($_POST[$k] ?? $defaults[$k] ?? '') ?>" <?= $k === 'note' ? '' : 'required' ?>>
              </label>
            <?php endforeach; ?>
            <button type="submit">Xác nhận đặt hàng COD</button>
          </form>
          <section>
            <h2>Tóm tắt đơn hàng (<?= count($items) ?> sản phẩm)</h2>
            <?php foreach ($items as $i): ?>
              <article class="shop-line">
                <img src="<?= e($i['imagePath']) ?>" alt="<?= e($i['productName']) ?>">
                <div>
                  <strong><?= e($i['productName']) ?></strong>
                  <p><?= $money($i['price']) ?> × <?= e($i['quantity']) ?> = <?= $money($i['price'] * $i['quantity']) ?></p>
                </div>
              </article>
            <?php endforeach; ?>
            <p>Tạm tính: <strong><?= $money($sum) ?></strong></p>
            <p>Phí vận chuyển: <strong><?= $money(DonHangController::SHIPPING_FEE) ?></strong></p>
            <h2>Tổng thanh toán: <?= $money($sum + DonHangController::SHIPPING_FEE) ?></h2>
            <p>Hình thức thanh toán: <strong>Thanh toán khi nhận hàng (COD)</strong></p>
          </section>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </main>
  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
