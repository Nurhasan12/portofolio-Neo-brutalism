import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { animate, hover, inView } from "motion";

gsap.registerPlugin(ScrollTrigger);

const getPageShell = () => document.querySelector("[data-page-shell]");
const getRouteTransition = () =>
    document.querySelector("[data-route-transition]");
const getCurrentRouteName = () => document.body?.dataset.adminRoute || "";
const pathToRoute = {
    "/dashboard": "admin.dashboard",
    "/projects": "admin.projects",
    "/certificates": "admin.certificates",
    "/experience": "admin.experience",
    "/skills": "admin.skills",
};

const routeOrder = {
    "admin.dashboard": 0,
    "admin.projects": 1,
    "admin.certificates": 2,
    "admin.experience": 3,
    "admin.skills": 4,
};

let transitionExitTimer = null;
let pendingDirection = "down";
let revealObserver = null;
let revealDomObserver = null;
let revealRefreshQueued = false;
let livewireRevealHooksBound = false;
let scrollSpyObserver = null;
let gsapWordMatchMedia = null;
let gsapFontsRefreshBound = false;
let projectModalsBound = false;
let experienceScrollerEntries = [];
const motionEnteredCards = new WeakSet();
const motionHoverCleanups = new WeakMap();
const motionInViewCleanups = new WeakMap();

// ── Theme Toggle (Modern Web Guidance two-state OS override) ───────────
const getColorSchemeMeta = () =>
    document.querySelector('meta[name="color-scheme"]');

const getSystemPrefersDark = () =>
    window.matchMedia &&
    window.matchMedia("(prefers-color-scheme: dark)").matches;

const getStoredScheme = () => {
    try {
        const val = localStorage.getItem("color-scheme");
        return val === "light" || val === "dark" ? val : null;
    } catch (_) {
        return null;
    }
};

const applyResolvedScheme = (storedOverride) => {
    const meta = getColorSchemeMeta();
    if (meta) {
        meta.content = storedOverride ?? "light dark";
    }
    const resolvedDark =
        storedOverride === "dark" ||
        (storedOverride !== "light" && getSystemPrefersDark());
    document.documentElement.classList.toggle("dark", resolvedDark);
};

const initThemeToggle = () => {
    if (window.__citrusThemeInitialized) {
        applyResolvedScheme(getStoredScheme());
        return;
    }
    window.__citrusThemeInitialized = true;

    applyResolvedScheme(getStoredScheme());

    document.addEventListener("click", (event) => {
        const toggle = event.target.closest("[data-theme-toggle]");
        if (!toggle) return;

        const stored = getStoredScheme();
        const systemDark = getSystemPrefersDark();
        const currentRendered = stored ?? (systemDark ? "dark" : "light");
        const target = currentRendered === "dark" ? "light" : "dark";
        const systemCurrent = systemDark ? "dark" : "light";

        let nextStored = null;
        try {
            if (target === systemCurrent) {
                localStorage.removeItem("color-scheme");
                nextStored = null;
            } else {
                localStorage.setItem("color-scheme", target);
                nextStored = target;
            }
        } catch (_) {
            nextStored = target;
        }

        applyResolvedScheme(nextStored);
    });

    window.addEventListener("storage", (event) => {
        if (event.key === "color-scheme") {
            applyResolvedScheme(getStoredScheme());
        }
    });

    if (window.matchMedia) {
        window
            .matchMedia("(prefers-color-scheme: dark)")
            .addEventListener("change", () => {
                // Only update if no explicit override is stored; never delete stored values.
                if (getStoredScheme() === null) {
                    applyResolvedScheme(null);
                }
            });
    }
};

// ── Native <dialog closedby="any"> Safari Light-Dismiss Fallback ──────
const initDialogFallbacks = () => {
    if ("closedBy" in HTMLDialogElement.prototype) return;

    const outside = (e, dialog) => {
        const r = dialog.getBoundingClientRect();
        return (
            e.clientX < r.left ||
            e.clientX > r.right ||
            e.clientY < r.top ||
            e.clientY > r.bottom
        );
    };

    for (const dialog of document.querySelectorAll('dialog[closedby="any"]')) {
        if (dialog.dataset.closedByBound === "1") continue;
        dialog.dataset.closedByBound = "1";

        let pressedOutside = false;
        dialog.addEventListener("pointerdown", (e) => {
            pressedOutside = outside(e, dialog);
        });
        dialog.addEventListener("pointerup", (e) => {
            if (pressedOutside && outside(e, dialog)) {
                dialog.close();
            }
        });
    }
};

