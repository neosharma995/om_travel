document.addEventListener('DOMContentLoaded', () => {
    initStickyHeader();
    initMobileNav();
    initHeroSlider();
    initHeroMountainParallax();
    initFooterMountainParallax();
    initHeroSearchTabs();
    initDestinationCoverflow();
    initCategorySlider();
    initSectionDots('guidesGrid', 'guideDots', 4);
    initTestimonialShowcase();
    initGalleryLightbox();
    initStatCounters();
    initScrollTopButton();
    initDemoLoginButtons();
    initToursFilterToggle();
    initGalleryPageFilters();
    initTourBookingGuestCalc();
    initGlobalSearchModal();
    initMyAccountPopup();
    initMobileDetailTabs();
    initPasswordToggles();
});

function initStickyHeader() {
    const header = document.getElementById('siteHeader');
    if (!header) {
        return;
    }

    let ticking = false;
    const onScroll = () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                if (window.scrollY > 24) {
                    header.classList.add('is-scrolled');
                } else {
                    header.classList.remove('is-scrolled');
                }
                ticking = false;
            });
            ticking = true;
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

function initHeroSlider() {
    const slider = document.getElementById('heroSlider');
    if (!slider) {
        return;
    }

    const slides = Array.from(slider.querySelectorAll('.hero-slide'));
    if (slides.length === 0) {
        return;
    }

    const prevBtn = document.getElementById('heroPrev');
    const nextBtn = document.getElementById('heroNext');
    const dotsContainer = document.getElementById('heroDots');
    const progressFill = document.getElementById('heroProgressFill');

    let currentIndex = 0;
    const totalSlides = slides.length;
    let isTransitioning = false;

    let dots = [];
    if (dotsContainer) {
        dots = Array.from(dotsContainer.querySelectorAll('.hero-side-dot'));
        if (dots.length !== totalSlides) {
            dotsContainer.innerHTML = '';
            for (let i = 0; i < totalSlides; i++) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'hero-side-dot' + (i === 0 ? ' is-active' : '');
                dot.setAttribute('data-slide-to', String(i));
                dot.setAttribute('aria-label', `Go to slide ${i + 1}`);
                dotsContainer.appendChild(dot);
            }
            dots = Array.from(dotsContainer.querySelectorAll('.hero-side-dot'));
        }
    }

    const resetProgress = () => {
        if (progressFill) {
            progressFill.style.width = '0%';
        }
    };

    const updateSlide = (nextIndex, isManual = false) => {
        if (isTransitioning) {
            return;
        }

        const prevIndex = currentIndex;
        const targetIndex = (nextIndex + totalSlides) % totalSlides;

        if (prevIndex === targetIndex && slides[targetIndex].classList.contains('is-active')) {
            return;
        }

        isTransitioning = true;
        currentIndex = targetIndex;

        // Transition slides: mark previous as outgoing to prevent blank frames or background flashes
        slides.forEach((slide, idx) => {
            if (idx === prevIndex) {
                slide.classList.remove('is-active');
                slide.classList.add('is-outgoing');
                slide.setAttribute('aria-hidden', 'true');
            } else if (idx === currentIndex) {
                slide.classList.remove('is-outgoing');
                slide.classList.add('is-active');
                slide.setAttribute('aria-hidden', 'false');
            } else {
                slide.classList.remove('is-active', 'is-outgoing');
                slide.setAttribute('aria-hidden', 'true');
            }
        });

        // Update pagination dots
        dots.forEach((dot, idx) => {
            const isActive = idx === currentIndex;
            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });

        resetProgress();

        // Unlock transitions and remove outgoing status once crossfade is complete
        window.setTimeout(() => {
            if (slides[prevIndex]) {
                slides[prevIndex].classList.remove('is-outgoing');
            }
            isTransitioning = false;
        }, 750);
    };

    const nextSlide = (isManual = false) => {
        updateSlide(currentIndex + 1, isManual);
    };

    const prevSlide = (isManual = false) => {
        updateSlide(currentIndex - 1, isManual);
    };

    // Manual-only navigation event listeners (hero slider autoplay intentionally disabled)
    if (prevBtn) {
        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            prevSlide(true);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            nextSlide(true);
        });
    }

    dots.forEach((dot, idx) => {
        dot.addEventListener('click', (e) => {
            e.preventDefault();
            updateSlide(idx, true);
        });
    });

    const dotsDrawer = document.getElementById('heroDotsDrawer');
    const dotsHandle = document.getElementById('heroDotsHandle');
    if (dotsDrawer && dotsHandle) {
        const closeDrawer = () => {
            dotsDrawer.classList.remove('is-open');
            dotsDrawer.classList.add('is-force-closed');
            dotsHandle.setAttribute('aria-expanded', 'false');
            dotsHandle.blur();
        };

        dotsHandle.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();

            const supportsHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
            const isVisuallyOpen = dotsDrawer.classList.contains('is-open')
                || (supportsHover && !dotsDrawer.classList.contains('is-force-closed') && (dotsDrawer.matches(':hover') || dotsDrawer.matches(':focus-within')));

            if (isVisuallyOpen) {
                closeDrawer();
            } else {
                dotsDrawer.classList.remove('is-force-closed');
                dotsDrawer.classList.add('is-open');
                dotsHandle.setAttribute('aria-expanded', 'true');
            }
        });

        dotsDrawer.addEventListener('mouseleave', () => {
            dotsDrawer.classList.remove('is-force-closed');
        });

        document.addEventListener('click', (e) => {
            if (!dotsDrawer.contains(e.target)) {
                dotsDrawer.classList.remove('is-open');
                dotsDrawer.classList.remove('is-force-closed');
                dotsHandle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Keyboard navigation
    slider.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            prevSlide(true);
        } else if (e.key === 'ArrowRight') {
            nextSlide(true);
        }
    });

    // Touch swipe navigation with directional ratio check (prevents vertical scroll conflict)
    let touchStartX = 0;
    let touchStartY = 0;
    let touchEndX = 0;
    let touchEndY = 0;

    slider.addEventListener('touchstart', (e) => {
        if (e.touches && e.touches[0]) {
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
        }
    }, { passive: true });

    slider.addEventListener('touchend', (e) => {
        if (e.changedTouches && e.changedTouches[0]) {
            touchEndX = e.changedTouches[0].clientX;
            touchEndY = e.changedTouches[0].clientY;
            const diffX = touchEndX - touchStartX;
            const diffY = touchEndY - touchStartY;

            // Only trigger if horizontal movement is dominant
            if (Math.abs(diffX) > 40 && Math.abs(diffX) > Math.abs(diffY)) {
                if (diffX < 0) {
                    nextSlide(true);
                } else {
                    prevSlide(true);
                }
            }
        }
    }, { passive: true });

    // Initialize first slide and keep stationary until manual interaction
    updateSlide(0);
    resetProgress();
}

