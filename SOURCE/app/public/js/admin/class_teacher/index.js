$(document).on('click', '.change-class', function () {
    const teacher_id = $(this).data('teacher-id');
    const classroom_id = $(this).data('classroom-id');

    console.log(teacher_id, classroom_id);
});