const openProjectModal = (modalId) => {
    if (!modalId) return;

    const dialog = document.getElementById(modalId);
    if (!dialog || typeof dialog.showModal !== "function" || dialog.open) {
        return;
    }

    dialog.showModal();
};

const initProjectModals = () => {
    if (projectModalsBound) return;
    projectModalsBound = true;

    document.addEventListener("click", (event) => {
        const trigger = event.target.closest("[data-open-project-modal]");
        if (trigger) {
            event.preventDefault();
            openProjectModal(trigger.dataset.openProjectModal);
            return;
        }

        const card = event.target.closest("[data-project-card-modal]");
        if (!card) return;

        if (event.target.closest("a, button, input, textarea, select, dialog")) {
            return;
        }

        if (window.getSelection?.()?.toString().trim()) {
            return;
        }

        openProjectModal(card.dataset.projectCardModal);
    });
};

// ── Landing Scroll Spy & Mobile Drawer ─────────────────────────────────
const initLandingScrollSpy = () => {
    const navLinks = document.querySelectorAll(".nav-link");
    if (!navLinks.length) return;

    const sections = Array.from(navLinks)
        .map((link) => {
            const id = link.getAttribute("href");
            return id && id.startsWith("#") ? document.querySelector(id) : null;
        })
        .filter((section) => section !== null);

    if (!sections.length) return;

    if (scrollSpyObserver) {
        scrollSpyObserver.disconnect();
    }

    scrollSpyObserver = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                const activeId = entry.target.getAttribute("id");
                navLinks.forEach((link) => {
                    const isMatch = link.getAttribute("href") === `#${activeId}`;
                    link.classList.toggle("active-nav", isMatch);
                });
            }
        },
        {
            root: null,
            rootMargin: "-20% 0px -45% 0px",
            threshold: 0,
        },
    );

    sections.forEach((section) => scrollSpyObserver.observe(section));
};

const initMobileMenu = () => {
    const btn = document.getElementById("mobile-menu-btn");
    const menu = document.getElementById("mobile-menu");
    const panel = document.getElementById("mobile-menu-panel");
    const backdrop = document.getElementById("mobile-menu-backdrop");
    const closeBtn = document.getElementById("mobile-menu-close");
    if (!btn || !menu || !panel || !backdrop || !closeBtn) return;
    if (btn.dataset.menuBound === "1") return;
    btn.dataset.menuBound = "1";

    const openMenu = () => {
        menu.classList.remove("pointer-events-none");
        menu.setAttribute("aria-hidden", "false");
        backdrop.classList.remove("opacity-0", "pointer-events-none");
        backdrop.classList.add("opacity-100", "pointer-events-auto");
        panel.classList.remove("translate-x-[110%]");
        btn.setAttribute("aria-expanded", "true");
    };

    const closeMenu = () => {
        backdrop.classList.remove("opacity-100", "pointer-events-auto");
        backdrop.classList.add("opacity-0", "pointer-events-none");
        panel.classList.add("translate-x-[110%]");
        btn.setAttribute("aria-expanded", "false");
        menu.setAttribute("aria-hidden", "true");
        window.setTimeout(() => {
            menu.classList.add("pointer-events-none");
        }, 300);
    };

    btn.addEventListener("click", openMenu);
    closeBtn.addEventListener("click", closeMenu);
    backdrop.addEventListener("click", closeMenu);

    menu.querySelectorAll(".mobile-nav-link").forEach((link) => {
        link.addEventListener("click", () => closeMenu());
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && btn.getAttribute("aria-expanded") === "true") {
            closeMenu();
        }
    });
};

// ── Admin Transitions & Reveal Observers ───────────────────────────────
const setTransitionDirection = (direction) => {
    const routeTransition = getRouteTransition();
    const pageShell = getPageShell();

    pendingDirection = direction;

    if (routeTransition) {
        routeTransition.dataset.direction = direction;
    }

    if (pageShell) {
        pageShell.dataset.direction = direction;
    }
};

const syncCurrentRoute = () => {
    document.body.dataset.adminRoute =
        pathToRoute[window.location.pathname] ||
        document.body.dataset.adminRoute ||
        "";
};

