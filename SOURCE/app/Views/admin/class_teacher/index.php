<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sơ đồ giáo viên</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .teacher-card {
            cursor: grab;
            user-select: none;
        }

        .teacher-card.dragging {
            opacity: .45;
        }

        .drop-zone {
            min-height: 92px;
            padding: 10px;
            border-radius: 10px;
            transition: background-color .15s ease, outline .15s ease;
        }

        .drop-zone.drag-over {
            outline: 3px dashed #5b4ff5;
            outline-offset: -3px;
            background: #eeecff;
        }

        .unassigned-drop-zone {
            min-height: 126px;
            padding: 16px;
        }

        .unassigned-card {
            min-width: 190px;
        }

        .class-drop-zone {
            min-height: 112px;
            padding: 12px;
        }

        .grade-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }

        .grade-section {
            min-width: 0;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        @media (max-width: 1199.98px) {
            .grade-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {
            .grade-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body class="bg-light">

    <div id="classTeacherApp"
        data-endpoint="<?php echo rtrim(_LINK, '/'); ?>/admin/ClassTeacher/change_class">

        <div class="mb-4">
            <h4 class="fw-bold mb-1">Sơ đồ giáo viên</h4>
            <p class="text-secondary mb-0">Năm học <?php echo $class_rooms[0]['year_name'] ?? '2026 - 2027'; ?></p>
        </div>

        <div class="card border-warning shadow-sm mb-5">
            <div class="card-header bg-warning fw-bold">
                <i class="bi bi-inbox me-2"></i>
                Ô trống - giáo viên chưa chủ nhiệm lớp
            </div>
            <div class="card-body d-flex flex-wrap gap-2 drop-zone unassigned-drop-zone"
                data-classroom-id="">
                <?php if (empty($unassigned_GVCN)) { ?>
                    <span class="text-muted">Không có giáo viên GVCN nào chưa chủ nhiệm lớp.</span>
                <?php } ?>
                <?php foreach ($unassigned_GVCN as $teacher) { ?>
                    <div class="teacher-card unassigned-card d-flex align-items-center gap-2 p-2 rounded-3 border bg-light"
                        draggable="true"
                        data-teacher-id="<?php echo $teacher['teacher_id']; ?>"
                        data-from-classroom-id="">
                        <i class="bi bi-person-circle fs-4 text-primary"></i>
                        <div>
                            <div class="fw-semibold"><?php echo $teacher['name']; ?></div>
                            <small class="text-muted">Chưa chủ nhiệm lớp</small>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- GIÁO VIÊN CHỦ NHIỆM -->
        <h5 class="fw-bold mb-3">
            <i class="bi bi-mortarboard me-2"></i>
            Giáo viên chủ nhiệm
        </h5>

        <?php
        $assigned_by_classroom = [];
        foreach ($teachers_GVCN as $grade_teachers) {
            foreach ($grade_teachers as $teacher) {
                $assigned_by_classroom[$teacher['classroom_id']][] = $teacher;
            }
        }

        $classrooms_by_grade = [];
        foreach ($class_rooms as $classroom) {
            $classrooms_by_grade[$classroom['grade_id']][] = $classroom;
        }
        ?>
        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-success text-white fw-bold">
                5 khối - sơ đồ giáo viên chủ nhiệm
            </div>
            <div class="card-body p-3">
                <div class="grade-grid">
                    <?php foreach ($classrooms_by_grade as $grade_id => $grade_classrooms) { ?>
                        <?php $grade_name = $grade_classrooms[0]['grade_name']; ?>

                        <div class="grade-section">
                            <div class="bg-light fw-bold p-2 border-bottom">
                                <?php echo $grade_name; ?>
                            </div>
                            <div class="p-2">
                                <?php foreach ($grade_classrooms as $classroom) { ?>
                                    <div class="border rounded-3 p-2 mb-3 bg-white">
                                        <div class="fw-semibold mb-2">Lớp <?php echo $classroom['class_name']; ?></div>
                                        <div class="drop-zone class-drop-zone"
                                            data-classroom-id="<?php echo $classroom['id']; ?>">
                                            <?php if (empty($assigned_by_classroom[$classroom['id']])) { ?>
                                                <small class="text-muted">Kéo giáo viên vào đây để chủ nhiệm lớp.</small>
                                            <?php } ?>
                                            <?php foreach ($assigned_by_classroom[$classroom['id']] ?? [] as $teacher) { ?>
                                                <div class="teacher-card d-flex align-items-center justify-content-between p-2 mb-2 rounded-3 border bg-light"
                                                    draggable="true"
                                                    data-teacher-id="<?php echo $teacher['teacher_id']; ?>"
                                                    data-from-classroom-id="<?php echo $teacher['classroom_id']; ?>">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <i class="bi bi-person-circle fs-4 text-primary"></i>
                                                        <div>
                                                            <div class="fw-semibold"><?php echo $teacher['name']; ?></div>
                                                            <small class="text-muted">Lớp <?php echo $teacher['class_name']; ?></small>
                                                        </div>
                                                    </div>

                                                    <i class="bi bi-grip-vertical fs-5 text-secondary"></i>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>

                    <?php } ?>
                </div>
            </div>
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