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
        grade.grade_name, school_year.year_name
        FROM classroom
        INNER JOIN grade ON classroom.grade_id = grade.id
        INNER JOIN school_year ON classroom.school_year_id = school_year.id
        WHERE classroom.disable = 0
        AND school_year.disable = 0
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

        $this->connectIfNeeded();
        if (!mysqli_begin_transaction($this->connection)) {
            throw new RuntimeException('Không thể bắt đầu giao dịch cập nhật.');
        }

        try {
            $teacher = $this->fetchOne(
                "SELECT teacher.id
                FROM teacher
                INNER JOIN teacher_type ON teacher.teacher_type_id = teacher_type.id
                WHERE teacher.id = {$teacherId}
                AND teacher.disable = 0
                AND teacher_type.teacher_type_column_name = '" . self::GVCN . "'"
            );
            if (!$teacher) {
                throw new InvalidArgumentException('Giáo viên này không phải giáo viên chủ nhiệm đang hoạt động.');
            }

            if ($fromClassroomId === null) {
                $assignment = $this->fetchOne(
                    "SELECT id FROM homeroom_assignment WHERE teacher_id = {$teacherId} LIMIT 1"
                );
                if ($assignment) {
                    throw new InvalidArgumentException('Giáo viên ở ô trống nhưng vẫn đang chủ nhiệm một lớp.');
                }
            } else {
                $sourceClass = $this->fetchOne(
                    "SELECT classroom.id
                    FROM classroom
                    INNER JOIN school_year ON classroom.school_year_id = school_year.id
                    WHERE classroom.id = {$fromClassroomId}
                    AND classroom.disable = 0
                    AND school_year.disable = 0"
                );
                if (!$sourceClass) {
                    throw new InvalidArgumentException('Lớp nguồn không còn hoạt động.');
                }

                $sourceAssignment = $this->fetchOne(
                    "SELECT id FROM homeroom_assignment
                    WHERE teacher_id = {$teacherId}
                    AND classroom_id = {$fromClassroomId}
                    LIMIT 1"
                );
                if (!$sourceAssignment) {
                    throw new InvalidArgumentException('Giáo viên không còn thuộc lớp nguồn.');
                }
            }

            if ($toClassroomId === null) {
                if ($fromClassroomId !== null) {
                    $this->execute("DELETE FROM homeroom_assignment WHERE teacher_id = {$teacherId}");
                }
                mysqli_commit($this->connection);
                return;
            }

            if ($fromClassroomId === $toClassroomId) {
                mysqli_commit($this->connection);
                return;
            }

            $targetClass = $this->fetchOne(
                "SELECT classroom.id
                FROM classroom
                INNER JOIN school_year ON classroom.school_year_id = school_year.id
                WHERE classroom.id = {$toClassroomId}
                AND classroom.disable = 0
                AND school_year.disable = 0"
            );
            if (!$targetClass) {
                throw new InvalidArgumentException('Lớp đích không còn hoạt động.');
            }

            $targetAssignment = $this->fetchOne(
                "SELECT teacher_id FROM homeroom_assignment
                WHERE classroom_id = {$toClassroomId}
                LIMIT 1"
            );

            if ($fromClassroomId === null) {
                if ($targetAssignment) {
                    $this->execute(
                        "DELETE FROM homeroom_assignment
                        WHERE teacher_id = {$targetAssignment['teacher_id']}"
                    );
                }
                $this->execute(
                    "INSERT INTO homeroom_assignment (teacher_id, classroom_id)
                    VALUES ({$teacherId}, {$toClassroomId})"
                );
                mysqli_commit($this->connection);
                return;
            }

            $this->execute("DELETE FROM homeroom_assignment WHERE teacher_id = {$teacherId}");

            if ($targetAssignment) {
                $targetTeacherId = (int)$targetAssignment['teacher_id'];
                $this->execute(
                    "DELETE FROM homeroom_assignment
                    WHERE teacher_id = {$targetTeacherId}"
                );
                $this->execute(
                    "INSERT INTO homeroom_assignment (teacher_id, classroom_id)
                    VALUES ({$targetTeacherId}, {$fromClassroomId})"
                );
            }

            $this->execute(
                "INSERT INTO homeroom_assignment (teacher_id, classroom_id)
                VALUES ({$teacherId}, {$toClassroomId})"
            );
            mysqli_commit($this->connection);
        } catch (Throwable $error) {
            mysqli_rollback($this->connection);
            throw $error;
        }
    }

    private function connectIfNeeded()
    {
        if (!$this->connection) {
            $this->connect();
        }
    }

    private function fetchOne($sql)
    {
        $result = mysqli_query($this->connection, $sql);
        if (!$result) {
            throw new RuntimeException('Lỗi truy vấn database: ' . mysqli_error($this->connection));
        }
        $row = mysqli_fetch_assoc($result);
        mysqli_free_result($result);
        return $row;
    }

    private function execute($sql)
    {
        if (!mysqli_query($this->connection, $sql)) {
            throw new RuntimeException('Lỗi cập nhật database: ' . mysqli_error($this->connection));
        }
    }

    public function delete_class($class_id)
    {
        $sql = "update classroom set disable = 1 where id = " . (int)$class_id;
        return $this->update($sql);
    }
}