const playPageEnterAnimation = () => {
    const pageShell = getPageShell();

    if (!pageShell) return;

    pageShell.classList.remove("is-exiting");
    pageShell.classList.add("is-entering");
    pageShell.dataset.direction = pendingDirection;

    window.requestAnimationFrame(() => {
        pageShell.classList.remove("is-entering");
    });
};

const playRouteTransition = () => {
    const routeTransition = getRouteTransition();

    if (!routeTransition) return;

    window.clearTimeout(transitionExitTimer);
    routeTransition.dataset.direction = pendingDirection;
    routeTransition.classList.add("is-active");
};

const hideRouteTransition = () => {
    const routeTransition = getRouteTransition();

    if (!routeTransition) return;

    window.clearTimeout(transitionExitTimer);
    transitionExitTimer = window.setTimeout(() => {
        routeTransition.classList.remove("is-active");
    }, 1200);
};

const initRevealObserver = () => {
    const revealElements = document.querySelectorAll(".reveal, [data-reveal]");

    if (!revealElements.length) return;

    if (revealObserver) {
        revealObserver.disconnect();
    }

    revealObserver = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("active");
                    revealObserver.unobserve(entry.target);
                }
            }
        },
        {
            root: null,
            threshold: 0.01,
            rootMargin: "0px 0px -2% 0px",
        },
    );

    const viewportLimit = window.innerHeight * 1.05;

    revealElements.forEach((element) => {
        if (element.classList.contains("active")) return;

        const rect = element.getBoundingClientRect();
        if (rect.top < viewportLimit) {
            element.classList.add("active");
            return;
        }

        revealObserver.observe(element);
    });
};

const registerLivewireRevealHooks = () => {
    if (livewireRevealHooksBound || !window.Livewire?.hook) return;

    livewireRevealHooksBound = true;

    window.Livewire.hook("morph.updating", ({ el, toEl }) => {
        if (!(el instanceof Element) || !(toEl instanceof Element)) return;

        if (
            (el.classList.contains("reveal") ||
                el.hasAttribute("data-reveal")) &&
            el.classList.contains("active")
        ) {
            toEl.classList.add("active");
        }
    });

    window.Livewire.hook("commit", ({ succeed }) => {
        succeed(() => {
            scheduleRevealRefresh();
        });
    });
};

const splitHeadingIntoWords = (heading) => {
    if (heading.dataset.gsapWordsSplit === "true") {
        return Array.from(heading.querySelectorAll(".gsap-word-inner"));
    }

    const originalText = (heading.textContent || "")
        .replace(/\s+/g, " ")
        .trim();

    if (originalText) {
        heading.setAttribute("aria-label", originalText);
    }

    const fragment = document.createDocumentFragment();

    Array.from(heading.childNodes).forEach((node) => {
        if (node.nodeType === Node.TEXT_NODE) {
            const tokens = (node.textContent || "").split(/(\s+)/);

            tokens.forEach((token) => {
                if (!token) return;

                if (/^\s+$/.test(token)) {
                    if (fragment.childNodes.length > 0) {
                        fragment.appendChild(document.createTextNode(" "));
                    }
                    return;
                }

                const clip = document.createElement("span");
                clip.className = "gsap-word-clip";
                clip.setAttribute("aria-hidden", "true");

                const inner = document.createElement("span");
                inner.className = "gsap-word-inner";
                inner.textContent = token;

                clip.appendChild(inner);
                fragment.appendChild(clip);
            });
        } else if (node.nodeType === Node.ELEMENT_NODE) {
            fragment.appendChild(node.cloneNode(true));
        }
    });

    while (
        fragment.lastChild &&
        fragment.lastChild.nodeType === Node.TEXT_NODE &&
        /^\s+$/.test(fragment.lastChild.textContent || "")
    ) {
        fragment.removeChild(fragment.lastChild);
    }

    heading.replaceChildren(fragment);
    heading.dataset.gsapWordsSplit = "true";

    return Array.from(heading.querySelectorAll(".gsap-word-inner"));
};

