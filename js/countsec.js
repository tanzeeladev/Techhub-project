const heroCounters = document.querySelectorAll('.hero-counter-animated');

const observerOptions = {
    threshold: 0.1, // 10% visible hone par trigger hoga
    rootMargin: '0px'
};

const counterObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const counter = entry.target;
            counter.innerText = '0';

            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const increment = target / 100;

                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(updateCount, 30);
                } else {
                    counter.innerText = target;
                }
            };

            updateCount();

            // Ek baar animate hone ke baad observe karna band kar do
            observer.unobserve(counter);
        }
    });
}, observerOptions);

// Har counter ko observe karo
heroCounters.forEach(counter => {
    counterObserver.observe(counter);
});