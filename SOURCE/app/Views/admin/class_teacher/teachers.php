<div class="card border-0 shadow-sm rounded-4 p-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold text-dark mb-1">
                <i class="bi bi-people-fill text-primary me-2"></i>Đội ngũ giáo viên
            </h5>
            <small class="text-muted">Danh sách giáo viên trong trường</small>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2">
                <i class="bi bi-person-check me-1"></i><?= count($teachers) ?> giáo viên
            </span>

            <button type="button" class="btn btn-success rounded-3 px-3 shadow-sm"
                data-bs-toggle="modal" data-bs-target="#addTeacherModal">
                <i class="bi bi-plus-lg me-1"></i> Thêm giáo một viên
            </button>
        </div>
    </div>

    <form method="GET" class="d-flex flex-wrap align-items-center gap-2 mb-4">
        <?php $selected_type = $_GET['teacher_type'] ?? ''; ?>

        <button name="teacher_type" value=""
            class="btn btn-sm px-3 py-2 rounded-3 fw-semibold <?= $selected_type === '' ? 'btn-primary shadow' : 'btn-light border shadow-sm' ?>">
            <i class="bi bi-grid me-1"></i> Tất cả
        </button>

        <?php foreach ($teacher_types as $type): ?>
            <button name="teacher_type" value="<?= htmlspecialchars($type['id']) ?>"
                class="btn btn-sm px-3 py-2 rounded-3 fw-semibold <?= $selected_type == $type['id'] ? 'btn-primary shadow' : 'btn-light border shadow-sm' ?>">
                <?= htmlspecialchars($type['teacher_type_name']) ?>
            </button>
        <?php endforeach; ?>
    </form>
    <div class=" row row-cols-1 row-cols-md-3 row-cols-xl-5 g-2">
        <?php foreach ($teachers as $teacher): ?>
            <div class="col">
                <div class="d-flex align-items-center gap-2 border rounded-3 p-2 h-100 shadow-sm">
                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width:40px;height:40px">
                        <i class="bi bi-person-fill fs-5"></i>
                    </div>

                    <div class="min-w-0 flex-grow-1">
                        <div class="fw-semibold text-truncate">
                            <?= htmlspecialchars($teacher['name']) ?>
                        </div>
                        <small class="text-muted text-truncate d-block">
                            <?= htmlspecialchars($teacher['teacher_type_name']) ?>
                        </small>
                    </div>
                    <div class="d-flex gap-2">
                        <!-- Edit -->
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-3 shadow-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#editTeacher<?= $teacher['teacher_id'] ?>">
                            <i class="bi bi-pencil-square"></i>
                        </button>

                        <!-- Delete -->
                        <form method="POST" action=""
                            onsubmit="return confirm('Bạn có chắc chắn muốn ngừng công tác giáo viên này không?')">
                            <input type="hidden" name="teacher_id" value="<?= $teacher['teacher_id'] ?>">
                            <button type="submit" name="delete_teacher" value="1"
                                class="btn btn-sm btn-outline-danger rounded-3 shadow-sm">
                                <i class="bi bi-person-x"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>


            <!-- edit giáo viên -->
            <div class="modal fade" id="editTeacher<?= $teacher['teacher_id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 rounded-4 shadow">

                        <form method="POST">
                            <div class="modal-header border-0">
                                <h5 class="modal-title fw-bold">Chỉnh sửa giáo viên</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <input type="hidden" name="teacher_id" value="<?= $teacher['teacher_id'] ?>">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Họ và tên</label>
                                    <input type="text" name="name" class="form-control rounded-3"
                                        value="<?= htmlspecialchars($teacher['name']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Loại giáo viên</label>
                                    <select name="teacher_type_id" class="form-select rounded-3" required>
                                        <?php

                                        foreach ($teacher_types as $type): ?>
                                            <option value="<?= $type['id'] ?>"
                                                <?= $type['id'] == $teacher['teacher_type_id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($type['teacher_type_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email" class="form-control rounded-3"
                                        value="<?= htmlspecialchars($teacher['email'] ?? '') ?>">
                                </div>
                            </div>

                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">
                                    Hủy
                                </button>
                                <button type="submit" name="edit_teacher" value="1"
                                    class="btn btn-primary rounded-3 px-4">
                                    <i class="bi bi-check-lg me-1"></i> Lưu thay đổi
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($teachers)): ?>
            <div class="col-12 text-center text-muted py-4">
                <i class="bi bi-people fs-3 d-block mb-2"></i>
                Không tìm thấy giáo viên.
            </div>
        <?php endif; ?>
    </div>
</div>


<!-- Form thêm giáo viên -->


<div class="modal fade" id="addTeacherModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">

            <div class="modal-header">
                <div>
                    <h5 class="fw-bold mb-1">Thêm giáo viên</h5>
                    <small class="text-muted">Nhập danh sách giáo viên cần thêm</small>
                </div>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST">
                <div class="modal-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-semibold">Danh sách giáo viên</span>
                        <div class="d-flex align-items-center gap-2">
                            <small class="text-muted">Số lượng:</small>
                            <input type="number" id="teacherCount" value="1"
                                min="1" max="200"
                                class="form-control form-control-sm rounded-3"
                                style="width:75px">
                        </div>
                    </div>

                    <div class="d-flex gap-2 px-2 py-2 bg-light rounded-3 small fw-semibold text-muted">
                        <div style="width:35px">STT</div>
                        <div class="flex-fill">Họ và tên</div>
                        <div class="flex-fill">Email</div>
                        <div class="flex-fill">Loại giáo viên</div>
                    </div>

                    <div id="teacherForms" class="overflow-auto mt-2"
                        style="max-height:55vh"></div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-3"
                        data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" name="add_teachers" value="1"
                        class="btn btn-primary rounded-3 px-4 shadow-sm">
                        <i class="bi bi-plus-lg me-1"></i> Thêm tất cả
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    const teacherTypes = <?= json_encode($teacher_types, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const countInput = document.getElementById('teacherCount');
    const teacherForms = document.getElementById('teacherForms');

    function createTeacherForm(i) {
        return `
        <div class="d-flex align-items-center gap-2 border-bottom py-2">
            <div class="text-muted small text-center" style="width:35px">${i + 1}</div>

            <input name="teachers[${i}][name]"
                class="form-control form-control-sm rounded-3 flex-fill"
                placeholder="Họ và tên" required>

             <select name="teachers[${i}][teacher_type_id]"
                class="form-select form-select-sm rounded-3 flex-fill" required>
                <option value="">Chọn loại</option>
                ${teacherTypes.map(t => `<option value="${t.id}">${t.teacher_type_name}</option>`).join('')}
            </select>               
            <input type="email" name="teachers[${i}][email]"
                class="form-control form-control-sm rounded-3 flex-fill"
                placeholder="Email">


        </div>
    `;
    }

    function renderTeacherForms() {
        const count = Math.min(100, Math.max(1, parseInt(countInput.value) || 1));
        countInput.value = count;

        const currentCount = teacherForms.children.length;

        if (count > currentCount) {
            for (let i = currentCount; i < count; i++) {
                teacherForms.insertAdjacentHTML('beforeend', createTeacherForm(i));
            }
        } else {
            while (teacherForms.children.length > count) {
                teacherForms.lastElementChild.remove();
            }
        }
    }

    countInput.addEventListener('change', renderTeacherForms);
    renderTeacherForms();
</script>