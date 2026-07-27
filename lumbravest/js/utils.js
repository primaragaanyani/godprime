/**
 * ===================================
 * UTILITY FUNCTIONS
 * ===================================
 */

// Debounce function for performance
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Throttle function for scroll events
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// Clamp number between min and max
function clamp(num, min, max) {
    return Math.min(Math.max(num, min), max);
}

// Linear interpolation
function lerp(start, end, t) {
    return start + (end - start) * t;
}

// Map value from one range to another
function map(value, x1, y1, x2, y2) {
    return (value - x1) * (y2 - x2) / (y1 - x1) + x2;
}

// Random number in range
function random(min, max) {
    return Math.random() * (max - min) + min;
}

// Random integer in range
function randomInt(min, max) {
    return Math.floor(random(min, max));
}

// Check if element is in viewport
function isInViewport(element, offset = 0) {
    const rect = element.getBoundingClientRect();
    return (
        rect.top <= (window.innerHeight || document.documentElement.clientHeight) - offset &&
        rect.bottom >= 0
    );
}

// Get scroll percentage
function getScrollPercentage() {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    return scrollTop / docHeight;
}

// Format large numbers with K, M, B suffixes
function formatNumber(num) {
    if (num >= 1e9) {
        return (num / 1e9).toFixed(1) + 'B';
    }
    if (num >= 1e6) {
        return (num / 1e6).toFixed(1) + 'M';
    }
    if (num >= 1e3) {
        return (num / 1e3).toFixed(0) + 'K';
    }
    return num.toString();
}

// Format currency (IDR)
function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(amount);
}

// Smooth scroll to element
function smoothScrollTo(element, duration = 800) {
    const targetPosition = element.getBoundingClientRect().top + window.scrollY;
    const startPosition = window.scrollY;
    const distance = targetPosition - startPosition;
    let startTime = null;

    function animation(currentTime) {
        if (startTime === null) startTime = currentTime;
        const timeElapsed = currentTime - startTime;
        const run = ease(timeElapsed, startPosition, distance, duration);
        window.scrollTo(0, run);
        if (timeElapsed < duration) requestAnimationFrame(animation);
    }

    function ease(t, b, c, d) {
        t /= d / 2;
        if (t < 1) return c / 2 * t * t + b;
        t--;
        return -c / 2 * (t * (t - 2) - 1) + b;
    }

    requestAnimationFrame(animation);
}

// Add class when element is in view
function addClassOnView(elements, className, observerOptions = {}) {
    const defaultOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const options = { ...defaultOptions, ...observerOptions };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add(className);
                observer.unobserve(entry.target);
            }
        });
    }, options);

    elements.forEach(el => observer.observe(el));
}

// Counter animation
function animateCounter(element, target, duration = 2000) {
    const start = 0;
    const change = target - start;
    const increment = change / (duration / 16);
    let current = start;
    let startTime = null;

    function animate(currentTime) {
        if (!startTime) startTime = currentTime;
        const timeElapsed = currentTime - startTime;
        
        if (timeElapsed < duration) {
            current += increment;
            if (current > target) current = target;
            
            if (target >= 1e9) {
                element.textContent = formatNumber(current);
            } else {
                element.textContent = Math.floor(current).toLocaleString('id-ID');
            }
            
            requestAnimationFrame(animate);
        } else {
            if (target >= 1e9) {
                element.textContent = formatNumber(target);
            } else {
                element.textContent = target.toLocaleString('id-ID');
            }
        }
    }

    requestAnimationFrame(animate);
}

// Parse query params
function getQueryParam(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

// Local storage wrapper
const storage = {
    get(key, defaultValue = null) {
        try {
            const item = localStorage.getItem(key);
            return item ? JSON.parse(item) : defaultValue;
        } catch (e) {
            console.error('Error reading from localStorage:', e);
            return defaultValue;
        }
    },
    
    set(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
            return true;
        } catch (e) {
            console.error('Error writing to localStorage:', e);
            return false;
        }
    },
    
    remove(key) {
        try {
            localStorage.removeItem(key);
            return true;
        } catch (e) {
            console.error('Error removing from localStorage:', e);
            return false;
        }
    }
};

// Detect device type
const DeviceType = {
    isMobile: /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent),
    isTablet: /iPad|Android(?!.*Mobile)/i.test(navigator.userAgent),
    isDesktop: !/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent),
    
    isTouch: 'ontouchstart' in window || navigator.maxTouchPoints > 0,
    
    prefersReducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
    
    prefersDarkMode: window.matchMedia('(prefers-color-scheme: dark)').matches
};

// Performance monitoring
const PerformanceMonitor = {
    measures: {},
    
    start(label) {
        this.measures[label] = performance.now();
    },
    
    end(label) {
        if (this.measures[label]) {
            const duration = performance.now() - this.measures[label];
            console.log(`⏱️ ${label}: ${duration.toFixed(2)}ms`);
            delete this.measures[label];
            return duration;
        }
        return 0;
    }
};

export {
    debounce,
    throttle,
    clamp,
    lerp,
    map,
    random,
    randomInt,
    isInViewport,
    getScrollPercentage,
    formatNumber,
    formatCurrency,
    smoothScrollTo,
    addClassOnView,
    animateCounter,
    getQueryParam,
    storage,
    DeviceType,
    PerformanceMonitor
};
