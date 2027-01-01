(function(window) {
    'use strict';

    window.fireConfetti = function(options) {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const settings = Object.assign({
            bursts: 5,
            particlesPerBurst: 80,
            delay: 240,
        }, options || {});

        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d');
        if (!context) return;

        canvas.style.cssText = 'position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:9999';
        document.body.appendChild(canvas);

        const colors = ['#ff3b30', '#ffcc00', '#34c759', '#0a84ff', '#bf5af2', '#ff375f'];
        let particles = [];
        let animationFrame;

        function resize() {
            canvas.width = window.innerWidth * window.devicePixelRatio;
            canvas.height = window.innerHeight * window.devicePixelRatio;
            context.setTransform(window.devicePixelRatio, 0, 0, window.devicePixelRatio, 0, 0);
        }

        function burst() {
            const originX = window.innerWidth * (0.2 + Math.random() * 0.6);
            const originY = window.innerHeight * (0.18 + Math.random() * 0.45);

            for (let i = 0; i < settings.particlesPerBurst; i++) {
                const angle = Math.random() * Math.PI * 2;
                const speed = 2 + Math.random() * 6;
                particles.push({
                    x: originX,
                    y: originY,
                    vx: Math.cos(angle) * speed,
                    vy: Math.sin(angle) * speed,
                    gravity: 0.055 + Math.random() * 0.035,
                    friction: 0.975,
                    alpha: 1,
                    decay: 0.012 + Math.random() * 0.012,
                    color: colors[Math.floor(Math.random() * colors.length)],
                    size: 2 + Math.random() * 2.5,
                });
            }
        }

        function animate() {
            context.clearRect(0, 0, window.innerWidth, window.innerHeight);
            context.globalCompositeOperation = 'lighter';

            particles.forEach(function(particle) {
                particle.vx *= particle.friction;
                particle.vy *= particle.friction;
                particle.vy += particle.gravity;
                particle.x += particle.vx;
                particle.y += particle.vy;
                particle.alpha -= particle.decay;

                context.globalAlpha = Math.max(particle.alpha, 0);
                context.fillStyle = particle.color;
                context.beginPath();
                context.arc(particle.x, particle.y, particle.size, 0, Math.PI * 2);
                context.fill();
            });

            particles = particles.filter(function(particle) {
                return particle.alpha > 0;
            });

            if (particles.length) {
                animationFrame = window.requestAnimationFrame(animate);
            } else {
                canvas.remove();
            }
        }

        resize();
        window.addEventListener('resize', resize);
        for (let i = 0; i < settings.bursts; i++) {
            window.setTimeout(function() {
                burst();
                if (!animationFrame) animate();
            }, i * settings.delay);
        }
    };
})(window);
