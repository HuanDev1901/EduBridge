<?php

class ClassTeacher extends Controller
{


    private $model;



    public function __construct()
    {
        $this->model = $this->model('Admin/Class_teacherModel');
    }
    public function index()
    {

        $teachers_GVCN = $this->model->get_teacher_GVCN();
        $unassigned_GVCN = $this->model->get_unassigned_GVCN();
        $teachers_not_GVCN = $this->model->get_teacher_not_GVCN();

        $teachers_by_grade = [];
        foreach ($teachers_GVCN as $teacher) {
            $teachers_by_grade[$teacher['grade_id']][] = $teacher;
        }

        $teachers_by_type = [];
        foreach ($teachers_not_GVCN as $teacher) {
            $teachers_by_type[$teacher['teacher_type_column_name']][] = $teacher;
        }

        $class_rooms = $this->model->get_classrooms();

        $sub = [
            'teachers_GVCN' => $teachers_by_grade,
            'unassigned_GVCN' => $unassigned_GVCN,
            'teachers_not_GVCN' => $teachers_by_type,
            'class_rooms' => $class_rooms,
        ];

        $this->view('layout/admin', ['content' => 'admin/class_teacher/index', 'sub' => $sub]);
    }

    public function change_class()
    {
        header('Content-Type: application/json; charset=utf-8');

        $teacherId = filter_var($_POST['teacher_id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        $fromValue = $_POST['from_classroom_id'] ?? '';
        $toValue = $_POST['to_classroom_id'] ?? '';

        $fromClassroomId = $fromValue === '' ? null : filter_var(
            $fromValue,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $toClassroomId = $toValue === '' ? null : filter_var(
            $toValue,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($teacherId === false || $teacherId === null) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Giáo viên không hợp lệ.']);
            return;
        }

        if ($fromValue !== '' && $fromClassroomId === false) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Lớp nguồn không hợp lệ.']);
            return;
        }

        if ($toValue !== '' && $toClassroomId === false) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Lớp đích không hợp lệ.']);
            return;
        }

        try {
            $this->model->move_teacher($teacherId, $fromClassroomId, $toClassroomId);
            echo json_encode(['ok' => true]);
        } catch (InvalidArgumentException $error) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => $error->getMessage()]);
        } catch (Throwable $error) {
            error_log($error->getMessage());
            http_response_code(500);
            echo json_encode([
                'ok' => false,
                'message' => 'Không thể cập nhật phân công giáo viên.',
            ]);
        }
    }

    public function classrooms()
    {
        $classrooms = $this->model->get_classrooms();
        $classrooms_delete = $this->model->get_classrooms_delete();
        $grades = $this->model->get_grades();


        $class_detail = [];
        foreach ($classrooms as $class) {
            $class_detail[$class['grade_id']]['grade_name'] = $class['grade_name'];
            $class_detail[$class['grade_id']]['classes'][] = $class;
        }

        if (!empty($_POST['delete_class'])) {
            $class_id = $_POST['class_id'] ?? null;
            if ($class_id !== null) {
                $this->model->delete_class($class_id);
                header('Location: ' . $_SERVER['REQUEST_URI']);
                exit;
            }
        }

        if (!empty($_POST['add_class'])) {
            $grade_id = $_POST['grade_id'] ?? null;
            $class_name = $_POST['class_name'] ?? null;

            if ($grade_id !== null && $class_name !== null) {
                $new_class_id = $this->model->add_class($grade_id, $class_name);
                if ($new_class_id > 0) {
                    $_SESSION['fireworks'] = true;
                    header('Location: ' . $_SERVER['REQUEST_URI']);
                    exit;
                }
            }
        }

        if (isset($_POST['force_delete_class']) && strtoupper(trim($_POST['confirm_code'] ?? '')) === 'OK') {
            $class_id = $_POST['class_id'] ?? null;
            if ($class_id !== null) {
                $this->model->delete_class_hard($class_id);
                header('Location: ' . $_SERVER['REQUEST_URI']);
                exit;
            }
        }

        if (isset($_POST['restore_class'])) {
            $class_id = $_POST['class_id'] ?? null;
            if ($class_id !== null) {
                $this->model->restore_class($class_id);
                header('Location: ' . $_SERVER['REQUEST_URI']);
                exit;
            }
        }

        $sub = [
            'class_detail' => $class_detail,
            'grades' => $grades,
            'classrooms_delete' => $classrooms_delete,
        ];
        $this->view('layout/admin', ['content' => 'admin/class_teacher/classrooms', 'sub' => $sub]);
    }

    public function teachers()
    {
        $Fireworks = false;
        $teacher_types = $this->model->get_teacher_types();

        if (!empty($_POST['delete_teacher'])) {
            $teacher_id = $_POST['teacher_id'] ?? null;
            if ($teacher_id !== null) {
                $this->model->delete_teacher($teacher_id);
                header('Location: ' . $_SERVER['REQUEST_URI']);
                exit;
            }
        }

        if (!empty($_POST['add_teachers'])) {
            $submitted_teachers = $_POST['teachers'] ?? [];

            foreach ($submitted_teachers as $teacher) {
                $name = trim($teacher['name'] ?? '');
                $email = trim($teacher['email'] ?? '');
                $teacher_type_id = (int)($teacher['teacher_type_id'] ?? 0);

                if ($name === '' || $teacher_type_id < 1) {
                    continue;
                }

                if ($this->model->add_teacher($name, $teacher_type_id, $email)) {
                    $_SESSION['fireworks'] = true;
                    header('Location: ' . $_SERVER['REQUEST_URI']);
                    exit;
                }
            }
        }

        if (!empty($_GET['teacher_type'])) {
            $teachers = $this->model->get_teachers($_GET['teacher_type']);
        } else {
            $teachers = $this->model->get_teachers();
        }

        if (!empty($_POST['edit_teacher'])) {
            $teacher_id = $_POST['teacher_id'] ?? null;
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $teacher_type_id = (int)($_POST['teacher_type_id'] ?? 0);

            if ($teacher_id !== null && $name !== '' && $teacher_type_id > 0) {
                $this->model->update_teacher($teacher_id, $name, $teacher_type_id, $email);
                header('Location: ' . $_SERVER['REQUEST_URI']);
                exit;
            }
        }

        $sub = [
            'teachers' => $teachers,
            'teacher_types' => $teacher_types,
        ];
        $this->view('layout/admin', ['content' => 'admin/class_teacher/teachers', 'sub' => $sub]);
    }
}
