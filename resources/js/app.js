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

if (getPageShell()) {
    syncCurrentRoute();
    playPageEnterAnimation();
}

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
});
