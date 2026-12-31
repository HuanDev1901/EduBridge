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