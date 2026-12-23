<script>
    (function () {
        function formatRupiah(amount) {
            return 'Rp' + Math.max(0, Math.round(amount)).toLocaleString('id-ID');
        }

        function formatDateId(dateObj) {
            return dateObj.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        }

        document.querySelectorAll('.js-rental-form').forEach(function (form) {
            const toolSelect = form.querySelector('.js-tool-select');
            const startInput = form.querySelector('.js-start-date');
            const daysInput = form.querySelector('.js-days-input');

            const totalEl = document.getElementById('est-total');
            const toolNameEl = document.getElementById('est-tool-name');
            const unitPriceEl = document.getElementById('est-unit-price');
            const periodEl = document.getElementById('est-period');

            function updateEstimate() {
                if (!toolSelect) return;

                let price = 0;
                let name = 'Belum dipilih';

                if (toolSelect.tagName === 'SELECT') {
                    const opt = toolSelect.options[toolSelect.selectedIndex];
                    if (opt && opt.value) {
                        price = Number(opt.dataset.price || 0);
                        name = opt.dataset.name || opt.textContent.trim();
                    }
                } else {
                    price = Number(toolSelect.dataset.price || 0);
                    name = toolSelect.dataset.name || '';
                }

                const days = Math.max(1, Math.min(90, parseInt(daysInput?.value || '1', 10) || 1));
                const total = price * days;

                if (totalEl) totalEl.textContent = formatRupiah(total);
                if (toolNameEl) toolNameEl.textContent = name || 'Belum dipilih';
                if (unitPriceEl) unitPriceEl.textContent = formatRupiah(price);

                if (periodEl) {
                    if (startInput && startInput.value) {
                        const startDate = new Date(startInput.value + 'T00:00:00');
                        if (!Number.isNaN(startDate.getTime())) {
                            const endDate = new Date(startDate);
                            endDate.setDate(endDate.getDate() + (days - 1));
                            periodEl.textContent = days + ' hari (s.d. ' + formatDateId(endDate) + ')';
                        } else {
                            periodEl.textContent = days + ' hari';
                        }
                    } else {
                        periodEl.textContent = days + ' hari';
                    }
                }
            }

            if (toolSelect) toolSelect.addEventListener('change', updateEstimate);
            if (startInput) startInput.addEventListener('change', updateEstimate);
            if (daysInput) daysInput.addEventListener('input', updateEstimate);

            document.querySelectorAll('.js-select-tool').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (!toolSelect || toolSelect.tagName !== 'SELECT') return;
                    toolSelect.value = btn.dataset.toolId || '';
                    if (startInput && btn.dataset.defaultDate) {
                        startInput.value = btn.dataset.defaultDate;
                    }
                    updateEstimate();
                    const section = document.getElementById('sewa');
                    if (section) {
                        section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                    setTimeout(function () {
                        const dateInput = document.getElementById('start_date');
                        if (dateInput) dateInput.focus({ preventScroll: true });
                    }, 450);
                });
            });

            updateEstimate();
        });
    })();
</script>