function initHeroSearchTabs() {
    const form = document.getElementById('heroSearchForm');
    const tabs = Array.from(document.querySelectorAll('.search-tab-btn[data-search-tab]'));
    const panels = Array.from(document.querySelectorAll('.hero-search-panels[data-search-panel]'));
    const quickRadios = Array.from(document.querySelectorAll('.search-radio-pill[data-quick-tab]'));
    const metaHint = document.getElementById('heroSearchMetaHint');

    if (!form || !tabs.length || !panels.length) {
        return;
    }

    const metaLabels = {
        tours: 'Himalayan Departures',
        hotels: 'Verified Mountain Stays',
        cabs: 'Private Chauffeur Fleet',
    };

    const setActiveTab = (tabName) => {
        const activeTab = tabs.find((btn) => btn.getAttribute('data-search-tab') === tabName);
        if (!activeTab) {
            return;
        }

        const actionUrl = activeTab.getAttribute('data-action');
        if (actionUrl) {
            form.setAttribute('action', actionUrl);
        }

        tabs.forEach((btn) => {
            const isMatch = btn === activeTab;
            btn.classList.toggle('is-active', isMatch);
            btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
        });

        panels.forEach((panel) => {
            const isMatch = panel.getAttribute('data-search-panel') === tabName;
            panel.hidden = !isMatch;
            panel.querySelectorAll('select, input').forEach((control) => {
                control.disabled = !isMatch;
            });
        });

        quickRadios.forEach((pill) => {
            const isMatch = pill.getAttribute('data-quick-tab') === tabName;
            pill.hidden = !isMatch;
        });

        if (metaHint && metaLabels[tabName]) {
            const labelEl = metaHint.querySelector('span');
            if (labelEl) {
                labelEl.textContent = metaLabels[tabName];
            }
            if (actionUrl) {
                metaHint.setAttribute('href', actionUrl);
            }
        }
    };

    tabs.forEach((btn) => {
        btn.addEventListener('click', () => {
            const tabName = btn.getAttribute('data-search-tab');
            if (tabName) {
                setActiveTab(tabName);
            }
        });
    });

    quickRadios.forEach((pill) => {
        pill.addEventListener('click', () => {
            const tabName = pill.getAttribute('data-quick-tab');
            const targetSelector = pill.getAttribute('data-quick-target');
            const targetValue = pill.getAttribute('data-quick-value') ?? '';
            const targetSelect = targetSelector ? document.querySelector(targetSelector) : null;

            if (targetSelect) {
                targetSelect.value = targetValue;
            }

            quickRadios
                .filter((item) => item.getAttribute('data-quick-tab') === tabName)
                .forEach((item) => item.classList.toggle('is-active', item === pill));
        });
    });

    // Keep quick radio pills synchronized when user edits dropdown directly
    const syncedSelectors = ['#hero-duration', '#hero-hotel-rating', '#hero-cab-seats'];
    syncedSelectors.forEach((selector) => {
        const selectEl = document.querySelector(selector);
        if (!selectEl) {
            return;
        }
        selectEl.addEventListener('change', () => {
            quickRadios
                .filter((pill) => pill.getAttribute('data-quick-target') === selector)
                .forEach((pill) => {
                    pill.classList.toggle('is-active', (pill.getAttribute('data-quick-value') ?? '') === selectEl.value);
                });
        });
    });
}

function initMobileNav() {
    const toggle = document.getElementById('navToggle');
    const menu = document.getElementById('navMenu');
    const closeBtn = document.getElementById('navDrawerClose');
    const backdrop = document.getElementById('navDrawerBackdrop');
    if (!toggle || !menu) {
        return;
    }

    const toggleMenu = (open) => {
        const isOpen = typeof open === 'boolean' ? open : !menu.classList.contains('is-open');
        menu.classList.toggle('is-open', isOpen);
        toggle.classList.toggle('is-active', isOpen);
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        if (backdrop) {
            backdrop.hidden = !isOpen;
        }
        document.body.style.overflow = isOpen ? 'hidden' : '';
    };

    toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleMenu();
    });

    const drawerSearchBtn = document.getElementById('navDrawerSearchTrigger');
    closeBtn?.addEventListener('click', () => toggleMenu(false));
    backdrop?.addEventListener('click', () => toggleMenu(false));
    drawerSearchBtn?.addEventListener('click', () => {
        toggleMenu(false);
        document.getElementById('navSearchTrigger')?.click();
    });

    // Close when clicking outside
    document.addEventListener('click', (e) => {
        if (menu.classList.contains('is-open') && !menu.contains(e.target) && !toggle.contains(e.target)) {
            toggleMenu(false);
        }
    });

    // Close on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && menu.classList.contains('is-open')) {
            toggleMenu(false);
        }
    });

    // Close when clicking a nav link that navigates on the page
    const menuLinks = menu.querySelectorAll('.nav-links a');
    menuLinks.forEach((link) => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 992) {
                toggleMenu(false);
            }
        });
    });
}

function initDestinationCoverflow() {
    const stage = document.getElementById('destStage');
    if (!stage) {
        return;
    }

    const cards = Array.from(stage.querySelectorAll('.dest-card'));
    if (cards.length === 0) {
        return;
    }

    let activeIndex = Math.min(2, Math.floor(cards.length / 2));

    const applyPositions = () => {
        const total = cards.length;
        cards.forEach((card, index) => {
            let offset = index - activeIndex;
            if (total > 2) {
                if (offset > Math.floor(total / 2)) {
                    offset -= total;
                }
                if (offset < -Math.floor(total / 2)) {
                    offset += total;
                }
            }

            let pos = 'hidden';
            if (offset === 0) {
                pos = 'center';
            } else if (offset === -1) {
                pos = 'prev1';
            } else if (offset === 1) {
                pos = 'next1';
            } else if (offset === -2) {
                pos = 'prev2';
            } else if (offset === 2) {
                pos = 'next2';
            }

            card.setAttribute('data-pos', pos);
        });
    };

    cards.forEach((card, index) => {
        card.addEventListener('click', (event) => {
            if (card.getAttribute('data-pos') !== 'center') {
                event.preventDefault();
                activeIndex = index;
                applyPositions();
            }
        });
    });

    const prevBtn = document.getElementById('destPrev');
    const nextBtn = document.getElementById('destNext');

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            activeIndex = (activeIndex - 1 + cards.length) % cards.length;
            applyPositions();
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            activeIndex = (activeIndex + 1) % cards.length;
            applyPositions();
        });
    }

    applyPositions();
}

