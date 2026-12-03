{{-- Script global interaksi UI & Validasi Form Kustom (tanpa balon HTML5 required) --}}
<script>
    (function () {
        var ERROR_CLASSES = ['border-[#9B1B20]', 'ring-1', 'ring-[#9B1B20]/30', 'bg-red-50/30'];

        function clearFieldError(field) {
            ERROR_CLASSES.forEach(function (c) { field.classList.remove(c); });
            var wrap = field.closest('label') || field.parentElement;
            if (!wrap) return;
            var msg = wrap.querySelector('.medina-field-error');
            if (msg) msg.remove();
        }

        function showFieldError(field, message) {
            clearFieldError(field);
            ERROR_CLASSES.forEach(function (c) { field.classList.add(c); });
            var p = document.createElement('p');
            p.className = 'medina-field-error text-xs text-[#9B1B20] mt-1 font-medium';
            p.textContent = message;
            field.insertAdjacentElement('afterend', p);
        }

        window.validateMedinaForm = function (form) {
            var valid = true;
            var firstInvalid = null;
            var fields = form.querySelectorAll('[data-required], [data-pattern], [data-min]');

            fields.forEach(function (field) {
                clearFieldError(field);
                var val = (field.value || '').trim();
                var reqMsg = field.getAttribute('data-required');
                var pat = field.getAttribute('data-pattern');
                var patMsg = field.getAttribute('data-pattern-message');
                var minVal = field.getAttribute('data-min');
                var minMsg = field.getAttribute('data-min-message');

                if (reqMsg && val === '') {
                    showFieldError(field, reqMsg);
                    valid = false;
                    if (!firstInvalid) firstInvalid = field;
                    return;
                }
                if (pat && val !== '' && !(new RegExp(pat)).test(val)) {
                    showFieldError(field, patMsg || 'Format input tidak sesuai.');
                    valid = false;
                    if (!firstInvalid) firstInvalid = field;
                    return;
                }
                if (minVal !== null && val !== '' && parseFloat(val) < parseFloat(minVal)) {
                    showFieldError(field, minMsg || ('Nilai minimal ' + minVal + '.'));
                    valid = false;
                    if (!firstInvalid) firstInvalid = field;
                }
            });

            if (!valid && firstInvalid) {
                firstInvalid.focus();
                if (typeof window.showToast === 'function') {
                    window.showToast('error', 'Validasi Gagal', 'Mohon lengkapi seluruh kolom wajib yang ditandai merah.');
                }
            }
            return valid;
        };

        document.addEventListener('input', function (e) {
            if (e.target && (e.target.hasAttribute('data-required') || e.target.hasAttribute('data-pattern') || e.target.hasAttribute('data-min'))) {
                clearFieldError(e.target);
            }
        });

        document.addEventListener('change', function (e) {
            if (e.target && (e.target.hasAttribute('data-required') || e.target.hasAttribute('data-pattern') || e.target.hasAttribute('data-min'))) {
                clearFieldError(e.target);
            }
        });

        // Auto-handle form dengan data-toast-success (mode UI simulasi)
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form || !form.hasAttribute('data-medina-validate')) return;
            if (!window.validateMedinaForm(form)) {
                e.preventDefault();
                return;
            }
            var toastMsg = form.getAttribute('data-toast-success');
            if (toastMsg) {
                e.preventDefault();
                if (typeof window.showToast === 'function') {
                    window.showToast('success', 'Berhasil', toastMsg);
                }
                if (form.hasAttribute('data-reset-on-submit')) {
                    form.reset();
                }
            }
        });

        // Tutup dropdown header saat klik di luar
        document.addEventListener('click', function (e) {
            ['notif-panel', 'profile-panel'].forEach(function (id) {
                var panel = document.getElementById(id);
                if (panel && !panel.parentElement.contains(e.target)) {
                    panel.classList.add('hidden');
                }
            });
        });
    })();
</script>

@stack('scripts')
