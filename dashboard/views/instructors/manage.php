<h4 class="fw-bold mb-4">Manage Instructors</h4>

<!-- Main Table Card -->
<div class="custom-card">
    <div class="card-body p-4">
        <table id="instructorsDataTable" class="table table-hover align-middle w-100">
            <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Expertise</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Populated by DataTables AJAX -->
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Instructor Modal -->
<div class="modal fade" id="editInstructorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Instructor Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateInstructorForm">
                <div class="modal-body p-4">
                    <!-- Hidden ID Field -->
                    <input type="hidden" name="instructor_id" id="edit_instructor_id">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="full_name" id="edit_full_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="text" name="phone" id="edit_phone" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" id="edit_status" class="form-select">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Expertise / Domain</label>
                        <input type="text" name="expertise" id="edit_expertise" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- AJAX Logic specific to this view -->
<script>
$(document).ready(function() {
    
    // 1. Initialize DataTable
    var table = $('#instructorsDataTable').DataTable({
        responsive: true,
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        ajax: {
            url: 'ajax/instructor_action.php?action=fetch_all',
            dataSrc: ''
        },
        columns: [
            { data: 'instructor_code' },
            { data: 'full_name', render: function(data) { return '<span class="fw-bold">' + data + '</span>'; }},
            { data: 'email' },
            { data: 'expertise' },
            { 
                data: 'status',
                render: function(data) {
                    if(data === 'Active') return '<span class="badge bg-success">Active</span>';
                    return '<span class="badge bg-secondary">Inactive</span>';
                }
            },
            { 
                data: null,
                className: "text-center",
                render: function(data, type, row) {
                    return `
                        <button class="btn btn-sm btn-outline-primary me-1 btn-edit" data-id="${row.instructor_id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger btn-delete" data-id="${row.instructor_id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    `;
                }
            }
        ],
        language: { search: "_INPUT_", searchPlaceholder: "Search instructors..." }
    });

    // 2. Edit Button Click
    $(document).on('click', '.btn-edit', function() {
        let instructorId = $(this).data('id');
        
        $.ajax({
            url: 'ajax/instructor_action.php',
            type: 'GET',
            data: { action: 'fetch_single', instructor_id: instructorId },
            dataType: 'json',
            success: function(data) {
                $('#edit_instructor_id').val(data.instructor_id);
                $('#edit_full_name').val(data.full_name);
                $('#edit_email').val(data.email);
                $('#edit_phone').val(data.phone);
                $('#edit_expertise').val(data.expertise);
                $('#edit_status').val(data.status);
                
                var editModal = new bootstrap.Modal(document.getElementById('editInstructorModal'));
                editModal.show();
            }
        });
    });

    // 3. Update Form Submission
    $('#updateInstructorForm').submit(function(e) {
        e.preventDefault();
        
        let formData = $(this).serialize() + '&action=update';

        $.ajax({
            url: 'ajax/instructor_action.php',
            type: 'POST',
            data: formData,
            success: function(response) {
                let res = JSON.parse(response);
                if(res.status === 'success') {
                    $('#editInstructorModal').modal('hide');
                    $('.modal-backdrop').remove();
                    Swal.fire('Updated!', res.message, 'success');
                    table.ajax.reload(null, false); 
                } else {
                    Swal.fire('Error!', res.message, 'error');
                }
            }
        });
    });

    // 4. Delete Button Logic
    $(document).on('click', '.btn-delete', function() {
        let instructorId = $(this).data('id');
        
        Swal.fire({
            title: 'Are you sure?',
            text: "This instructor will be removed from the system!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/instructor_action.php',
                    type: 'POST',
                    data: { action: 'delete', instructor_id: instructorId },
                    success: function(response) {
                        let res = JSON.parse(response);
                        if(res.status === 'success') {
                            Swal.fire('Deleted!', res.message, 'success');
                            table.ajax.reload(null, false);
                        } else {
                            Swal.fire('Error!', res.message, 'error');
                        }
                    }
                });
            }
        });
    });

});
</script>