function initCategorySlider() {
    const slider = document.getElementById('categorySlider');
    if (!slider) {
        return;
    }

    const viewport = slider.querySelector('.category-slider-viewport');
    const track = slider.querySelector('.category-slider-track');
    const dotsWrap = document.getElementById('categorySliderDots');
    const prevBtn = document.getElementById('categoryPrevBtn');
    const nextBtn = document.getElementById('categoryNextBtn');
    if (!viewport || !track) {
        return;
    }

    const originalSlides = Array.from(track.querySelectorAll('.category-slide'));
    const totalOriginal = originalSlides.length;
    if (totalOriginal === 0) {
        return;
    }

    // Clone slides in exact sequential order for seamless infinite loop
    const firstOriginal = originalSlides[0];
    const CLONE_COUNT = Math.min(6, totalOriginal);
    for (let i = totalOriginal - CLONE_COUNT; i < totalOriginal; i++) {
        const clone = originalSlides[i].cloneNode(true);
        clone.classList.add('is-clone');
        track.insertBefore(clone, firstOriginal);
    }
    for (let i = 0; i < CLONE_COUNT; i++) {
        const clone = originalSlides[i].cloneNode(true);
        clone.classList.add('is-clone');
        track.appendChild(clone);
    }

    const allSlides = Array.from(track.querySelectorAll('.category-slide'));
    let currentIndex = CLONE_COUNT;
    let autoplayTimer = null;
    let isDragging = false;
    let dragged = false;
    let suppressNextClick = false;
    let startX = 0;
    let currentDragX = 0;
    const interval = parseInt(slider.getAttribute('data-interval'), 10) || 4500;

    // Prevent browser native HTML5 anchor/image drag from hijacking clicks
    track.addEventListener('dragstart', (e) => {
        e.preventDefault();
    });

    const getSlotWidth = () => {
        if (allSlides.length === 0) {
            return 290;
        }
        const rect = allSlides[0].getBoundingClientRect();
        const style = window.getComputedStyle(allSlides[0]);
        const mr = parseFloat(style.marginRight) || 34;
        return (rect.width || 256) + mr;
    };

    const updateDots = () => {
        if (!dotsWrap) {
            return;
        }
        const realIndex = (currentIndex - CLONE_COUNT + totalOriginal) % totalOriginal;
        Array.from(dotsWrap.children).forEach((dot, idx) => {
            const active = idx === realIndex;
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-selected', active ? 'true' : 'false');
        });
    };

    const updateTrackPosition = (animate = true) => {
        const slotWidth = getSlotWidth();
        const viewportWidth = viewport.getBoundingClientRect().width || window.innerWidth;
        const targetX = (viewportWidth / 2) - ((currentIndex + 0.5) * slotWidth);

        if (animate) {
            track.style.transition = 'transform 0.65s cubic-bezier(0.2, 0.9, 0.3, 1)';
            if (typeof startWheelSync === 'function') {
                startWheelSync(720);
            }
        } else {
            track.style.transition = 'none';
        }
        track.style.transform = `translate3d(${targetX}px, 0, 0)`;
        updateDots();
    };

    const goTo = (index, animate = true) => {
        currentIndex = index;
        updateTrackPosition(animate);
    };

    // Seamless clone wrap
    track.addEventListener('transitionend', (e) => {
        if (e.target !== track) {
            return;
        }
        if (currentIndex >= CLONE_COUNT + totalOriginal) {
            currentIndex = currentIndex - totalOriginal;
            updateTrackPosition(false);
        } else if (currentIndex < CLONE_COUNT) {
            currentIndex = currentIndex + totalOriginal;
            updateTrackPosition(false);
        }
    });

    // Pagination Dots
    if (dotsWrap) {
        dotsWrap.innerHTML = '';
        for (let i = 0; i < totalOriginal; i++) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'slider-dot' + (i === 0 ? ' is-active' : '');
            dot.setAttribute('role', 'tab');
            dot.setAttribute('aria-label', `Show category ${i + 1}`);
            dot.addEventListener('click', () => {
                goTo(CLONE_COUNT + i);
                startAutoplay();
            });
            dotsWrap.appendChild(dot);
        }
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            goTo(currentIndex - 1);
            startAutoplay();
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            goTo(currentIndex + 1);
            startAutoplay();
        });
    }

    // Allow clicking any category card directly unless the user actually dragged
    track.addEventListener('click', (e) => {
        if (suppressNextClick) {
            e.preventDefault();
            suppressNextClick = false;
        }
    });

    // Touch & Mouse Drag
    const onPointerDown = (clientX) => {
        isDragging = true;
        dragged = false;
        suppressNextClick = false;
        startX = clientX;
        currentDragX = clientX;
        track.classList.add('is-dragging');
        stopAutoplay();
    };

    const onPointerMove = (clientX) => {
        if (!isDragging) {
            return;
        }
        const deltaX = clientX - startX;
        if (Math.abs(deltaX) > 8) {
            dragged = true;
        }

        const slotWidth = getSlotWidth();
        const viewportWidth = viewport.getBoundingClientRect().width || window.innerWidth;
        const baseX = (viewportWidth / 2) - ((currentIndex + 0.5) * slotWidth);
        track.style.transform = `translate3d(${baseX + deltaX}px, 0, 0)`;
        currentDragX = clientX;
    };

    const onPointerUp = () => {
        if (!isDragging) {
            return;
        }
        isDragging = false;
        track.classList.remove('is-dragging');

        if (dragged) {
            suppressNextClick = true;
            window.setTimeout(() => {
                suppressNextClick = false;
            }, 60);
        }

        const deltaX = currentDragX - startX;
        if (deltaX < -45) {
            goTo(currentIndex + 1);
        } else if (deltaX > 45) {
            goTo(currentIndex - 1);
        } else if (dragged) {
            goTo(currentIndex);
        }
        dragged = false;
        startAutoplay();
    };

    viewport.addEventListener('touchstart', (e) => {
        if (e.touches && e.touches[0]) {
            onPointerDown(e.touches[0].clientX);
        }
    }, { passive: true });

    window.addEventListener('touchmove', (e) => {
        if (isDragging && e.touches && e.touches[0]) {
            onPointerMove(e.touches[0].clientX);
        }
    }, { passive: true });

    window.addEventListener('touchend', onPointerUp, { passive: true });

    viewport.addEventListener('mousedown', (e) => {
        if (e.button === 0) {
            onPointerDown(e.clientX);
        }
    });

    window.addEventListener('mousemove', (e) => {
        if (isDragging) {
            onPointerMove(e.clientX);
        }
    });

    window.addEventListener('mouseup', onPointerUp);

    // Autoplay
    const startAutoplay = () => {
        stopAutoplay();
        if (totalOriginal > 1) {
            autoplayTimer = window.setInterval(() => {
                if (!document.hidden && !isDragging) {
                    goTo(currentIndex + 1);
                }
            }, interval);
        }
    };

    const stopAutoplay = () => {
        if (autoplayTimer) {
            window.clearInterval(autoplayTimer);
            autoplayTimer = null;
        }
    };

    slider.addEventListener('mouseenter', stopAutoplay);
    slider.addEventListener('mouseleave', startAutoplay);
    slider.addEventListener('focusin', stopAutoplay);
    slider.addEventListener('focusout', startAutoplay);

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stopAutoplay();
        } else {
            startAutoplay();
        }
    });

    slider.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            goTo(currentIndex - 1);
            startAutoplay();
        } else if (e.key === 'ArrowRight') {
            goTo(currentIndex + 1);
            startAutoplay();
        }
    });

    // ==============================================================
    // EXACT TOURM THEME CURVED WHEEL ALGORITHM (batched, on-demand only)
    // ==============================================================
    const multiplier = { translate: 0.075, rotate: 0.0085 };
    const wheelCards = Array.from(track.querySelectorAll('.category-card.single'));
    let wheelRafId = null;
    let wheelStopAt = 0;

    function calculateWheel() {
        const centerX = window.innerWidth * 0.5;
        const measurements = wheelCards.map((card) => {
            const rect = card.getBoundingClientRect();
            return { x: rect.x, width: rect.width };
        });

        for (let i = 0; i < wheelCards.length; i++) {
            const card = wheelCards[i];
            const m = measurements[i];
            const r = centerX - (m.x + m.width * 0.5);
            let ty = Math.abs(r) * multiplier.translate - m.width * multiplier.translate;
            if (ty < 0) {
                ty = 0;
            }
            const transformOrigin = r < 0 ? 'left top' : 'right top';
            card.style.transform = `translate(0, ${ty.toFixed(2)}px) rotate(${(-r * multiplier.rotate).toFixed(2)}deg)`;
            if (card.style.transformOrigin !== transformOrigin) {
                card.style.transformOrigin = transformOrigin;
            }
        }
    }

    function wheelTick(now) {
        wheelRafId = null;
        calculateWheel();
        if (isDragging || now < wheelStopAt) {
            wheelRafId = window.requestAnimationFrame(wheelTick);
        }
    }

    function startWheelSync(durationMs = 720) {
        wheelStopAt = Math.max(wheelStopAt, performance.now() + durationMs);
        if (wheelRafId === null) {
            wheelRafId = window.requestAnimationFrame(wheelTick);
        }
    }

    viewport.addEventListener('mousedown', () => startWheelSync(300));
    viewport.addEventListener('touchstart', () => startWheelSync(300), { passive: true });
    window.addEventListener('mousemove', () => {
        if (isDragging && wheelRafId === null) {
            startWheelSync(150);
        }
    }, { passive: true });
    window.addEventListener('mouseup', () => startWheelSync(720), { passive: true });
    window.addEventListener('touchend', () => startWheelSync(720), { passive: true });

    let resizeTimer = null;
    window.addEventListener('resize', () => {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(() => {
            updateTrackPosition(false);
            calculateWheel();
        }, 100);
    });

    updateTrackPosition(false);
    calculateWheel();
    startAutoplay();
}

