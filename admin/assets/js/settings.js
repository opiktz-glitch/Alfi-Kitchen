document.addEventListener('DOMContentLoaded', function () {
    var tabBtns = document.querySelectorAll('.settings-tab-btn');
    var tabPanes = document.querySelectorAll('.settings-tab-pane');

    function switchTab(targetId) {
        tabBtns.forEach(function (btn) {
            var isTarget = btn.getAttribute('data-tab') === targetId;
            btn.classList.toggle('is-active', isTarget);
            btn.setAttribute('aria-selected', isTarget ? 'true' : 'false');
        });
        tabPanes.forEach(function (pane) {
            if (pane.id === targetId) {
                pane.removeAttribute('hidden');
            } else {
                pane.setAttribute('hidden', '');
            }
        });
        if (history.replaceState) {
            history.replaceState(null, '', '#' + targetId);
        }
    }

    tabBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            switchTab(btn.getAttribute('data-tab'));
        });
    });

    var hash = window.location.hash ? window.location.hash.substring(1) : '';
    if (hash && document.getElementById(hash)) {
        switchTab(hash);
    }

    // Reusable Drag & Drop with Instant Live Preview
    function initDropzone(dzId, inputId, promptId, prevAreaId, imgId, nameId, resetId, acceptType) {
        var dz = document.getElementById(dzId), inp = document.getElementById(inputId);
        var pmt = document.getElementById(promptId), prev = document.getElementById(prevAreaId);
        var img = document.getElementById(imgId), nm = document.getElementById(nameId), rst = document.getElementById(resetId);
        if (!dz || !inp) return;
        function show(file) {
            if (!file || (acceptType === 'png' ? file.type !== 'image/png' : !file.type.match(/^image\//))) {
                if (acceptType === 'png') alert('Format file harus berupa gambar PNG yang valid (.png)');
                return;
            }
            var r = new FileReader();
            r.onload = function(e) {
                if (img) img.src = e.target.result;
                if (nm) nm.textContent = file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
                if (pmt) pmt.hidden = true;
                if (prev) prev.hidden = false;
            };
            r.readAsDataURL(file);
        }
        inp.addEventListener('change', function() { if (this.files && this.files[0]) show(this.files[0]); });
        ['dragenter', 'dragover'].forEach(function(ev) { dz.addEventListener(ev, function(e) { e.preventDefault(); dz.classList.add('is-dragover'); }); });
        ['dragleave', 'drop'].forEach(function(ev) { dz.addEventListener(ev, function(e) { e.preventDefault(); dz.classList.remove('is-dragover'); }); });
        dz.addEventListener('drop', function(e) { if (e.dataTransfer && e.dataTransfer.files[0]) { inp.files = e.dataTransfer.files; show(e.dataTransfer.files[0]); } });
        if (rst) rst.addEventListener('click', function(e) { e.preventDefault(); inp.value = ''; if (img) img.src = ''; if (prev) prev.hidden = true; if (pmt) pmt.hidden = false; });
    }
    initDropzone('hero-dropzone', 'hero-file-input', 'hero-dropzone-prompt', 'hero-preview-area', 'hero-preview-img', 'hero-preview-filename', 'hero-preview-reset-btn', 'image');
    initDropzone('logo-dropzone', 'logo-file-input', 'logo-dropzone-prompt', 'logo-preview-area', 'logo-preview-img', 'logo-preview-filename', 'logo-preview-reset-btn', 'png');

    // Live Homepage Simulator & Character Counters
    var titleInput = document.getElementById('home-title-input');
    var descInput = document.getElementById('home-desc-input');
    var titleCounter = document.getElementById('title-counter');
    var descCounter = document.getElementById('desc-counter');
    var simTitle = document.getElementById('sim-title');
    var simDesc = document.getElementById('sim-desc');

    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML.replace(/\n/g, '<br>');
    }
    function updateTitle() {
        if (!titleInput) return;
        var val = titleInput.value;
        if (titleCounter) {
            titleCounter.textContent = val.length + ' / ' + titleInput.maxLength;
            titleCounter.classList.toggle('is-warning', val.length > 120);
            titleCounter.classList.toggle('is-max', val.length >= titleInput.maxLength);
        }
        if (simTitle) simTitle.innerHTML = val.trim() ? escapeHtml(val) : '<em>(Judul Sambutan)</em>';
    }
    function updateDesc() {
        if (!descInput) return;
        var val = descInput.value;
        if (descCounter) {
            descCounter.textContent = val.length + ' / ' + descInput.maxLength;
            descCounter.classList.toggle('is-warning', val.length > 1000);
            descCounter.classList.toggle('is-max', val.length >= descInput.maxLength);
        }
        if (simDesc) simDesc.innerHTML = val.trim() ? escapeHtml(val) : '<em>(Deskripsi Sambutan)</em>';
    }
    if (titleInput) { titleInput.addEventListener('input', updateTitle); updateTitle(); }
    if (descInput) { descInput.addEventListener('input', updateDesc); updateDesc(); }

    // Live WhatsApp & Footer Simulator
    var waInput = document.getElementById('wa-number-input');
    var waSimNum = document.getElementById('wa-sim-number');
    var waTestLink = document.getElementById('wa-sim-test-link');
    if (waInput) {
        waInput.addEventListener('input', function() {
            var num = this.value.replace(/[^0-9]/g, '');
            if (waSimNum) waSimNum.textContent = num ? num : 'Belum diatur';
            if (waTestLink) waTestLink.href = 'https://wa.me/' + num;
        });
    }
    var ftHours = document.getElementById('footer-hours-input');
    var ftAddr = document.getElementById('footer-addr-input');
    var ftIg = document.getElementById('footer-ig-input');
    var ftFb = document.getElementById('footer-fb-input');
    var ftTt = document.getElementById('footer-tt-input');
    function updateFooterSim() {
        var sh = document.getElementById('sim-footer-hours'), sa = document.getElementById('sim-footer-addr');
        if (sh && ftHours) sh.textContent = ftHours.value.trim() || 'Jam Operasional: Belum diisi';
        if (sa && ftAddr) sa.textContent = ftAddr.value.trim() || 'Alamat toko belum diisi';
        var bIg = document.getElementById('sim-badge-ig'), bFb = document.getElementById('sim-badge-fb'), bTt = document.getElementById('sim-badge-tt');
        if (bIg && ftIg) bIg.classList.toggle('is-active', ftIg.value.trim().length > 0);
        if (bFb && ftFb) bFb.classList.toggle('is-active', ftFb.value.trim().length > 0);
        if (bTt && ftTt) bTt.classList.toggle('is-active', ftTt.value.trim().length > 0);
    }
    [ftHours, ftAddr, ftIg, ftFb, ftTt].forEach(function(el) { if (el) el.addEventListener('input', updateFooterSim); });

    // Password Show/Hide Toggle & Strength Meter
    var pwdInput = document.getElementById('new-password-input');
    var pwdToggle = document.getElementById('btn-toggle-pwd');
    var pwdBox = document.getElementById('pwd-strength-box');
    var pwdMeter = document.getElementById('pwd-meter');
    var pwdLabel = document.getElementById('pwd-label');
    var confirmPwd = document.getElementById('confirm-password-input');
    var matchHint = document.getElementById('pwd-match-hint');

    if (pwdToggle && pwdInput) {
        pwdToggle.addEventListener('click', function() {
            var isPwd = pwdInput.type === 'password';
            pwdInput.type = isPwd ? 'text' : 'password';
            if (confirmPwd) confirmPwd.type = pwdInput.type;
            pwdToggle.textContent = isPwd ? 'ðŸ”’' : 'ðŸ‘ï¸';
        });
    }
    function checkMatch() {
        if (!confirmPwd || !pwdInput || !matchHint) return;
        if (!confirmPwd.value) { matchHint.textContent = ''; return; }
        if (confirmPwd.value === pwdInput.value) {
            matchHint.textContent = 'âœ“ Password cocok';
            matchHint.style.color = '#278347';
        } else {
            matchHint.textContent = 'âš  Konfirmasi password belum sama';
            matchHint.style.color = '#e53e3e';
        }
    }
    if (pwdInput) {
        pwdInput.addEventListener('input', function() {
            var val = this.value;
            if (!val) { if (pwdBox) pwdBox.hidden = true; checkMatch(); return; }
            if (pwdBox) pwdBox.hidden = false;
            var score = 0;
            if (val.length >= 6) score++;
            if (val.length >= 10) score++;
            if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;
            if (pwdMeter && pwdLabel) {
                pwdMeter.className = 'pwd-strength-meter';
                if (score <= 2) {
                    pwdMeter.classList.add('is-weak');
                    pwdLabel.textContent = 'Kekuatan: Lemah';
                    pwdLabel.style.color = '#e53e3e';
                } else if (score <= 3) {
                    pwdMeter.classList.add('is-medium');
                    pwdLabel.textContent = 'Kekuatan: Cukup Baik';
                    pwdLabel.style.color = '#dd6b20';
                } else {
                    pwdMeter.classList.add('is-strong');
                    pwdLabel.textContent = 'Kekuatan: Sangat Kuat';
                    pwdLabel.style.color = '#38a169';
                }
            }
            checkMatch();
        });
    }
    if (confirmPwd) confirmPwd.addEventListener('input', checkMatch);

    document.querySelectorAll('a[data-download-status]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            if (typeof window.fetch !== 'function' || typeof window.URL === 'undefined' || !URL.createObjectURL) {
                return;
            }
            e.preventDefault();
            if (link.dataset.downloading === '1') return;

            var labelSpan = link.querySelector('span');
            var originalLabel = labelSpan ? labelSpan.textContent : link.textContent;
            var loadingLabel = link.getAttribute('data-loading-label') || 'Menyiapkan unduhan...';

            link.dataset.downloading = '1';
            link.setAttribute('aria-busy', 'true');
            if (labelSpan) labelSpan.textContent = loadingLabel;

            fetch(link.href, { credentials: 'same-origin' })
                .then(function(res) {
                    var ct = (res.headers.get('Content-Type') || '').toLowerCase();
                    if (!res.ok || res.redirected || ct.indexOf('text/html') !== -1) {
                        window.location.href = res.url || link.href;
                        return null;
                    }
                    var disp = res.headers.get('Content-Disposition') || '';
                    var match = disp.match(/filename\*?=(?:UTF-8'')?"?([^";\r\n]+)"?/i);
                    var fallbackName = link.href.indexOf('export_images') !== -1 ? 'alfi_kitchen_images.zip' : 'alfi_kitchen_backup.sql';
                    var filename = match && match[1] ? decodeURIComponent(match[1].trim()) : fallbackName;
                    return res.blob().then(function(blob) {
                        return { blob: blob, filename: filename };
                    });
                })
                .then(function(payload) {
                    if (!payload) return;
                    var blobUrl = URL.createObjectURL(payload.blob);
                    var tempLink = document.createElement('a');
                    tempLink.href = blobUrl;
                    tempLink.download = payload.filename;
                    tempLink.style.display = 'none';
                    document.body.appendChild(tempLink);
                    tempLink.click();
                    document.body.removeChild(tempLink);
                    setTimeout(function() { URL.revokeObjectURL(blobUrl); }, 10000);
                })
                .catch(function() {
                    window.location.href = link.href;
                })
                .finally(function() {
                    delete link.dataset.downloading;
                    link.removeAttribute('aria-busy');
                    if (labelSpan) labelSpan.textContent = originalLabel;
                });
        });
    });
});
