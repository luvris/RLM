<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tasks</title>
</head>

<body>
    <div>
        <h1>
            เพิ่มงานใหม่
        </h1>
        <form action="/tasks" method="POST">
            @csrf

            <div>
                <label>
                    กรอกงานใหม่
                </label>
                <input type="text" name="task_name" value="{{ old('task_name') }}">

                <button type="submit">
                    บันทึก
                </button>

                @if (session('success'))
                    <p style="color: green">
                        {{ session('success') }}
                    </p>
                @endif
                @error('task_name')
                    <p style="color: red;">
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </form>
    </div>

    <hr>
    <h1>งานที่มี</h1>
    @foreach ($tasks as $task)
        <div>
            <p>ชื่องาน : {{ $task->task_name }}</p>
            <p>
                สถานะของงาน : {{ $task->status ? 'done' : 'not done' }}
            </p>
            <button type="button" onclick="openEditModal({{ $task->id }}, '{{ addslashes($task->task_name) }}')">
                แก้ไข
            </button>
        </div>
        <hr>
    @endforeach


        <dialog id="editTaskModal">
            <form method="POST" id="editTaskForm">
                @csrf
                @method('PUT')
                <h2>
                    แก้ไขข้อมูล
                </h2>
                <div>
                    <label>
                        ชื่องาน
                    </label>
                    <input type="text" name="task_name" id="editTaskName">
                </div>

                <div style="margin-top: 10px;">
                    <button type="submit">
                        บันทึกการแก้ข้อมูล
                    </button>
                    <button type="button" onclick="closeEditModal()">
                        ยกเลิก
                    </button>
                </div>
            </form>
        </dialog>

        <script>
            const editModal = document.getElementById('editTaskModal');
            const editTaskForm = document.getElementById('editTaskForm');
            const editTaskNameInput = document.getElementById('editTaskName');

            function openEditModal(id, taskName){
                editTaskForm.action = `/tasks/${id}`;

                editTaskNameInput.value = taskName;

                if(typeof editModal.showModal === 'function'){
                    editModal.showModal();
                }else {
                    alert('This browser not support dialog element')
                }
            }

            function closeEditModal() {
                editModal.close();
            }

        </script>

</body>

</html>