function initSectionDots(containerId, dotsId, pageSize) {
    const container = document.getElementById(containerId);
    const dotsWrap = document.getElementById(dotsId);
    if (!container || !dotsWrap) {
        return;
    }

    const items = Array.from(container.children);
    if (items.length <= pageSize) {
        return;
    }

    const totalPages = Math.ceil(items.length / pageSize);
    let currentPage = 0;

    const renderPage = () => {
        const start = currentPage * pageSize;
        const end = start + pageSize;
        items.forEach((item, index) => {
            const visible = index >= start && index < end;
            item.classList.toggle('is-hidden-slide', !visible);
            if (containerId === 'categoryFan' && visible) {
                item.setAttribute('data-fan-pos', String(index - start));
            }
        });

        Array.from(dotsWrap.querySelectorAll('.carousel-dot')).forEach((dot, idx) => {
            dot.classList.toggle('is-active', idx === currentPage);
        });
    };

    dotsWrap.innerHTML = '';
    for (let i = 0; i < totalPages; i++) {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'carousel-dot' + (i === 0 ? ' is-active' : '');
        dot.setAttribute('aria-label', `Show page ${i + 1}`);
        dot.addEventListener('click', () => {
            currentPage = i;
            renderPage();
        });
        dotsWrap.appendChild(dot);
    }

    renderPage();
}

function initTestimonialShowcase() {
    const grid = document.getElementById('testimonialsGrid');
    const dotsWrap = document.getElementById('testimonialDots');
    const spotlightImg = document.getElementById('testimonialSpotlightImg');
    if (!grid || !dotsWrap) {
        return;
    }

    const cards = Array.from(grid.querySelectorAll('.testimonial-card'));
    if (cards.length === 0) {
        return;
    }

    let centerIdx = 0;

    const renderWindow = () => {
        const activeCard = cards[centerIdx];

        cards.forEach((card, idx) => {
            const isActive = (idx === centerIdx);
            card.classList.toggle('is-hidden-slide', !isActive);
            card.classList.toggle('is-center-card', isActive);
        });

        if (spotlightImg && activeCard) {
            const avatarSrc = activeCard.getAttribute('data-avatar-src');
            const clientName = activeCard.getAttribute('data-client-name') || '';
            if (avatarSrc && spotlightImg.getAttribute('src') !== avatarSrc) {
                spotlightImg.style.opacity = '0.65';
                spotlightImg.setAttribute('src', avatarSrc);
                spotlightImg.setAttribute('alt', clientName);
                window.setTimeout(() => {
                    spotlightImg.style.opacity = '1';
                }, 80);
            }
        }

        Array.from(dotsWrap.querySelectorAll('.carousel-dot')).forEach((dot, idx) => {
            dot.classList.toggle('is-active', idx === centerIdx);
        });
    };

    dotsWrap.innerHTML = '';
    cards.forEach((_, idx) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'carousel-dot' + (idx === centerIdx ? ' is-active' : '');
        dot.setAttribute('aria-label', `Focus testimonial ${idx + 1}`);
        dot.addEventListener('click', () => {
            centerIdx = idx;
            renderWindow();
        });
        dotsWrap.appendChild(dot);
    });

    const prevBtn = document.getElementById('testimonialPrevBtn');
    const nextBtn = document.getElementById('testimonialNextBtn');

    if (prevBtn) {
        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            centerIdx = (centerIdx - 1 + cards.length) % cards.length;
            renderWindow();
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            centerIdx = (centerIdx + 1) % cards.length;
            renderWindow();
        });
    }

    renderWindow();
}

function initGalleryLightbox() {
    const modal = document.getElementById('galleryLightbox');
    const imgEl = document.getElementById('lightboxImage');
    const titleEl = document.getElementById('lightboxTitle');
    const locationEl = document.getElementById('lightboxLocation');
    const closeBtn = document.getElementById('lightboxClose');
    const triggers = Array.from(document.querySelectorAll('[data-lightbox-src]'));

    if (!modal || !imgEl || triggers.length === 0) {
        return;
    }

    const closeModal = () => {
        modal.classList.remove('is-open');
    };

    triggers.forEach((btn) => {
        btn.addEventListener('click', () => {
            imgEl.src = btn.getAttribute('data-lightbox-src') || '';
            if (titleEl) {
                titleEl.textContent = btn.getAttribute('data-lightbox-title') || '';
            }
            if (locationEl) {
                locationEl.textContent = btn.getAttribute('data-lightbox-location') || '';
            }
            modal.classList.add('is-open');
        });
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', closeModal);
    }

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });
}

