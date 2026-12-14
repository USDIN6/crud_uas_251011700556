document.addEventListener('DOMContentLoaded', () => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const BAG_KEY = 'auralis_audio_bag_v1';

    const formatRupiah = (num) => {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    };

    // 1. Floating Glass Navbar on Scroll + Fast-Scroll Motion Blur
    const navbar = document.querySelector('.art-navbar');
    if (navbar) {
        const syncNavbar = () => navbar.classList.toggle('scrolled', window.scrollY > 12);
        syncNavbar();
        window.addEventListener('scroll', syncNavbar, { passive: true });
    }

    const blurTarget = document.getElementById('scroll-blur-edge');
    if (blurTarget && !reducedMotion) {
        let lastY = window.scrollY;
        let lastTime = performance.now();
        let clearTimer = null;
        let rafPending = false;

        const updateScrollBlur = () => {
            rafPending = false;
            const now = performance.now();
            const currentY = window.scrollY;
            const dt = Math.max(8, now - lastTime);
            const velocity = Math.abs(currentY - lastY) / dt; // px per ms

            lastY = currentY;
            lastTime = now;

            // Only blur bottom 1/3 viewport edge when user scrolls fast (> 0.9 px/ms), capped at 6px
            const blurPx = velocity > 0.9 ? Math.min(6, (velocity - 0.9) * 2.8) : 0;
            blurTarget.style.setProperty('--scroll-blur', `${blurPx.toFixed(2)}px`);

            clearTimeout(clearTimer);
            clearTimer = setTimeout(() => {
                blurTarget.style.setProperty('--scroll-blur', '0px');
            }, 120);
        };

        window.addEventListener('scroll', () => {
            if (!rafPending) {
                rafPending = true;
                requestAnimationFrame(updateScrollBlur);
            }
        }, { passive: true });
    }

    // 2. Hero Cursor Ambient Spotlight
    const hero = document.querySelector('.hero-artcraft');
    if (hero && !reducedMotion) {
        hero.addEventListener('mousemove', (event) => {
            const rect = hero.getBoundingClientRect();
            const x = ((event.clientX - rect.left) / rect.width) * 100;
            const y = ((event.clientY - rect.top) / rect.height) * 100;
            hero.style.setProperty('--mx', `${x.toFixed(1)}%`);
            hero.style.setProperty('--my', `${y.toFixed(1)}%`);
        }, { passive: true });
    }

    // 3. ArtCraft Cursor-Tracking Card Spotlight Border (rebindable for AJAX lineup)
    const bindCardSpotlights = (root = document) => {
        if (reducedMotion) return;
        root.querySelectorAll('.art-card').forEach((card) => {
            if (card.dataset.spotlightBound) return;
            card.dataset.spotlightBound = '1';
            card.addEventListener('mousemove', (event) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--cx', `${(event.clientX - rect.left).toFixed(1)}px`);
                card.style.setProperty('--cy', `${(event.clientY - rect.top).toFixed(1)}px`);
            }, { passive: true });
        });
    };
    bindCardSpotlights();

    // 4. Scroll Reveal Observer
    const reveals = document.querySelectorAll('.reveal');
    if (reveals.length > 0) {
        if (reducedMotion || !('IntersectionObserver' in window)) {
            reveals.forEach((el) => el.classList.add('in'));
        } else {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            reveals.forEach((el) => observer.observe(el));
        }
    }

    // 5. Stat Counter Animation
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length > 0) {
        const animateCounter = (el) => {
            const target = Number.parseInt(el.dataset.count || '0', 10);
            if (Number.isNaN(target) || target <= 0 || reducedMotion) {
                el.textContent = String(target);
                return;
            }
            const duration = 700;
            const start = performance.now();
            const step = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = String(Math.round(target * eased));
                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    el.textContent = String(target);
                }
            };
            requestAnimationFrame(step);
        };

        if (!('IntersectionObserver' in window) || reducedMotion) {
            counters.forEach(animateCounter);
        } else {
            const counterObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        counterObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });
            counters.forEach((el) => counterObserver.observe(el));
        }
    }

    // 6. Interactive Acoustic Sound Profile Explorer (Dolby/Bose style)
    const acousticProfiles = {
        spatial: {
            title: 'Auralis Spatial Engine 7.1.4',
            range: '18 Hz – 42 kHz',
            headroom: '116 dB SPL',
            thd: '0.002% THD',
            desc: 'Memetakan objek suara tiga dimensi secara real-time dengan proyeksi elevasi overhead untuk kedalaman sinematik.',
            linePath: 'M 0 115 C 60 110, 100 58, 165 62 C 230 66, 280 86, 360 72 C 440 58, 510 38, 595 54 C 655 64, 710 92, 760 105',
            areaPath: 'M 0 115 C 60 110, 100 58, 165 62 C 230 66, 280 86, 360 72 C 440 58, 510 38, 595 54 C 655 64, 710 92, 760 105 L 760 180 L 0 180 Z',
        },
        studio: {
            title: 'Studio Reference Flat Curve',
            range: '20 Hz – 48 kHz',
            headroom: '114 dB SPL',
            thd: '0.00012% THD',
            desc: 'Respon frekuensi linier netral tanpa pewarnaan bass maupun treble untuk kebutuhan mixing dan mastering kritis.',
            linePath: 'M 0 92 C 80 82, 160 80, 260 80 C 370 80, 470 80, 580 80 C 660 80, 715 84, 760 92',
            areaPath: 'M 0 92 C 80 82, 160 80, 260 80 C 370 80, 470 80, 580 80 C 660 80, 715 84, 760 92 L 760 180 L 0 180 Z',
        },
        bass: {
            title: 'Force-Cancelling Sub Contour',
            range: '16 Hz – 22 kHz',
            headroom: '120 dB SPL',
            thd: '0.008% THD',
            desc: 'Kontur sub-bass bertenaga dengan redaman resonansi kabinet aktif untuk hentakan frekuensi rendah yang presisi.',
            linePath: 'M 0 58 C 55 34, 115 28, 175 48 C 235 68, 295 92, 390 88 C 485 84, 575 74, 665 86 C 710 92, 738 100, 760 108',
            areaPath: 'M 0 58 C 55 34, 115 28, 175 48 C 235 68, 295 92, 390 88 C 485 84, 575 74, 665 86 C 710 92, 738 100, 760 108 L 760 180 L 0 180 Z',
        },
    };

    const waveLine = document.getElementById('acoustic-wave-line');
    const waveArea = document.getElementById('acoustic-wave-area');
    if (waveLine && waveArea) {
        document.querySelectorAll('[data-acoustic-profile]').forEach((tab) => {
            tab.addEventListener('click', () => {
                const key = tab.getAttribute('data-acoustic-profile');
                const profile = acousticProfiles[key];
                if (!profile) return;

                document.querySelectorAll('[data-acoustic-profile]').forEach((btn) => {
                    btn.classList.toggle('active', btn === tab);
                    btn.setAttribute('aria-pressed', String(btn === tab));
                });

                waveLine.setAttribute('d', profile.linePath);
                waveArea.setAttribute('d', profile.areaPath);

                const titleEl = document.getElementById('acoustic-title');
                const descEl = document.getElementById('acoustic-desc');
                const rangeEl = document.getElementById('acoustic-range');
                const headroomEl = document.getElementById('acoustic-headroom');
                const thdEl = document.getElementById('acoustic-thd');

                if (titleEl) titleEl.textContent = profile.title;
                if (descEl) descEl.textContent = profile.desc;
                if (rangeEl) rangeEl.textContent = profile.range;
                if (headroomEl) headroomEl.textContent = profile.headroom;
                if (thdEl) thdEl.textContent = profile.thd;
            });
        });
    }

    // 7. Audio Bag (Shopping Cart + Checkout Modal/Drawer)
    const toastEl = document.getElementById('art-toast');
    const toastMsgEl = document.getElementById('art-toast-msg');
    let toastTimer;

    const showToast = (msg) => {
        if (!toastEl || !toastMsgEl) return;
        toastMsgEl.textContent = msg;
        toastEl.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('show'), 2800);
    };

    const loadBag = () => {
        try {
            const parsed = JSON.parse(localStorage.getItem(BAG_KEY) || '[]');
            return Array.isArray(parsed) ? parsed : [];
        } catch {
            return [];
        }
    };

    const saveBag = (items) => {
        localStorage.setItem(BAG_KEY, JSON.stringify(items));
        renderBag();
    };

    const renderBag = () => {
        const bag = loadBag();
        const countBadge = document.getElementById('bag-count');
        const listEl = document.getElementById('bag-items');
        const emptyEl = document.getElementById('bag-empty');
        const checkoutWrap = document.getElementById('bag-checkout-wrap');
        const subtotalEl = document.getElementById('bag-subtotal');

        const totalQty = bag.reduce((sum, item) => sum + Number(item.qty || 1), 0);
        const totalPrice = bag.reduce((sum, item) => sum + Number(item.harga || 0) * Number(item.qty || 1), 0);

        if (countBadge) {
            countBadge.textContent = String(totalQty);
            countBadge.classList.toggle('d-none', totalQty === 0);
        }

        if (!listEl || !emptyEl || !checkoutWrap || !subtotalEl) return;

        subtotalEl.textContent = formatRupiah(totalPrice);
        emptyEl.classList.toggle('d-none', bag.length > 0);
        checkoutWrap.classList.toggle('d-none', bag.length === 0);

        listEl.innerHTML = '';
        bag.forEach((item) => {
            const row = document.createElement('div');
            row.className = 'd-flex align-items-center gap-3 p-2 rounded-3 mb-2';
            row.style.backgroundColor = 'var(--surface-2)';
            row.style.border = '1px solid var(--border)';

            const img = document.createElement('img');
            img.src = item.gambar;
            img.alt = item.nama;
            img.className = 'rounded';
            img.style.width = '56px';
            img.style.height = '44px';
            img.style.objectFit = 'cover';

            const info = document.createElement('div');
            info.className = 'flex-grow-1 min-width-0';
            const nameEl = document.createElement('div');
            nameEl.className = 'fw-semibold small text-truncate';
            nameEl.textContent = item.nama;
            const priceEl = document.createElement('div');
            priceEl.className = 'font-mono text-accent';
            priceEl.style.fontSize = '0.76rem';
            priceEl.textContent = formatRupiah(item.harga);
            info.append(nameEl, priceEl);

            const controls = document.createElement('div');
            controls.className = 'd-flex align-items-center gap-1';

            const minusBtn = document.createElement('button');
            minusBtn.type = 'button';
            minusBtn.className = 'btn btn-outline-light btn-sm px-2 py-0';
            minusBtn.textContent = '-';
            minusBtn.addEventListener('click', () => {
                const updated = loadBag().map((x) => x.id === item.id ? { ...x, qty: x.qty - 1 } : x).filter((x) => x.qty > 0);
                saveBag(updated);
            });

            const qtySpan = document.createElement('span');
            qtySpan.className = 'font-mono small px-1';
            qtySpan.textContent = String(item.qty);

            const plusBtn = document.createElement('button');
            plusBtn.type = 'button';
            plusBtn.className = 'btn btn-outline-light btn-sm px-2 py-0';
            plusBtn.textContent = '+';
            plusBtn.addEventListener('click', () => {
                const updated = loadBag().map((x) => x.id === item.id ? { ...x, qty: Math.min(50, x.qty + 1) } : x);
                saveBag(updated);
            });

            controls.append(minusBtn, qtySpan, plusBtn);
            row.append(img, info, controls);
            listEl.appendChild(row);
        });
    };

    const bindAddToBag = (root = document) => {
        root.querySelectorAll('[data-add-to-bag]').forEach((btn) => {
            if (btn.dataset.bagBound) return;
            btn.dataset.bagBound = '1';
            btn.addEventListener('click', (event) => {
                event.preventDefault();
                event.stopPropagation();

                const id = Number.parseInt(btn.getAttribute('data-id') || '0', 10);
                const nama = btn.getAttribute('data-nama') || 'Audio Product';
                const harga = Number.parseInt(btn.getAttribute('data-harga') || '0', 10);
                const gambar = btn.getAttribute('data-gambar') || '';
                const qtyInput = document.getElementById('detail-qty');
                const qtyAdd = qtyInput ? Math.max(1, Number.parseInt(qtyInput.value || '1', 10)) : 1;

                if (!id) return;

                const bag = loadBag();
                const existing = bag.find((item) => item.id === id);
                if (existing) {
                    existing.qty = Math.min(50, existing.qty + qtyAdd);
                } else {
                    bag.push({ id, nama, harga, gambar, qty: qtyAdd });
                }
                saveBag(bag);
                showToast(`${nama} ditambahkan ke Audio Bag.`);
            });
        });
    };
    bindAddToBag();

    // 7b. No-Reload AJAX Catalog (Category Pills, Pagination, Search & Sort)
    const lineupContainer = document.getElementById('lineup-container');
    const lineupForm = document.getElementById('lineup-search-form');
    const lineupJenisInput = document.getElementById('lineup-jenis-input');
    const lineupResetBtn = document.getElementById('lineup-reset-btn');

    if (lineupContainer) {
        const syncFormFromUrl = (urlObj) => {
            if (!lineupForm) return;
            const params = urlObj.searchParams;
            if (lineupJenisInput) lineupJenisInput.value = params.get('jenis') || '';
            if (lineupForm.q) lineupForm.q.value = params.get('q') || '';
            if (lineupForm.status) lineupForm.status.value = params.get('status') || '';
            if (lineupForm.sort) lineupForm.sort.value = params.get('sort') || 'featured';
            if (lineupResetBtn) {
                const hasFilters = Boolean(params.get('q') || params.get('status') || params.get('jenis') || (params.get('sort') && params.get('sort') !== 'featured'));
                lineupResetBtn.classList.toggle('d-none', !hasFilters);
            }
        };

        const loadLineup = async (rawUrl, pushHistory = true) => {
            const urlObj = new URL(rawUrl, window.location.origin);
            urlObj.hash = '';
            const cleanUrl = urlObj.pathname + urlObj.search;

            const fetchUrl = new URL(cleanUrl, window.location.origin);
            fetchUrl.searchParams.set('partial', '1');

            lineupContainer.style.opacity = '0.5';
            lineupContainer.style.pointerEvents = 'none';

            try {
                const res = await fetch(fetchUrl.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                if (!res.ok) throw new Error('Failed to load catalog');
                const html = await res.text();
                lineupContainer.innerHTML = html;
                bindCardSpotlights(lineupContainer);
                bindAddToBag(lineupContainer);
                syncFormFromUrl(urlObj);

                if (pushHistory) {
                    window.history.pushState({ lineupUrl: cleanUrl }, '', cleanUrl);
                }
            } catch {
                window.location.href = cleanUrl + '#lineup';
            } finally {
                lineupContainer.style.opacity = '1';
                lineupContainer.style.pointerEvents = 'auto';
            }
        };

        // Clicks on category pills, pagination links, or reset button
        document.addEventListener('click', (event) => {
            const link = event.target.closest('#lineup-container .js-lineup-link, #lineup-container .js-lineup-pagination a.page-link, #lineup-reset-btn');
            if (!link || !link.getAttribute('href')) return;
            event.preventDefault();
            loadLineup(link.getAttribute('href'), true);
        });

        if (lineupForm) {
            lineupForm.addEventListener('submit', (event) => {
                event.preventDefault();
                const params = new URLSearchParams(new FormData(lineupForm));
                for (const [k, v] of [...params.entries()]) {
                    if (!v) params.delete(k);
                }
                const targetUrl = `${lineupForm.getAttribute('action')}?${params.toString()}`;
                loadLineup(targetUrl, true);
            });

            ['filter-status', 'sort-by'].forEach((id) => {
                const el = document.getElementById(id);
                if (el) {
                    el.addEventListener('change', () => lineupForm.dispatchEvent(new Event('submit', { cancelable: true })));
                }
            });
        }

        window.addEventListener('popstate', () => {
            loadLineup(window.location.href, false);
        });
    }

    const LAST_ORDER_KEY = 'auralis_last_order_code';

    // Show recent order shortcut on /track
    const recentOrderHint = document.getElementById('recent-order-hint');
    const recentOrderLink = document.getElementById('recent-order-link');
    const lastOrderCode = localStorage.getItem(LAST_ORDER_KEY);
    if (recentOrderHint && recentOrderLink && lastOrderCode) {
        recentOrderLink.textContent = lastOrderCode;
        recentOrderLink.href = `/track?code=${encodeURIComponent(lastOrderCode)}`;
        recentOrderHint.classList.remove('d-none');
    }

    const checkoutForm = document.getElementById('bag-checkout-form');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const bag = loadBag();
            if (bag.length === 0) return;

            const submitBtn = document.getElementById('bag-submit-btn');
            const feedbackEl = document.getElementById('bag-feedback');
            if (submitBtn) submitBtn.disabled = true;
            if (feedbackEl) feedbackEl.innerHTML = '';

            const payload = {
                customer_name: checkoutForm.customer_name.value.trim(),
                customer_email: checkoutForm.customer_email.value.trim(),
                customer_phone: checkoutForm.customer_phone.value.trim(),
                shipping_address: checkoutForm.shipping_address.value.trim(),
                notes: checkoutForm.notes.value.trim(),
                items: bag.map((i) => ({ id: i.id, qty: i.qty })),
            };

            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            try {
                const res = await fetch(checkoutForm.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();

                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors)[0]?.[0] : (data.message || 'Gagal mengirim pesanan.');
                    if (feedbackEl) {
                        feedbackEl.innerHTML = `<div class="alert alert-danger py-2 small mb-2">${firstErr}</div>`;
                    }
                } else {
                    localStorage.setItem(LAST_ORDER_KEY, data.order_code);
                    checkoutForm.reset();
                    saveBag([]);
                    if (feedbackEl) {
                        feedbackEl.innerHTML = `<div class="alert alert-success py-2 small mb-2"><div><strong>Pesanan Diterima!</strong> Kode: <span class="font-mono">${data.order_code}</span> (${data.total_formatted}).</div><a href="/track?code=${encodeURIComponent(data.order_code)}" class="btn btn-outline-light btn-sm mt-2">Lacak Pesanan &rarr;</a></div>`;
                    }
                    showToast(`Pesanan ${data.order_code} berhasil dibuat!`);
                }
            } catch {
                if (feedbackEl) {
                    feedbackEl.innerHTML = `<div class="alert alert-danger py-2 small mb-2">Terjadi gangguan koneksi. Silakan coba lagi.</div>`;
                }
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }

    renderBag();

    // 8. Delete confirmation without inline onsubmit
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || 'Yakin ingin melanjutkan tindakan ini?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // 9. Password visibility toggle
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        const targetId = btn.getAttribute('data-toggle-password');
        const input = targetId ? document.getElementById(targetId) : null;
        if (!input) return;

        btn.addEventListener('click', () => {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.setAttribute('aria-pressed', String(isHidden));
            btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            const icon = btn.querySelector('i');
            if (icon) {
                icon.classList.toggle('bi-eye', !isHidden);
                icon.classList.toggle('bi-eye-slash', isHidden);
            }
        });
    });
});
