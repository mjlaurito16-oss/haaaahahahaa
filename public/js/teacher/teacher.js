$(document).ready(function () {
    const $table = $('#teacherTable');
    const csrfToken = $('input[name="csrf_test_name"]').val();

    const dataTable = $table.DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: baseUrl + 'teacher/fetchRecords',
            type: 'POST',
            data: function(d) { d.csrf_test_name = $('input[name="csrf_test_name"]').val(); }
        },
        columns: [
            { data: 'row_number' },
            { data: 'name' },
            { data: 'bday' },
            { data: 'address' },
            {
                data: null,
                render: function (data, type, row) {
                    return `
                    <button class="btn btn-sm btn-warning edit-btn" data-id="${row.id}"><i class="far fa-edit"></i></button>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="${row.id}"><i class="fas fa-trash-alt"></i></button>`;
                }
            }
        ]
    });

    $('#addTeacherForm').on('submit', function (e) {
        e.preventDefault();
        $.ajax({
            url: baseUrl + 'teacher/save',
            method: 'POST',
            data: $(this).serialize(),
            success: function (res) {
                if (res.status === 'success') {
                    $('#AddTeacherModal').modal('hide');
                    dataTable.ajax.reload();
                    toastr.success('Teacher added!');
                }
            }
        });
    });

    $(document).on('click', '.edit-btn', function () {
        const id = $(this).data('id');
        $.get(baseUrl + 'teacher/edit/' + id, function (res) {
            $('#teacherId').val(res.data.id);
            $('#edit_name').val(res.data.name);
            $('#edit_bday').val(res.data.bday);
            $('#edit_address').val(res.data.address);
            $('#editTeacherModal').modal('show');
        });
    });

    $('#editTeacherForm').on('submit', function (e) {
        e.preventDefault();
        $.ajax({
            url: baseUrl + 'teacher/update',
            method: 'POST',
            data: $(this).serialize(),
            success: function (res) {
                if (res.success) {
                    $('#editTeacherModal').modal('hide');
                    dataTable.ajax.reload();
                    toastr.success('Teacher updated!');
                }
            }
        });
    });

    $(document).on('click', '.delete-btn', function () {
        if (confirm('Delete this teacher?')) {
            const id = $(this).data('id');
            $.ajax({
                url: baseUrl + 'teacher/delete/' + id,
                method: 'DELETE',
                headers: {'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken},
                success: function () {
                    dataTable.ajax.reload();
                    toastr.success('Teacher deleted!');
                }
            });
        }
    });
});