<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sơ đồ giáo viên</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-4">

        <div class="mb-4">
            <h4 class="fw-bold mb-1">Sơ đồ giáo viên</h4>
            <p class="text-secondary mb-0">Năm học 2026 - 2027</p>
        </div>

        <!-- GIÁO VIÊN CHỦ NHIỆM -->
        <h5 class="fw-bold mb-3">
            <i class="bi bi-mortarboard me-2"></i>
            Giáo viên chủ nhiệm
        </h5>

        <div class="row g-3 mb-5">
            <?php foreach ($teachers_GVCN as $grade_teachers) { ?>
                <?php $grade = $grade_teachers[0]; ?>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-header bg-success text-white fw-bold">
                            <?php echo $grade['grade_name']; ?>
                        </div>
                        <div class="card-body p-2">
                            <?php foreach ($grade_teachers as $teacher) { ?>
                                <div class="d-flex align-items-center justify-content-between p-2 mb-2 rounded-3 border bg-light">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-person-circle fs-4 text-primary"></i>
                                        <div>
                                            <div class="fw-semibold"><?php echo $teacher['name']; ?></div>
                                            <small class="text-muted">Lớp <?php echo $teacher['class_name']; ?></small>
                                        </div>
                                    </div>

                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light text-primary rounded-circle" data-bs-toggle="dropdown">
                                            <i class="bi bi-arrow-left-right"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                            <li>
                                                <h6 class="dropdown-header">Chuyển đến lớp</h6>
                                            </li>
                                            <?php foreach ($class_rooms as $classroom) { ?>
                                                <?php if ($classroom['id'] != $teacher['classroom_id']) { ?>
                                                    <li>
                                                        <button class="dropdown-item change-class" type="button"
                                                            data-teacher-id="<?php echo $teacher['teacher_id']; ?>"
                                                            data-classroom-id="<?php echo $classroom['id']; ?>">
                                                            <?php echo $classroom['class_name']; ?>
                                                        </button>
                                                    </li>
                                                <?php } ?>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

            <?php } ?>
        </div>

        <h5 class="fw-bold mb-3">
            <i class="bi bi-mortarboard me-2"></i>
            Giáo viên bộ môn
        </h5>
        <div class="row g-3 mb-5">
            <?php foreach ($teachers_not_GVCN as $teacher_type_teachers) { ?>
                <?php $teacher_type = $teacher_type_teachers[0]['teacher_type_name']; ?>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-header bg-danger text-white fw-bold">
                            <?php echo $teacher_type; ?>
                        </div>
                        <div class="card-body">
                            <?php foreach ($teacher_type_teachers as $teacher) { ?>
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <i class="bi bi-person-circle fs-4 text-primary"></i>
                                    <span><?php echo $teacher['name']; ?></span>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

            <?php } ?>
        </div>
    </div>

</body>

</html>

<script src="<?php echo rtrim(_LINK, '/'); ?>/app/public/js/admin/class_teacher/index.js"></script>