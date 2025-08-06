export default {
    init() {
        // Account Indicator feature initialization
        console.log('Gold Cart: Account Indicator initialized');
        
        // Add animation to status indicator
        this.animateIndicator();
    },
    
    animateIndicator() {
        const indicator = document.querySelector('.indgc-status-indicator');
        
        if (indicator) {
            // Add fade-in animation
            indicator.style.opacity = '0';
            indicator.style.transform = 'translateY(-10px)';
            indicator.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            
            // Trigger animation after a brief delay
            setTimeout(() => {
                indicator.style.opacity = '1';
                indicator.style.transform = 'translateY(0)';
            }, 100);
            
            // Add hover effect to premium indicator
            if (indicator.classList.contains('indgc-status-premium')) {
                const icon = indicator.querySelector('.indgc-status-icon');
                if (icon) {
                    indicator.addEventListener('mouseenter', () => {
                        icon.style.transform = 'rotate(360deg)';
                        icon.style.transition = 'transform 0.5s ease';
                    });
                    
                    indicator.addEventListener('mouseleave', () => {
                        icon.style.transform = 'rotate(0deg)';
                    });
                }
            }
        }
    }
};