function initStatCounters() {
    const counters = Array.from(document.querySelectorAll('[data-stat-value]'));
    if (counters.length === 0 || !('IntersectionObserver' in window)) {
        return;
    }

    const animateCounter = (el) => {
        const raw = el.getAttribute('data-stat-value') || '';
        const match = raw.match(/^(\d+)(.*)$/);
        if (!match) {
            return;
        }

        const target = parseInt(match[1], 10);
        const suffix = match[2] || '';
        const duration = 900;
        const start = performance.now();

        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const current = Math.max(1, Math.round(target * progress));
            el.textContent = `${current}${suffix}`;
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = raw;
            }
        };

        requestAnimationFrame(step);
    };

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.35 });

    counters.forEach((el) => observer.observe(el));
}

function initScrollTopButton() {
    const btn = document.getElementById('scrollTopBtn');
    if (!btn) {
        return;
    }

    const toggleVisibility = () => {
        btn.classList.toggle('is-visible', window.scrollY > 360);
    };

    window.addEventListener('scroll', toggleVisibility, { passive: true });
    toggleVisibility();

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

function initDemoLoginButtons() {
    const form = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const submitBtn = document.getElementById('loginSubmitBtn');
    const demoButtons = document.querySelectorAll('[data-demo-email][data-demo-password]');

    if (!form || !emailInput || !passwordInput || demoButtons.length === 0) {
        return;
    }

    demoButtons.forEach((button) => {
        button.addEventListener('click', () => {
            demoButtons.forEach((btn) => btn.classList.remove('is-active'));
            button.classList.add('is-active');

            emailInput.value = button.getAttribute('data-demo-email') || '';
            passwordInput.value = button.getAttribute('data-demo-password') || '';

            emailInput.classList.add('is-prefilled');
            passwordInput.classList.add('is-prefilled');

            window.setTimeout(() => {
                emailInput.classList.remove('is-prefilled');
                passwordInput.classList.remove('is-prefilled');
            }, 700);

            if (button.getAttribute('data-demo-submit') === 'true') {
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
                return;
            }

            if (submitBtn) {
                submitBtn.focus();
            }
        });
    });
}

function initToursFilterToggle() {
    const toggleBtn = document.getElementById('toursFilterToggle');
    const sidebar = document.getElementById('toursFilterSidebar');
    if (!toggleBtn || !sidebar) {
        return;
    }

    const form = sidebar.querySelector('form');

    let backdrop = document.getElementById('mFilterSheetBackdrop');
    if (!backdrop) {
        backdrop = document.createElement('div');
        backdrop.id = 'mFilterSheetBackdrop';
        backdrop.className = 'm-sheet-backdrop';
        backdrop.hidden = true;
        document.body.appendChild(backdrop);
    }

    if (!sidebar.querySelector('.m-sheet-header')) {
        const sheetHead = document.createElement('div');
        sheetHead.className = 'm-sheet-header m-only';
        sheetHead.innerHTML =
            '<div class="m-sheet-handle" aria-hidden="true"></div>' +
            '<div class="m-sheet-header-row">' +
                '<span class="m-sheet-title">Filters</span>' +
                '<button type="button" class="m-sheet-close" aria-label="Close filters">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>' +
                '</button>' +
            '</div>';
        sidebar.insertBefore(sheetHead, sidebar.firstChild);
    }

    // Build reusable 2-pane split filter UI (Left: options, Right: values) synced with real form controls
    if (form && !sidebar.querySelector('.m-filter-split')) {
        const groups = Array.from(form.querySelectorAll('.filter-group')).filter((g) => g.querySelector('select, input'));
        if (groups.length > 0) {
            const splitWrap = document.createElement('div');
            splitWrap.className = 'm-filter-split m-only';

            const tabsCol = document.createElement('div');
            tabsCol.className = 'm-filter-split-tabs';
            tabsCol.setAttribute('role', 'tablist');

            const paneCol = document.createElement('div');
            paneCol.className = 'm-filter-split-pane';

            const tabButtons = [];
            const panePanels = [];

            const updateTabDot = (idx, control) => {
                const btn = tabButtons[idx];
                if (!btn || !control) {
                    return;
                }
                const hasVal = String(control.value || '').trim() !== '';
                btn.classList.toggle('has-value', hasVal);
            };

            groups.forEach((group, idx) => {
                const labelEl = group.querySelector('label');
                const control = group.querySelector('select, input');
                const labelText = (labelEl ? labelEl.textContent : `Filter ${idx + 1}`).replace(/\s+/g, ' ').trim();

                const tabBtn = document.createElement('button');
                tabBtn.type = 'button';
                tabBtn.className = 'm-filter-split-tab' + (idx === 0 ? ' is-active' : '');
                tabBtn.setAttribute('role', 'tab');
                tabBtn.setAttribute('aria-selected', idx === 0 ? 'true' : 'false');
                tabBtn.innerHTML = `<span class="m-filter-tab-label">${labelText}</span><span class="m-filter-tab-dot" aria-hidden="true"></span>`;
                tabsCol.appendChild(tabBtn);
                tabButtons.push(tabBtn);

                const panel = document.createElement('div');
                panel.className = 'm-filter-split-panel' + (idx === 0 ? ' is-active' : '');

                const panelHeading = document.createElement('div');
                panelHeading.className = 'm-filter-panel-heading';
                panelHeading.textContent = labelText;
                panel.appendChild(panelHeading);

                if (control.tagName === 'SELECT') {
                    const optionsList = document.createElement('div');
                    optionsList.className = 'm-filter-options-list';

                    Array.from(control.options).forEach((opt) => {
                        const optBtn = document.createElement('button');
                        optBtn.type = 'button';
                        optBtn.className = 'm-filter-option-row' + (control.value === opt.value ? ' is-selected' : '');
                        optBtn.dataset.value = opt.value;
                        optBtn.innerHTML =
                            `<span>${opt.textContent.trim()}</span>` +
                            `<span class="m-filter-radio" aria-hidden="true"></span>`;

                        optBtn.addEventListener('click', () => {
                            control.value = opt.value;
                            optionsList.querySelectorAll('.m-filter-option-row').forEach((row) => {
                                row.classList.toggle('is-selected', row === optBtn);
                            });
                            updateTabDot(idx, control);
                        });
                        optionsList.appendChild(optBtn);
                    });

                    panel.appendChild(optionsList);
                } else {
                    const inputWrap = document.createElement('div');
                    inputWrap.className = 'm-filter-input-panel';

                    const proxyInput = document.createElement('input');
                    proxyInput.type = control.type || 'text';
                    proxyInput.value = control.value || '';
                    proxyInput.placeholder = control.placeholder || `Enter ${labelText.toLowerCase()}...`;
                    proxyInput.className = 'm-filter-proxy-input';
                    proxyInput.addEventListener('input', () => {
                        control.value = proxyInput.value;
                        updateTabDot(idx, control);
                    });
                    inputWrap.appendChild(proxyInput);

                    if (control.type === 'number' || /budget|price/i.test(labelText)) {
                        const presets = [
                            { label: 'Under ₹15,000', val: '15000' },
                            { label: 'Under ₹25,000', val: '25000' },
                            { label: 'Under ₹40,000', val: '40000' },
                            { label: 'Any Budget', val: '' },
                        ];
                        const presetWrap = document.createElement('div');
                        presetWrap.className = 'm-filter-preset-chips';
                        presets.forEach((p) => {
                            const chip = document.createElement('button');
                            chip.type = 'button';
                            chip.className = 'm-filter-preset-chip' + (String(control.value || '') === p.val ? ' is-selected' : '');
                            chip.textContent = p.label;
                            chip.addEventListener('click', () => {
                                control.value = p.val;
                                proxyInput.value = p.val;
                                presetWrap.querySelectorAll('.m-filter-preset-chip').forEach((c) => c.classList.toggle('is-selected', c === chip));
                                updateTabDot(idx, control);
                            });
                            presetWrap.appendChild(chip);
                        });
                        inputWrap.appendChild(presetWrap);
                    }

                    panel.appendChild(inputWrap);
                }

                updateTabDot(idx, control);
                paneCol.appendChild(panel);
                panePanels.push(panel);

                tabBtn.addEventListener('click', () => {
                    tabButtons.forEach((b, i) => {
                        b.classList.toggle('is-active', i === idx);
                        b.setAttribute('aria-selected', i === idx ? 'true' : 'false');
                    });
                    panePanels.forEach((p, i) => p.classList.toggle('is-active', i === idx));
                });
            });

            splitWrap.appendChild(tabsCol);
            splitWrap.appendChild(paneCol);
            sidebar.appendChild(splitWrap);

            const sheetFooter = document.createElement('div');
            sheetFooter.className = 'm-sheet-footer m-only';
            const resetHref = form.getAttribute('action') || window.location.pathname;
            sheetFooter.innerHTML =
                `<a href="${resetHref}" class="m-sheet-reset-btn">Clear All</a>` +
                `<button type="button" class="m-sheet-apply-btn">Apply Filters</button>`;
            sidebar.appendChild(sheetFooter);

            const applyBtn = sheetFooter.querySelector('.m-sheet-apply-btn');
            if (applyBtn) {
                applyBtn.addEventListener('click', () => {
                    form.submit();
                });
            }
        }
    }

    const closeBtn = sidebar.querySelector('.m-sheet-close');

    const setOpen = (open) => {
        sidebar.classList.toggle('is-open', open);
        toggleBtn.setAttribute('aria-expanded', String(open));
        backdrop.hidden = !open;
        if (window.innerWidth <= 768) {
            document.body.classList.toggle('m-sheet-open', open);
            document.body.style.overflow = open ? 'hidden' : '';
        }
    };

    toggleBtn.addEventListener('click', () => {
        setOpen(!sidebar.classList.contains('is-open'));
    });

    backdrop.addEventListener('click', () => setOpen(false));
    if (closeBtn) {
        closeBtn.addEventListener('click', () => setOpen(false));
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
            setOpen(false);
        }
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const wrap = button.closest('.password-field-wrap');
            const input = wrap ? wrap.querySelector('input') : null;
            if (!input) {
                return;
            }

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            button.classList.toggle('is-visible', isPassword);
            button.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
            button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });
    });
}

