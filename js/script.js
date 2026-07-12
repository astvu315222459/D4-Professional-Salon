/**
 * File: js/script.js
 * Description: General site-wide JavaScript - mobile nav toggle and
 *              fade-up scroll animations. Used on all public pages.
 */

document.addEventListener('DOMContentLoaded', function () {

    // ---------------- Mobile Navigation Toggle ----------------
    var navToggle = document.getElementById('navToggle');
    var navLinks = document.getElementById('navLinks');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', function () {
            navLinks.classList.toggle('open');
        });

        // Close menu when a link is clicked (mobile UX)
        var links = navLinks.querySelectorAll('a');
        links.forEach(function (link) {
            link.addEventListener('click', function () {
                navLinks.classList.remove('open');
            });
        });
    }

    // ---------------- Fade-Up Animation On Scroll ----------------
    var fadeElements = document.querySelectorAll('.fade-up');

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });

        fadeElements.forEach(function (el) {
            observer.observe(el);
        });
    } else {
        // Fallback for very old browsers
        fadeElements.forEach(function (el) {
            el.classList.add('show');
        });
    }

    // ---------------- Sticky Header Shadow On Scroll ----------------
    var header = document.querySelector('.site-header');
    if (header) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 10) {
                header.style.boxShadow = '0 4px 20px rgba(0,0,0,0.4)';
            } else {
                header.style.boxShadow = '0 2px 15px rgba(0,0,0,0.3)';
            }
        });
    }

});
