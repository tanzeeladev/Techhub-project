
document.addEventListener('DOMContentLoaded', () => {
    const heading = document.querySelector('.dynamic-title-text');
    const subtitle = document.querySelector('.intro-desc');
    const heroSection = document.querySelector('.content-playground');
    const heroLeft = document.querySelector('.text-column-left');
    const heroRight = document.querySelector('.cards-column-right');
    const bgVideo = document.querySelector('.media-bg');

    // Ensure video plays
    if (bgVideo) {
        bgVideo.play().catch(err => {
            console.log('Video autoplay failed:', err);
        });
    }

    let hasAnimated = false;

    // Show heading and images immediately on page load
    setTimeout(() => {
        heading.classList.add('is-shown');
    }, 100);

    // Rotating words animation
    const words = document.querySelectorAll('.anim-word-rotator .anim-item');
    let currentWordIndex = 0;

    function rotateWords() {
        words[currentWordIndex].classList.remove('current-item');
        currentWordIndex = (currentWordIndex + 1) % words.length;
        words[currentWordIndex].classList.add('current-item');
    }

    setInterval(rotateWords, 2500);

    window.addEventListener('scroll', () => {
        const heroSectionRect = heroSection.getBoundingClientRect();
        const triggerPoint = window.innerHeight * 0.6; // Trigger when section is 60% up the viewport

        // Check if top of hero section is above the trigger point (user is close)
        if (heroSectionRect.top < triggerPoint) {
            if (!hasAnimated) {
                heading.classList.add('state-shifted');
                subtitle.classList.add('is-invisible');
                hasAnimated = true;

                setTimeout(() => {
                    heroLeft.classList.add('is-active');
                    heroRight.classList.add('is-active');

                    // Animate service cards one by one
                    const serviceCards = document.querySelectorAll('.info-box-item');
                    serviceCards.forEach((card, index) => {
                        setTimeout(() => {
                            card.classList.add('fade-in-active');
                        }, index * 300); // 300ms delay between each card
                    });
                }, 100);
            }
        } else {
            // Reset if user scrolls back up significantly
            // We add a buffer (e.g., triggerPoint + 100) to avoid flickering
            if (heroSectionRect.top > triggerPoint + 150 && hasAnimated) {
                heading.classList.remove('state-shifted');
                subtitle.classList.remove('is-invisible');
                heroLeft.classList.remove('is-active');
                heroRight.classList.remove('is-active');

                // Remove reveal class from service cards
                const serviceCards = document.querySelectorAll('.info-box-item');
                serviceCards.forEach(card => {
                    card.classList.remove('fade-in-active');
                });

                hasAnimated = false;
            }
        }
    });
});
