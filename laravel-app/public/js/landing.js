(function () {
    const $ = (s, r = document) => r.querySelector(s);
    const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

    $$('[data-booking-success-close]').forEach(button => {
        button.addEventListener('click', () => {
            const notice = button.closest('.booking-success-panel');
            if (notice) notice.remove();
        });
    });

    $$('[data-booking-success-auto-dismiss]').forEach(notice => {
        const approvedAt = Number(notice.dataset.bookingSuccessApprovedAt);
        const remainingTime = approvedAt + 60 * 1000 - Date.now();

        if (!Number.isFinite(approvedAt) || remainingTime <= 0) {
            notice.remove();
            return;
        }

        window.setTimeout(() => {
            if (notice.isConnected) notice.remove();
        }, remainingTime);
    });

    $$('[data-ticket-notice-auto-dismiss]').forEach(notice => {
        window.setTimeout(() => {
            if (notice.isConnected) notice.remove();
        }, 60 * 1000);
    });

    const store = {
        get(k) {
            try {
                return localStorage.getItem(k);
            } catch (e) {
                return null;
            }
        },
        set(k, v) {
            try {
                localStorage.setItem(k, v);
            } catch (e) {}
        },
    };

    /* =========================
       MOBILE MENU & DROPDOWN
    ========================= */
    const toggle = $('#navToggle');
    const menu = $('#navMenu');

    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const open = menu.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open);
        });

        $$('.has-dropdown > a').forEach(a => {
            a.addEventListener('click', e => {
                if (window.innerWidth <= 1020) {
                    e.preventDefault();
                    a.parentElement.classList.toggle('open');
                }
            });
        });

        $$('.nav-menu a[href^="#"]').forEach(a => {
            a.addEventListener('click', () => {
                if (!a.classList.contains('dd-trigger') || window.innerWidth > 1020) {
                    menu.classList.remove('open');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        });
    }

    /* =========================
       LOCATION
    ========================= */
    const loc = $('#location');
    const locBtn = $('#locBtn');
    const locLabel = $('#locLabel');
    const locItems = $$('#locList li');

    if (loc && locBtn && locLabel) {
        const savedCity = store.get('mytiket_city');

        const mark = city => {
            locItems.forEach(li => {
                const selected = li.dataset.city === city;
                li.classList.toggle('active', selected);
                li.setAttribute('aria-selected', selected);
            });
        };

        if (savedCity && locItems.some(li => li.dataset.city === savedCity)) {
            locLabel.textContent = savedCity;
        }

        mark(locLabel.textContent);

        const closeLocation = (restoreFocus = false) => {
            loc.classList.remove('open');
            locBtn.setAttribute('aria-expanded', 'false');

            if (restoreFocus) {
                locBtn.focus();
            }
        };

        locBtn.addEventListener('click', e => {
            e.stopPropagation();

            const open = loc.classList.toggle('open');
            locBtn.setAttribute('aria-expanded', open);

            if (open) {
                const selected = locItems.find(li => li.getAttribute('aria-selected') === 'true');
                (selected || locItems[0])?.focus();
            }
        });

        locItems.forEach(li => {
            li.addEventListener('click', () => {
                locLabel.textContent = li.dataset.city;

                store.set('mytiket_city', li.dataset.city);
                mark(li.dataset.city);

                closeLocation();
            });

            li.addEventListener('keydown', e => {
                const index = locItems.indexOf(li);
                let nextIndex = index;

                if (e.key === 'ArrowDown') nextIndex = (index + 1) % locItems.length;
                else if (e.key === 'ArrowUp') nextIndex = (index - 1 + locItems.length) % locItems.length;
                else if (e.key === 'Home') nextIndex = 0;
                else if (e.key === 'End') nextIndex = locItems.length - 1;
                else if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    li.click();
                    locBtn.focus();
                    return;
                } else if (e.key === 'Escape') {
                    e.preventDefault();
                    closeLocation(true);
                    return;
                } else {
                    return;
                }

                e.preventDefault();
                locItems[nextIndex].focus();
            });
        });

        document.addEventListener('click', e => {
            if (!loc.contains(e.target)) {
                closeLocation();
            }
        });

        locBtn.addEventListener('keydown', e => {
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (!loc.classList.contains('open')) {
                    locBtn.click();
                } else {
                    const selected = locItems.find(li => li.getAttribute('aria-selected') === 'true');
                    (selected || locItems[0])?.focus();
                }
            } else if (e.key === 'Escape') {
                closeLocation();
            }
        });
    }

    /* =========================
       HERO SLIDER
       3 FILM CAROUSEL

       LEFT  = FILM PREVIOUS
       CENTER = FILM ACTIVE
       RIGHT = FILM NEXT

       CLICK SIDE FILM = MAKE IT CENTER
       ARROW = CHANGE MAIN FILM
    ========================= */
    const slider = $('#heroSlides');
    const slides = $$('.hero-slide');
    const dotsWrap = $('#heroDots');
    const prevBtn = $('#heroPrev');
    const nextBtn = $('#heroNext');

    let idx = 0;
    let timer = null;
    let paused = false;

    if (slider && slides.length && dotsWrap) {

        /* RESET DOTS */
        dotsWrap.innerHTML = '';

        /* CREATE DOTS */
        slides.forEach((slide, i) => {
            const dot = document.createElement('button');

            dot.type = 'button';
            dot.setAttribute('aria-label', 'Slide ' + (i + 1));

            dot.addEventListener('click', e => {
                e.stopPropagation();
                go(i);
                restart();
            });

            dotsWrap.appendChild(dot);
        });

        /* =========================
           CHANGE MAIN FILM
        ========================= */
        function go(n) {
            idx = ((n % slides.length) + slides.length) % slides.length;

            const prevIndex = (idx - 1 + slides.length) % slides.length;
            const nextIndex = (idx + 1) % slides.length;

            slides.forEach((slide, i) => {
                slide.classList.remove('active', 'prev', 'next', 'hidden');

                if (i === idx) {
                    slide.classList.add('active');
                } else if (i === prevIndex) {
                    slide.classList.add('prev');
                } else if (i === nextIndex) {
                    slide.classList.add('next');
                } else {
                    slide.classList.add('hidden');
                }
            });

            /* VIDEO LATAR: hanya film utama yang diputar, sisanya dijeda / dilepas */
            slides.forEach((slide, i) => {
                /* Video dari file .mp4 */
                const video = slide.querySelector('.hero-video');
                if (video) {
                    if (i === idx) {
                        setVideoButton(slide, true);
                        const playing = video.play();
                        if (playing && playing.catch) {
                            playing.catch(() => setVideoButton(slide, false));
                        }
                    } else {
                        video.pause();
                    }
                }

                /* Video dari YouTube */
                const yt = slide.querySelector('.hero-yt iframe');
                if (yt) {
                    if (i === idx) {
                        if (yt.dataset.on !== '1') {
                            yt.dataset.on = '1';
                            yt.src = yt.dataset.src;
                        }
                        setVideoButton(slide, true);
                    } else if (yt.dataset.on === '1') {
                        setVideoButton(slide, false);
                        yt.dataset.on = '0';
                        yt.classList.remove('ready');
                        yt.src = 'about:blank';
                    }
                }
            });

            /* UPDATE DOTS */
            const dots = $$('button', dotsWrap);

            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === idx);
                dot.setAttribute('aria-current', i === idx ? 'true' : 'false');
            });
        }

        /* =========================
           CLICK SIDE FILM
           FILM LEFT  -> PREVIOUS CENTER
           FILM RIGHT -> NEXT CENTER
        ========================= */
        slides.forEach((slide, i) => {
            slide.addEventListener('click', e => {

                /* Ignore click on navigation and dots */
                if (e.target.closest('.hero-nav, .hero-dots, .hero-video-toggle')) {
                    return;
                }

                /* Ignore active film */
                if (slide.classList.contains('active')) {
                    return;
                }

                /* Previous film */
                if (slide.classList.contains('prev')) {
                    go(idx - 1);
                    restart();
                    return;
                }

                /* Next film */
                if (slide.classList.contains('next')) {
                    go(idx + 1);
                    restart();
                    return;
                }

                /* Fallback */
                go(i);
                restart();
            });
        });

        function setVideoButton(slide, playing) {
            const button = slide.querySelector('.hero-video-toggle');
            if (!button) return;

            button.textContent = playing ? 'Jeda video' : 'Putar video';
            button.setAttribute('aria-pressed', playing ? 'true' : 'false');
        }

        slides.forEach(slide => {
            const video = slide.querySelector('.hero-video');
            const button = slide.querySelector('.hero-video-toggle');

            if (video) {
                video.addEventListener('play', () => setVideoButton(slide, true));
                video.addEventListener('pause', () => setVideoButton(slide, false));
            }

            if (button) {
                button.addEventListener('click', e => {
                    e.preventDefault();
                    e.stopPropagation();

                    const playing = button.getAttribute('aria-pressed') === 'true';
                    if (video) {
                        if (playing) {
                            video.pause();
                        } else {
                            const playRequest = video.play();
                            if (playRequest && playRequest.catch) {
                                playRequest.catch(() => setVideoButton(slide, false));
                            }
                        }
                        return;
                    }

                    const yt = slide.querySelector('.hero-yt iframe');
                    if (yt && yt.contentWindow && yt.dataset.on === '1') {
                        yt.contentWindow.postMessage(JSON.stringify({
                            event: 'command',
                            func: playing ? 'pauseVideo' : 'playVideo',
                            args: [],
                        }), '*');
                        setVideoButton(slide, !playing);
                    }
                });
            }
        });

        /* =========================
           AUTOPLAY
        ========================= */
        function restart() {
            clearInterval(timer);

            timer = setInterval(() => {
                if (!paused) {
                    go(idx + 1);
                }
            }, 5500);
        }

        /* =========================
           PREVIOUS BUTTON
        ========================= */
        if (prevBtn) {
            prevBtn.addEventListener('click', e => {
                e.preventDefault();
                e.stopPropagation();

                go(idx - 1);
                restart();
            });
        }

        /* =========================
           NEXT BUTTON
        ========================= */
        if (nextBtn) {
            nextBtn.addEventListener('click', e => {
                e.preventDefault();
                e.stopPropagation();

                go(idx + 1);
                restart();
            });
        }

        /* =========================
           PAUSE AUTOPLAY
        ========================= */
        slider.addEventListener('mouseenter', () => {
            paused = true;
        });

        slider.addEventListener('mouseleave', () => {
            paused = false;
        });

        /* =========================
           SWIPE / DRAG
        ========================= */
        let startX = null;
        let startY = null;
        let dragged = false;

        slider.addEventListener('pointerdown', e => {
            if (e.target.closest('.hero-nav, .hero-dots, .hero-video-toggle')) {
                return;
            }

            startX = e.clientX;
            startY = e.clientY;
            dragged = false;
        });

        slider.addEventListener('pointerup', e => {
            if (startX === null) return;

            const dx = e.clientX - startX;
            const dy = e.clientY - startY;

            startX = null;
            startY = null;

            if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) {
                dragged = true;

                if (dx < 0) {
                    go(idx + 1);
                } else {
                    go(idx - 1);
                }

                restart();
            }
        });

        slider.addEventListener('pointercancel', () => {
            startX = null;
            startY = null;
        });

        /* PREVENT CLICK AFTER DRAG */
        slider.addEventListener('click', e => {
            if (dragged) {
                e.preventDefault();
                e.stopPropagation();
                dragged = false;
            }
        }, true);

        /* =========================
           KEYBOARD NAVIGATION
        ========================= */
        const searchOverlay = $('#searchOverlay');

        document.addEventListener('keydown', e => {
            if (searchOverlay && !searchOverlay.hidden) return;

            if (!slider.matches(':hover')) return;

            if (e.key === 'ArrowLeft') {
                go(idx - 1);
                restart();
            }

            if (e.key === 'ArrowRight') {
                go(idx + 1);
                restart();
            }
        });

        /* Munculkan video YouTube dengan halus setelah pemutar selesai dimuat */
        $$('.hero-yt iframe').forEach(yt => {
            yt.addEventListener('load', () => {
                if (yt.dataset.on === '1') yt.classList.add('ready');
            });
        });

        /* INITIALIZE */
        go(0);
        restart();
    }

    /* =========================
       GENRE FILTER
    ========================= */
    const cards = $$('#nowGrid .card');
    const empty = $('#emptyNow');
    const genreButtons = $$('#genreFilter .chip');

    if (genreButtons.length) {
        genreButtons.forEach(chip => {
            chip.addEventListener('click', () => {
                genreButtons.forEach(c => c.classList.remove('active'));
                chip.classList.add('active');

                let shown = 0;

                cards.forEach(card => {
                    const ok =
                        chip.dataset.genre === 'all' ||
                        card.dataset.genre === chip.dataset.genre;

                    card.hidden = !ok;

                    if (ok) shown++;
                });

                if (empty) {
                    empty.hidden = shown > 0;
                }
            });
        });
    }

    /* =========================
       SEARCH FILM
    ========================= */
    const overlay = $('#searchOverlay');
    const input = $('#searchInput');
    const results = $('#searchResults');
    const searchBtn = $('#searchBtn');
    const searchClose = $('#searchClose');

    function renderResults() {
        if (!input || !results) return;

        const q = input.value.trim().toLowerCase();

        results.innerHTML = '';

        if (!q) return;

        const found = (window.MOVIES || []).filter(m => {
            return (m.title + ' ' + m.genre).toLowerCase().includes(q);
        });

        if (!found.length) {
            results.innerHTML = '<li class="none">Film tidak ditemukan.</li>';
            return;
        }

        found.forEach(m => {
            const li = document.createElement('li');
            const a = document.createElement('a');

            a.href = m.url;

            const title = document.createElement('span');
            title.textContent = m.title;

            const subtitle = document.createElement('small');
            subtitle.textContent = m.genre + ' · ' + m.status;

            a.append(title, subtitle);
            li.appendChild(a);
            results.appendChild(li);
        });
    }

    function openSearch() {
        if (!overlay || !input || !results) return;

        overlay.hidden = false;
        input.value = '';
        results.innerHTML = '';
        input.focus();
    }

    function closeSearch() {
        if (overlay) {
            overlay.hidden = true;
        }
    }

    if (searchBtn) {
        searchBtn.addEventListener('click', openSearch);
    }

    if (searchClose) {
        searchClose.addEventListener('click', closeSearch);
    }

    if (overlay) {
        overlay.addEventListener('click', e => {
            if (e.target === overlay) {
                closeSearch();
            }
        });
    }

    if (input) {
        input.addEventListener('input', renderResults);
    }

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            closeSearch();
        }
    });
    /* =========================
       SEARCH FILM DI NAVBAR (tengah)
    ========================= */
    const navInput = $('#navSearchInput');
    const navResults = $('#navSearchResults');

    function renderNavResults() {
        if (!navInput || !navResults) return;

        const q = navInput.value.trim().toLowerCase();
        navResults.innerHTML = '';

        if (!q) { navResults.hidden = true; return; }

        const found = (window.MOVIES || []).filter(m =>
            (m.title + ' ' + m.genre).toLowerCase().includes(q)
        );

        if (!found.length) {
            navResults.innerHTML = '<li class="none">Film tidak ditemukan.</li>';
        } else {
            found.forEach(m => {
                const li = document.createElement('li');
                const a = document.createElement('a');
                a.href = m.url;
                const t = document.createElement('span');
                t.textContent = m.title;
                const s = document.createElement('small');
                s.textContent = m.genre + ' · ' + m.status;
                a.append(t, s);
                li.appendChild(a);
                navResults.appendChild(li);
            });
        }
        navResults.hidden = false;
    }

    if (navInput && navResults) {
        navInput.addEventListener('input', renderNavResults);
        navInput.addEventListener('focus', renderNavResults);
        navInput.addEventListener('keydown', e => {
            if (e.key === 'Escape') { navInput.value = ''; navResults.hidden = true; navInput.blur(); }
            if (e.key === 'Enter') {
                const first = $('a', navResults);
                if (first) window.location.href = first.href;
            }
        });
        document.addEventListener('click', e => {
            if (!e.target.closest('#navSearch')) navResults.hidden = true;
        });
    }
    /* =========================
       COPY PROMO CODE
    ========================= */
    $$('.promo-code').forEach(btn => {
        btn.addEventListener('click', () => {
            const hint = $('.copy-hint', btn);

            const done = () => {
                if (!hint) return;

                hint.textContent = 'Tersalin';

                setTimeout(() => {
                    hint.textContent = 'Salin';
                }, 1600);
            };

            if (navigator.clipboard) {
                navigator.clipboard.writeText(btn.dataset.code).then(done, done);
            } else {
                done();
            }
        });
    });

    /* =========================
       CONTACT FORM
       DEMO - BELUM TERHUBUNG
       KE SERVER
    ========================= */
    const contactForm = $('#contactForm');

    if (contactForm) {
        contactForm.addEventListener('submit', e => {
            e.preventDefault();

            const f = e.target;
            const note = $('#formNote');

            let ok = true;

            $$('input, textarea', f).forEach(el => {
                const bad =
                    !el.value.trim() ||
                    (el.type === 'email' && !/^\S+@\S+\.\S+$/.test(el.value));

                el.classList.toggle('invalid', bad);

                if (bad) {
                    ok = false;
                }
            });

            if (note) {
                note.hidden = false;
                note.classList.toggle('err', !ok);

                note.textContent = ok
                    ? 'Terima kasih! Pesanmu sudah kami terima.'
                    : 'Lengkapi semua kolom dengan benar.';
            }

            if (ok) {
                f.reset();
            }
        });
    }

})();