const initWordRevealAnimations = () => {
    const headings = Array.from(document.querySelectorAll("[data-gsap-words]"));
    const fadeItems = Array.from(document.querySelectorAll("[data-gsap-fade]"));
    const navBar = document.querySelector("[data-gsap-nav]");
    const heroBadges = Array.from(
        document.querySelectorAll("[data-gsap-hero-badge]"),
    );
    const heroBar = document.querySelector("[data-gsap-hero-bar]");
    const heroCopy = document.querySelector("[data-gsap-hero-copy]");
    const heroCtas = Array.from(
        document.querySelectorAll("[data-gsap-hero-cta]"),
    );
    const heroVisual = document.querySelector("[data-gsap-hero-visual]");
    const heroFloats = Array.from(
        document.querySelectorAll("[data-gsap-hero-float]"),
    );

    if (gsapWordMatchMedia) {
        gsapWordMatchMedia.revert();
        gsapWordMatchMedia = null;
    }

    if (
        !headings.length &&
        !fadeItems.length &&
        !navBar &&
        !heroBadges.length &&
        !heroBar &&
        !heroCopy &&
        !heroCtas.length &&
        !heroVisual &&
        !heroFloats.length
    ) {
        return;
    }

    gsapWordMatchMedia = gsap.matchMedia();

    gsapWordMatchMedia.add("(prefers-reduced-motion: no-preference)", () => {
        const heroHeading = headings.find(
            (heading) => heading.dataset.gsapWords === "hero",
        );

        if (
            navBar ||
            heroBadges.length ||
            heroHeading ||
            heroBar ||
            heroCopy ||
            heroCtas.length ||
            heroVisual ||
            heroFloats.length
        ) {
            const heroTimeline = gsap.timeline({
                defaults: { ease: "power3.out" },
            });

            if (navBar) {
                heroTimeline.fromTo(
                    navBar,
                    { y: -16, opacity: 0 },
                    {
                        y: 0,
                        opacity: 1,
                        duration: 0.55,
                        clearProps: "transform,opacity,willChange",
                    },
                    0,
                );
            }

            if (heroBadges.length) {
                heroTimeline.fromTo(
                    heroBadges,
                    { y: 16, opacity: 0, scale: 0.96 },
                    {
                        y: 0,
                        opacity: 1,
                        scale: 1,
                        duration: 0.55,
                        stagger: 0.08,
                        clearProps: "transform,opacity,willChange",
                    },
                    0.06,
                );
            }

            if (heroHeading) {
                const words = splitHeadingIntoWords(heroHeading);

                if (words.length) {
                    heroTimeline.fromTo(
                        words,
                        { yPercent: 115, opacity: 0 },
                        {
                            yPercent: 0,
                            opacity: 1,
                            duration: 0.72,
                            stagger: 0.06,
                            clearProps: "transform,opacity,willChange",
                        },
                        0.14,
                    );
                }
            }

            if (heroBar) {
                heroTimeline.fromTo(
                    heroBar,
                    { scaleX: 0, opacity: 0, transformOrigin: "left center" },
                    {
                        scaleX: 1,
                        opacity: 1,
                        duration: 0.65,
                        clearProps:
                            "transform,opacity,transformOrigin,willChange",
                    },
                    0.36,
                );
            }

            if (heroCopy) {
                heroTimeline.fromTo(
                    heroCopy,
                    { y: 18, opacity: 0 },
                    {
                        y: 0,
                        opacity: 1,
                        duration: 0.62,
                        clearProps: "transform,opacity,willChange",
                    },
                    0.42,
                );
            }

            if (heroCtas.length) {
                heroTimeline.fromTo(
                    heroCtas,
                    { y: 16, opacity: 0, scale: 0.96 },
                    {
                        y: 0,
                        opacity: 1,
                        scale: 1,
                        duration: 0.55,
                        stagger: 0.065,
                        ease: "back.out(1.4)",
                        clearProps: "transform,opacity,willChange",
                    },
                    0.5,
                );
            }

            if (heroVisual) {
                heroTimeline.fromTo(
                    heroVisual,
                    { y: 26, opacity: 0, scale: 0.95 },
                    {
                        y: 0,
                        opacity: 1,
                        scale: 1,
                        duration: 0.85,
                        ease: "power3.out",
                        clearProps: "transform,opacity,willChange",
                    },
                    0.18,
                );
            }

            if (heroFloats.length) {
                heroTimeline.fromTo(
                    heroFloats,
                    { y: 14, opacity: 0, scale: 0.92 },
                    {
                        y: 0,
                        opacity: 1,
                        scale: 1,
                        duration: 0.55,
                        stagger: 0.08,
                        ease: "back.out(1.6)",
                        clearProps: "transform,opacity,willChange",
                    },
                    0.52,
                );
            }
        }

        headings.forEach((heading) => {
            if (heading.dataset.gsapWords === "hero") return;

            const words = splitHeadingIntoWords(heading);
            if (!words.length) return;

            gsap.fromTo(
                words,
                { yPercent: 115, opacity: 0 },
                {
                    yPercent: 0,
                    opacity: 1,
                    duration: 0.7,
                    stagger: 0.075,
                    ease: "power3.out",
                    clearProps: "transform,willChange",
                    scrollTrigger: {
                        trigger: heading,
                        start: "top 88%",
                        once: true,
                    },
                },
            );
        });

        fadeItems.forEach((el) => {
            gsap.fromTo(
                el,
                { y: 14, opacity: 0 },
                {
                    y: 0,
                    opacity: 1,
                    duration: 0.55,
                    ease: "power3.out",
                    clearProps: "transform,opacity,willChange",
                    scrollTrigger: {
                        trigger: el,
                        start: "top 90%",
                        once: true,
                    },
                },
            );
        });
    });

    if (!gsapFontsRefreshBound && document.fonts?.ready) {
        gsapFontsRefreshBound = true;
        document.fonts.ready.then(() => {
            ScrollTrigger.refresh();
        });
    }
};