function initMobileDetailTabs() {
    const tabBar = document.querySelector('[data-m-detail-tabs]');
    if (!tabBar) {
        return;
    }

    const tabs = Array.from(tabBar.querySelectorAll('[data-m-detail-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-m-detail-panel]'));
    if (tabs.length === 0 || panels.length === 0) {
        return;
    }

    const applyTab = (targetKey) => {
        const isMobile = window.innerWidth <= 768;
        tabs.forEach((btn) => {
            const active = btn.dataset.mDetailTab === targetKey;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', String(active));
        });
        panels.forEach((panel) => {
            if (!isMobile) {
                panel.classList.remove('m-detail-tab-hidden');
                return;
            }
            const panelKeys = (panel.dataset.mDetailPanel || '').split(' ');
            panel.classList.toggle('m-detail-tab-hidden', !panelKeys.includes(targetKey));
        });
    };

    tabs.forEach((btn) => {
        btn.addEventListener('click', () => {
            applyTab(btn.dataset.mDetailTab);
        });
    });

    const initial = tabs.find((b) => b.classList.contains('is-active'))?.dataset.mDetailTab || tabs[0].dataset.mDetailTab;
    applyTab(initial);

    window.addEventListener('resize', () => {
        const current = tabs.find((b) => b.classList.contains('is-active'))?.dataset.mDetailTab || tabs[0].dataset.mDetailTab;
        applyTab(current);
    });
}

function initGalleryPageFilters() {
    const filterTabs = Array.from(document.querySelectorAll('[data-gallery-filter]'));
    const cards = Array.from(document.querySelectorAll('.photo-masonry-card'));
    if (filterTabs.length === 0 || cards.length === 0) {
        return;
    }

    filterTabs.forEach((tab) => {
        tab.addEventListener('click', (e) => {
            if (e.metaKey || e.ctrlKey || e.shiftKey) {
                return;
            }
            e.preventDefault();
            const target = (tab.getAttribute('data-gallery-filter') || 'all').toLowerCase();

            filterTabs.forEach((t) => {
                const isActive = t === tab;
                t.classList.toggle('is-active', isActive);
                t.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });

            let visibleCount = 0;
            cards.forEach((card) => {
                const itemCat = (card.getAttribute('data-photo-category') || '').toLowerCase();
                const itemLoc = (card.getAttribute('data-photo-location') || '').toLowerCase();
                const itemTitle = (card.getAttribute('data-photo-title') || '').toLowerCase();

                const matches = target === 'all'
                    || itemCat.includes(target)
                    || itemLoc.includes(target)
                    || itemTitle.includes(target);

                if (matches) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const emptyNotice = document.getElementById('galleryEmptyNotice');
            if (emptyNotice) {
                emptyNotice.style.display = visibleCount === 0 ? 'block' : 'none';
            }

            const newUrl = tab.getAttribute('href');
            if (newUrl && window.history && window.history.replaceState) {
                window.history.replaceState(null, '', newUrl);
            }
        });
    });

    cards.forEach((card) => {
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                card.click();
            }
        });
    });
}

