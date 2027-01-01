<!-- Danh sách lớp -->
<div class="bg-white border rounded-4 shadow-sm p-4 mb-4">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="bg-primary text-white rounded-3 p-3">
            <i class="bi bi-mortarboard-fill fs-4"></i>
        </div>
        <div>
            <h5 class="fw-bold mb-1">Lớp đang giảng dạy</h5>
            <small class="text-muted">Quản lý danh sách lớp học theo từng khối</small>
        </div>
    </div>

    <div class="row g-3">
        <?php foreach ($class_detail as $detail): ?>
            <div class="col-6 col-md-4 col-xl">
                <div class="border rounded-4 p-3 h-100 bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold text-primary"><?= $detail['grade_name'] ?></span>
                        <span class="badge bg-primary rounded-pill"><?= count($detail['classes']) ?> lớp</span>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($detail['classes'] as $class): ?>
                            <div class="d-flex align-items-center gap-2 bg-white border rounded-3 px-2 py-2 shadow-sm">
                                <span class="small fw-semibold text-dark"><?= $class['class_name'] ?></span>
                                <form method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa lớp này?')">
                                    <input type="hidden" name="class_id" value="<?= $class['id'] ?>">
                                    <button name="delete_class" value="1" class="btn-close" style="font-size:8px"></button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Thùng rác -->
<div class="row mb-4">
    <div class="col-auto ms-auto">
        <div class="card border border-danger-subtle shadow-sm rounded-4" style="width:280px">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-danger-subtle text-danger rounded-3 p-2">
                            <i class="bi bi-trash3 fs-5"></i>
                        </div>
                        <span class="fw-bold">Lớp được xóa</span>
                    </div>
                    <span class="badge bg-danger rounded-pill"><?= count($classrooms_delete) ?></span>
                </div>

                <?php foreach ($classrooms_delete as $class): ?>
                    <div class="d-flex align-items-center justify-content-between border-top py-2">
                        <span class="small fw-semibold"><?= $class['class_name'] ?></span>
                        <div class="d-flex gap-1">
                            <form method="POST">
                                <input type="hidden" name="class_id" value="<?= $class['id'] ?>">
                                <button name="restore_class" value="1" class="btn btn-sm btn-light text-success" title="Khôi phục">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                            </form>
                            <button class="btn btn-sm btn-light text-danger" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                onclick="document.getElementById('delete_id').value='<?= $class['id'] ?>'; document.getElementById('delete_name').textContent='<?= htmlspecialchars($class['class_name'], ENT_QUOTES) ?>'">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (empty($classrooms_delete)): ?>
                    <div class="text-center bg-light rounded-3 py-3 text-muted small">
                        <i class="bi bi-inbox fs-4 d-block mb-1"></i>Thùng rác trống
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal xóa vĩnh viễn -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form method="POST" class="modal-content border-0 rounded-4 p-3 text-center">
            <i class="bi bi-exclamation-triangle-fill text-danger fs-1"></i>
            <h5 class="fw-bold mt-2">Xóa vĩnh viễn?</h5>
            <p class="small text-muted">Lớp <b id="delete_name"></b> sẽ không thể khôi phục.</p>
            <input type="hidden" name="class_id" id="delete_id">
            <input name="confirm_code" class="form-control text-center mb-3" placeholder="Nhập OK để xác nhận" required>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Hủy</button>
                <button name="force_delete_class" value="1" class="btn btn-danger w-100">Xóa vĩnh viễn</button>
            </div>
        </form>
    </div>
</div>

<!-- Thêm lớp -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="bg-success-subtle text-success rounded-3 p-3">
                <i class="bi bi-plus-circle-fill fs-4"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-1">Thêm lớp học</h5>
                <small class="text-muted">Tạo lớp học mới cho năm học hiện tại</small>
            </div>
        </div>

        <form method="POST" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Khối lớp</label>
                <select name="grade_id" class="form-select" required>
                    <option value="">Chọn khối</option>
                    <?php foreach ($grades as $grade): ?>
                        <option value="<?= $grade['id'] ?>"><?= $grade['grade_name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-5">
                <label class="form-label small fw-semibold">Tên lớp</label>
                <input name="class_name" class="form-control" placeholder="Ví dụ: 1A, 2B, 5C" required>
            </div>

            <div class="col-md-3">
                <button name="add_class" value="1" class="btn btn-success w-100">
                    <i class="bi bi-plus-lg me-1"></i> Tạo lớp học
                </button>
            </div>
        </form>
    </div>
</div>