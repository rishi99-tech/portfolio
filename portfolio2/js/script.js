// script.js

// Typewriter Effect
document.addEventListener("DOMContentLoaded", () => {
    const roles = ROLES_FROM_DB.split(",");

    const target = document.getElementById("typewriter");
    let roleIndex = 0;
    let charIndex = 0;
    let isDeleting = false;

    const typingSpeed = 90;
    const deletingSpeed = 55;
    const delayBetweenRoles = 1400;

    function type() {
        const current = roles[roleIndex];
        if (!isDeleting) {
            // Typing
            target.textContent = current.slice(0, ++charIndex);
            if (charIndex === current.length) {
                isDeleting = true;
                setTimeout(type, delayBetweenRoles);
            } else {
                setTimeout(type, typingSpeed);
            }
        } else {
            // Deleting
            target.textContent = current.slice(0, --charIndex);
            if (charIndex === 0) {
                isDeleting = false;
                roleIndex = (roleIndex + 1) % roles.length;
                setTimeout(type, typingSpeed);
            } else {
                setTimeout(type, deletingSpeed);
            }
        }
    }

    if (target) {
        type();
    }

    // Navbar Scroll Logic
    const navbar = document.querySelector(".navbar");
    const heroSection = document.getElementById("home");
    const navLinks = document.querySelectorAll(".navbar-nav .nav-link");

    function updateNavbarOnScroll() {
        if (window.scrollY > 10) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }

        // Active link highlighting
        const fromTop = window.scrollY + navbar.offsetHeight + 10;
        navLinks.forEach((link) => {
            const sectionId = link.getAttribute("href");
            if (!sectionId || !sectionId.startsWith("#")) return;
            const section = document.querySelector(sectionId);
            if (!section) return;

            const sectionTop = section.offsetTop;
            const sectionBottom = sectionTop + section.offsetHeight;

            if (fromTop >= sectionTop && fromTop < sectionBottom) {
                navLinks.forEach((l) => l.classList.remove("active"));
                link.classList.add("active");
            }
        });
    }

    window.addEventListener("scroll", updateNavbarOnScroll);
    updateNavbarOnScroll();

    // Smooth scroll for internal links (for browsers that don't fully support CSS smooth scroll)
    navLinks.forEach((link) => {
        link.addEventListener("click", (e) => {
            const targetId = link.getAttribute("href");
            if (targetId && targetId.startsWith("#")) {
                const section = document.querySelector(targetId);
                if (section) {
                    e.preventDefault();
                    const top = section.offsetTop - (navbar.offsetHeight - 4);
                    window.scrollTo({
                        top,
                        behavior: "smooth",
                    });
                }
            }
        });
    });

    // Year in footer
    const yearSpan = document.getElementById("year");
    if (yearSpan) {
        yearSpan.textContent = new Date().getFullYear();
    }

    // AOS Initialization
    AOS.init({
        offset: 70,
        duration: 800,
        easing: "ease-out-cubic",
        once: true,
        mirror: false,
    });
});