const app = document.getElementById('classTeacherApp');
let draggedCard = null;

if (app) {
    const endpoint = app.dataset.endpoint;

    document.addEventListener('dragstart', function (event) {
        const card = event.target.closest('.teacher-card');
        if (!card || !event.dataTransfer) return;

        draggedCard = card;
        card.classList.add('dragging');
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', card.dataset.teacherId);
    });

    document.addEventListener('dragend', function () {
        if (draggedCard) draggedCard.classList.remove('dragging');
        draggedCard = null;
        document.querySelectorAll('.drop-zone.drag-over').forEach(function (zone) {
            zone.classList.remove('drag-over');
        });
    });

    document.querySelectorAll('.drop-zone').forEach(function (zone) {
        zone.addEventListener('dragover', function (event) {
            event.preventDefault();
            if (event.dataTransfer) event.dataTransfer.dropEffect = 'move';
            zone.classList.add('drag-over');
        });

        zone.addEventListener('dragleave', function (event) {
            if (!zone.contains(event.relatedTarget)) {
                zone.classList.remove('drag-over');
            }
        });

        zone.addEventListener('drop', async function (event) {
            event.preventDefault();
            zone.classList.remove('drag-over');

            if (!draggedCard) return;

            const teacherId = draggedCard.dataset.teacherId;
            const fromClassroomId = draggedCard.dataset.fromClassroomId || '';
            const toClassroomId = zone.dataset.classroomId || '';

            if (fromClassroomId === toClassroomId) return;

            const body = new URLSearchParams({
                teacher_id: teacherId,
                from_classroom_id: fromClassroomId,
                to_classroom_id: toClassroomId,
            });

            try {
                const response = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: body.toString(),
                });
                const result = await response.json();

                if (!response.ok || !result.ok) {
                    throw new Error(result.message || 'Không thể cập nhật phân công.');
                }

                window.location.reload();
            } catch (error) {
                alert(error.message || 'Không thể cập nhật phân công.');
            }
        });
    });
}

