<?php
// Quick PHP snippet to load active courses for the edit dropdown dynamically
require_once '../../config/Database.php';
$db = (new Database())->getConnection();
$courses = $db->query("SELECT course_id, title FROM courses")->fetchAll(PDO::FETCH_ASSOC);
?>

<h4 class="fw-bold mb-4">All Enrolled Students</h4>

<!-- Main Table Card -->
<div class="custom-card">
    <div class="card-body p-4">
        <table id="studentsDataTable" class="table table-hover align-middle w-100">
            <thead class="table-light">
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Course</th>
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

<!-- Edit Student Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Student Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateStudentForm">
                <div class="modal-body p-4">
                    <!-- Hidden ID Field -->
                    <input type="hidden" name="student_id" id="edit_student_id">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">First Name</label>
                            <input type="text" name="first_name" id="edit_first_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Last Name</label>
                            <input type="text" name="last_name" id="edit_last_name" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mobile Number</label>
                            <input type="text" name="mobile" id="edit_mobile" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Enrolled Course</label>
                            <select name="enrolled_course_id" id="edit_course_id" class="form-select" required>
                                <?php foreach($courses as $course): ?>
                                    <option value="<?= $course['course_id'] ?>"><?= $course['title'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" id="edit_status" class="form-select">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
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
    var table = $('#studentsDataTable').DataTable({
        responsive: true,
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        ajax: {
            url: 'ajax/student_action.php?action=fetch_all',
            dataSrc: ''
        },
        columns: [
            { data: 'student_code' },
            { 
                data: null, 
                render: function(data, type, row) { 
                    return '<span class="fw-bold">' + row.first_name + ' ' + row.last_name + '</span>'; 
                }
            },
            { data: 'email' },
            { data: 'mobile' },
            { data: 'course_name' },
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
                        <button class="btn btn-sm btn-outline-primary me-1 btn-edit" data-id="${row.student_id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger btn-delete" data-id="${row.student_id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    `;
                }
            }
        ],
        language: { search: "_INPUT_", searchPlaceholder: "Search students..." }
    });

    // 2. Edit Button Click
    $(document).on('click', '.btn-edit', function() {
        let studentId = $(this).data('id');
        
        $.ajax({
            url: 'ajax/student_action.php',
            type: 'GET',
            data: { action: 'fetch_single', student_id: studentId },
            dataType: 'json',
            success: function(data) {
                $('#edit_student_id').val(data.student_id);
                $('#edit_first_name').val(data.first_name);
                $('#edit_last_name').val(data.last_name);
                $('#edit_email').val(data.email);
                $('#edit_mobile').val(data.mobile);
                $('#edit_course_id').val(data.enrolled_course_id);
                $('#edit_status').val(data.status);
                
                var editModal = new bootstrap.Modal(document.getElementById('editStudentModal'));
                editModal.show();
            }
        });
    });

    // 3. Update Form Submission
    $('#updateStudentForm').submit(function(e) {
        e.preventDefault();
        
        let formData = $(this).serialize() + '&action=update';

        $.ajax({
            url: 'ajax/student_action.php',
            type: 'POST',
            data: formData,
            success: function(response) {
                let res = JSON.parse(response);
                if(res.status === 'success') {
                    $('#editStudentModal').modal('hide');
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
        let studentId = $(this).data('id');
        
        Swal.fire({
            title: 'Are you sure?',
            text: "This student record will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/student_action.php',
                    type: 'POST',
                    data: { action: 'delete', student_id: studentId },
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