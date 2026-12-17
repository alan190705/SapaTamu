<script>
    (function () {
        const $ = (s, r = document) => r.querySelector(s);

        const openBtn = $('#open-invitation');
        const audio = $('#bg-music');
        const openedKey = 'inv_opened_' + location.pathname;

        const unlock = () => {
            document.body.classList.remove('locked');
            try { sessionStorage.setItem(openedKey, '1'); } catch (_) {}
        };

        const checkUnlock = () => {
            let wasOpened = false;
            try { wasOpened = sessionStorage.getItem(openedKey) === '1'; } catch (_) {}
            if (location.hash || window.scrollY > 10 || document.documentElement.scrollTop > 10 || wasOpened) {
                document.body.classList.remove('locked');
            }
        };

        checkUnlock();
        window.addEventListener('load', checkUnlock);
        window.addEventListener('pageshow', checkUnlock);

        openBtn?.addEventListener('click', () => {
            unlock();
            audio?.play().catch(() => {});
            ($('#mempelai') || document.body).scrollIntoView({ behavior: 'smooth' });
        });

        const cd = $('#countdown');
        if (cd) {
            const target = new Date(cd.dataset.target).getTime();
            const set = (k, v) => { const n = $('[data-' + k + ']', cd); if (n) n.textContent = v; };
            const tick = () => {
                const diff = Math.max(0, target - Date.now());
                set('days', Math.floor(diff / 864e5));
                set('hours', Math.floor(diff / 36e5) % 24);
                set('minutes', Math.floor(diff / 6e4) % 60);
                set('seconds', Math.floor(diff / 1e3) % 60);
            };
            tick();
            setInterval(tick, 1000);
        }

        const els = document.querySelectorAll('.reveal');
        if ('IntersectionObserver' in window) {
            const obs = new IntersectionObserver((entries) => {
                entries.forEach((e) => {
                    if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); }
                });
            }, { threshold: 0.12 });
            els.forEach((el) => obs.observe(el));
        } else {
            els.forEach((el) => el.classList.add('visible'));
        }

        const giftBtn = $('#gift-toggle');
        const giftList = $('#gift-list');
        if (giftBtn && giftList) {
            giftBtn.addEventListener('click', () => {
                const show = giftList.classList.toggle('hidden') === false;
                giftBtn.setAttribute('aria-expanded', String(show));
                giftBtn.textContent = show ? 'Sembunyikan rekening' : 'Tampilkan rekening';
            });
        }

        document.querySelectorAll('[data-copy]').forEach((btn) => {
            btn.addEventListener('click', () => {
                navigator.clipboard?.writeText(btn.dataset.copy).then(() => {
                    const orig = btn.textContent;
                    btn.textContent = 'Tersalin';
                    setTimeout(() => btn.textContent = orig, 1500);
                });
            });
        });

        const lb = $('#lightbox');
        if (lb) {
            const openLb = (src, cap) => {
                $('#lightbox-img').src = src;
                $('#lightbox-img').alt = cap || '';
                $('#lightbox-caption').textContent = cap || '';
                lb.classList.remove('hidden');
                lb.classList.add('flex');
            };
            const closeLb = () => { lb.classList.add('hidden'); lb.classList.remove('flex'); };
            document.querySelectorAll('[data-lightbox]').forEach((b) =>
                b.addEventListener('click', () => openLb(b.dataset.src, b.dataset.caption))
            );
            lb.addEventListener('click', (e) => { if (e.target === lb || e.target.id === 'lightbox-close') closeLb(); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeLb(); });
        }

        const mBtn = $('#music-toggle');
        if (audio && mBtn) {
            const sync = () => {
                const playing = !audio.paused;
                $('#icon-play').classList.toggle('hidden', playing);
                $('#icon-pause').classList.toggle('hidden', !playing);
                mBtn.setAttribute('aria-pressed', String(playing));
            };
            mBtn.addEventListener('click', () => audio.paused ? audio.play().catch(() => {}) : audio.pause());
            audio.addEventListener('play', sync);
            audio.addEventListener('pause', sync);
        }
    })();
</script>
