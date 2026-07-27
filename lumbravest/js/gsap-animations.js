/**
 * ===================================
 * GSAP ANIMATIONS
 * ===================================
 */

// Register ScrollTrigger
if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);
}

function initGSAPAnimations() {
    if (typeof gsap === 'undefined') {
        console.log('⚠️ GSAP not loaded, using fallback animations');
        return;
    }
    
    console.log('✅ GSAP Animations Initialized');
    
    // Hero Content Animation
    animateHeroContent();
    
    // Section Reveals
    animateSectionReveals();
    
    // Process Steps Animation
    animateProcessSteps();
    
    // Cards Stagger Animation
    animateCardsStagger();
    
    // Value Chain Stages
    animateValueChainStages();
    
    // Timeline Items
    animateTimelineItems();
}

function animateHeroContent() {
    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
    
    // Animate title lines
    tl.to('.title-line', {
        y: 0,
        opacity: 1,
        duration: 0.8,
        stagger: 0.15
    }, '-=0.5');
    
    // Animate subtitle
    tl.to('.hero-subtitle', {
        y: 0,
        opacity: 1,
        duration: 0.6
    }, '-=0.4');
    
    // Animate CTA group
    tl.to('.hero-cta-group', {
        y: 0,
        opacity: 1,
        duration: 0.6
    }, '-=0.4');
    
    // Animate scroll indicator
    tl.to('.scroll-indicator', {
        opacity: 1,
        duration: 0.5
    }, '-=0.2');
}

function animateSectionReveals() {
    const sections = document.querySelectorAll('section');
    
    sections.forEach(section => {
        gsap.fromTo(section, 
            { 
                opacity: 0,
                y: 50 
            },
            {
                opacity: 1,
                y: 0,
                duration: 1,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: section,
                    start: 'top 80%',
                    toggleActions: 'play none none reverse'
                }
            }
        );
    });
}

function animateProcessSteps() {
    const steps = document.querySelectorAll('.process-step');
    
    gsap.utils.toArray(steps).forEach((step, i) => {
        gsap.to(step, {
            opacity: 1,
            y: 0,
            duration: 0.6,
            delay: i * 0.1,
            scrollTrigger: {
                trigger: step,
                start: 'top 85%',
                toggleActions: 'play none none reverse'
            }
        });
    });
}

function animateCardsStagger() {
    // Reality cards
    gsap.from('.reality-card', {
        opacity: 0,
        y: 50,
        duration: 0.6,
        stagger: 0.1,
        ease: 'power2.out',
        scrollTrigger: {
            trigger: '.reality-grid',
            start: 'top 80%'
        }
    });
    
    // Asset cards
    gsap.from('.asset-card', {
        opacity: 0,
        y: 30,
        duration: 0.5,
        stagger: {
            amount: 0.5,
            grid: [2, 4]
        },
        ease: 'back.out(1.7)',
        scrollTrigger: {
            trigger: '.asset-selector',
            start: 'top 80%'
        }
    });
    
    // Stakeholder cards
    gsap.from('.stakeholder-card', {
        opacity: 0,
        y: 40,
        duration: 0.6,
        stagger: 0.1,
        ease: 'power2.out',
        scrollTrigger: {
            trigger: '.stakeholder-grid',
            start: 'top 80%'
        }
    });
}

function animateValueChainStages() {
    const stages = document.querySelectorAll('.stage');
    
    stages.forEach((stage, i) => {
        gsap.from(stage, {
            opacity: 0,
            x: -50,
            duration: 0.7,
            delay: i * 0.15,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: stage,
                start: 'top 85%',
                toggleActions: 'play none none reverse'
            }
        });
    });
}

function animateTimelineItems() {
    const items = document.querySelectorAll('.timeline-item');
    
    gsap.utils.toArray(items).forEach((item, i) => {
        gsap.from(item, {
            opacity: 0,
            x: -30,
            duration: 0.5,
            delay: i * 0.1,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: item,
                start: 'top 85%',
                toggleActions: 'play none none reverse'
            }
        });
    });
}

// Parallax effect for hero elements
function initParallaxEffects() {
    if (typeof gsap === 'undefined') return;
    
    gsap.to('.hero-content', {
        y: 100,
        opacity: 0.8,
        ease: 'none',
        scrollTrigger: {
            trigger: '#hero',
            start: 'top top',
            end: 'bottom top',
            scrub: true
        }
    });
}

// Initialize parallax
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initParallaxEffects);
} else {
    initParallaxEffects();
}
