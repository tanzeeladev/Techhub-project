// Intersection Observer for text animation
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('tech-animate-in');
        }
    });
}, {
    threshold: 0.1
});

// Observe the h1 element
const heading = document.querySelector('.tech-heading');
const button = document.querySelector('.tech-cta-button');

observer.observe(heading);
observer.observe(button);