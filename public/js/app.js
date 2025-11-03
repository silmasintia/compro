function confirmLogout() {
    Swal.fire({
        title: "Are you sure?",
        text: "You will be logged out of your account.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, logout!",
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById("logout-form").submit();
        }
    });
}

AOS.init({
    duration: 800,
    once: true,
    offset: 50,
    disable: window.innerWidth < 768,
    throttleDelay: 99,
    debounceDelay: 50,
});

const themeToggle = document.getElementById("theme-toggle");
const themeIcon = document.getElementById("theme-icon");
const body = document.body;

const currentTheme = localStorage.getItem("theme") || "light";
body.setAttribute("data-theme", currentTheme);
updateThemeIcon(currentTheme);

if (themeToggle) {
    themeToggle.addEventListener("click", () => {
        const currentTheme = body.getAttribute("data-theme");
        const newTheme = currentTheme === "light" ? "dark" : "light";
        body.setAttribute("data-theme", newTheme);
        localStorage.setItem("theme", newTheme);
        updateThemeIcon(newTheme);
        body.style.transition = "all 0.3s ease";
    });
}

function updateThemeIcon(theme) {
    if (theme === "dark") {
        themeIcon.className = "bi bi-sun-fill";
    } else {
        themeIcon.className = "bi bi-moon-stars-fill";
    }
}

document.addEventListener("DOMContentLoaded", function () {
    const navbarToggler = document.querySelector(".navbar-toggler");
    const navbarCollapse = document.getElementById("navbarNav");

    if (navbarCollapse) {
        const bsCollapse = new bootstrap.Collapse(navbarCollapse, {
            toggle: false,
        });

        const navLinks = navbarCollapse.querySelectorAll(".nav-link");
        navLinks.forEach((link) => {
            link.addEventListener("click", () => {
                if (navbarCollapse.classList.contains("show")) {
                    bsCollapse.hide();
                }
            });
        });

        document.addEventListener("click", function (event) {
            const isClickInside =
                navbarCollapse.contains(event.target) ||
                navbarToggler.contains(event.target);
            if (!isClickInside && navbarCollapse.classList.contains("show")) {
                bsCollapse.hide();
            }
        });
    }

    const heroCarousel = document.getElementById("heroCarousel");
    if (heroCarousel) {
        const carousel = new bootstrap.Carousel(heroCarousel, {
            interval: 5000,
            wrap: true,
            keyboard: true,
            touch: true,
        });

        heroCarousel.addEventListener("mouseenter", function () {
            carousel.pause();
        });

        heroCarousel.addEventListener("mouseleave", function () {
            carousel.cycle();
        });

        heroCarousel.addEventListener("slide.bs.carousel", function (event) {
            const nextItem = event.relatedTarget;
            if (nextItem) {
                const content = nextItem.querySelector(".hero-content");
                if (content) {
                    const description =
                        content.querySelector(".hero-description");
                    if (description) {
                        description.style.fontSize = "1.3rem";
                        description.style.color =
                            "var(--hero-description-color)";
                        description.style.lineHeight = "1.7";
                        description.style.marginBottom = "2.5rem";
                        description.style.fontWeight = "400";
                    }
                }
            }
        });

        document.querySelectorAll(".hero-description").forEach((desc) => {
            desc.style.fontSize = "1.3rem";
            desc.style.color = "var(--hero-description-color)";
            desc.style.lineHeight = "1.7";
            desc.style.marginBottom = "2.5rem";
            desc.style.fontWeight = "400";
        });
    }

    const testimonialItems = document.querySelectorAll(".testimonial-item");
    const dots = document.querySelectorAll(".dot");
    const prevBtn = document.getElementById("prev-testimonial");
    const nextBtn = document.getElementById("next-testimonial");

    if (testimonialItems.length > 0) {
        let currentIndex = 0;
        let itemsPerPage = 3;

        function calculateItemsPerPage() {
            if (window.innerWidth >= 992) {
                return 3;
            } else if (window.innerWidth >= 768) {
                return 2;
            } else {
                return 1;
            }
        }

        function updateTotalPages() {
            itemsPerPage = calculateItemsPerPage();
            return Math.ceil(testimonialItems.length / itemsPerPage);
        }

        function showTestimonials() {
            const totalPages = updateTotalPages();

            testimonialItems.forEach((item, index) => {
                if (
                    index >= currentIndex * itemsPerPage &&
                    index < (currentIndex + 1) * itemsPerPage
                ) {
                    item.style.display = "block";
                } else {
                    item.style.display = "none";
                }
            });

            if (dots.length > 0) {
                dots.forEach((dot, index) => {
                    if (index === currentIndex) {
                        dot.classList.add("active");
                    } else {
                        dot.classList.remove("active");
                    }

                    if (index < totalPages) {
                        dot.style.display = "block";
                    } else {
                        dot.style.display = "none";
                    }
                });
            }

            if (prevBtn) prevBtn.disabled = currentIndex === 0;
            if (nextBtn) nextBtn.disabled = currentIndex >= totalPages - 1;
        }

        showTestimonials();

        if (prevBtn) {
            prevBtn.addEventListener("click", function () {
                if (currentIndex > 0) {
                    currentIndex--;
                    showTestimonials();
                }
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener("click", function () {
                const totalPages = updateTotalPages();
                if (currentIndex < totalPages - 1) {
                    currentIndex++;
                    showTestimonials();
                }
            });
        }

        dots.forEach((dot, index) => {
            dot.addEventListener("click", function () {
                currentIndex = index;
                showTestimonials();
            });
        });

        let resizeTimer;
        window.addEventListener("resize", function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                currentIndex = 0;
                showTestimonials();
            }, 250);
        });
    }

    const ratings = document.querySelectorAll(".testimonial-rating");
    ratings.forEach((rating) => {
        const stars = rating.querySelectorAll("i");
        stars.forEach((star, index) => {
            setTimeout(() => {
                star.style.transform = "scale(1.2)";
                setTimeout(() => {
                    star.style.transform = "scale(1)";
                }, 200);
            }, index * 100);

            star.addEventListener("mouseenter", function () {
                stars.forEach((s, i) => {
                    if (i <= index) {
                        s.style.transform = "scale(1.2)";
                    } else {
                        s.style.transform = "scale(1)";
                    }
                });
            });

            star.addEventListener("mouseleave", function () {
                stars.forEach((s) => {
                    s.style.transform = "scale(1)";
                });
            });
        });
    });

    const faqItems = document.querySelectorAll(".faq-item");

    if (faqItems.length > 0) {
        faqItems.forEach((item) => {
            const question = item.querySelector(".faq-question");
            const answer = item.querySelector(".faq-answer");

            question.addEventListener("click", () => {

                faqItems.forEach((otherItem) => {
                    const otherAnswer = otherItem.querySelector(".faq-answer");
                    if (otherItem !== item) {
                        otherItem.classList.remove("active");
                        otherAnswer.style.maxHeight = null;
                    }
                });

                item.classList.toggle("active");

                if (item.classList.contains("active")) {
                    answer.style.maxHeight = answer.scrollHeight + "px";
                } else {
                    answer.style.maxHeight = null;
                }
            });
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute("href"));
            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 80,
                    behavior: "smooth",
                });
            }
        });
    });

    const formInputs = document.querySelectorAll(".form-input");

    if (formInputs.length > 0) {
        formInputs.forEach((input) => {
            input.addEventListener("blur", function () {
                if (this.value.trim() === "") {
                    this.classList.add("error");
                } else {
                    this.classList.remove("error");
                }
            });

            input.addEventListener("input", function () {
                if (
                    this.classList.contains("error") &&
                    this.value.trim() !== ""
                ) {
                    this.classList.remove("error");
                }
            });
        });
    }

    const heavySections = document.querySelectorAll("#solutions, #contact");
    const sectionObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("loaded");
                    sectionObserver.unobserve(entry.target);
                }
            });
        },
        {
            rootMargin: "200px",
        }
    );

    heavySections.forEach((section) => {
        section.classList.add("lazy-section");
        sectionObserver.observe(section);
    });

    const aosElements = document.querySelectorAll("[data-aos]");
    const aosObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("aos-animate");
                    aosObserver.unobserve(entry.target);
                }
            });
        },
        { rootMargin: "50px" }
    );

    aosElements.forEach((el) => aosObserver.observe(el));
});

