document.addEventListener('DOMContentLoaded', function () {
    const creatividad = document.querySelector('.creatividad');

    if (creatividad) {
        creatividad.addEventListener('mouseover', function () {
            if (creatividad.dataset.exploded === 'true') return;

            const particles = [];
            for (let i = 0; i < 30; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                particle.style.setProperty('--x', `${Math.random() * 200 - 100}px`);
                particle.style.setProperty('--y', `${Math.random() * 200 - 100}px`);
                particle.style.backgroundColor = `hsl(${Math.random() * 360}, 100%, 50%)`;
                creatividad.appendChild(particle);
                particles.push(particle);
            }

            particles.forEach(particle => {
                particle.style.animation = 'particleMove 1s forwards';
            });

            setTimeout(() => {
                particles.forEach(particle => {
                    creatividad.removeChild(particle);
                });
                creatividad.dataset.exploded = 'false';
            }, 1000);

            creatividad.dataset.exploded = 'true';
        });

        creatividad.addEventListener('mouseleave', function () {
            creatividad.dataset.exploded = 'false';
        });
    } else {
        console.error('No se encontró el elemento con la clase .creatividad.');
    }
});
