<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#0b0a0f" />
  <title>Giỏ hàng</title>
  <style>
    :root {
      --bg: #0b0a0f;
      --surface: #15121a;
      --surface-2: #1d1823;
      --line: rgba(255,255,255,.09);
      --text: #f8f1f7;
      --muted: #a69aaa;
      --pink: #ff4fa3;
      --pink-light: #ff91c5;
      --pink-soft: rgba(255,79,163,.11);
      --radius: 18px;
      --shadow: 0 18px 50px rgba(0,0,0,.25);
    }

    * { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100vh;
      color: var(--text);
      background:
        radial-gradient(ellipse at 12% 0%, rgba(255,79,163,.10), transparent 34%),
        radial-gradient(ellipse at 100% 45%, rgba(130,65,155,.08), transparent 30%),
        var(--bg);
      font-family: Inter, "Segoe UI", Arial, sans-serif;
      line-height: 1.5;
    }

    input, textarea, button { font: inherit; }
    .container { width: min(1120px, calc(100% - 40px)); margin: 0 auto; }

    /* Vị trí chèn header của website ở giai đoạn sau. */
    #site-header:empty { display: none; }

    main { padding: 48px 0 70px; }
    .breadcrumb {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 24px;
      color: #8d8192;
      font-size: 12px;
    }
    .breadcrumb .current { color: var(--pink-light); }

    .page-heading {
      display: flex;
      align-items: end;
      justify-content: space-between;
      gap: 20px;
      margin-bottom: 28px;
    }
    .eyebrow {
      margin: 0 0 8px;
      color: var(--pink-light);
      font-size: 10px;
      font-weight: 800;
      letter-spacing: 2px;
      text-transform: uppercase;
    }
    h1 {
      margin: 0;
      font-size: clamp(30px, 4vw, 42px);
      line-height: 1.15;
      letter-spacing: -1.4px;
    }
    h1 span { color: var(--pink); }
    .heading-note { margin: 9px 0 0; color: var(--muted); font-size: 13px; }
    .cart-tag {
      padding: 9px 14px;
      color: #ffd7e9;
      background: var(--pink-soft);
      border: 1px solid rgba(255,79,163,.23);
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
      white-space: nowrap;
    }

    .layout {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 330px;
      align-items: start;
      gap: 22px;
    }
    .left-column { display: grid; gap: 20px; min-width: 0; }
    .panel {
      overflow: hidden;
      background: linear-gradient(145deg, rgba(29,24,35,.97), rgba(18,16,23,.98));
      border: 1px solid var(--line);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
    }
    .panel-heading {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      padding: 19px 22px;
      border-bottom: 1px solid var(--line);
    }
    .panel-title { margin: 0; font-size: 15px; font-weight: 750; }
    .panel-subtitle { margin: 4px 0 0; color: var(--muted); font-size: 11px; }
    .panel-label {
      color: var(--pink-light);
      font-size: 9px;
      font-weight: 800;
      letter-spacing: 1.2px;
      white-space: nowrap;
    }

    /* Vùng trống để bổ sung danh sách sản phẩm bằng PHP sau này. */
    .cart-items {
      min-height: 190px;
      padding: 20px 22px;
    }
    .cart-items:empty::before {
      display: block;
      height: 148px;
      content: "";
      border: 1px dashed rgba(255,79,163,.16);
      border-radius: 12px;
      background: rgba(255,255,255,.012);
    }

    .form-content { padding: 21px 22px 23px; }
    .field-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
    .field { display: grid; gap: 7px; }
    .field.full { grid-column: 1 / -1; }
    .field label { color: #ded1df; font-size: 11px; font-weight: 650; }
    .field input, .field textarea {
      width: 100%;
      padding: 12px 13px;
      color: var(--text);
      background: #100e15;
      border: 1px solid rgba(255,255,255,.10);
      border-radius: 10px;
      outline: none;
      font-size: 11px;
      transition: border-color .2s, box-shadow .2s;
    }
    .field input::placeholder, .field textarea::placeholder { color: #756a7b; }
    .field input:focus, .field textarea:focus {
      border-color: rgba(255,79,163,.65);
      box-shadow: 0 0 0 3px rgba(255,79,163,.08);
    }
    .field textarea { min-height: 86px; resize: vertical; }

    .summary { position: sticky; top: 22px; }
    .summary-content { padding: 20px 21px 22px; }
    .summary-row {
      display: flex;
      justify-content: space-between;
      gap: 14px;
      margin-bottom: 15px;
      color: #b9adbd;
      font-size: 11px;
    }
    .summary-row strong {
      color: #f4eaf3;
      font-size: 11px;
      font-weight: 700;
      white-space: nowrap;
    }
    .summary-row.muted strong { color: #978b9b; font-weight: 600; }
    .divider { height: 1px; margin: 19px 0; background: var(--line); }
    .total-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }
    .total-row span { font-size: 12px; font-weight: 700; }
    .total-row strong { color: var(--pink-light); font-size: 21px; white-space: nowrap; }
    .total-caption { margin: 6px 0 19px; color: #8f8392; font-size: 9px; text-align: right; }
    .checkout-button {
      display: flex;
      width: 100%;
      min-height: 46px;
      align-items: center;
      justify-content: center;
      gap: 9px;
      color: #1b0d16;
      background: linear-gradient(100deg, #ff9bca, #ff4fa3 72%, #f43d92);
      border: 0;
      border-radius: 11px;
      box-shadow: 0 9px 24px rgba(255,79,163,.18);
      font-size: 12px;
      font-weight: 850;
      cursor: default;
    }
    .checkout-button svg { width: 16px; height: 16px; }
    .secure-note {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      margin-top: 14px;
      color: #938799;
      font-size: 9px;
    }
    .secure-note svg { width: 13px; height: 13px; color: #8de0b1; }
    .continue-link {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 7px;
      margin-top: 18px;
      color: #c9bdca;
      font-size: 10px;
      font-weight: 650;
    }
    .continue-link span { color: var(--pink-light); font-size: 14px; }

    footer {
      padding: 22px 0;
      color: #786d7d;
      border-top: 1px solid var(--line);
      text-align: center;
      font-size: 10px;
    }
    footer strong { color: #d5a0bd; }

    @media (max-width: 820px) {
      main { padding-top: 34px; }
      .layout { grid-template-columns: 1fr; }
      .summary { position: static; }
    }
    @media (max-width: 520px) {
      .container { width: calc(100% - 26px); }
      .page-heading { align-items: flex-start; flex-direction: column; gap: 13px; }
      .panel-heading { padding: 17px; }
      .cart-items { padding: 16px 17px; }
      .form-content { padding: 18px 17px; }
      .field-grid { grid-template-columns: 1fr; }
      .field.full { grid-column: auto; }
      .summary-content { padding: 18px 17px 20px; }
    }
  </style>
</head>
<body>
  <!-- KHU VỰC HEADER: sẽ bổ sung giao diện header sau theo yêu cầu. -->
  <div id="site-header"></div>

  <main class="container">
    <div class="breadcrumb">
      <span>Trang chủ</span><span>›</span><span class="current">Giỏ hàng</span>
    </div>

    <section class="page-heading">
      <div>
        <p class="eyebrow">Shopping cart</p>
        <h1>Giỏ hàng <span>của bạn</span></h1>
        <p class="heading-note">Kiểm tra thông tin đơn hàng trước khi đặt hàng.</p>
      </div>
      <div class="cart-tag">GIỎ HÀNG</div>
    </section>

    <div class="layout">
      <div class="left-column">
        <section class="panel" aria-labelledby="cart-heading">
          <div class="panel-heading">
            <div>
              <h2 class="panel-title" id="cart-heading">Sản phẩm trong giỏ hàng</h2>
              <p class="panel-subtitle">Danh sách sản phẩm đã chọn</p>
            </div>
            <span class="panel-label">CART ITEMS</span>
          </div>
          <!-- KHU VỰC SẢN PHẨM: để trống, sẽ bổ sung HTML/PHP hiển thị sản phẩm sau. -->
          <div class="cart-items" id="cart-items"></div>
        </section>

        <section class="panel" aria-labelledby="delivery-heading">
          <div class="panel-heading">
            <div>
              <h2 class="panel-title" id="delivery-heading">Thông tin nhận hàng</h2>
              <p class="panel-subtitle">Thông tin giao hàng cho đơn hàng của bạn</p>
            </div>
            <span class="panel-label">DELIVERY</span>
          </div>
          <div class="form-content">
            <div class="field-grid">
              <div class="field full">
                <label for="address">Địa chỉ nhận hàng</label>
                <input id="address" type="text" placeholder="Nhập địa chỉ nhận hàng của bạn" />
              </div>
              <div class="field full">
                <label for="note">Ghi chú đơn hàng <span style="color:#8f8392;font-weight:400">(không bắt buộc)</span></label>
                <textarea id="note" placeholder="Nhập ghi chú cho đơn hàng (nếu có)"></textarea>
              </div>
            </div>
          </div>
        </section>
      </div>

      <aside class="panel summary" aria-labelledby="summary-heading">
        <div class="panel-heading">
          <div>
            <h2 class="panel-title" id="summary-heading">Tóm tắt đơn hàng</h2>
            <p class="panel-subtitle">Thông tin thanh toán</p>
          </div>
          <span class="panel-label">SUMMARY</span>
        </div>
        <div class="summary-content">
          <div class="summary-row"><span>Số loại sản phẩm</span><strong>—</strong></div>
          <div class="summary-row"><span>Tổng số lượng</span><strong>—</strong></div>
          <div class="summary-row"><span>Tạm tính</span><strong>—</strong></div>
          <div class="summary-row muted"><span>Phí vận chuyển</span><strong>Chưa tính</strong></div>
          <div class="divider"></div>
          <div class="total-row"><span>Tổng tiền</span><strong>—</strong></div>
          <p class="total-caption">Tổng tiền sẽ được cập nhật khi tích hợp dữ liệu sản phẩm.</p>
          <!-- Nút hiện chỉ là phần giao diện, chưa gắn xử lý đặt hàng. -->
          <button class="checkout-button" type="button">
            Tiến hành đặt hàng
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
          </button>
          <div class="secure-note">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg>
            Thông tin đơn hàng được bảo mật
          </div>
          <div class="continue-link"><span>←</span> Tiếp tục xem sản phẩm</div>
        </div>
      </aside>
    </div>
  </main>

  <footer>© 2026 <strong>COMPUTER STORE</strong> · Giao diện mẫu trang giỏ hàng</footer>
</body>
</html>
