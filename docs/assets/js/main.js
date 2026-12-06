document.addEventListener('DOMContentLoaded', () => {
    const WA_INTL = '6285884687803';

    // 1. Mobile Navigation Drawer
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            const isOpen = navMenu.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        navMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('is-open');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && navMenu.classList.contains('is-open')) {
                navMenu.classList.remove('is-open');
                navToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // 2. Product Category Filter & Search (produk.php)
    const filterButtons = document.querySelectorAll('[data-filter]');
    const productCards = document.querySelectorAll('.product-card[data-category]');
    const searchInput = document.getElementById('productSearch');
    const emptyState = document.getElementById('productEmpty');

    if (productCards.length > 0) {
        let activeCategory = 'semua';

        const applyProductFilters = () => {
            const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visibleCount = 0;

            productCards.forEach((card) => {
                const cardCat = card.getAttribute('data-category') || '';
                const cardText = (card.getAttribute('data-search') || '').toLowerCase();
                const matchesCat = activeCategory === 'semua' || cardCat === activeCategory;
                const matchesSearch = !keyword || cardText.includes(keyword);

                if (matchesCat && matchesSearch) {
                    card.style.display = '';
                    visibleCount += 1;
                } else {
                    card.style.display = 'none';
                }
            });

            if (emptyState) {
                emptyState.hidden = visibleCount > 0;
            }
        };

        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                filterButtons.forEach((item) => item.classList.remove('is-active'));
                btn.classList.add('is-active');
                activeCategory = btn.getAttribute('data-filter') || 'semua';
                applyProductFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyProductFilters);
        }
    }

    // 3. Ringkasan Pesanan Cepat -> Kirim ke WhatsApp (produk.php)
    const orderBar = document.getElementById('quickOrderBar');
    const orderCountEl = document.getElementById('orderCount');
    const orderTotalEl = document.getElementById('orderTotal');
    const orderListEl = document.getElementById('orderSummaryList');
    const orderSendBtn = document.getElementById('sendOrderWa');
    const orderResetBtn = document.getElementById('resetOrderBtn');
    const addButtons = document.querySelectorAll('.btn-add-order');

    if (addButtons.length > 0 && orderBar) {
        const cart = new Map();

        const formatRp = (num) => 'Rp ' + Number(num).toLocaleString('id-ID');

        const renderOrderBar = () => {
            let totalQty = 0;
            let totalPrice = 0;
            const summaryLines = [];

            cart.forEach((item) => {
                totalQty += item.qty;
                totalPrice += item.qty * item.price;
                summaryLines.push(`${item.name} (${item.qty}x)`);
            });

            if (totalQty === 0) {
                orderBar.classList.remove('is-visible');
                return;
            }

            orderBar.classList.add('is-visible');
            if (orderCountEl) orderCountEl.textContent = `${totalQty} item dipilih`;
            if (orderTotalEl) orderTotalEl.textContent = formatRp(totalPrice);
            if (orderListEl) orderListEl.textContent = summaryLines.join(', ');

            const waLines = [
                'Halo Azim Kue Rumahan Depok, saya ingin memesan:',
                ...Array.from(cart.values()).map(
                    (item) => `- ${item.name} (${item.qty}x) — ${formatRp(item.qty * item.price)}`
                ),
                `Perkiraan Total: ${formatRp(totalPrice)}`,
                '',
                'Mohon info ketersediaan & jadwal kirimnya ya. Terima kasih!'
            ];

            if (orderSendBtn) {
                orderSendBtn.href = `https://wa.me/${WA_INTL}?text=${encodeURIComponent(waLines.join('\n'))}`;
            }
        };

        addButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-id');
                const name = btn.getAttribute('data-name');
                const price = parseInt(btn.getAttribute('data-price') || '0', 10);
                if (!id || !name) return;

                if (cart.has(id)) {
                    cart.get(id).qty += 1;
                } else {
                    cart.set(id, { name, price, qty: 1 });
                }

                const originalText = btn.getAttribute('data-label') || '+ Tambah ke Pesanan';
                btn.textContent = `Ditambahkan (${cart.get(id).qty})`;
                btn.classList.add('is-added');
                setTimeout(() => {
                    btn.textContent = `${originalText} (${cart.get(id).qty})`;
                }, 900);

                renderOrderBar();
            });
        });

        if (orderResetBtn) {
            orderResetBtn.addEventListener('click', () => {
                cart.clear();
                addButtons.forEach((btn) => {
                    btn.textContent = btn.getAttribute('data-label') || '+ Tambah ke Pesanan';
                    btn.classList.remove('is-added');
                });
                renderOrderBar();
            });
        }
    }

    // 4. FAQ Accordion (cara-pesan.php)
    const faqTriggers = document.querySelectorAll('.faq-trigger');
    faqTriggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const item = trigger.closest('.faq-item');
            if (!item) return;
            const isOpen = item.classList.toggle('is-open');
            trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });

    // 5. Form Konsultasi / Pesan Cepat -> Arahkan ke WhatsApp (kontak.php)
    const waContactForm = document.getElementById('waContactForm');
    if (waContactForm) {
        waContactForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const nama = (document.getElementById('cfNama')?.value || '').trim();
            const area = (document.getElementById('cfArea')?.value || '').trim();
            const tanggal = (document.getElementById('cfTanggal')?.value || '').trim();
            const pesan = (document.getElementById('cfPesan')?.value || '').trim();
            const feedback = document.getElementById('cfFeedback');

            if (!nama || !pesan) {
                if (feedback) {
                    feedback.textContent = 'Mohon isi nama Bunda dan detail pesanan/pertanyaan terlebih dahulu.';
                    feedback.className = 'form-feedback is-error';
                    feedback.hidden = false;
                }
                return;
            }

            const lines = [
                'Halo Azim Kue Rumahan Depok,',
                `Nama: ${nama}`,
                area ? `Area Pengiriman: ${area}` : null,
                tanggal ? `Rencana Tanggal Acara/Kirim: ${tanggal}` : null,
                `Pesan/Pesanan: ${pesan}`,
            ].filter(Boolean);

            const url = `https://wa.me/${WA_INTL}?text=${encodeURIComponent(lines.join('\n'))}`;
            if (feedback) {
                feedback.innerHTML = `Pesan siap dikirim! Membuka WhatsApp... Jika belum terbuka otomatis, <a href="${url}" target="_blank" rel="noopener">klik di sini untuk chat via WhatsApp</a>.`;
                feedback.className = 'form-feedback is-success';
                feedback.hidden = false;
            }
            window.open(url, '_blank', 'noopener');
        });
    }
});