const initMotionCards = () => {
    const cards = Array.from(document.querySelectorAll("[data-motion-card]"));
    const pills = Array.from(document.querySelectorAll("[data-motion-pill]"));

    if (!cards.length && !pills.length) return;

    const prefersReducedMotion = Boolean(
        window.matchMedia?.("(prefers-reduced-motion: reduce)").matches,
    );
    const canHover = Boolean(
        window.matchMedia?.("(hover: hover) and (pointer: fine)").matches,
    );

    if (prefersReducedMotion) {
        cards.forEach((card) => {
            card.style.opacity = "";
            card.style.transform = "";
        });
        return;
    }

    cards.forEach((card) => {
        if (!motionEnteredCards.has(card)) {
            const index = Number(card.dataset.motionIndex || "0");
            const rect = card.getBoundingClientRect();
            const isCurrentlyVisible =
                rect.top < window.innerHeight * 0.96 && rect.bottom > 0;
            const isAboveViewport = rect.bottom <= 0;

            if (isAboveViewport) {
                motionEnteredCards.add(card);
            } else if (isCurrentlyVisible) {
                motionEnteredCards.add(card);
                animate(
                    card,
                    { opacity: [0, 1], y: [20, 0], scale: [0.985, 1] },
                    {
                        type: "spring",
                        stiffness: 260,
                        damping: 26,
                        mass: 0.85,
                        delay: Math.min(index % 4, 3) * 0.045,
                    },
                );
            } else {
                card.style.opacity = "0";
                card.style.transform = "translateY(28px) scale(0.98)";
                motionEnteredCards.add(card);

                const stopInView = inView(
                    card,
                    (element) => {
                        animate(
                            element,
                            { opacity: [0, 1], y: [28, 0], scale: [0.98, 1] },
                            {
                                type: "spring",
                                stiffness: 240,
                                damping: 26,
                                mass: 0.9,
                                delay: Math.min(index % 4, 3) * 0.055,
                            },
                        );
                    },
                    { amount: 0.12 },
                );
                motionInViewCleanups.set(card, stopInView);
            }
        }

        if (
            canHover &&
            card.dataset.motionCard !== "enter-only" &&
            !motionHoverCleanups.has(card)
        ) {
            const stopHover = hover(card, (element) => {
                if (element.querySelector("dialog[open]")) return;

                animate(
                    element,
                    { y: -6, scale: 1.015 },
                    { type: "spring", stiffness: 380, damping: 24, mass: 0.7 },
                );

                return () => {
                    animate(
                        element,
                        { y: 0, scale: 1 },
                        {
                            type: "spring",
                            stiffness: 320,
                            damping: 26,
                            mass: 0.75,
                        },
                    );
                };
            });
            motionHoverCleanups.set(card, stopHover);
        }
    });

    if (canHover) {
        pills.forEach((pill) => {
            if (motionHoverCleanups.has(pill)) return;

            const stopHover = hover(pill, (element) => {
                animate(
                    element,
                    { y: -2.5, scale: 1.03 },
                    { type: "spring", stiffness: 420, damping: 22, mass: 0.6 },
                );

                return () => {
                    animate(
                        element,
                        { y: 0, scale: 1 },
                        {
                            type: "spring",
                            stiffness: 360,
                            damping: 24,
                            mass: 0.65,
                        },
                    );
                };
            });
            motionHoverCleanups.set(pill, stopHover);
        });
    }
};

