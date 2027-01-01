function Fireworks() {
        (() => {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');

            Object.assign(canvas.style, {
                position: 'fixed',
                inset: '0',
                width: '100%',
                height: '100%',
                pointerEvents: 'none',
                zIndex: '999999'
            });

            document.body.appendChild(canvas);

            let w, h;
            const rockets = [];
            const particles = [];
            let running = true;

            const colors = [
                '#ff1744', '#ffcc00', '#00e5ff',
                '#ff4081', '#ffffff', '#00e676',
                '#d500f9', '#ff9100'
            ];

            const rand = (a, b) => Math.random() * (b - a) + a;

            function resize() {
                const dpr = Math.min(devicePixelRatio || 1, 2);
                w = innerWidth;
                h = innerHeight;
                canvas.width = w * dpr;
                canvas.height = h * dpr;
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            }

            resize();
            window.addEventListener('resize', resize);

            class Rocket {
                constructor() {
                    this.x = rand(w * 0.1, w * 0.9);
                    this.y = h;
                    this.targetY = rand(h * 0.15, h * 0.5);
                    this.speed = rand(10, 14);
                    this.color = colors[Math.floor(rand(0, colors.length))];
                    this.trail = [];
                }

                update() {
                    this.trail.push({
                        x: this.x,
                        y: this.y
                    });
                    if (this.trail.length > 10) this.trail.shift();

                    this.y -= this.speed;

                    if (this.y <= this.targetY) {
                        explode(this.x, this.y, this.color);
                        return false;
                    }

                    return true;
                }

                draw() {
                    this.trail.forEach((p, i) => {
                        ctx.globalAlpha = i / this.trail.length;
                        ctx.fillStyle = this.color;
                        ctx.beginPath();
                        ctx.arc(p.x, p.y, 2, 0, Math.PI * 2);
                        ctx.fill();
                    });

                    ctx.globalAlpha = 1;
                    ctx.shadowBlur = 20;
                    ctx.shadowColor = this.color;
                    ctx.fillStyle = '#fff';
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, 3, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.shadowBlur = 0;
                }
            }

            function explode(x, y, color) {
                // Tia nổ chính
                const count = 150;

                for (let i = 0; i < count; i++) {
                    const angle = Math.PI * 2 * i / count;
                    const speed = rand(3, 8);

                    particles.push({
                        x,
                        y,
                        vx: Math.cos(angle) * speed,
                        vy: Math.sin(angle) * speed,
                        color,
                        alpha: 1,
                        decay: rand(0.008, 0.014),
                        gravity: 0.045,
                        friction: 0.985,
                        size: rand(1.5, 3)
                    });
                }

                // Tầng ánh sáng vàng bên trong
                for (let i = 0; i < 45; i++) {
                    const angle = rand(0, Math.PI * 2);
                    const speed = rand(1, 4);

                    particles.push({
                        x,
                        y,
                        vx: Math.cos(angle) * speed,
                        vy: Math.sin(angle) * speed,
                        color: '#fff4a3',
                        alpha: 1,
                        decay: rand(0.01, 0.02),
                        gravity: 0.035,
                        friction: 0.98,
                        size: rand(1, 2.5)
                    });
                }

                // Ánh sáng lóe khi nổ
                particles.push({
                    x,
                    y,
                    vx: 0,
                    vy: 0,
                    color: '#ffffff',
                    alpha: 1,
                    decay: 0.15,
                    gravity: 0,
                    friction: 1,
                    size: 14
                });
            }

            function drawParticles() {
                for (let i = particles.length - 1; i >= 0; i--) {
                    const p = particles[i];

                    p.x += p.vx;
                    p.y += p.vy;
                    p.vx *= p.friction;
                    p.vy = p.vy * p.friction + p.gravity;
                    p.alpha -= p.decay;

                    if (p.alpha <= 0) {
                        particles.splice(i, 1);
                        continue;
                    }

                    ctx.globalAlpha = p.alpha;
                    ctx.fillStyle = p.color;
                    ctx.shadowBlur = 15;
                    ctx.shadowColor = p.color;

                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                    ctx.fill();
                }

                ctx.globalAlpha = 1;
                ctx.shadowBlur = 0;
            }

            function animate() {
                ctx.clearRect(0, 0, w, h);

                for (let i = rockets.length - 1; i >= 0; i--) {
                    if (!rockets[i].update()) {
                        rockets.splice(i, 1);
                    } else {
                        rockets[i].draw();
                    }
                }

                drawParticles();

                if (running || rockets.length || particles.length) {
                    requestAnimationFrame(animate);
                } else {
                    canvas.remove();
                }
            }

            // Bắn 2-3 quả mỗi đợt
            const launch = setInterval(() => {
                const amount = Math.floor(rand(2, 4));

                for (let i = 0; i < amount; i++) {
                    rockets.push(new Rocket());
                }
            }, 120);

            // Chỉ bắn trong 1 giây
            setTimeout(() => {
                clearInterval(launch);
                running = false;
            }, 1000);

            animate();
        })();
}
