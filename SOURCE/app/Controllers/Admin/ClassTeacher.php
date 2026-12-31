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
            'teachers_not_GVCN' => $teachers_by_type,
            'class_rooms' => $class_rooms,
        ];

        $this->view('layout/admin', ['content' => 'admin/class_teacher/index', 'sub' => $sub]);
    }
}
