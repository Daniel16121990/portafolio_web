// Typing Effect
const typingText = document.getElementById('typing-text');
const phrases = [
    'INFORMÁTICO INDUSTRIAL',
    'DESARROLLADOR WEB',
    'ENTUSIASTA DE ARDUINO',
    'EXPERTO EN SEGURIDAD'
];
let phraseIndex = 0;
let charIndex = 0;
let isDeleting = false;
let typeSpeed = 100;

function type() {
    if (!typingText) return;
    const currentPhrase = phrases[phraseIndex];

    if (isDeleting) {
        typingText.textContent = currentPhrase.substring(0, charIndex - 1);
        charIndex--;
        typeSpeed = 50;
    } else {
        typingText.textContent = currentPhrase.substring(0, charIndex + 1);
        charIndex++;
        typeSpeed = 100;
    }

    if (!isDeleting && charIndex === currentPhrase.length) {
        isDeleting = true;
        typeSpeed = 2000; // Pause at end
    } else if (isDeleting && charIndex === 0) {
        isDeleting = false;
        phraseIndex = (phraseIndex + 1) % phrases.length;
        typeSpeed = 500; // Pause before new phrase
    }

    setTimeout(type, typeSpeed);
}

document.addEventListener('DOMContentLoaded', () => {
    type();
    initMatrixEffect();
    initSkillsChart();
    initMouseTrail();
    initMobileMenu();
    initScrollAnimations();
});

// Mobile Menu Logic
function initMobileMenu() {
    const menuBtn = document.getElementById('mobile-menu-btn');
    const closeBtn = document.getElementById('close-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileLinks = document.querySelectorAll('.mobile-link');

    console.log('Initializing Mobile Menu', { menuBtn, closeBtn, mobileMenu });

    function toggleMenu() {
        console.log('Toggling Menu');
        if (mobileMenu) {
            // Toggle Tailwind classes for translation
            if (mobileMenu.classList.contains('translate-x-full')) {
                mobileMenu.classList.remove('translate-x-full');
                mobileMenu.classList.add('translate-x-0');
            } else {
                mobileMenu.classList.add('translate-x-full');
                mobileMenu.classList.remove('translate-x-0');
            }
            document.body.classList.toggle('overflow-hidden');
        }
    }

    if (menuBtn) {
        menuBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            toggleMenu();
        });
    } else {
        console.error('Mobile menu button not found');
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            toggleMenu();
        });
    }

    mobileLinks.forEach(link => {
        link.addEventListener('click', toggleMenu);
    });
}

// GSAP Scroll Animations
function initScrollAnimations() {
    gsap.registerPlugin(ScrollTrigger);

    // Hero Section
    gsap.from('#home h1', {
        duration: 1,
        y: 50,
        opacity: 0,
        ease: 'power3.out',
        delay: 0.5
    });

    // Section Headers
    gsap.utils.toArray('section h2').forEach(header => {
        gsap.from(header, {
            scrollTrigger: {
                trigger: header,
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            x: -50,
            opacity: 0,
            duration: 0.8
        });
    });

    // About Content
    gsap.from('#about .grid > div', {
        scrollTrigger: {
            trigger: '#about',
            start: 'top 70%'
        },
        y: 50,
        opacity: 0,
        stagger: 0.2,
        duration: 0.8
    });

    // Skills Items - DISABLED: Causing visibility issues
    // gsap.from('#skills .grid > div', {
    //     scrollTrigger: {
    //         trigger: '#skills',
    //         start: 'top 75%',
    //         once: true
    //     },
    //     scale: 0.8,
    //     opacity: 0,
    //     stagger: 0.1,
    //     duration: 0.5,
    //     ease: 'back.out(1.7)'
    // });

    // Projects - DISABLED: Causing visibility issues
    // gsap.from('#projects .group', {
    //     scrollTrigger: {
    //         trigger: '#projects',
    //         start: 'top 70%',
    //         once: true
    //     },
    //     y: 50,
    //     opacity: 0,
    //     stagger: 0.2,
    //     duration: 0.8
    // });

    // FORCE VISIBILITY: Explicitly set opacity to 1 for skills and projects
    setTimeout(() => {
        const skillItems = document.querySelectorAll('#skills .grid > div');
        const projectItems = document.querySelectorAll('#projects .group');

        skillItems.forEach(item => {
            item.style.opacity = '1';
            item.style.transform = 'none';
        });

        projectItems.forEach(item => {
            item.style.opacity = '1';
            item.style.transform = 'none';
        });

        console.log('Forced visibility for', skillItems.length, 'skills and', projectItems.length, 'projects');
    }, 100);

    // Experience

    gsap.from('#experience .relative > div', {
        scrollTrigger: {
            trigger: '#experience',
            start: 'top 75%'
        },
        x: -30,
        opacity: 0,
        stagger: 0.3,
        duration: 0.8
    });
}

// Matrix/Binary Rain Effect
function initMatrixEffect() {
    const canvas = document.getElementById('bgCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    let width = canvas.width = window.innerWidth;
    let height = canvas.height = window.innerHeight;

    const columns = Math.floor(width / 20);
    const drops = [];
    const chars = '01'; // Binary rain

    for (let i = 0; i < columns; i++) {
        drops[i] = 1;
    }

    let mouseX = 0;
    let mouseY = 0;

    document.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;
    });

    function draw() {
        ctx.fillStyle = 'rgba(5, 5, 5, 0.05)'; // Fade effect
        ctx.fillRect(0, 0, width, height);

        ctx.font = '15px monospace';

        for (let i = 0; i < drops.length; i++) {
            const text = chars.charAt(Math.floor(Math.random() * chars.length));

            // Interaction with mouse
            const x = i * 20;
            const y = drops[i] * 20;
            const dist = Math.hypot(x - mouseX, y - mouseY);

            if (dist < 100) {
                ctx.fillStyle = '#00f3ff'; // Cyan near mouse
                ctx.shadowBlur = 15;
                ctx.shadowColor = '#00f3ff';
            } else {
                ctx.fillStyle = '#00ff41'; // Green otherwise
                ctx.shadowBlur = 0;
            }

            ctx.fillText(text, x, y);

            if (drops[i] * 20 > height && Math.random() > 0.975) {
                drops[i] = 0;
            }
            drops[i]++;
        }
    }

    setInterval(draw, 33);

    window.addEventListener('resize', () => {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
    });
}

