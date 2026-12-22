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

        window.clearMedinaFormErrors = function (form) {
            if (!form) return;
            form.querySelectorAll('[data-required], [data-pattern], [data-min]').forEach(function (field) {
                clearFieldError(field);
            });
            form.querySelectorAll('.medina-field-error').forEach(function (el) { el.remove(); });
        };

        window.openMedinaModal = function (id) {
            var modal = document.getElementById(id);
            if (!modal) return;
            var form = modal.querySelector('form');
            if (form) window.clearMedinaFormErrors(form);
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            var firstInput = modal.querySelector('input:not([type="hidden"]), select, textarea');
            if (firstInput) setTimeout(function () { firstInput.focus(); }, 30);
        };

        window.closeMedinaModal = function (id) {
            var modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            if (!document.querySelector('[data-medina-modal].flex')) {
                document.body.classList.remove('overflow-hidden');
            }
        };

        // Tutup modal saat klik backdrop atau tekan Escape
        document.addEventListener('click', function (e) {
            if (e.target && e.target.hasAttribute('data-medina-modal')) {
                window.closeMedinaModal(e.target.id);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                var openModals = document.querySelectorAll('[data-medina-modal].flex');
                if (openModals.length) {
                    window.closeMedinaModal(openModals[openModals.length - 1].id);
                }
            }
        });

        // Helper tanggal & angka format Indonesia
        var BULAN_INDO = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        window.medinaParseIndoDate = function (str) {
            if (!str) return '';
            var s = String(str).trim();
            if (/^\d{4}-\d{2}-\d{2}$/.test(s)) return s;
            var parts = s.split(/\s+/);
            if (parts.length !== 3) return '';
            var d = String(parseInt(parts[0], 10)).padStart(2, '0');
            var mIdx = BULAN_INDO.findIndex(function (b) { return b.toLowerCase() === parts[1].toLowerCase(); });
            if (mIdx < 0) return '';
            var m = String(mIdx + 1).padStart(2, '0');
            return parts[2] + '-' + m + '-' + d;
        };

        window.medinaFormatIndoDate = function (iso) {
            if (!iso) return '';
            var parts = String(iso).split('-');
            if (parts.length !== 3) return iso;
            var d = String(parseInt(parts[2], 10)).padStart(2, '0');
            var mIdx = parseInt(parts[1], 10) - 1;
            if (mIdx < 0 || mIdx > 11) return iso;
            return d + ' ' + BULAN_INDO[mIdx] + ' ' + parts[0];
        };

        window.medinaAddWeeks = function (iso, weeks) {
            if (!iso || !weeks) return '';
            var parts = String(iso).split('-');
            if (parts.length !== 3) return '';
            var dt = new Date(Date.UTC(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10)));
            dt.setUTCDate(dt.getUTCDate() + (parseInt(weeks, 10) * 7));
            var y = dt.getUTCFullYear();
            var m = String(dt.getUTCMonth() + 1).padStart(2, '0');
            var d = String(dt.getUTCDate()).padStart(2, '0');
            return y + '-' + m + '-' + d;
        };

        window.medinaFormatNumber = function (num) {
            var n = parseFloat(num);
            if (isNaN(n)) return '0';
            return new Intl.NumberFormat('id-ID').format(n);
        };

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

                // Reset form input massal kembali ke 1 baris awal setelah disimpan
                var bulkTbody = form.querySelector('#mat-bulk-rows, #rab-bulk-rows, #masuk-bulk-rows, #bulk-usage-rows');
                if (bulkTbody) {
                    while (bulkTbody.children.length > 1) {
                        bulkTbody.removeChild(bulkTbody.lastElementChild);
                    }
                    form.reset();
                    var firstRowNum = bulkTbody.querySelector('.row-num');
                    if (firstRowNum) firstRowNum.textContent = '1';
                    var counter = form.closest('section') && form.closest('section').querySelector('[id$="-bulk-counter"]');
                    if (counter) counter.textContent = '1 / 10 Item';
                } else if (form.hasAttribute('data-reset-on-submit')) {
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

        // Reusable DataTable per 10 baris untuk seluruh tabel aplikasi
        function initMedinaDataTables() {
            document.querySelectorAll('[data-medina-datatable]').forEach(function (section) {
                var tbody = section.querySelector('tbody');
                var perPageSelect = section.querySelector('[data-dt-perpage]');
                var infoEl = section.querySelector('[data-dt-info]');
                var countEl = section.querySelector('[data-dt-count]');
                var pagerEl = section.querySelector('[data-dt-pager]');
                if (!tbody) return;

                var state = { page: 1, perPage: perPageSelect ? parseInt(perPageSelect.value, 10) || 10 : 10 };

                function render() {
                    var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr')).filter(function (r) {
                        return !r.hasAttribute('data-dt-filtered-out');
                    });
                    var total = rows.length;
                    var totalPages = Math.max(1, Math.ceil(total / state.perPage));
                    if (state.page > totalPages) state.page = totalPages;
                    var start = (state.page - 1) * state.perPage;
                    var end = start + state.perPage;

                    Array.prototype.slice.call(tbody.querySelectorAll('tr')).forEach(function (r) {
                        r.classList.add('hidden');
                    });
                    rows.forEach(function (r, idx) {
                        if (idx >= start && idx < end) r.classList.remove('hidden');
                    });

                    if (countEl) countEl.textContent = total + ' data ditemukan';
                    if (infoEl) {
                        var showFrom = total === 0 ? 0 : start + 1;
                        var showTo = Math.min(end, total);
                        infoEl.textContent = 'Menampilkan ' + showFrom + '–' + showTo + ' dari ' + total + ' data';
                    }
                    if (pagerEl) {
                        pagerEl.innerHTML = '';
                        var prevBtn = document.createElement('button');
                        prevBtn.type = 'button';
                        prevBtn.textContent = 'Sebelumnya';
                        prevBtn.disabled = state.page <= 1;
                        prevBtn.className = 'px-3 py-1.5 rounded border border-light-outline-variant font-label text-label-sm ' + (state.page <= 1 ? 'text-light-outline opacity-50 cursor-not-allowed' : 'text-light-on-surface hover:bg-light-surface-container-low');
                        prevBtn.onclick = function () { if (state.page > 1) { state.page--; render(); } };
                        pagerEl.appendChild(prevBtn);

                        for (var p = 1; p <= totalPages; p++) {
                            (function (pageNum) {
                                var btn = document.createElement('button');
                                btn.type = 'button';
                                btn.textContent = pageNum;
                                btn.className = 'w-8 h-8 rounded font-label text-label-sm ' + (pageNum === state.page ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low');
                                btn.onclick = function () { state.page = pageNum; render(); };
                                pagerEl.appendChild(btn);
                            })(p);
                        }

                        var nextBtn = document.createElement('button');
                        nextBtn.type = 'button';
                        nextBtn.textContent = 'Berikutnya';
                        nextBtn.disabled = state.page >= totalPages;
                        nextBtn.className = 'px-3 py-1.5 rounded border border-light-outline-variant font-label text-label-sm ' + (state.page >= totalPages ? 'text-light-outline opacity-50 cursor-not-allowed' : 'text-light-on-surface hover:bg-light-surface-container-low');
                        nextBtn.onclick = function () { if (state.page < totalPages) { state.page++; render(); } };
                        pagerEl.appendChild(nextBtn);
                    }
                }

                if (perPageSelect) {
                    perPageSelect.addEventListener('change', function () {
                        state.perPage = parseInt(perPageSelect.value, 10) || 10;
                        state.page = 1;
                        render();
                    });
                }

                section._dtRender = render;
                render();
            });
        }

        document.addEventListener('DOMContentLoaded', initMedinaDataTables);
    })();
</script>

@stack('scripts')