function throttle(func, limit) {
    let inThrottle;
    return function () {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => (inThrottle = false), limit);
        }
    };
}

const sections = document.querySelectorAll("section[id]");
const navLinks = document.querySelectorAll(".navbar-nav .nav-link");

const updateActiveNav = throttle(() => {
    let current = "";
    const scrollPosition = window.scrollY + 100;

    sections.forEach((section) => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;

        if (
            scrollPosition >= sectionTop &&
            scrollPosition < sectionTop + sectionHeight
        ) {
            current = section.getAttribute("id");
        }
    });

    navLinks.forEach((link) => {
        link.classList.remove("active");
        if (current && link.getAttribute("href").includes(`#${current}`)) {
            link.classList.add("active");
        }
    });
}, 100);

window.addEventListener("scroll", updateActiveNav);

function confirmDelete(event, id) {
    event.preventDefault();
    const btn = document.querySelector(`#deleteForm${id} .btn-delete`);
    const type = btn.dataset.type || "item";

    Swal.fire({
        title: "Are you sure?",
        text: `This action cannot be undone. The ${type} will be permanently deleted.`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!",
    }).then((result) => {
        if (result.isConfirmed) {
            btn.dataset.originalContent = btn.innerHTML;

            btn.innerHTML = `
                <span class="spinner-border spinner-border-sm mr-1" role="status" aria-hidden="true"></span>
            `;
            btn.disabled = true;

            document.getElementById("deleteForm" + id).submit();
        }
    });
}
