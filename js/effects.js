/**
 * EDTEC ACADEMY — Page Transitions & Interactive Content Effects Engine
 * Handles seamless visit/switch page transitions, scroll reveals, spotlight glow,
 * 3D card tilt, scroll progress, quick-jump tracking, and page-specific effects.
 */
(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const ROUTE_LABELS = {
        'index.php': 'HOME',
        '': 'HOME',
        'courses.php': 'COURSES',
        'about.php': 'ABOUT US',
        'officers.php': 'ACADEMY OFFICERS',
        'academic-rules.php': 'ACADEMIC RULES',
        'administrative-rules.php': 'ADMINISTRATIVE RULES',
        'contact.php': 'CONTACT US',
        'enroll.php': 'ENROLL NOW',
        'enroll-status.php': 'ENROLLMENT STATUS',
        'admin-login.php': 'ADMIN PORTAL',
        'forgot-password.php': 'ACCOUNT RECOVERY',
        'verify-otp.php': 'VERIFY OTP',
        'reset-password.php': 'RESET PASSWORD',
        'dashboard.php': 'CMS WORKSPACE',
        'logout.php': 'SIGNING OUT'
    };

    const getRouteLabel = (urlObj, linkEl) => {
        const fileName = (urlObj.pathname.split('/').pop() || 'index.php').toLowerCase();
        if (ROUTE_LABELS[fileName]) {
            return ROUTE_LABELS[fileName];
        }
        const text = linkEl ? linkEl.textContent.replace(/\/\//g, '').trim() : '';
        if (text && text.length <= 28) {
            return text.toUpperCase();
        }
        return 'EDTEC ACADEMY';
    };

    const ensureTransitionCurtain = () => {
        let curtain = document.getElementById('edtecPageTransition');
        if (!curtain) {
            curtain = document.createElement('div');
            curtain.id = 'edtecPageTransition';
            curtain.className = 'edtec-page-transition';
            curtain.setAttribute('aria-hidden', 'true');
            curtain.innerHTML = [
                '<div class="edtec-transition-layer edtec-transition-accent"></div>',
                '<div class="edtec-transition-layer edtec-transition-primary">',
                '  <div class="edtec-transition-brand">',
                '    <div class="edtec-transition-mark"><span class="edtec-transition-dot"></span>EDTEC</div>',
                '    <div class="edtec-transition-label">ACADEMY</div>',
                '    <div class="edtec-transition-bar"></div>',
                '  </div>',
                '</div>'
            ].join('');
            if (document.body) {
                document.body.insertBefore(curtain, document.body.firstChild);
            }
        }
        return curtain;
    };

    const setCurtainLabel = (curtain, label) => {
        if (!curtain) return;
        const labelEl = curtain.querySelector('.edtec-transition-label');
        if (labelEl && label) {
            labelEl.textContent = label;
        }
    };

    const resetCurtainClasses = (curtain) => {
        document.documentElement.classList.remove('edtec-leaving', 'edtec-entering');
        if (curtain) {
            curtain.classList.remove('is-leaving', 'is-revealing');
        }
    };

    // Hydrate label immediately if arriving from an internal switch
    const readIncomingTransition = () => {
        try {
            const raw = sessionStorage.getItem('edtec_page_transition');
            if (!raw) return null;
            sessionStorage.removeItem('edtec_page_transition');
            const data = JSON.parse(raw);
            if (data && data.time && (Date.now() - data.time) < 8000) {
                return data;
            }
        } catch (err) {
            // Ignore storage errors
        }
        return null;
    };

    // Scroll smoothly to hash accounting for sticky header
    const scrollToTargetId = (id, highlight = true) => {
        if (!id) return;
        const cleanId = id.replace(/^#/, '');
        const target = document.getElementById(cleanId);
        if (!target) return;

        const header = document.querySelector('header');
        const headerOffset = header ? header.getBoundingClientRect().height + 18 : 24;
        const top = Math.max(0, target.getBoundingClientRect().top + window.scrollY - headerOffset);

        if (target.hasAttribute('data-reveal')) {
            target.classList.add('is-revealed');
        }
        target.querySelectorAll('[data-reveal]').forEach((child) => {
            child.classList.add('is-revealed');
        });

        window.scrollTo({
            top,
            behavior: prefersReducedMotion ? 'auto' : 'smooth'
        });

        if (highlight) {
            target.classList.remove('edtec-target-highlight');
            void target.offsetWidth;
            target.classList.add('edtec-target-highlight');
            setTimeout(() => target.classList.remove('edtec-target-highlight'), 1300);
        }
    };

    // ----------------------------------------------------------------------
    // Main Initialization on DOM Ready
    // ----------------------------------------------------------------------
    document.addEventListener('DOMContentLoaded', () => {
        const curtain = ensureTransitionCurtain();
        const incoming = readIncomingTransition();

        if (incoming && incoming.label) {
            setCurtainLabel(curtain, incoming.label);
        } else {
            setCurtainLabel(curtain, getRouteLabel(new URL(window.location.href), null));
        }

        // 1. Trigger Page Entrance Reveal Sweep
        const startReveal = () => {
            if (prefersReducedMotion) {
                resetCurtainClasses(curtain);
                return;
            }

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    curtain.classList.add('is-revealing');
                    document.documentElement.classList.remove('edtec-entering');

                    setTimeout(() => {
                        curtain.classList.remove('is-revealing');
                    }, 620);
                });
            });
        };

        startReveal();

        // Failsafe: guarantee page is never trapped behind curtain
        setTimeout(() => {
            if (document.documentElement.classList.contains('edtec-entering')) {
                resetCurtainClasses(curtain);
            }
        }, 950);

        // Handle hash jump cleanly after curtain starts clearing
        if (window.location.hash) {
            setTimeout(() => {
                scrollToTargetId(window.location.hash, true);
            }, 220);
        }

        // 2. Intercept Internal Navigation Links for Exit Transition
        let isNavigating = false;
        let navResetTimer = null;

        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[href]');
            if (!link) return;

            // Ignore modified / non-primary / new tab / download links
            if (
                e.defaultPrevented ||
                e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ||
                e.button !== 0 ||
                link.hasAttribute('download') ||
                (link.getAttribute('target') && link.getAttribute('target') !== '_self')
            ) {
                return;
            }

            const rawHref = (link.getAttribute('href') || '').trim();
            if (
                !rawHref ||
                rawHref === '#' ||
                rawHref.startsWith('javascript:') ||
                rawHref.startsWith('mailto:') ||
                rawHref.startsWith('tel:')
            ) {
                return;
            }

            let targetUrl;
            try {
                targetUrl = new URL(link.href, window.location.href);
            } catch (err) {
                return;
            }

            // External domain links navigate normally
            if (targetUrl.origin !== window.location.origin) {
                return;
            }

            const currentPath = window.location.pathname.replace(/\/+$/, '');
            const targetPath = targetUrl.pathname.replace(/\/+$/, '');
            const isSamePage = (currentPath === targetPath) && (targetUrl.search === window.location.search);

            // Close mobile nav / dropdowns if open
            const navMenu = document.getElementById('navMenu');
            if (navMenu) navMenu.classList.remove('active');
            const accountDropdown = document.getElementById('accountDropdown');
            if (accountDropdown) accountDropdown.classList.remove('active');

            // Same-page hash navigation: smooth scroll instead of full page curtain
            if (isSamePage && targetUrl.hash) {
                e.preventDefault();
                if (history.pushState) {
                    history.pushState(null, '', targetUrl.hash);
                } else {
                    window.location.hash = targetUrl.hash;
                }
                scrollToTargetId(targetUrl.hash, true);
                return;
            }

            // Same-page without hash (e.g., clicking Home while on Home): smooth scroll to top + subtle reload or skip
            if (isSamePage && !targetUrl.hash && window.scrollY > 80) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
                return;
            }

            if (isNavigating) {
                e.preventDefault();
                return;
            }

            e.preventDefault();
            isNavigating = true;

            const label = getRouteLabel(targetUrl, link);
            setCurtainLabel(curtain, label);

            try {
                sessionStorage.setItem('edtec_page_transition', JSON.stringify({
                    time: Date.now(),
                    label
                }));
            } catch (err) {
                // Ignore storage errors
            }

            if (prefersReducedMotion) {
                window.location.href = targetUrl.href;
                return;
            }

            curtain.classList.remove('is-revealing');
            void curtain.offsetWidth;
            document.documentElement.classList.add('edtec-leaving');
            curtain.classList.add('is-leaving');

            clearTimeout(navResetTimer);
            navResetTimer = setTimeout(() => {
                isNavigating = false;
                resetCurtainClasses(curtain);
            }, 2500);

            setTimeout(() => {
                window.location.href = targetUrl.href;
            }, 350);
        });

        // 3. Inject Ambient Hero FX (Grid + Orbs) into Hero & Tagline Banners
        document.querySelectorAll('.hero-container, .hero-banner, .about-hero, .tagline-banner').forEach((banner) => {
            if (!banner.querySelector('.edtec-hero-fx')) {
                const fx = document.createElement('div');
                fx.className = 'edtec-hero-fx';
                fx.setAttribute('aria-hidden', 'true');
                fx.innerHTML = [
                    '<div class="edtec-hero-grid"></div>',
                    '<div class="edtec-hero-orb edtec-hero-orb-1"></div>',
                    '<div class="edtec-hero-orb edtec-hero-orb-2"></div>'
                ].join('');
                banner.insertBefore(fx, banner.firstChild);
            }
        });

        // 4. Scroll Progress Bar & Floating Back-to-Top Button
        const isAuthPage = !!document.querySelector('.login-container, .auth-container');
        let progressBarEl = null;
        let bttBtn = null;
        let bttCircle = null;
        let bttCircumference = 0;

        if (!isAuthPage) {
            const progressWrap = document.createElement('div');
            progressWrap.id = 'edtecScrollProgress';
            progressWrap.className = 'edtec-scroll-progress';
            progressWrap.setAttribute('aria-hidden', 'true');
            progressWrap.innerHTML = '<div class="edtec-scroll-progress-bar"></div>';
            document.body.appendChild(progressWrap);
            progressBarEl = progressWrap.querySelector('.edtec-scroll-progress-bar');

            bttBtn = document.createElement('button');
            bttBtn.id = 'edtecBackToTop';
            bttBtn.className = 'edtec-back-to-top';
            bttBtn.type = 'button';
            bttBtn.setAttribute('aria-label', 'Back to top');
            bttBtn.title = 'Back to top';
            bttBtn.innerHTML = [
                '<svg class="edtec-btt-ring" viewBox="0 0 48 48" aria-hidden="true">',
                '  <circle cx="24" cy="24" r="22"></circle>',
                '</svg>',
                '<svg class="edtec-btt-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">',
                '  <polyline points="18 15 12 9 6 15"></polyline>',
                '</svg>'
            ].join('');
            document.body.appendChild(bttBtn);

            bttCircle = bttBtn.querySelector('.edtec-btt-ring circle');
            if (bttCircle) {
                const r = parseFloat(bttCircle.getAttribute('r')) || 22;
                bttCircumference = 2 * Math.PI * r;
                bttCircle.style.strokeDasharray = `${bttCircumference} ${bttCircumference}`;
                bttCircle.style.strokeDashoffset = `${bttCircumference}`;
            }

            bttBtn.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            });
        }

        const headerEl = document.querySelector('header');
        const quickPills = Array.from(document.querySelectorAll('.edtec-quick-pill[href^="#"]'));
        let scrollTicking = false;

        const updateScrollEffects = () => {
            scrollTicking = false;
            const scrollTop = window.scrollY || document.documentElement.scrollTop || 0;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const ratio = docHeight > 0 ? Math.min(1, Math.max(0, scrollTop / docHeight)) : 0;

            if (progressBarEl) {
                progressBarEl.style.width = `${(ratio * 100).toFixed(2)}%`;
            }

            if (bttBtn) {
                bttBtn.classList.toggle('is-visible', scrollTop > 260);
                if (bttCircle && bttCircumference > 0) {
                    bttCircle.style.strokeDashoffset = `${bttCircumference * (1 - ratio)}`;
                }
            }

            if (headerEl) {
                headerEl.classList.toggle('edtec-header-scrolled', scrollTop > 24);
            }

            // Active quick-pill sync on scroll
            if (quickPills.length > 0) {
                const offset = headerEl ? headerEl.getBoundingClientRect().height + 80 : 120;
                let activeId = null;
                quickPills.forEach((pill) => {
                    const id = pill.getAttribute('href').slice(1);
                    const sec = document.getElementById(id);
                    if (sec && sec.getBoundingClientRect().top <= offset) {
                        activeId = id;
                    }
                });
                quickPills.forEach((pill) => {
                    pill.classList.toggle('is-active', pill.getAttribute('href').slice(1) === activeId);
                });
            }
        };

        window.addEventListener('scroll', () => {
            if (!scrollTicking) {
                scrollTicking = true;
                requestAnimationFrame(updateScrollEffects);
            }
        }, { passive: true });
        updateScrollEffects();

        // 5. Auto-tag Page Content Elements for Reveals, Spotlights & Tilt
        const assignReveal = (el, type = 'fade-up', delayMs = 0) => {
            if (!el || el.hasAttribute('data-reveal')) return;
            el.setAttribute('data-reveal', type);
            if (delayMs > 0) {
                el.style.transitionDelay = `${delayMs}ms`;
            }
        };

        // Home (index.php) auto-enhancements
        document.querySelectorAll('.hero h1').forEach((el) => assignReveal(el, 'blur-up', 60));
        document.querySelectorAll('.sec-badge').forEach((el) => assignReveal(el, 'zoom-in', 140));
        document.querySelectorAll('.carousel-wrapper').forEach((el) => assignReveal(el, 'zoom-in', 220));
        document.querySelectorAll('.latest-updates').forEach((el) => assignReveal(el, 'fade-right', 0));
        document.querySelectorAll('.grid .card').forEach((card, idx) => {
            assignReveal(card, 'fade-up', (idx % 3) * 90);
            card.setAttribute('data-spotlight', '');
            card.setAttribute('data-tilt', '');
            const img = card.querySelector('.card-img');
            if (img && !img.parentElement.classList.contains('edtec-card-img-frame')) {
                const frame = document.createElement('div');
                frame.className = 'edtec-card-img-frame';
                img.parentNode.insertBefore(frame, img);
                frame.appendChild(img);
            }
        });

        // Generic Hero Banners (courses, officers, academic-rules, administrative-rules, contact)
        document.querySelectorAll('.hero-banner-content span.section-tag, .hero-banner-content > span:first-child, .about-hero-content .section-tag').forEach((el) => assignReveal(el, 'fade-down', 40));
        document.querySelectorAll('.hero-banner-content h1, .about-hero-content h1').forEach((el) => assignReveal(el, 'blur-up', 100));
        document.querySelectorAll('.hero-banner-content > p, .about-hero-desc p').forEach((el, idx) => assignReveal(el, 'fade-up', 160 + idx * 60));
        document.querySelectorAll('.edtec-quick-pills').forEach((el) => assignReveal(el, 'fade-up', 220));

        // Courses & Policy Cards
        document.querySelectorAll('.course-card, .policy-card').forEach((card, idx) => {
            assignReveal(card, 'fade-up', Math.min(idx * 80, 240));
            card.setAttribute('data-spotlight', '');
            card.querySelectorAll('.course-paragraphs p, .policy-paragraphs p').forEach((p, pIdx) => {
                assignReveal(p, 'fade-up', Math.min(pIdx * 55, 280));
            });
        });

        // Academic Rules table rows & percentage bars
        document.querySelectorAll('.styled-table tbody tr').forEach((row, idx) => {
            assignReveal(row, 'fade-up', Math.min(idx * 30, 240));
        });

        document.querySelectorAll('.flex-list li').forEach((li, idx) => {
            const spans = li.querySelectorAll('span');
            if (spans.length >= 2) {
                const match = (spans[spans.length - 1].textContent || '').trim().match(/^(\d+(?:\.\d+)?)\s*%$/);
                if (match) {
                    const pct = Math.min(100, Math.max(0, parseFloat(match[1])));
                    li.setAttribute('data-pct', String(pct));
                    li.style.setProperty('--pct', `${pct}%`);
                    li.style.setProperty('--pct-delay', `${Math.min(idx * 70, 350)}ms`);
                }
            }
        });

        // About Page (about.php)
        document.querySelectorAll('.story-section').forEach((sec, idx) => {
            assignReveal(sec, 'fade-up', idx * 90);
            sec.setAttribute('data-spotlight', '');
            const content = sec.querySelector('.story-content');
            const imgBox = sec.querySelector('.story-image-placeholder');
            if (idx % 2 === 0) {
                assignReveal(content, 'fade-right', 80);
                assignReveal(imgBox, 'fade-left', 160);
            } else {
                assignReveal(imgBox, 'fade-right', 80);
                assignReveal(content, 'fade-left', 160);
            }
        });
        document.querySelectorAll('.goals-card').forEach((card) => {
            assignReveal(card, 'fade-up', 60);
            card.setAttribute('data-spotlight', '');
            card.querySelectorAll('.goals-body p').forEach((p, pIdx) => {
                assignReveal(p, 'fade-up', Math.min(pIdx * 55, 320));
            });
        });
        document.querySelectorAll('.tagline-content h2').forEach((el) => assignReveal(el, 'blur-up', 60));
        document.querySelectorAll('.tagline-body p').forEach((p, idx) => assignReveal(p, 'fade-up', 120 + idx * 70));

        // Officers Page (officers.php)
        document.querySelectorAll('.officer-group').forEach((grp) => {
            assignReveal(grp, 'fade-up', 0);
            grp.querySelectorAll('.officer-card').forEach((card, idx) => {
                assignReveal(card, 'zoom-in', (idx % 4) * 80);
                card.setAttribute('data-spotlight', '');
                card.setAttribute('data-tilt', '');
            });
        });

        // Contact Page (contact.php)
        document.querySelectorAll('.map-section').forEach((el) => assignReveal(el, 'zoom-in', 80));
        document.querySelectorAll('.contact-info-panel').forEach((el) => assignReveal(el, 'fade-right', 60));
        document.querySelectorAll('.info-card').forEach((card, idx) => {
            assignReveal(card, 'fade-right', 90 + idx * 80);
            card.setAttribute('data-spotlight', '');
            card.setAttribute('data-tilt', '');
        });
        document.querySelectorAll('.contact-form-card').forEach((card) => {
            assignReveal(card, 'fade-left', 120);
            card.setAttribute('data-spotlight', '');
        });

        // Auth Pages (admin-login, forgot-password, verify-otp, reset-password)
        document.querySelectorAll('.login-container, .auth-container').forEach((card) => {
            card.setAttribute('data-spotlight', '');
            card.querySelectorAll('.login-header, .form-group, .submit-btn, .otp-actions-row, .system-warning-notice, .back-index-btn').forEach((item, idx) => {
                assignReveal(item, 'fade-up', 70 + idx * 50);
            });
        });

        // Footer
        document.querySelectorAll('footer').forEach((footer) => {
            footer.classList.add('edtec-footer-fx');
            assignReveal(footer, 'fade-up', 40);
        });

        // Respect explicit data-delay attributes if manually added in HTML
        document.querySelectorAll('[data-reveal][data-delay]').forEach((el) => {
            const delay = parseInt(el.getAttribute('data-delay'), 10);
            if (!Number.isNaN(delay)) {
                el.style.transitionDelay = `${delay}ms`;
            }
        });

        // 6. IntersectionObserver Scroll Reveal Engine
        const revealElements = Array.from(document.querySelectorAll('[data-reveal]'));
        const pctBars = Array.from(document.querySelectorAll('.flex-list li[data-pct]'));

        const revealElement = (el) => {
            el.classList.add('is-revealed');
        };

        const revealVisibleNow = () => {
            const vh = window.innerHeight || document.documentElement.clientHeight;
            revealElements.forEach((el) => {
                if (el.classList.contains('is-revealed')) return;
                const rect = el.getBoundingClientRect();
                if (rect.top < vh * 0.96) {
                    revealElement(el);
                }
            });
            pctBars.forEach((li) => {
                if (li.classList.contains('is-bar-visible')) return;
                const rect = li.getBoundingClientRect();
                if (rect.top < vh * 0.96) {
                    li.classList.add('is-bar-visible');
                }
            });
        };

        if ('IntersectionObserver' in window && !prefersReducedMotion) {
            const revealObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        revealElement(entry.target);
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.06,
                rootMargin: '0px 0px -30px 0px'
            });

            revealElements.forEach((el) => revealObserver.observe(el));

            if (pctBars.length > 0) {
                const barObserver = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-bar-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });

                pctBars.forEach((li) => barObserver.observe(li));
            }

            // Trigger initial above-the-fold reveals cleanly as curtain starts sweeping up
            setTimeout(revealVisibleNow, 150);
            window.addEventListener('scroll', revealVisibleNow, { passive: true });
        } else {
            revealElements.forEach(revealElement);
            pctBars.forEach((li) => li.classList.add('is-bar-visible'));
        }

        // 7. Pointer Spotlight & Subtle 3D Tilt Physics (Desktop Fine Pointers Only)
        const hasFinePointer = window.matchMedia &&
            window.matchMedia('(hover: hover) and (pointer: fine)').matches;

        if (hasFinePointer && !prefersReducedMotion) {
            document.querySelectorAll('[data-spotlight]').forEach((card) => {
                let rafId = null;
                let lastEvt = null;
                const isTilt = card.hasAttribute('data-tilt');

                card.addEventListener('pointermove', (evt) => {
                    lastEvt = evt;
                    if (rafId) return;
                    rafId = requestAnimationFrame(() => {
                        rafId = null;
                        if (!lastEvt) return;
                        const rect = card.getBoundingClientRect();
                        if (!rect.width || !rect.height) return;

                        const x = lastEvt.clientX - rect.left;
                        const y = lastEvt.clientY - rect.top;

                        card.style.setProperty('--mx', `${x.toFixed(1)}px`);
                        card.style.setProperty('--my', `${y.toFixed(1)}px`);

                        if (isTilt) {
                            const px = (x / rect.width) - 0.5;
                            const py = (y / rect.height) - 0.5;
                            const tiltX = (-py * 5.5).toFixed(2);
                            const tiltY = (px * 5.5).toFixed(2);
                            card.style.setProperty('--tilt-x', `${tiltX}deg`);
                            card.style.setProperty('--tilt-y', `${tiltY}deg`);
                            card.classList.add('is-tilting');
                        }
                    });
                });

                card.addEventListener('pointerleave', () => {
                    lastEvt = null;
                    if (isTilt) {
                        card.classList.remove('is-tilting');
                        card.style.setProperty('--tilt-x', '0deg');
                        card.style.setProperty('--tilt-y', '0deg');
                    }
                });
            });
        }

        // 8. Carousel Touch Swipe & Keyboard Enhancements (index.php)
        const carouselWrapper = document.querySelector('.carousel-wrapper');
        if (carouselWrapper) {
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            let touchStartX = 0;

            carouselWrapper.addEventListener('touchstart', (e) => {
                if (e.changedTouches && e.changedTouches[0]) {
                    touchStartX = e.changedTouches[0].clientX;
                }
            }, { passive: true });

            carouselWrapper.addEventListener('touchend', (e) => {
                if (e.changedTouches && e.changedTouches[0]) {
                    const diff = e.changedTouches[0].clientX - touchStartX;
                    if (diff > 45 && prevBtn) prevBtn.click();
                    else if (diff < -45 && nextBtn) nextBtn.click();
                }
            }, { passive: true });

            carouselWrapper.setAttribute('tabindex', '0');
            carouselWrapper.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowLeft' && prevBtn) prevBtn.click();
                else if (e.key === 'ArrowRight' && nextBtn) nextBtn.click();
            });
        }

        // 9.5 Standalone Auth Theme Toggle Support
        document.querySelectorAll('.auth-theme-toggle').forEach((btn) => {
            const syncLabel = (theme) => {
                const label = theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode';
                btn.setAttribute('aria-label', label);
                btn.setAttribute('title', label);
            };
            syncLabel(document.documentElement.getAttribute('data-theme') || 'light');

            btn.addEventListener('click', () => {
                const cur = document.documentElement.getAttribute('data-theme');
                const next = cur === 'dark' ? 'light' : 'dark';
                document.documentElement.classList.add('edtec-theme-switching');
                setTimeout(() => document.documentElement.classList.remove('edtec-theme-switching'), 450);

                document.documentElement.setAttribute('data-theme', next);
                localStorage.setItem('theme', next);
                syncLabel(next);

                btn.classList.remove('is-animating');
                void btn.offsetWidth;
                btn.classList.add('is-animating');
                setTimeout(() => btn.classList.remove('is-animating'), 480);
            });
        });

        // 10. Contact Info Cards Click-to-Copy Interactive Polish (contact.php)
        const infoCards = document.querySelectorAll('.info-card');
        if (infoCards.length > 0) {
            let toastEl = document.getElementById('edtecCopyToast');
            if (!toastEl) {
                toastEl = document.createElement('div');
                toastEl.id = 'edtecCopyToast';
                toastEl.className = 'edtec-copy-toast';
                toastEl.setAttribute('role', 'status');
                toastEl.setAttribute('aria-live', 'polite');
                toastEl.innerHTML = '<span class="material-symbols-outlined">check_circle</span><span class="edtec-toast-msg">Copied to clipboard!</span>';
                document.body.appendChild(toastEl);
            }

            let toastTimer = null;
            const showToast = (msg) => {
                const msgEl = toastEl.querySelector('.edtec-toast-msg');
                if (msgEl) msgEl.textContent = msg;
                toastEl.classList.add('is-visible');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toastEl.classList.remove('is-visible'), 2200);
            };

            const fallbackCopy = (text, label) => {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.setAttribute('readonly', '');
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try {
                    document.execCommand('copy');
                } catch (err) {
                    // Ignore copy failures in restricted environments
                }
                document.body.removeChild(ta);
                showToast(`${label} copied to clipboard!`);
            };

            infoCards.forEach((card) => {
                card.setAttribute('title', 'Click to copy details');
                card.addEventListener('click', () => {
                    const title = (card.querySelector('h4')?.textContent || 'Detail').trim();
                    const lines = Array.from(card.querySelectorAll('p'))
                        .map((p) => p.textContent.trim())
                        .filter(Boolean);
                    const textToCopy = lines.join(' | ');
                    if (!textToCopy) return;

                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(textToCopy).then(() => {
                            showToast(`${title} copied to clipboard!`);
                        }).catch(() => {
                            fallbackCopy(textToCopy, title);
                        });
                    } else {
                        fallbackCopy(textToCopy, title);
                    }
                });
            });
        }
    });

    // Restore cleanly when returning via Browser Back/Forward (bfcache)
    window.addEventListener('pageshow', (e) => {
        const curtain = document.getElementById('edtecPageTransition');
        resetCurtainClasses(curtain);
        if (e.persisted) {
            document.querySelectorAll('[data-reveal]').forEach((el) => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight) {
                    el.classList.add('is-revealed');
                }
            });
            document.querySelectorAll('.flex-list li[data-pct]').forEach((li) => {
                const rect = li.getBoundingClientRect();
                if (rect.top < window.innerHeight) {
                    li.classList.add('is-bar-visible');
                }
            });
        }
    });
})();
