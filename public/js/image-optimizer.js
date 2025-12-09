// Image Optimization Script
class ImageOptimizer {
    constructor() {
        this.init();
    }

    init() {
        // Optimize all images on page load
        this.optimizeImages();
        
        // Add intersection observer for lazy loading
        this.setupLazyLoading();
        
        // Preload critical images
        this.preloadCriticalImages();
    }

    optimizeImages() {
        const images = document.querySelectorAll('img');
        
        images.forEach(img => {
            // Add error handling
            img.addEventListener('error', () => {
                img.src = '/image/sp1.png';
                img.classList.add('image-error');
            });

            // Add loading states
            img.addEventListener('load', () => {
                img.classList.add('image-loaded');
                img.classList.remove('image-loading');
            });

            // Add loading class initially
            if (img.loading === 'lazy') {
                img.classList.add('image-loading');
            }
        });
    }

    setupLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                            observer.unobserve(img);
                        }
                    }
                });
            });

            // Observe all lazy images
            document.querySelectorAll('img[loading="lazy"]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    }

    preloadCriticalImages() {
        // Preload first 3 images immediately
        const criticalImages = document.querySelectorAll('img[loading="lazy"]');
        for (let i = 0; i < Math.min(3, criticalImages.length); i++) {
            const img = criticalImages[i];
            if (img.src) {
                const link = document.createElement('link');
                link.rel = 'preload';
                link.as = 'image';
                link.href = img.src;
                document.head.appendChild(link);
            }
        }
    }

    // Compress image before upload (for admin)
    compressImage(file, maxWidth = 800, quality = 0.8) {
        return new Promise((resolve) => {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            const img = new Image();
            
            img.onload = () => {
                // Calculate new dimensions
                let { width, height } = img;
                if (width > maxWidth) {
                    height = (height * maxWidth) / width;
                    width = maxWidth;
                }
                
                canvas.width = width;
                canvas.height = height;
                
                // Draw and compress
                ctx.drawImage(img, 0, 0, width, height);
                canvas.toBlob(resolve, 'image/jpeg', quality);
            };
            
            img.src = URL.createObjectURL(file);
        });
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new ImageOptimizer();
});

// Export for use in other scripts
window.ImageOptimizer = ImageOptimizer;