const cleanupExperienceScrollers = (force = false) => {
    experienceScrollerEntries = experienceScrollerEntries.filter((entry) => {
        if (!force && entry.scroller.isConnected) {
            return true;
        }
        entry.cleanup();
        return false;
    });
};

const initExperienceScrollers = (force = false) => {
    cleanupExperienceScrollers(force);

    const scrollers = Array.from(
        document.querySelectorAll("[data-experience-scroller]"),
    );

    if (!scrollers.length) return;

    scrollers.forEach((scroller) => {
        if (!force && scroller.dataset.experienceBound === "1") return;

        const track = scroller.querySelector("[data-experience-track]");
        if (!track) return;

        scroller.dataset.experienceBound = "1";

        const hint = scroller
            .closest("#experience")
            ?.querySelector("[data-experience-scroll-hint]");
        const hintLabel = hint?.querySelector("[data-experience-hint-label]");

        const syncScrollHint = () => {
            if (!hint) return;

            const atEnd =
                scroller.scrollHeight <= scroller.clientHeight + 2 ||
                scroller.scrollTop + scroller.clientHeight >=
                    scroller.scrollHeight - 8;

            hint.dataset.atEnd = atEnd ? "true" : "false";
            if (hintLabel) {
                hintLabel.textContent = atEnd
                    ? "End of timeline"
                    : "Scroll for more";
            }
        };

        const updateHeight = () => {
            const visibleCount = Number(scroller.dataset.visibleCount || "3");
            const items = Array.from(
                scroller.querySelectorAll("[data-experience-item]"),
            );

            if (items.length <= visibleCount) {
                scroller.style.removeProperty("--experience-pane-height");
                syncScrollHint();
                return;
            }

            const first = items[0];
            const lastVisible = items[visibleCount - 1];
            const contentHeight =
                lastVisible.offsetTop +
                lastVisible.offsetHeight -
                first.offsetTop;
            const styles = window.getComputedStyle(scroller);
            const paddingTop = Number.parseFloat(styles.paddingTop) || 0;
            const paddingBottom = Number.parseFloat(styles.paddingBottom) || 0;

            scroller.style.setProperty(
                "--experience-pane-height",
                `${Math.ceil(contentHeight + paddingTop + paddingBottom + 16)}px`,
            );
            syncScrollHint();
        };

        updateHeight();

        let resizeObserver = null;
        if ("ResizeObserver" in window) {
            resizeObserver = new ResizeObserver(() => updateHeight());
            resizeObserver.observe(track);
        } else {
            window.addEventListener("resize", updateHeight);
        }

        if (document.fonts?.ready) {
            document.fonts.ready.then(() => {
                if (scroller.isConnected) {
                    updateHeight();
                }
            });
        }

        scroller.addEventListener("scroll", syncScrollHint, { passive: true });

        let fadeObserver = null;
        let startSentinel = null;
        let endSentinel = null;

        if (!window.CSS?.supports?.("animation-timeline", "scroll()")) {
            startSentinel = document.createElement("div");
            startSentinel.setAttribute("aria-hidden", "true");
            startSentinel.style.cssText =
                "height: 1px; margin-bottom: -1px; pointer-events: none;";

            endSentinel = document.createElement("div");
            endSentinel.setAttribute("aria-hidden", "true");
            endSentinel.style.cssText =
                "height: 1px; margin-top: -1px; pointer-events: none;";

            track.prepend(startSentinel);
            track.append(endSentinel);

            fadeObserver = new IntersectionObserver(
                (entries) => {
                    for (const entry of entries) {
                        if (entry.target === startSentinel) {
                            scroller.classList.toggle(
                                "more-start",
                                !entry.isIntersecting,
                            );
                        } else if (entry.target === endSentinel) {
                            scroller.classList.toggle(
                                "more-end",
                                !entry.isIntersecting,
                            );
                        }
                    }
                },
                { root: scroller },
            );

            fadeObserver.observe(startSentinel);
            fadeObserver.observe(endSentinel);
        }

        experienceScrollerEntries.push({
            scroller,
            cleanup: () => {
                delete scroller.dataset.experienceBound;
                scroller.removeEventListener("scroll", syncScrollHint);
                if (resizeObserver) {
                    resizeObserver.disconnect();
                } else {
                    window.removeEventListener("resize", updateHeight);
                }
                if (fadeObserver) {
                    fadeObserver.disconnect();
                }
                startSentinel?.remove();
                endSentinel?.remove();
            },
        });
    });
};

