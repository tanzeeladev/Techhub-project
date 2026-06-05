document.addEventListener('DOMContentLoaded', () => {
    const heading = document.querySelector('.gradient-heading');
    const subtitle = document.querySelector('.subtitle');
    const heroSection = document.querySelector('.hero-section');
    const heroLeft = document.querySelector('.hero-left');
    const heroRight = document.querySelector('.hero-right');
    const decoImages = document.querySelectorAll('.deco');

    let hasAnimated = false;
    let firstSectionRevealed = false;

    // Rotating words animation
    const words = document.querySelectorAll('.rotating-words .word');
    let currentWordIndex = 0;

    function rotateWords() {
        words[currentWordIndex].classList.remove('active');
        currentWordIndex = (currentWordIndex + 1) % words.length;
        words[currentWordIndex].classList.add('active');
    }

    // Start rotation after initial page load
    setInterval(rotateWords, 2500);

    window.addEventListener('scroll', () => {
        const scrollY = window.scrollY;
        const windowHeight = window.innerHeight;
        const heroSectionTop = heroSection.offsetTop;
        const firstSection = document.querySelector('.our-services-section');
        const firstSectionTop = firstSection.offsetTop;
        const firstSectionBottom = firstSectionTop + firstSection.offsetHeight;

        // Reveal first section when user approaches it (within 300px)
        if (scrollY + windowHeight > firstSectionTop + 300 && !firstSectionRevealed) {
            heading.classList.add('visible');

            // Animate images one by one with delay
            setTimeout(() => {
                decoImages[0]?.classList.add('animate-in'); // top-left
            }, 300);

            setTimeout(() => {
                decoImages[1]?.classList.add('animate-in'); // bottom-left
            }, 600);

            setTimeout(() => {
                decoImages[2]?.classList.add('animate-in'); // top-right
            }, 900);

            setTimeout(() => {
                decoImages[3]?.classList.add('animate-in'); // bottom-right
            }, 1200);

            firstSectionRevealed = true;
        }

        // Hide first section when scrolling back to top
        if (scrollY < 30 && firstSectionRevealed) {
            heading.classList.remove('visible');
            decoImages.forEach(img => img.classList.remove('animate-in'));
            firstSectionRevealed = false;
        }

        // Calculate scroll progress with better control
        const scrollProgress = scrollY / (heroSectionTop - windowHeight / 2);

        // Check if we should morph or revert
        if (scrollProgress > 1.1) {
            // Scrolling down - morph
            if (!hasAnimated) {
                heading.classList.add('morphed');
                subtitle.classList.add('hidden');
                decoImages.forEach(img => img.classList.add('hidden'));
                hasAnimated = true;

                // Reveal second section content after heading morphs
                setTimeout(() => {
                    heroLeft.classList.add('revealed');
                    heroRight.classList.add('revealed');
                }, 100);
            }
        } else if (scrollProgress < 2.25) {
            // Scrolling up - revert back very slowly
            if (hasAnimated) {
                heading.classList.remove('morphed');
                subtitle.classList.remove('hidden');
                decoImages.forEach(img => img.classList.remove('hidden'));
                heroLeft.classList.remove('revealed');
                heroRight.classList.remove('revealed');
                hasAnimated = false;
            }
        }
    });
});