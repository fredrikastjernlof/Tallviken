'use strict';

const track = document.querySelector('.home-puffs__container');
const controls = document.querySelector('.home-puffs__controls');

if (track && controls) {
    const slides = [...track.querySelectorAll('.home-puff')];
    const dotsContainer = controls.querySelector('.home-puffs__dots');

    if (slides.length > 1) {
        controls.hidden = false;

        const dots = slides.map(() => {
            const dot = document.createElement('span');
            dotsContainer.appendChild(dot);
            return dot;
        });

        function getStep() {
            return slides[1].offsetLeft - slides[0].offsetLeft;
        }

        function getCurrentIndex() {
            return Math.round(track.scrollLeft / getStep());
        }

        function navigate(direction) {
            const index = getCurrentIndex();
            const next = (index + direction + slides.length) % slides.length;
            const reducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;

            track.scrollTo({
                left: next * getStep(),
                behavior: reducedMotion ? 'instant' : 'smooth'
            });
        }

        function updateDots() {
            const index = getCurrentIndex();

            dots.forEach((dot, i) => {
                dot.classList.toggle('is-active', i === index);
            });
        }

        controls.querySelector('.puff-prev')
            .addEventListener('click', () => navigate(-1));

        controls.querySelector('.puff-next')
            .addEventListener('click', () => navigate(1));

        track.addEventListener('scroll', updateDots);
        updateDots();
    }
}