const scheduleRevealRefresh = () => {
    if (revealRefreshQueued) return;

    revealRefreshQueued = true;

    window.requestAnimationFrame(() => {
        revealRefreshQueued = false;
        initRevealObserver();
        initMotionCards();
        initExperienceScrollers();
        initDialogFallbacks();
        ScrollTrigger.refresh();
    });
};

const initRevealDomObserver = () => {
    const landingPageRoot = document.querySelector(".landing-page-root");

    if (!landingPageRoot) return;

    if (revealDomObserver) {
        revealDomObserver.disconnect();
    }

    revealDomObserver = new MutationObserver((mutations) => {
        for (const mutation of mutations) {
            if (mutation.type !== "childList") continue;

            scheduleRevealRefresh();
            break;
        }
    });

    revealDomObserver.observe(landingPageRoot, {
        childList: true,
        subtree: true,
    });
};

document.addEventListener(
    "click",
    (event) => {
        const link = event.target.closest(
            "a[data-route-order][wire\\:navigate]",
        );

        if (!link) return;

        const targetOrder = Number(link.dataset.routeOrder || "0");
        const currentOrder = routeOrder[getCurrentRouteName()] ?? 0;

        setTransitionDirection(targetOrder >= currentOrder ? "down" : "up");
    },
    true,
);

document.addEventListener(
    "click",
    (event) => {
        const link = event.target.closest("a[data-route-order]");
        if (!link) return;
        if (link.hasAttribute("wire:navigate")) return;
        if (link.target && link.target !== "_self") return;
        if (link.hasAttribute("download")) return;

        const href = link.getAttribute("href");
        if (!href || href.startsWith("#")) return;

        const targetOrder = Number(link.dataset.routeOrder || "0");
        const currentOrder = routeOrder[getCurrentRouteName()] ?? 0;

        setTransitionDirection(targetOrder >= currentOrder ? "down" : "up");
        playRouteTransition();

        const pageShell = getPageShell();
        if (pageShell) pageShell.classList.add("is-exiting");

        event.preventDefault();
        window.setTimeout(() => {
            window.location.href = href;
        }, 140);
    },
    true,
);

if (getPageShell()) {
    syncCurrentRoute();
    playPageEnterAnimation();
}

const initHeroPortraitTilt = () => {
    const cards = Array.from(document.querySelectorAll("[data-hero-tilt]"));
    if (!cards.length) return;

    const prefersReducedMotion = Boolean(
        window.matchMedia?.("(prefers-reduced-motion: reduce)").matches,
    );
    const canHover = Boolean(
        window.matchMedia?.("(hover: hover) and (pointer: fine)").matches,
    );

    if (prefersReducedMotion || !canHover) return;

    cards.forEach((card) => {
        if (card.dataset.tiltBound === "1") return;
        card.dataset.tiltBound = "1";

        const resetTilt = () => {
            card.classList.remove("is-tilting");
            card.style.setProperty("--hero-rx", "0deg");
            card.style.setProperty("--hero-ry", "0deg");
        };

        card.addEventListener("pointerenter", () => {
            card.classList.add("is-tilting");
        });

        card.addEventListener("pointermove", (event) => {
            const rect = card.getBoundingClientRect();
            if (!rect.width || !rect.height) return;

            const px = Math.min(1, Math.max(0, (event.clientX - rect.left) / rect.width));
            const py = Math.min(1, Math.max(0, (event.clientY - rect.top) / rect.height));
            const ry = ((px - 0.5) * 8).toFixed(2);
            const rx = ((0.5 - py) * 8).toFixed(2);

            card.style.setProperty("--hero-rx", `${rx}deg`);
            card.style.setProperty("--hero-ry", `${ry}deg`);
            card.style.setProperty("--hero-gx", `${(px * 100).toFixed(1)}%`);
            card.style.setProperty("--hero-gy", `${(py * 100).toFixed(1)}%`);
        });

        card.addEventListener("pointerleave", resetTilt);
        card.addEventListener("pointercancel", resetTilt);
    });
};

initThemeToggle();
initRevealObserver();
initRevealDomObserver();
initWordRevealAnimations();
initHeroPortraitTilt();
initMotionCards();
initExperienceScrollers();
registerLivewireRevealHooks();
initLandingScrollSpy();
initMobileMenu();
initDialogFallbacks();
initProjectModals();

