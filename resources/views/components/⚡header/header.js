// Initialize Alpine.js scroll detection
document.addEventListener('alpine:init', () => {
    // Alpine will automatically handle scroll detection via @scroll.window
});

// Optional: Add scroll event listener for additional custom logic
window.addEventListener('scroll', () => {
    const header = document.querySelector('[x-data*="scrolled"]');
    if (header) {
        const scrolled = window.scrollY > 50;
        // Alpine handles the state update automatically
    }
});