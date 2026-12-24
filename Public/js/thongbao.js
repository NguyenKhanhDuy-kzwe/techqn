(function () {
    function openBox(type, message, callback) {
        var colors = {success:'#16a34a',error:'#dc2626',warning:'#e5a000',confirm:'#e5a000'};
        var titles = {success:'Thành công!',error:'Thất bại!',warning:'Cảnh báo!',confirm:'Xác nhận thao tác'};
        var icons = {success:'✓',error:'×',warning:'⚠',confirm:'?'};
        var overlay = document.createElement('div');
        overlay.className = 'tb-overlay';
        var box = document.createElement('div');
        box.className = 'tb-box';
        box.setAttribute('role','dialog');
        box.setAttribute('aria-modal','true');
        var icon = document.createElement('div');
        icon.className = 'tb-icon';
        icon.style.color = colors[type];
        icon.textContent = icons[type];
        var title = document.createElement('h3');
        title.textContent = titles[type];
        var text = document.createElement('p');
        text.textContent = message;
        var actions = document.createElement('div');
        actions.className = 'tb-actions';
        function close() { overlay.parentNode.removeChild(overlay); }
        if (type === 'confirm') {
            var cancel = document.createElement('button');
            cancel.textContent = 'Hủy';
            cancel.onclick = close;
            actions.appendChild(cancel);
        }
        var ok = document.createElement('button');
        ok.textContent = type === 'confirm' ? 'Xác nhận' : 'Đóng';
        ok.style.background = type === 'confirm' || type === 'warning' ? '#2563eb' : colors[type];
        ok.style.color = 'white';
        ok.onclick = function () { close(); if (callback) callback(); };
        actions.appendChild(ok);
        box.appendChild(icon); box.appendChild(title); box.appendChild(text); box.appendChild(actions);
        overlay.appendChild(box); document.body.appendChild(overlay); ok.focus();
    }
    window.showThongBao = function (type, message) { openBox(type, message); };
    window.showXacNhan = function (message, callback) { openBox('confirm', message, callback); };
    document.addEventListener('submit', function (event) {
        var form = event.target;
        var message = form.getAttribute('data-confirm');
        if (!message || form.getAttribute('data-confirmed')) return;
        event.preventDefault();
        var submitter = event.submitter;
        showXacNhan(message, function () {
            form.setAttribute('data-confirmed','1');
            if (form.requestSubmit) { if (submitter) form.requestSubmit(submitter); else form.requestSubmit(); }
            else form.submit();
            form.removeAttribute('data-confirmed');
        });
    });
    document.addEventListener('DOMContentLoaded', function () {
        var notices = document.querySelectorAll('.qt-notice, .profile-success, .profile-error, .auth-notice, .auth-error');
        if (notices.length) {
            var n = notices[0];
            showThongBao(/error/.test(n.className) ? 'error' : 'success', n.textContent.trim());
        }
    });
}());
