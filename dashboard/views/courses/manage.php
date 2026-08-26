<h4 class="fw-bold mb-4">Manage Courses</h4>

<!-- Main Table Card -->
<div class="custom-card">
    <div class="card-body p-4">
        <!-- We give this table a unique ID to initialize it via AJAX -->
        <table id="coursesDataTable" class="table table-hover align-middle w-100">
            <thead class="table-light">
                <tr>
                    <th>Course ID</th>
                    <th>Course Name</th>
                    <th>Category</th>
                    <th>Duration</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be loaded here dynamically by DataTables AJAX -->
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Course Modal -->
<div class="modal fade" id="editCourseModal" tabindex="-1" aria-labelledby="editCourseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="editCourseModalLabel">Edit Course Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateCourseForm">
                <div class="modal-body p-4">
                    <!-- Hidden input to store the Course ID being edited -->
                    <input type="hidden" name="course_id" id="edit_course_id">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Course Title</label>
                            <input type="text" name="title" id="edit_title" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="category_id" id="edit_category_id" class="form-select" required>
                                <option value="1">Web Development</option>
                                <option value="2">Cyber Security</option>
                                <option value="3">Data Science & AI</option>
                                <option value="4">Cloud Computing</option>
                                <option value="5">Mobile App Dev</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Duration (Months)</label>
                            <input type="number" name="duration" id="edit_duration" class="form-control" required>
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
    
    // 1. Initialize DataTable with Server AJAX
    // This connects directly to your fetch_all PHP endpoint
    var table = $('#coursesDataTable').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [10, 15, 20, 50],
        ajax: {
            url: 'ajax/course_action.php?action=fetch_all',
            dataSrc: '' // Expecting a flat JSON array
        },
        columns: [
            { data: 'course_code' },
            { 
                data: 'title',
                render: function(data) { return '<span class="fw-bold">' + data + '</span>'; }
            },
            { data: 'category_name' },
            { 
                data: 'duration_months',
                render: function(data) { return data + ' Months'; }
            },
            { 
                data: 'status',
                render: function(data) {
                    if(data === 'Active') return '<span class="badge bg-success">Active</span>';
                    return '<span class="badge bg-secondary">Inactive</span>';
                }
            },
            { 
                data: null, // Actions Column
                className: "text-center",
                render: function(data, type, row) {
                    return `
                        <button class="btn btn-sm btn-outline-primary me-1 btn-edit" data-id="${row.course_id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger btn-delete" data-id="${row.course_id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    `;
                }
            }
        ],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Quick filter..."
        }
    });

    // 2. Edit Button Click - Fetch single record and open Modal
    // We use document.on because the buttons are dynamically generated inside the table
    $(document).on('click', '.btn-edit', function() {
        let courseId = $(this).data('id');
        
        $.ajax({
            url: 'ajax/course_action.php',
            type: 'GET',
            data: { action: 'fetch_single', course_id: courseId },
            dataType: 'json',
            success: function(data) {
                // Populate the modal fields
                $('#edit_course_id').val(data.course_id);
                $('#edit_title').val(data.title);
                $('#edit_category_id').val(data.category_id);
                $('#edit_duration').val(data.duration_months);
                $('#edit_status').val(data.status);
                
                // Show the modal
                var editModal = new bootstrap.Modal(document.getElementById('editCourseModal'));
                editModal.show();
            }
        });
    });

    // 3. Update Form Submission
    $('#updateCourseForm').submit(function(e) {
        e.preventDefault();
        
        let formData = $(this).serialize() + '&action=update';

        $.ajax({
            url: 'ajax/course_action.php',
            type: 'POST',
            data: formData,
            success: function(response) {
                let res = JSON.parse(response);
                if(res.status === 'success') {
                    // Hide Modal
                    $('#editCourseModal').modal('hide');
                    $('.modal-backdrop').remove(); // Fix Bootstrap modal backdrop sticking
                    
                    // Show SweetAlert
                    Swal.fire('Updated!', res.message, 'success');
                    
                    // Reload DataTable Data without refreshing page
                    table.ajax.reload(null, false); 
                } else {
                    Swal.fire('Error!', res.message, 'error');
                }
            }
        });
    });

    // 4. Delete Button Logic
    $(document).on('click', '.btn-delete', function() {
        let courseId = $(this).data('id');
        
        Swal.fire({
            title: 'Are you sure?',
            text: "This course will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/course_action.php',
                    type: 'POST',
                    data: { action: 'delete', course_id: courseId },
                    success: function(response) {
                        let res = JSON.parse(response);
                        if(res.status === 'success') {
                            Swal.fire('Deleted!', res.message, 'success');
                            table.ajax.reload(null, false); // Reload table data silently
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