document.addEventListener("livewire:init", registerLivewireRevealHooks);

document.addEventListener("livewire:navigating", () => {
    const pageShell = getPageShell();

    if (pageShell) {
        pageShell.classList.add("is-exiting");
    }

    playRouteTransition();
});

document.addEventListener("livewire:navigated", () => {
    syncCurrentRoute();
    playPageEnterAnimation();
    hideRouteTransition();
    initThemeToggle();
    initRevealObserver();
    initRevealDomObserver();
    initWordRevealAnimations();
    initHeroPortraitTilt();
    initMotionCards();
    initExperienceScrollers(true);
    initLandingScrollSpy();
    initMobileMenu();
    initDialogFallbacks();
});

const getSwalIconHtml = (icon) => {
    const iconMap = {
        success: "task_alt",
        error: "error",
        warning: "priority_high",
        info: "info",
    };

    return `
        <span class="material-symbols-outlined portfolio-swal-symbol">
            ${iconMap[icon] || iconMap.info}
        </span>
    `;
};

const showPortfolioSwal = ({
    title,
    text,
    icon = "success",
    timer,
    confirmText,
}) => {
    if (!window.Swal) return;

    const iconColor =
        icon === "success"
            ? "#506600"
            : icon === "error"
              ? "#ba1a1a"
              : "#5d5f5f";

    const isAutoClose = typeof timer === "number" && timer > 0;

    window.Swal.fire({
        title,
        html: text,
        icon,
        iconHtml: getSwalIconHtml(icon),
        background: "transparent",
        color: "#1c1b1b",
        padding: 0,
        showConfirmButton: !isAutoClose,
        confirmButtonText: confirmText || "OK",
        confirmButtonColor: "#FFED03",
        timer: isAutoClose ? timer : undefined,
        timerProgressBar: isAutoClose,
        showCloseButton: true,
        reverseButtons: true,
        backdrop: "rgba(7, 11, 24, 0.56)",
        customClass: {
            popup: "portfolio-swal-popup",
            title: "portfolio-swal-title",
            htmlContainer: "portfolio-swal-html",
            confirmButton: "portfolio-swal-confirm",
            icon: "portfolio-swal-icon",
            actions: "portfolio-swal-actions",
            closeButton: "portfolio-swal-close",
        },
        iconColor,
        buttonsStyling: false,
        width: "min(92vw, 520px)",
        showClass: {
            popup: "swal2-show portfolio-swal-animate-in",
        },
        hideClass: {
            popup: "swal2-hide portfolio-swal-animate-out",
        },
        didOpen: (popup) => {
            popup.setAttribute("data-swal-icon", icon);
        },
    });
};

window.addEventListener("portfolio-swal", (event) => {
    showPortfolioSwal(event.detail || {});
});

const getLivewireComponent = (element) => {
    const componentRoot = element?.closest?.("[wire\\:id]");

    if (!componentRoot || !window.Livewire?.find) {
        return null;
    }

    return window.Livewire.find(componentRoot.getAttribute("wire:id"));
};

window.portfolioConfirmLivewireAction = (
    event,
    { title, text, confirmText = "Delete", icon = "warning" },
    method,
    ...args
) => {
    event.preventDefault();
    event.stopPropagation();

    if (!window.Swal) {
        return false;
    }

    window.Swal.fire({
        title,
        html: text,
        icon,
        iconHtml: getSwalIconHtml(icon),
        showCancelButton: true,
        confirmButtonText: confirmText,
        cancelButtonText: "Cancel",
        background: "transparent",
        color: "#1c1b1b",
        confirmButtonColor: "#ba1a1a",
        cancelButtonColor: "#ccff00",
        showCloseButton: true,
        reverseButtons: true,
        backdrop: "rgba(28, 27, 27, 0.6)",
        customClass: {
            popup: "portfolio-swal-popup",
            title: "portfolio-swal-title",
            htmlContainer: "portfolio-swal-html",
            confirmButton: "portfolio-swal-confirm",
            actions: "portfolio-swal-actions",
            closeButton: "portfolio-swal-close",
            icon: "portfolio-swal-icon",
        },
        buttonsStyling: false,
        width: "min(92vw, 560px)",
    }).then((result) => {
        if (!result.isConfirmed) return;

        const component = getLivewireComponent(
            event.currentTarget || event.target,
        );

        if (!component?.call) {
            return;
        }

        component.call(method, ...args);
    });

    return false;
};
