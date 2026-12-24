</main>
        </div>
    </div>

<!-- POPUP ĐỔI MẬT KHẨU DÙNG CHUNG CHO QUẢN TRỊ & NHÂN VIÊN -->
<div id="pwModal" class="pw-modal-overlay" onclick="closePwModalOutside(event)">
    <div class="pw-modal-card">
        <button type="button" class="pw-close-btn" onclick="closePwModal()" aria-label="Đóng">&times;</button>

        <div class="pw-header">
            <span class="pw-badge">TechQN</span>
            <h2>Đổi mật khẩu</h2>
            <p>Cập nhật mật khẩu tài khoản của bạn để bảo mật tốt hơn.</p>
        </div>

        <form method="POST" action="<?= function_exists('techqnBase') ? qEscape(techqnBase()) : '/techqn/' ?>View/DoiMatKhau.php">
            <?php if (!empty($_SESSION['accountToken'])): ?>
                <input type="hidden" name="token" value="<?= qEscape($_SESSION['accountToken']) ?>">
            <?php endif; ?>

            <div class="pw-group">
                <label for="old_pw">Mật khẩu hiện tại</label>
                <div class="pw-input-wrap">
                    <input type="password" id="old_pw" name="oldPassword" placeholder="Nhập mật khẩu hiện tại" required>
                    <button type="button" class="pw-toggle" onclick="togglePw('old_pw', this)">Hiện</button>
                </div>
            </div>

            <div class="pw-group">
                <label for="new_pw">Mật khẩu mới</label>
                <div class="pw-input-wrap">
                    <input type="password" id="new_pw" name="newPassword" placeholder="Tối thiểu 6 ký tự" required>
                    <button type="button" class="pw-toggle" onclick="togglePw('new_pw', this)">Hiện</button>
                </div>
            </div>

            <div class="pw-group">
                <label for="confirm_pw">Xác nhận mật khẩu mới</label>
                <div class="pw-input-wrap">
                    <input type="password" id="confirm_pw" name="confirmPassword" placeholder="Nhập lại mật khẩu mới" required>
                    <button type="button" class="pw-toggle" onclick="togglePw('confirm_pw', this)">Hiện</button>
                </div>
            </div>

            <button type="submit" class="pw-submit-btn">Lưu mật khẩu mới</button>
            <button type="button" class="pw-cancel-btn" onclick="closePwModal()">Hủy</button>
        </form>
    </div>
</div>

<script>
function openPwModal() {
    var modal = document.getElementById('pwModal');
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}
function closePwModal() {
    var modal = document.getElementById('pwModal');
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }
}
function closePwModalOutside(e) {
    if (e.target.id === 'pwModal') closePwModal();
}
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closePwModal();
});
function togglePw(id, btn) {
    var el = document.getElementById(id);
    if (!el) return;
    if (el.type === 'password') {
        el.type = 'text';
        btn.textContent = 'Ẩn';
    } else {
        el.type = 'password';
        btn.textContent = 'Hiện';
    }
}
document.addEventListener('click', function (e) {
    var link = e.target.closest('a[href*="DoiMatKhau.php"]');
    if (link) {
        e.preventDefault();
        openPwModal();
    }
});
</script>
</body>
</html>