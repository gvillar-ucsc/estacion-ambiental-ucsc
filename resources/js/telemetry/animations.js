import anime from 'animejs';

export function animateCardEntrance(targetSelector) {
    anime({
        targets: targetSelector,
        opacity: [0, 1],
        scale: [0.98, 1],
        translateY: [6, 0],
        duration: 450,
        easing: 'easeOutQuad',
    });

    if (targetSelector === '#connection-alert-card') {
        anime({
            targets: '#alert-core',
            scale: [1, 1.03, 1],
            duration: 3600,
            easing: 'easeInOutSine',
            loop: true,
        });
    }
}

export function startDecimalBlink() {
    setInterval(() => {
        anime({
            targets: '#refresh-decimal, #refresh-decimal-hum, #refresh-decimal-thom, #refresh-decimal-particles, #refresh-decimal-uv',
            opacity: [1, 0.25, 1],
            duration: 250,
            easing: 'steps(1)',
        });
    }, 1500);
}