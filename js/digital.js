
        // Observer setup
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                // If the element is intersecting (visible)
                if (entry.isIntersecting) {
                    // Add the unique class 'dmc-show' to trigger CSS animation
                    entry.target.classList.add('dmc-show');
                }
            });
        }, {
            // Threshold 0.1 means trigger when 10% of the item is visible
            threshold: 0.1
        });

        // Select all elements with the unique 'dmc-hidden' class
        const hiddenElements = document.querySelectorAll('.dmc-hidden');

        // Observe them
        hiddenElements.forEach((el) => observer.observe(el));