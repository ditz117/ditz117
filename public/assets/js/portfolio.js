/**
 * Portfolio Aditya Pratama — Main JavaScript
 * Smooth interactions, animations, and UX
 */

(function () {
    'use strict';

    // ================================================
    // NAVBAR: Scroll effect + Active link highlighting
    // ================================================
    const navbar = document.getElementById('navbar');
    const navLinks = document.querySelectorAll('.navbar__link');
    const mobileLinks = document.querySelectorAll('.navbar__mobile-link');
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');
    const themeToggle = document.getElementById('themeToggle');

    // ================================================
    // HERO ROLE — Typewriter / Cycling Text
    // ================================================
    const typingRoleEl = document.getElementById('typingRole');
    if (typingRoleEl) {
        const roles = [
            'Web Developer',
            'Laravel Developer',
            'Backend Developer',
            'Frontend Developer',
            'Fullstack Developer',
            'PHP Developer',
        ];

        let roleIndex    = 0;
        let charIndex    = 0;
        let isDeleting   = false;
        const typeSpeed  = 80;   // ms per character when typing
        const deleteSpeed = 45;  // ms per character when deleting
        const pauseAfterType   = 1800; // pause after full word typed
        const pauseAfterDelete = 400;  // pause after fully deleted

        function typeRole() {
            const current = roles[roleIndex];

            if (!isDeleting) {
                // Typing forward
                typingRoleEl.textContent = current.substring(0, charIndex + 1);
                charIndex++;

                if (charIndex === current.length) {
                    // Full word typed — pause then start deleting
                    isDeleting = true;
                    setTimeout(typeRole, pauseAfterType);
                    return;
                }
                setTimeout(typeRole, typeSpeed);
            } else {
                // Deleting backward
                typingRoleEl.textContent = current.substring(0, charIndex - 1);
                charIndex--;

                if (charIndex === 0) {
                    // Fully deleted — move to next role
                    isDeleting = false;
                    roleIndex  = (roleIndex + 1) % roles.length;
                    setTimeout(typeRole, pauseAfterDelete);
                    return;
                }
                setTimeout(typeRole, deleteSpeed);
            }
        }

        // Start after a short delay so page loads first
        setTimeout(typeRole, 600);
    }

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            document.body.classList.toggle('light-mode');
            const isLight = document.body.classList.contains('light-mode');
            themeToggle.setAttribute('aria-label', isLight ? 'Ganti ke mode gelap' : 'Ganti ke mode terang');
        });
    }

    // Scroll handler — add 'scrolled' class + update active nav
    function onScroll() {
        // Sticky navbar style
        if (window.scrollY > 40) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }

        // Active nav highlighting based on scroll position
        highlightActiveNav();

        // Scroll reveal
        revealOnScroll();
    }

    function highlightActiveNav() {
        const sections = document.querySelectorAll('section[id]');
        let currentSection = '';

        sections.forEach(section => {
            const sectionTop = section.offsetTop - 120;
            const sectionHeight = section.offsetHeight;
            if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
                currentSection = section.getAttribute('id');
            }
        });

        const allLinks = [...navLinks, ...mobileLinks];
        allLinks.forEach(link => {
            link.classList.remove('active');
            if (link.dataset.section === currentSection) {
                link.classList.add('active');
            }
        });
    }

    window.addEventListener('scroll', onScroll, { passive: true });

    // ================================================
    // HAMBURGER MENU
    // ================================================
    if (hamburger && mobileMenu) {
        hamburger.addEventListener('click', () => {
            const isOpen = hamburger.classList.toggle('open');
            mobileMenu.classList.toggle('open', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';
        });

        // Close menu when a link is clicked
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('open');
                mobileMenu.classList.remove('open');
                document.body.style.overflow = '';
            });
        });

        // Close on backdrop click
        mobileMenu.addEventListener('click', (e) => {
            if (e.target === mobileMenu) {
                hamburger.classList.remove('open');
                mobileMenu.classList.remove('open');
                document.body.style.overflow = '';
            }
        });
    }

    // ================================================
    // SMOOTH SCROLL for anchor links
    // ================================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href').slice(1);
            const target = document.getElementById(targetId);
            if (target) {
                e.preventDefault();
                const navbarHeight = navbar ? navbar.offsetHeight : 80;
                const targetTop = target.getBoundingClientRect().top + window.scrollY - navbarHeight - 16;
                window.scrollTo({ top: targetTop, behavior: 'smooth' });
            }
        });
    });

    // ================================================
    // SCROLL REVEAL
    // ================================================
    const revealElements = document.querySelectorAll('.reveal');

    function revealOnScroll() {
        const windowBottom = window.scrollY + window.innerHeight;
        revealElements.forEach(el => {
            const elTop = el.getBoundingClientRect().top + window.scrollY;
            if (windowBottom > elTop + 60) {
                el.classList.add('revealed');
            }
        });
    }

    // Run once on load
    revealOnScroll();

    // ================================================
    // HERO TEXT TYPING EFFECT (Optional, lightweight)
    // ================================================
    const heroHeadline = document.getElementById('heroHeadline');
    if (heroHeadline) {
        heroHeadline.style.opacity = '0';
        heroHeadline.style.transform = 'translateY(16px)';
        setTimeout(() => {
            heroHeadline.style.transition = 'opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1)';
            heroHeadline.style.opacity = '1';
            heroHeadline.style.transform = 'translateY(0)';
        }, 200);
    }

    // ================================================
    // CONTACT FORM — character counter + submit
    // ================================================
    const messageField = document.getElementById('message');
    const charCounter = document.getElementById('charCounter');
    if (messageField && charCounter) {
        messageField.addEventListener('input', () => {
            charCounter.textContent = messageField.value.length + '/5000';
        });
    }

    // ================================================
    // ACTIVE NAV on page load
    // ================================================
    highlightActiveNav();

    // ================================================
    // YEAR counter animation
    // ================================================
    function animateCounter(el, target, duration, suffix) {
        let start = 0;
        const increment = target / (duration / 16);
        const timer = setInterval(() => {
            start += increment;
            if (start >= target) {
                start = target;
                clearInterval(timer);
            }
            el.textContent = Math.floor(start) + suffix;
        }, 16);
    }

    const counterEls = document.querySelectorAll('[data-counter]');
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.dataset.animated) {
                entry.target.dataset.animated = 'true';
                const target = parseFloat(entry.target.dataset.counter);
                const suffix = entry.target.dataset.suffix || '';
                animateCounter(entry.target, target, 1200, suffix);
            }
        });
    }, { threshold: 0.5 });

    counterEls.forEach(el => counterObserver.observe(el));

    // ================================================
    // AUTO-DISMISS success alert after 5 seconds
    // ================================================
    const successAlert = document.querySelector('.alert-success');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            successAlert.style.opacity = '0';
            successAlert.style.transform = 'translateY(-8px)';
            setTimeout(() => successAlert.remove(), 400);
        }, 5000);

        // Scroll to contact form
        const contactSection = document.getElementById('contact');
        if (contactSection) {
            const navbarHeight = navbar ? navbar.offsetHeight : 80;
            const targetTop = contactSection.getBoundingClientRect().top + window.scrollY - navbarHeight;
            setTimeout(() => window.scrollTo({ top: targetTop, behavior: 'smooth' }), 300);
        }
    }

    // ================================================
    // PROJECT CARD image placeholder gradient
    // ================================================
    document.querySelectorAll('.project-card__image-wrap img').forEach(img => {
        img.addEventListener('error', function () {
            this.style.display = 'none';
            const parent = this.parentElement;
            parent.style.background = 'linear-gradient(135deg, #121215, #18181C)';
        });
    });

    // ================================================
    // PROJECTS — Drag-to-scroll horizontal
    // ================================================
    const projectsScroll = document.querySelector('.projects__scroll-wrapper');
    if (projectsScroll) {
        let isDown = false;
        let startX;
        let scrollLeft;

        projectsScroll.addEventListener('mousedown', (e) => {
            isDown = true;
            projectsScroll.style.cursor = 'grabbing';
            startX = e.pageX - projectsScroll.offsetLeft;
            scrollLeft = projectsScroll.scrollLeft;
        });

        projectsScroll.addEventListener('mouseleave', () => {
            isDown = false;
            projectsScroll.style.cursor = 'grab';
        });

        projectsScroll.addEventListener('mouseup', () => {
            isDown = false;
            projectsScroll.style.cursor = 'grab';
        });

        projectsScroll.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - projectsScroll.offsetLeft;
            const walk = (x - startX) * 1.5;
            projectsScroll.scrollLeft = scrollLeft - walk;
        });

        // Set grab cursor initially
        projectsScroll.style.cursor = 'grab';
    }

})();
