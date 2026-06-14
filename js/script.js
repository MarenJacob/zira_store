/*
==================================================
ZIRA STORE PROFESSIONAL INTERACTION ENGINE
Version: 3.0
==================================================
*/

document.addEventListener("DOMContentLoaded", () => {

    initializeTheme();
    initializeAnimations();
    initializeNavbar();
    initializeDropdowns();
    initializeCounters();
    initializeTooltips();

});

/* ==================================================
   DARK / LIGHT THEME
================================================== */

function initializeTheme() {

    const savedTheme =
        localStorage.getItem("zira_theme") || "light";

    document.documentElement.setAttribute(
        "data-theme",
        savedTheme
    );

    const themeToggle =
        document.getElementById("themeToggle");

    if (!themeToggle) return;

    themeToggle.innerHTML =
        savedTheme === "dark"
            ? "☀️"
            : "🌙";

    themeToggle.addEventListener("click", () => {

        const currentTheme =
            document.documentElement.getAttribute("data-theme");

        const newTheme =
            currentTheme === "dark"
                ? "light"
                : "dark";

        document.documentElement.setAttribute(
            "data-theme",
            newTheme
        );

        localStorage.setItem(
            "zira_theme",
            newTheme
        );

        themeToggle.innerHTML =
            newTheme === "dark"
                ? "☀️"
                : "🌙";
    });
}

function updateThemeIcon(theme) {

    const themeToggle =
        document.getElementById("themeToggle");

    if (!themeToggle) return;

    themeToggle.innerHTML =
        theme === "dark"
            ? "☀️"
            : "🌙";

}

/* ==================================================
   SCROLL ANIMATIONS
================================================== */

function initializeAnimations() {

    const elements =
        document.querySelectorAll(
            ".fade-up, .fade-left, .fade-right"
        );

    const observer =
        new IntersectionObserver(
            entries => {

                entries.forEach(entry => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add(
                            "animate"
                        );

                    }

                });

            },
            {
                threshold: 0.15
            }
        );

    elements.forEach(el =>
        observer.observe(el)
    );

}

/* ==================================================
   STICKY NAVBAR EFFECT
================================================== */

function initializeNavbar() {

    const navbar =
        document.querySelector(".navbar");

    if (!navbar) return;

    window.addEventListener("scroll", () => {

        if (window.scrollY > 50) {

            navbar.classList.add(
                "navbar-scrolled"
            );

        } else {

            navbar.classList.remove(
                "navbar-scrolled"
            );

        }

    });

}

/* ==================================================
   USER DROPDOWN MENU
================================================== */

function initializeDropdowns() {

    const avatar =
        document.querySelector(".user-avatar");

    const menu =
        document.querySelector(".dropdown-menu");

    if (!avatar || !menu) return;

    avatar.addEventListener("click", () => {

        menu.classList.toggle("show");

    });

    document.addEventListener("click", e => {

        if (
            !avatar.contains(e.target) &&
            !menu.contains(e.target)
        ) {

            menu.classList.remove("show");

        }

    });

}

/* ==================================================
   COUNT-UP EFFECT FOR DASHBOARD
================================================== */

function initializeCounters() {

    const counters =
        document.querySelectorAll(
            ".counter"
        );

    counters.forEach(counter => {

        const target =
            parseInt(
                counter.getAttribute("data-target")
            );

        if (!target) return;

        let current = 0;

        const increment =
            Math.ceil(target / 50);

        const timer =
            setInterval(() => {

                current += increment;

                if (current >= target) {

                    current = target;

                    clearInterval(timer);

                }

                counter.innerText = current;

            }, 20);

    });

}

/* ==================================================
   TOAST NOTIFICATION SYSTEM
================================================== */

function showToast(
    message,
    type = "success"
) {

    const existing =
        document.querySelector(".zira-toast");

    if (existing) existing.remove();

    const toast =
        document.createElement("div");

    toast.className =
        `zira-toast ${type}`;

    toast.innerHTML = `
        <span>${message}</span>
    `;

    document.body.appendChild(toast);

    setTimeout(() => {

        toast.classList.add("show");

    }, 100);

    setTimeout(() => {

        toast.classList.remove("show");

        setTimeout(() => {

            toast.remove();

        }, 500);

    }, 3500);

}

window.showToast = showToast;

/* ==================================================
   CART QUANTITY UPDATE
================================================== */

function updateQuantity(
    productId,
    quantity
) {

    quantity = parseInt(quantity);

    if (quantity < 1) {

        quantity = 1;

    }

    window.location.href =
        `cart.php?action=update&id=${productId}&qty=${quantity}`;

}

window.updateQuantity =
    updateQuantity;

/* ==================================================
   IMAGE PREVIEW FOR PROFILE
================================================== */

function previewProfileImage(
    input
) {

    if (
        input.files &&
        input.files[0]
    ) {

        const reader =
            new FileReader();

        reader.onload = e => {

            const image =
                document.querySelector(
                    ".big-avatar"
                );

            if (image) {

                image.src =
                    e.target.result;

            }

        };

        reader.readAsDataURL(
            input.files[0]
        );

    }

}

window.previewProfileImage =
    previewProfileImage;

/* ==================================================
   TOOLTIPS
================================================== */

function initializeTooltips() {

    const elements =
        document.querySelectorAll(
            "[data-tooltip]"
        );

    elements.forEach(element => {

        element.addEventListener(
            "mouseenter",
            () => {

                const tooltip =
                    document.createElement(
                        "div"
                    );

                tooltip.className =
                    "zira-tooltip";

                tooltip.innerText =
                    element.dataset.tooltip;

                document.body.appendChild(
                    tooltip
                );

                const rect =
                    element.getBoundingClientRect();

                tooltip.style.left =
                    rect.left + "px";

                tooltip.style.top =
                    rect.top - 40 + "px";

                element.tooltip =
                    tooltip;

            }
        );

        element.addEventListener(
            "mouseleave",
            () => {

                if (
                    element.tooltip
                ) {

                    element.tooltip.remove();

                }

            }
        );

    });

}

/* ==================================================
   SMOOTH SCROLL
================================================== */

document
.querySelectorAll('a[href^="#"]')
.forEach(anchor => {

    anchor.addEventListener(
        "click",
        function(e) {

            e.preventDefault();

            const target =
                document.querySelector(
                    this.getAttribute("href")
                );

            if (target) {

                target.scrollIntoView({
                    behavior: "smooth"
                });

            }

        }
    );

});