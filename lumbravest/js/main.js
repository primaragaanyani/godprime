/**
 * ===================================
 * LUMBRAVEST - MAIN APPLICATION
 * ===================================
 */

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', () => {
    console.log('🌱 Lumbravest Initializing...');
    
    // Initialize all modules
    initLoadingScreen();
    initLenis();
    initNavigation();
    initGSAPAnimations();
    initD3Visualizations();
    initThreeHero();
    initLumiAssistant();
    initAssetSelector();
    initFAQ();
    initCounterAnimations();
    initMobileMenu();
    
    console.log('✅ Lumbravest Ready');
});

// Loading Screen
function initLoadingScreen() {
    const loadingScreen = document.getElementById('loading-screen');
    
    // Hide loading screen after content loads
    window.addEventListener('load', () => {
        setTimeout(() => {
            loadingScreen.classList.add('hidden');
            
            // Trigger hero animations after loading
            setTimeout(() => {
                animateHeroContent();
            }, 500);
        }, 1500);
    });
}

// Navigation Scroll Effect
function initNavigation() {
    const nav = document.getElementById('main-nav');
    const progressBar = document.querySelector('.progress-bar');
    
    function updateNav() {
        const scrollY = window.scrollY;
        
        // Add scrolled class
        if (scrollY > 50) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
        
        // Update progress bar
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = (scrollY / docHeight) * 100;
        progressBar.style.width = `${progress}%`;
    }
    
    // Throttled scroll handler
    let ticking = false;
    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                updateNav();
                ticking = false;
            });
            ticking = true;
        }
    });
    
    // Initial call
    updateNav();
}

// Mobile Menu Toggle
function initMobileMenu() {
    const menuBtn = document.querySelector('.mobile-menu-btn');
    const mobileNav = document.getElementById('mobile-nav');
    const mobileLinks = document.querySelectorAll('.mobile-nav-link');
    
    if (menuBtn && mobileNav) {
        menuBtn.addEventListener('click', () => {
            mobileNav.classList.toggle('active');
            
            // Animate hamburger
            const spans = menuBtn.querySelectorAll('span');
            if (mobileNav.classList.contains('active')) {
                spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                spans[1].style.opacity = '0';
                spans[2].style.transform = 'rotate(-45deg) translate(7px, -6px)';
            } else {
                spans[0].style.transform = '';
                spans[1].style.opacity = '';
                spans[2].style.transform = '';
            }
        });
        
        // Close on link click
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileNav.classList.remove('active');
                const spans = menuBtn.querySelectorAll('span');
                spans[0].style.transform = '';
                spans[1].style.opacity = '';
                spans[2].style.transform = '';
            });
        });
    }
}

// Asset Selector
function initAssetSelector() {
    const assetCards = document.querySelectorAll('.asset-card');
    
    assetCards.forEach(card => {
        card.addEventListener('click', () => {
            // Remove active from all
            assetCards.forEach(c => c.classList.remove('active'));
            
            // Add active to clicked
            card.classList.add('active');
            
            // Get asset type
            const assetType = card.dataset.asset;
            
            // Update LUMI with selection
            if (typeof updateLumiFromSelection === 'function') {
                updateLumiFromSelection(assetType);
            }
            
            // Scroll to next section
            const passportSection = document.getElementById('passport');
            if (passportSection) {
                passportSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}

// FAQ Accordion
function initFAQ() {
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        
        question.addEventListener('click', () => {
            const isActive = item.classList.contains('active');
            
            // Close all
            faqItems.forEach(i => i.classList.remove('active'));
            
            // Open clicked if wasn't active
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });
}

// Counter Animations for Impact Section
function initCounterAnimations() {
    const impactNumbers = document.querySelectorAll('.impact-number');
    
    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const target = parseInt(element.dataset.target);
                
                animateCounter(element, target, 2000);
                observer.unobserve(element);
            }
        });
    }, observerOptions);
    
    impactNumbers.forEach(num => observer.observe(num));
}

// Animate Counter Helper
function animateCounter(element, target, duration) {
    const start = 0;
    const change = target - start;
    const startTime = performance.now();
    
    function update(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        // Ease out quart
        const ease = 1 - Math.pow(1 - progress, 4);
        const current = start + change * ease;
        
        if (target >= 1e9) {
            element.textContent = formatNumberLarge(current);
        } else {
            element.textContent = Math.floor(current).toLocaleString('id-ID');
        }
        
        if (progress < 1) {
            requestAnimationFrame(update);
        } else {
            if (target >= 1e9) {
                element.textContent = formatNumberLarge(target);
            } else {
                element.textContent = target.toLocaleString('id-ID');
            }
        }
    }
    
    requestAnimationFrame(update);
}

function formatNumberLarge(num) {
    if (num >= 1e9) {
        return (num / 1e9).toFixed(1) + 'B';
    }
    if (num >= 1e6) {
        return (num / 1e6).toFixed(0) + 'M';
    }
    if (num >= 1e3) {
        return (num / 1e3).toFixed(0) + 'K';
    }
    return num.toString();
}

// Placeholder functions for other modules
function initGSAPAnimations() {
    if (typeof animateHeroContent === 'undefined') {
        window.animateHeroContent = () => {
            // Fallback animation if GSAP not loaded
            const titleLines = document.querySelectorAll('.title-line');
            const subtitle = document.querySelector('.hero-subtitle');
            const ctaGroup = document.querySelector('.hero-cta-group');
            const scrollIndicator = document.querySelector('.scroll-indicator');
            
            titleLines.forEach((line, i) => {
                setTimeout(() => {
                    line.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                    line.style.opacity = '1';
                    line.style.transform = 'translateY(0)';
                }, i * 150);
            });
            
            setTimeout(() => {
                if (subtitle) {
                    subtitle.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                    subtitle.style.opacity = '1';
                    subtitle.style.transform = 'translateY(0)';
                }
            }, titleLines.length * 150 + 200);
            
            setTimeout(() => {
                if (ctaGroup) {
                    ctaGroup.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                    ctaGroup.style.opacity = '1';
                    ctaGroup.style.transform = 'translateY(0)';
                }
            }, titleLines.length * 150 + 400);
            
            setTimeout(() => {
                if (scrollIndicator) {
                    scrollIndicator.style.transition = 'opacity 0.6s ease';
                    scrollIndicator.style.opacity = '1';
                }
            }, titleLines.length * 150 + 600);
        };
    }
}

function initD3Visualizations() {
    // D3 visualizations initialized in d3-visualizations.js
}

function initThreeHero() {
    // Three.js hero initialized in three-hero.js
}

function initLumiAssistant() {
    // LUMI assistant initialized in lumi-assistant.js
}
