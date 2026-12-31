<?php


class Class_teacherModel extends Model
{
    private $model;

    const GVCN = 'GVCN';

    public function __construct()
    {
        $this->model = new Model();
    }
    public function get_class_teacher()
    {
        $sql = "SELECT homeroom_assignment.teacher_id AS assignment_teacher_id, grade.*
        FROM homeroom_assignment
        INNER JOIN classroom ON homeroom_assignment.classroom_id = classroom.id
        INNER JOIN grade ON classroom.grade_id = grade.id";
        return $this->query($sql);
    }

    public function get_teacher_GVCN()
    {
        $sql = "SELECT *
        FROM teacher
        INNER JOIN teacher_type  ON teacher.teacher_type_id = teacher_type.id
        INNER JOIN homeroom_assignment ON teacher.id = homeroom_assignment.teacher_id
        INNER JOIN classroom ON homeroom_assignment.classroom_id = classroom.id
        inner JOIN grade ON classroom.grade_id = grade.id
        WHERE teacher_type.teacher_type_column_name = '" . self::GVCN . "'
        AND teacher.disable = 0";
        return $this->query($sql);
    }

    public function get_teacher_not_GVCN()
    {
        $sql = "SELECT *
        FROM teacher
        INNER JOIN teacher_type  ON teacher.teacher_type_id = teacher_type.id
        INNER JOIN homeroom_assignment ON teacher.id = homeroom_assignment.teacher_id
        INNER JOIN classroom ON homeroom_assignment.classroom_id = classroom.id
        inner JOIN grade ON classroom.grade_id = grade.id
        WHERE teacher_type.teacher_type_column_name != '" . self::GVCN . "'
        AND teacher.disable = 0";
        return $this->query($sql);
    }

    public function get_classrooms()
    {
        $sql = "SELECT * FROM classroom";
        return $this->query($sql);
    }
}