function initTourBookingGuestCalc() {
    const guestsInput = document.getElementById('guests');
    const unitPriceEl = document.getElementById('tourUnitPrice');
    const liveTotalEl = document.getElementById('liveBookingTotal');
    const cabSelect = document.getElementById('cab_id');
    const hotelSelect = document.getElementById('hotel_id');
    const cabMetaEl = document.getElementById('cabUpgradeMeta');
    const hotelMetaEl = document.getElementById('hotelUpgradeMeta');

    if (!guestsInput || !unitPriceEl || !liveTotalEl) {
        return;
    }

    const price = parseFloat(unitPriceEl.getAttribute('data-price')) || 0;
    const durationDays = Math.max(1, parseInt(unitPriceEl.getAttribute('data-days') || '1', 10) || 1);
    const stayNights = Math.max(1, durationDays - 1);

    const updateTotal = () => {
        const guests = Math.max(1, parseInt(guestsInput.value, 10) || 1);
        let total = price * guests;

        if (cabSelect) {
            Array.from(cabSelect.options).forEach((opt) => {
                const dailyRate = parseFloat(opt.getAttribute('data-daily-rate') || '0') || 0;
                const seats = parseInt(opt.getAttribute('data-seats') || '0', 10) || 0;
                const cabName = opt.getAttribute('data-cab-name') || '';
                if (dailyRate > 0 && seats > 0 && cabName) {
                    const vehicles = Math.max(1, Math.ceil(guests / seats));
                    const cost = dailyRate * durationDays * vehicles;
                    opt.textContent = `${vehicles}\u00D7 ${cabName} (${vehicles * seats} seats for ${guests}g) — +₹${cost.toLocaleString('en-IN')}`;
                }
            });

            if (cabSelect.selectedIndex >= 0) {
                const cabOption = cabSelect.options[cabSelect.selectedIndex];
                const dailyRate = parseFloat(cabOption?.getAttribute('data-daily-rate') || '0') || 0;
                const seats = Math.max(1, parseInt(cabOption?.getAttribute('data-seats') || '4', 10) || 4);
                const cabName = cabOption?.getAttribute('data-cab-name') || '';
                if (dailyRate > 0 && cabName) {
                    const vehicles = Math.max(1, Math.ceil(guests / seats));
                    const cabTotal = dailyRate * durationDays * vehicles;
                    total += cabTotal;
                    if (cabMetaEl) {
                        cabMetaEl.textContent = `${vehicles} vehicle${vehicles > 1 ? 's' : ''} (${vehicles * seats} total seats) auto-assigned for ${guests} guest${guests > 1 ? 's' : ''} × ${durationDays} days = +₹${cabTotal.toLocaleString('en-IN')}`;
                    }
                } else if (cabMetaEl) {
                    cabMetaEl.textContent = '';
                }
            }
        }

        if (hotelSelect) {
            Array.from(hotelSelect.options).forEach((opt) => {
                const nightlyRate = parseFloat(opt.getAttribute('data-nightly-rate') || '0') || 0;
                const maxGuests = Math.max(1, parseInt(opt.getAttribute('data-max-guests') || '2', 10) || 2);
                const hotelName = opt.getAttribute('data-hotel-name') || '';
                if (nightlyRate > 0 && hotelName) {
                    const rooms = Math.max(1, Math.ceil(guests / maxGuests));
                    const cost = nightlyRate * stayNights * rooms;
                    opt.textContent = `${hotelName} (${rooms} rm × ${stayNights} nts) — +₹${cost.toLocaleString('en-IN')}`;
                }
            });

            if (hotelSelect.selectedIndex >= 0) {
                const hotelOption = hotelSelect.options[hotelSelect.selectedIndex];
                const nightlyRate = parseFloat(hotelOption?.getAttribute('data-nightly-rate') || '0') || 0;
                const maxGuests = Math.max(1, parseInt(hotelOption?.getAttribute('data-max-guests') || '2', 10) || 2);
                const hotelName = hotelOption?.getAttribute('data-hotel-name') || '';
                if (nightlyRate > 0 && hotelName) {
                    const rooms = Math.max(1, Math.ceil(guests / maxGuests));
                    const stayTotal = nightlyRate * stayNights * rooms;
                    total += stayTotal;
                    if (hotelMetaEl) {
                        hotelMetaEl.textContent = `Auto-calculated: ${rooms} room${rooms > 1 ? 's' : ''} (max ${maxGuests}/room) × ${stayNights} night${stayNights > 1 ? 's' : ''} = +₹${stayTotal.toLocaleString('en-IN')}`;
                    }
                } else if (hotelMetaEl) {
                    hotelMetaEl.textContent = '';
                }
            }
        }

        liveTotalEl.textContent = `₹${total.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    };

    guestsInput.addEventListener('input', updateTotal);
    guestsInput.addEventListener('change', updateTotal);
    cabSelect?.addEventListener('change', updateTotal);
    hotelSelect?.addEventListener('change', updateTotal);
    updateTotal();
}

function initHeroMountainParallax() {
    const mountainImg = document.querySelector('.hero-mountain-divider img');
    const heroSection = document.getElementById('heroSlider') || document.querySelector('.hero-section');
    if (!mountainImg || !heroSection) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        mountainImg.style.setProperty('--mountain-parallax-y', '0px');
        return;
    }

    let currentY = 0;
    let targetY = 0;
    let rafId = null;

    const updateTarget = () => {
        const scrollY = Math.max(0, window.scrollY || window.pageYOffset || 0);
        const heroHeight = Math.max(heroSection.offsetHeight || 620, 420);
        const progress = Math.min(scrollY / heroHeight, 1.35);
        const maxShift = window.innerWidth <= 768 ? 28 : 48;
        targetY = -(progress * maxShift);
    };

    const step = () => {
        const delta = targetY - currentY;
        if (Math.abs(delta) < 0.08) {
            currentY = targetY;
            mountainImg.style.setProperty('--mountain-parallax-y', `${currentY.toFixed(2)}px`);
            rafId = null;
            return;
        }
        currentY += delta * 0.14;
        mountainImg.style.setProperty('--mountain-parallax-y', `${currentY.toFixed(2)}px`);
        rafId = window.requestAnimationFrame(step);
    };

    const scheduleStep = () => {
        updateTarget();
        if (rafId === null) {
            rafId = window.requestAnimationFrame(step);
        }
    };

    updateTarget();
    currentY = targetY;
    mountainImg.style.setProperty('--mountain-parallax-y', `${currentY.toFixed(2)}px`);

    window.addEventListener('scroll', scheduleStep, { passive: true });
    window.addEventListener('resize', scheduleStep, { passive: true });
}

function initFooterMountainParallax() {
    const mountainImg = document.querySelector('.footer-mountain-divider img');
    const footerEl = document.querySelector('.site-footer');
    if (!mountainImg || !footerEl) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        mountainImg.style.setProperty('--footer-mountain-y', '0px');
        return;
    }

    let currentY = 32;
    let targetY = 32;
    let rafId = null;

    const updateTarget = () => {
        const rect = footerEl.getBoundingClientRect();
        const vh = Math.max(window.innerHeight || 800, 480);
        const footerH = Math.max(footerEl.offsetHeight || 360, 260);
        const entryStart = vh + 20;
        const travelDist = Math.max(footerH * 0.88, 220);
        const rawProgress = (entryStart - rect.top) / travelDist;
        const progress = Math.max(0, Math.min(1, rawProgress));
        const maxDrop = window.innerWidth <= 768 ? 16 : 32;
        const maxRise = window.innerWidth <= 768 ? 16 : 26;
        targetY = maxDrop - (progress * (maxDrop + maxRise));
    };

    const step = () => {
        const delta = targetY - currentY;
        if (Math.abs(delta) < 0.08) {
            currentY = targetY;
            mountainImg.style.setProperty('--footer-mountain-y', `${currentY.toFixed(2)}px`);
            rafId = null;
            return;
        }
        currentY += delta * 0.14;
        mountainImg.style.setProperty('--footer-mountain-y', `${currentY.toFixed(2)}px`);
        rafId = window.requestAnimationFrame(step);
    };

    const scheduleStep = () => {
        updateTarget();
        if (rafId === null) {
            rafId = window.requestAnimationFrame(step);
        }
    };

    updateTarget();
    currentY = targetY;
    mountainImg.style.setProperty('--footer-mountain-y', `${currentY.toFixed(2)}px`);

    window.addEventListener('scroll', scheduleStep, { passive: true });
    window.addEventListener('resize', scheduleStep, { passive: true });
}

function initGlobalSearchModal() {
    const trigger = document.getElementById('navSearchTrigger');
    const modal = document.getElementById('globalSearchModal');
    const input = document.getElementById('globalSearchInput');
    const clearBtn = document.getElementById('globalSearchClear');
    const closeBtn = document.getElementById('globalSearchClose');
    const resultsEl = document.getElementById('globalSearchResults');
    const suggestionsEl = document.getElementById('globalSearchSuggestions');
    const tabs = Array.from(document.querySelectorAll('[data-search-type]'));
    const suggestChips = Array.from(document.querySelectorAll('[data-search-suggest]'));

    if (!trigger || !modal || !input || !resultsEl) {
        return;
    }

    const endpoint = resultsEl.dataset.searchEndpoint || '/search';

    document.querySelectorAll('[data-open-search-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            trigger.click();
        });
    });
    let activeType = 'all';
    let cachedItems = [];
    let debounceTimer = null;

    const renderResults = () => {
        const filtered = activeType === 'all'
            ? cachedItems
            : cachedItems.filter((item) => item.type === activeType);

        resultsEl.innerHTML = '';

        if (filtered.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'search-modal-empty';
            empty.textContent = input.value.trim()
                ? 'No matching results found. Try another keyword or press Enter to browse all tours.'
                : 'Start typing to search tours, destinations, cabs, hotels, and articles.';
            resultsEl.appendChild(empty);
            return;
        }

        filtered.forEach((item) => {
            const link = document.createElement('a');
            link.className = 'search-result-item';
            link.href = item.url;

            const img = document.createElement('img');
            img.className = 'search-result-thumb';
            img.src = item.image;
            img.alt = item.title;
            img.loading = 'lazy';

            const body = document.createElement('div');
            body.className = 'search-result-body';

            const title = document.createElement('div');
            title.className = 'search-result-title';
            title.textContent = item.title;

            const meta = document.createElement('div');
            meta.className = 'search-result-meta';
            meta.textContent = item.meta;

            const badge = document.createElement('span');
            badge.className = 'search-result-type';
            badge.textContent = item.type;

            body.appendChild(title);
            body.appendChild(meta);
            link.appendChild(img);
            link.appendChild(body);
            link.appendChild(badge);
            resultsEl.appendChild(link);
        });
    };

    const fetchResults = async (query) => {
        try {
            const url = `${endpoint}?q=${encodeURIComponent(query)}`;
            const response = await fetch(url, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                return;
            }

            const payload = await response.json();
            cachedItems = Array.isArray(payload.items) ? payload.items : [];
            renderResults();
        } catch (_err) {
            // Keep existing results on transient network error
        }
    };

    const syncClearAndSuggestions = () => {
        const hasQuery = input.value.trim().length > 0;
        if (clearBtn) {
            clearBtn.hidden = !hasQuery;
        }
        if (suggestionsEl) {
            suggestionsEl.hidden = hasQuery;
        }
    };

    const openModal = () => {
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        syncClearAndSuggestions();
        window.setTimeout(() => input.focus(), 20);
        if (cachedItems.length === 0) {
            fetchResults(input.value.trim());
        }
    };

    const closeModal = () => {
        modal.hidden = true;
        document.body.style.overflow = '';
    };

    trigger.addEventListener('click', openModal);
    closeBtn?.addEventListener('click', closeModal);
    modal.querySelectorAll('[data-search-close]').forEach((el) => {
        el.addEventListener('click', closeModal);
    });

    clearBtn?.addEventListener('click', () => {
        input.value = '';
        syncClearAndSuggestions();
        fetchResults('');
        input.focus();
    });

    input.addEventListener('input', () => {
        syncClearAndSuggestions();
        window.clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(() => {
            fetchResults(input.value.trim());
        }, 200);
    });

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            activeType = tab.dataset.searchType || 'all';
            tabs.forEach((t) => t.classList.toggle('is-active', t === tab));
            renderResults();
        });
    });

    suggestChips.forEach((chip) => {
        chip.addEventListener('click', () => {
            input.value = chip.dataset.searchSuggest || '';
            syncClearAndSuggestions();
            fetchResults(input.value.trim());
            input.focus();
        });
    });

    document.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            if (modal.hidden) {
                openModal();
            } else {
                closeModal();
            }
            return;
        }

        if (event.key === 'Escape' && !modal.hidden) {
            closeModal();
        }
    });
}

function initMyAccountPopup() {
    document.querySelectorAll('.my-account-main .admin-table').forEach((table) => {
        const headers = Array.from(table.querySelectorAll('thead th')).map((th) => th.textContent.trim());
        if (headers.length === 0) {
            return;
        }
        table.querySelectorAll('tbody tr').forEach((row) => {
            Array.from(row.children).forEach((cell, idx) => {
                if (cell.tagName === 'TD' && !cell.hasAttribute('colspan') && !cell.dataset.label && headers[idx]) {
                    cell.dataset.label = headers[idx];
                }
            });
        });
    });

    const trigger = document.getElementById('myAccountMenuTrigger');
    const sidebar = document.getElementById('myAccountSidebar');
    const closeBtn = document.getElementById('myAccountMenuClose');
    const backdrop = document.getElementById('myAccountBackdrop');
    if (!trigger || !sidebar) {
        return;
    }

    const setOpen = (open) => {
        sidebar.classList.toggle('is-open', open);
        trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (backdrop) {
            backdrop.hidden = !open;
        }
        document.body.style.overflow = open ? 'hidden' : '';
    };

    trigger.addEventListener('click', () => setOpen(true));
    closeBtn?.addEventListener('click', () => setOpen(false));
    backdrop?.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
            setOpen(false);
        }
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const wrap = button.closest('.password-field-wrap');
            const input = wrap ? wrap.querySelector('input') : null;
            if (!input) {
                return;
            }

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            button.classList.toggle('is-visible', isPassword);
            button.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
            button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });
    });
}

