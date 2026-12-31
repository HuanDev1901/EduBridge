<!-- Danh sách khối -->
<div class="row g-3 mb-4">
    <?php foreach ($grades as $grade): ?>
        <div class="col-6 col-md-4 col-xl">
            <div class="bg-white border rounded-4 p-3 shadow-sm">
                <div class="d-flex justify-content-between mb-3">
                    <span class="fw-bold"><?= $grade['grade_name'] ?></span>
                    <span class="badge bg-primary-subtle text-primary">
                        <?= count($grade['classes']) ?>
                    </span>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($grade['classes'] as $class): ?>
                        <div class="btn btn-light border btn-sm rounded-3 fw-semibold d-flex align-items-center gap-2">
                            <?= $class['class_name'] ?>

                            <form method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa lớp này không?')">
                                <input type="hidden" name="class_id" value="<?= $class['id'] ?>">
                                <button name="delete_class" value="1" class="btn-close" style="font-size: 9px;"></button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Thêm lớp -->

<div class="card border-0 shadow-sm rounded-4 mt-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-plus-square text-primary fs-5"></i>
            <div>
                <div class="fw-bold">Thêm lớp học</div>
                <small class="text-muted">Nhập thông tin để tạo lớp mới</small>
            </div>
        </div>

        <!-- Hiệu ứng pháo hoa -->
        <?php if (!empty($class_added)): ?>
            <script>
                (function() {
                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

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

                        for (let i = 0; i < 80; i++) {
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
                            animationFrame = requestAnimationFrame(animate);
                        } else {
                            canvas.remove();
                        }
                    }

                    resize();
                    window.addEventListener('resize', resize);
                    for (let i = 0; i < 5; i++) {
                        setTimeout(function() {
                            burst();
                            if (!animationFrame) animate();
                        }, i * 240);
                    }
                })();
            </script>
        <?php endif; ?>
        <!-- Hiệu ứng pháo hoa -->
        <form method="POST" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Khối lớp</label>
                <select name="grade_id" class="form-select" required>
                    <option value="">Chọn khối</option>
                    <?php foreach ($grades as $id => $grade): ?>
                        <option value="<?= $id ?>"><?= $grade['grade_name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-5">
                <label class="form-label small fw-semibold">Tên lớp</label>
                <input type="text" name="class_name" class="form-control"
                    placeholder="Ví dụ: 1A, 2B, 5C" required>
            </div>

            <div class="col-md-3">
                <button type="submit" name="add_class" value="1" class="btn btn-primary w-100">
                    <i class="bi bi-plus-lg me-1"></i> Tạo lớp học
                </button>
            </div>
        </form>
    </div>
</div>