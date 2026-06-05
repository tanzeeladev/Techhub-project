// Animate main heading, subtitle, and button on page load
window.addEventListener('DOMContentLoaded', () => {
    const heading = document.querySelector('.apc-primary-hero-heading');
    const subtitle = document.querySelector('.apc-main-content-area p');
    const button = document.querySelector('.apc-call-to-action-button');

    // Split heading text into lines
    const lines = heading.innerHTML.split('<br>');
    heading.innerHTML = '';

    // Create span elements for each line
    lines.forEach((line, index) => {
        const span = document.createElement('span');
        span.style.display = 'block';
        span.style.opacity = '0';
        span.style.transform = 'translateY(30px)';
        span.style.transition = 'all 0.8s ease-out';
        span.innerHTML = line.trim();
        heading.appendChild(span);

        // Animate each line with delay
        setTimeout(() => {
            span.style.opacity = '1';
            span.style.transform = 'translateY(0)';
        }, 300 + (index * 400));
    });

    // Animate subtitle (after heading completes)
    subtitle.style.opacity = '0';
    subtitle.style.transform = 'translateY(20px)';
    subtitle.style.transition = 'all 0.8s ease-out';

    setTimeout(() => {
        subtitle.style.opacity = '1';
        subtitle.style.transform = 'translateY(0)';
    }, 1400);

    // Animate button (after subtitle)
    button.style.opacity = '0';
    button.style.transform = 'translateY(20px)';
    button.style.transition = 'all 0.8s ease-out';

    setTimeout(() => {
        button.style.opacity = '1';
        button.style.transform = 'translateY(0)';
    }, 1900);
});

// Observer setup for scroll animations
const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('apc-element-visible-state');
        }
    });
}, {
    threshold: 0.1
});

// Observe all hidden elements
const hiddenElements = document.querySelectorAll('.apc-element-hidden-state');
hiddenElements.forEach((el) => observer.observe(el));