// Skills Chart
function initSkillsChart() {
    const ctx = document.getElementById('skillsChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'radar',
        data: {
            labels: ['PHP', 'JavaScript', 'Arduino', 'MySQL', 'VB.NET', 'HTML/CSS'],
            datasets: [{
                label: 'Nivel de Habilidad',
                data: [90, 85, 95, 88, 80, 92],
                backgroundColor: 'rgba(0, 255, 65, 0.2)',
                borderColor: '#00ff41',
                pointBackgroundColor: '#00ff41',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: '#00ff41'
            }]
        },
        options: {
            scales: {
                r: {
                    angleLines: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    },
                    pointLabels: {
                        color: '#00f3ff',
                        font: {
                            family: '"Orbitron", sans-serif',
                            size: 12
                        }
                    },
                    ticks: {
                        display: false,
                        backdropColor: 'transparent'
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
}

// Custom Cursor & Mouse Trail Effect
function initMouseTrail() {
    // Check if device has a mouse/pointer
    const isTouchDevice = ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);

    if (isTouchDevice) {
        console.log('Touch device detected, disabling custom cursor');
        return;
    }

    document.body.classList.add('custom-cursor-active');

    // Create cursor elements
    const cursor = document.createElement('div');
    cursor.className = 'custom-cursor';
    document.body.appendChild(cursor);

    const dot = document.createElement('div');
    dot.className = 'cursor-dot';
    document.body.appendChild(dot);

    let mouseX = window.innerWidth / 2;
    let mouseY = window.innerHeight / 2;
    let cursorX = mouseX;
    let cursorY = mouseY;
    let dotX = mouseX;
    let dotY = mouseY;

    document.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;

        // Ensure cursor is visible when moving
        cursor.style.opacity = '1';
        dot.style.opacity = '1';
    });

    // Hide cursor when leaving window
    document.addEventListener('mouseout', () => {
        cursor.style.opacity = '0';
        dot.style.opacity = '0';
    });

    document.addEventListener('mouseover', () => {
        cursor.style.opacity = '1';
        dot.style.opacity = '1';
    });

    // Hover effect for links and buttons
    const interactiveElements = document.querySelectorAll('a, button, .group, input, textarea');
    interactiveElements.forEach(el => {
        el.addEventListener('mouseenter', () => cursor.classList.add('hovered'));
        el.addEventListener('mouseleave', () => cursor.classList.remove('hovered'));
    });

    function animate() {
        // Smooth follow for outer ring
        cursorX += (mouseX - cursorX) * 0.15;
        cursorY += (mouseY - cursorY) * 0.15;

        // Faster follow for inner dot
        dotX += (mouseX - dotX) * 0.5;
        dotY += (mouseY - dotY) * 0.5;

        cursor.style.left = `${cursorX}px`;
        cursor.style.top = `${cursorY}px`;

        dot.style.left = `${dotX}px`;
        dot.style.top = `${dotY}px`;

        requestAnimationFrame(animate);
    }

    animate();
}
