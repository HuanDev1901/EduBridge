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
        $sql = "SELECT teacher.id AS teacher_id, teacher.name,
        teacher_type.teacher_type_column_name,
        homeroom_assignment.classroom_id, classroom.class_name,
        grade.id AS grade_id, grade.grade_name
        FROM teacher
        INNER JOIN teacher_type ON teacher.teacher_type_id = teacher_type.id
        INNER JOIN homeroom_assignment ON teacher.id = homeroom_assignment.teacher_id
        INNER JOIN classroom ON homeroom_assignment.classroom_id = classroom.id
        INNER JOIN grade ON classroom.grade_id = grade.id
        WHERE teacher_type.teacher_type_column_name = '" . self::GVCN . "'
        AND teacher.disable = 0
        AND classroom.disable = 0
        ORDER BY grade.id, classroom.class_name, teacher.name";
        return $this->query($sql);
    }

    public function get_unassigned_GVCN()
    {
        $sql = "SELECT teacher.id AS teacher_id, teacher.name,
        teacher_type.teacher_type_column_name
        FROM teacher
        INNER JOIN teacher_type ON teacher.teacher_type_id = teacher_type.id
        LEFT JOIN homeroom_assignment ON teacher.id = homeroom_assignment.teacher_id
        WHERE teacher_type.teacher_type_column_name = '" . self::GVCN . "'
        AND teacher.disable = 0
        AND homeroom_assignment.id IS NULL
        ORDER BY teacher.name";
        return $this->query($sql);
    }

    public function get_teacher_not_GVCN()
    {
        $sql = "SELECT teacher.id AS teacher_id, teacher.name,
        teacher_type.teacher_type_column_name,
        teacher_type.teacher_type_name
        FROM teacher
        INNER JOIN teacher_type ON teacher.teacher_type_id = teacher_type.id
        WHERE teacher_type.teacher_type_column_name != '" . self::GVCN . "'
        AND teacher.disable = 0
        ORDER BY teacher_type.teacher_type_name, teacher.name";
        return $this->query($sql);
    }

    public function get_classrooms()
    {
        $sql = "SELECT classroom.id, classroom.class_name, classroom.grade_id,
        grade.grade_name
        FROM classroom
        INNER JOIN grade ON classroom.grade_id = grade.id
        WHERE classroom.disable = 0
        ORDER BY grade.id, classroom.class_name";
        return $this->query($sql);
    }

    public function move_teacher($teacherId, $fromClassroomId, $toClassroomId)
    {
        $teacherId = (int)$teacherId;
        $fromClassroomId = $fromClassroomId === null ? null : (int)$fromClassroomId;
        $toClassroomId = $toClassroomId === null ? null : (int)$toClassroomId;

        if ($teacherId < 1) {
            throw new InvalidArgumentException('Giáo viên không hợp lệ.');
        }

        if ($fromClassroomId !== null && $fromClassroomId < 1) {
            throw new InvalidArgumentException('Lớp nguồn không hợp lệ.');
        }

        if ($toClassroomId !== null && $toClassroomId < 1) {
            throw new InvalidArgumentException('Lớp đích không hợp lệ.');
        }

        return $this->transaction(function () use (
            $teacherId,
            $fromClassroomId,
            $toClassroomId
        ) {
            $teacher = $this->query(
                "SELECT teacher.id
                FROM teacher
                INNER JOIN teacher_type ON teacher.teacher_type_id = teacher_type.id
                WHERE teacher.id = {$teacherId}
                AND teacher.disable = 0
                AND teacher_type.teacher_type_column_name = '" . self::GVCN . "'",
                true
            );
            if (!$teacher) {
                throw new InvalidArgumentException('Giáo viên này không phải giáo viên chủ nhiệm đang hoạt động.');
            }

            if ($fromClassroomId === null) {
                $assignment = $this->query(
                    "SELECT id FROM homeroom_assignment
                    WHERE teacher_id = {$teacherId} LIMIT 1",
                    true
                );
                if ($assignment) {
                    throw new InvalidArgumentException('Giáo viên ở ô trống nhưng vẫn đang chủ nhiệm một lớp.');
                }
            } else {
                $sourceClass = $this->query(
                    "SELECT classroom.id
                    FROM classroom
                    WHERE classroom.id = {$fromClassroomId}
                    AND classroom.disable = 0",
                    true
                );
                if (!$sourceClass) {
                    throw new InvalidArgumentException('Lớp nguồn không còn hoạt động.');
                }

                $sourceAssignment = $this->query(
                    "SELECT id FROM homeroom_assignment
                    WHERE teacher_id = {$teacherId}
                    AND classroom_id = {$fromClassroomId}
                    LIMIT 1",
                    true
                );
                if (!$sourceAssignment) {
                    throw new InvalidArgumentException('Giáo viên không còn thuộc lớp nguồn.');
                }
            }

            if ($toClassroomId === null) {
                if ($fromClassroomId !== null) {
                    $sql = "DELETE FROM homeroom_assignment WHERE teacher_id = {$teacherId}";
                    $this->delete($sql, true);
                }
                return;
            }

            if ($fromClassroomId === $toClassroomId) {
                return;
            }

            $targetClass = $this->query(
                "SELECT classroom.id
                FROM classroom
                WHERE classroom.id = {$toClassroomId}
                AND classroom.disable = 0",
                true
            );
            if (!$targetClass) {
                throw new InvalidArgumentException('Lớp đích không còn hoạt động.');
            }

            $targetAssignment = $this->query(
                "SELECT teacher_id FROM homeroom_assignment
                WHERE classroom_id = {$toClassroomId}
                LIMIT 1",
                true
            );

            if ($fromClassroomId === null) {
                if ($targetAssignment) {
                    $sql = "DELETE FROM homeroom_assignment
                    WHERE teacher_id = {$targetAssignment[0]['teacher_id']}";
                    $this->delete($sql, true);
                }
                $sql = "INSERT INTO homeroom_assignment (teacher_id, classroom_id)
                VALUES ({$teacherId}, {$toClassroomId})";
                $this->insert($sql, true);
                return;
            }

            $sql = "DELETE FROM homeroom_assignment WHERE teacher_id = {$teacherId}";
            $this->delete($sql, true);

            if ($targetAssignment) {
                $targetTeacherId = (int)$targetAssignment[0]['teacher_id'];
                $sql = "DELETE FROM homeroom_assignment
                WHERE teacher_id = {$targetTeacherId}";
                $this->delete($sql, true);
                $sql = "INSERT INTO homeroom_assignment (teacher_id, classroom_id)
                VALUES ({$targetTeacherId}, {$fromClassroomId})";
                $this->insert($sql, true);
            }

            $sql = "INSERT INTO homeroom_assignment (teacher_id, classroom_id)
            VALUES ({$teacherId}, {$toClassroomId})";
            $this->insert($sql, true);
        });
    }

    public function delete_class($class_id)
    {
        $sql = "update classroom set disable = 1 where id = " . (int)$class_id;
        return $this->update($sql);
    }

    public function delete_class_hard($class_id)
    {
        $sql = "DELETE FROM classroom WHERE id = " . (int)$class_id;
        return parent::delete($sql);
    }

    public function restore_class($class_id)
    {
        $sql = "update classroom set disable = 0 where id = " . (int)$class_id;
        return $this->update($sql);
    }

    public function get_classrooms_delete()
    {
        $sql = "SELECT classroom.id, classroom.class_name, classroom.grade_id,
        grade.grade_name
        FROM classroom
        INNER JOIN grade ON classroom.grade_id = grade.id
        WHERE classroom.disable = 1
        ORDER BY grade.id, classroom.class_name";
        return $this->query($sql);
    }

    public function add_class($grade_id, $class_name)
    {
        $grade_id = (int)$grade_id;
        $class_name = trim($class_name);

        if ($grade_id < 1) {
            throw new InvalidArgumentException('Khối lớp không hợp lệ.');
        }

        if (empty($class_name)) {
            throw new InvalidArgumentException('Tên lớp không được để trống.');
        }

        $sql = "INSERT INTO classroom (grade_id, class_name)
                VALUES ({$grade_id}, '{$class_name}')";
        return $this->insert($sql);
    }

    public function get_grades()
    {
        $sql = "SELECT id, grade_name FROM grade WHERE disable = 0";
        return $this->query($sql);
    }

    public function get_teachers($teacher_type_id = null)
    {
        $sql = "SELECT 
                teacher.id AS teacher_id,
                teacher.name,
                teacher.email,
                teacher.teacher_type_id,
                teacher_type.teacher_type_column_name,
                teacher_type.teacher_type_name
            FROM teacher
            INNER JOIN teacher_type 
                ON teacher.teacher_type_id = teacher_type.id
            WHERE teacher.disable = 0";

        if ($teacher_type_id !== null && $teacher_type_id !== '') {
            $sql .= " AND teacher_type.id = " . (int)$teacher_type_id;
        }

        return $this->query($sql);
    }
    public function get_teacher_types()
    {
        $sql = "SELECT * FROM teacher_type";
        return $this->query($sql);
    }

    public function delete_teacher($teacher_id)
    {
        $sql = "UPDATE teacher SET disable = 1 WHERE id = " . (int)$teacher_id;
        return $this->update($sql);
    }
    public function add_teacher($name, $teacher_type_id, $email = '')
    {
        $name = trim($name);
        $email = trim($email);
        $teacher_type_id = (int)$teacher_type_id;

        if ($name === '') {
            throw new InvalidArgumentException('Tên giáo viên không được để trống.');
        }

        if ($teacher_type_id < 1) {
            throw new InvalidArgumentException('Loại giáo viên không hợp lệ.');
        }

        $sql = "INSERT INTO teacher (name, email, teacher_type_id)
            VALUES ('{$name}', '{$email}', {$teacher_type_id})";

        return $this->insert($sql);
    }

    function update_teacher($teacher_id, $name, $teacher_type_id, $email = '')
    {
        $name = trim($name);
        $email = trim($email);
        $teacher_type_id = (int)$teacher_type_id;
        $teacher_id = (int)$teacher_id;

        if ($name === '') {
            throw new InvalidArgumentException('Tên giáo viên không được để trống.');
        }

        if ($teacher_type_id < 1) {
            throw new InvalidArgumentException('Loại giáo viên không hợp lệ.');
        }

        if ($teacher_id < 1) {
            throw new InvalidArgumentException('Giáo viên không hợp lệ.');
        }

        $sql = "UPDATE teacher
                SET name = '{$name}', email = '{$email}', teacher_type_id = {$teacher_type_id}
                WHERE id = {$teacher_id}";

        return $this->update($sql);
    }
}
