const getPageShell = () => document.querySelector("[data-page-shell]");
const getRouteTransition = () =>
    document.querySelector("[data-route-transition]");
const getCurrentRouteName = () => document.body?.dataset.adminRoute || "";
const pathToRoute = {
    "/": "admin.dashboard",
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
            threshold: 0.05,
            rootMargin: "0px 0px -5% 0px",
        },
    );

    revealElements.forEach((element) => {
        if (!element.classList.contains("active")) {
            revealObserver.observe(element);
        }
    });
};

const scheduleRevealRefresh = () => {
    if (revealRefreshQueued) return;

    revealRefreshQueued = true;

    window.requestAnimationFrame(() => {
        revealRefreshQueued = false;
        initRevealObserver();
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

initRevealObserver();
initRevealDomObserver();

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
    initRevealObserver();
    initRevealDomObserver();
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
        confirmButtonColor: "#ccff00",
        timer: isAutoClose ? timer : undefined,
        timerProgressBar: isAutoClose,
        showCloseButton: true,
        reverseButtons: true,
        backdrop: "rgba(28, 27, 27, 0.6)",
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
        width: "min(92vw, 560px)",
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
