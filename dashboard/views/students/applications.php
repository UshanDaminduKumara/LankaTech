<h4 class="fw-bold mb-4">Student Applications (From Frontend Form)</h4>

<div class="custom-card">
    <div class="card-body p-4">
        <table id="applicationsDataTable" class="table table-hover align-middle w-100">
            <thead class="table-light">
                <tr>
                    <th>App ID</th>
                    <th>Student Name</th>
                    <th>Course Applied</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Populated by AJAX -->
            </tbody>
        </table>
    </div>
</div>

<!-- View Application Modal -->
<div class="modal fade" id="viewAppModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Application Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <small class="text-muted fw-bold d-block">Applicant Name</small>
                    <span id="view_name" class="fs-5 fw-semibold text-dark"></span>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted fw-bold d-block">Email</small>
                        <span id="view_email"></span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted fw-bold d-block">Mobile</small>
                        <span id="view_mobile"></span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted fw-bold d-block">Course Applied</small>
                        <span id="view_course" class="text-primary fw-bold"></span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted fw-bold d-block">Application Date</small>
                        <span id="view_date"></span>
                    </div>
                </div>
                <div class="mb-2">
                    <small class="text-muted fw-bold d-block">Current Status</small>
                    <span id="view_status_badge"></span>
                </div>
            </div>
            <div class="modal-footer bg-light" id="modal_action_buttons">
                <!-- Action buttons will be injected here dynamically based on status -->
            </div>
        </div>
    </div>
</div>

<!-- AJAX Scripts -->
<script>
$(document).ready(function() {
    
    // 1. Initialize DataTable
    var table = $('#applicationsDataTable').DataTable({
        responsive: true,
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        ajax: {
            url: 'ajax/application_action.php?action=fetch_all',
            dataSrc: ''
        },
        columnDefs: [
            { width: "12%", targets: 0 },// Makes the first column (App ID) short/narrow
            { width: "20%", targets: 5 } 
        ],
        columns: [
            { data: 'app_code' },
            { 
                data: null, 
                render: function(data, type, row) { 
                    return '<span class="fw-bold">' + row.first_name + ' ' + row.last_name + '</span>'; 
                }
            },
            { data: 'course_name' },
            { data: 'formatted_date' },
            { 
                data: 'status',
                render: function(data) {
                    if(data === 'Approved') return '<span class="badge bg-success">Approved</span>';
                    if(data === 'Rejected') return '<span class="badge bg-danger">Rejected</span>';
                    return '<span class="badge bg-warning text-dark">Pending</span>';
                }
            },
            { 
                data: null,
                className: "text-center",
                render: function(data, type, row) {
                    // Disable approve/reject if it's already processed
                    let disableAttr = (row.status !== 'Pending') ? 'disabled' : '';
                    let btnClassApprove = (row.status !== 'Pending') ? 'btn-secondary' : 'btn-success';
                    let btnClassReject = (row.status !== 'Pending') ? 'btn-secondary' : 'btn-danger';

                    return `
                        <!-- View Button -->
                        <button class="btn btn-sm btn-info text-white me-1 btn-view" data-id="${row.application_id}">
                            <i class="fas fa-eye"></i>
                        </button>
                        <!-- Approve Button -->
                        <button class="btn btn-sm ${btnClassApprove} me-1 btn-action" data-id="${row.application_id}" data-action="Approved" ${disableAttr}>
                            <i class="fas fa-check"></i>
                        </button>
                        <!-- Reject Button -->
                        <button class="btn btn-sm ${btnClassReject} me-1 btn-action" data-id="${row.application_id}" data-action="Rejected" ${disableAttr}>
                            <i class="fas fa-times"></i>
                        </button>
                        <!-- Delete Button -->
                        <button class="btn btn-sm btn-outline-danger btn-delete" data-id="${row.application_id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    `;
                }
            }
        ],
        language: { search: "_INPUT_", searchPlaceholder: "Search applications..." }
    });

    // 2. View Button Logic (Opens Modal & populates it)
    $(document).on('click', '.btn-view', function() {
        let appId = $(this).data('id');
        
        $.ajax({
            url: 'ajax/application_action.php',
            type: 'GET',
            data: { action: 'fetch_single', app_id: appId },
            dataType: 'json',
            success: function(data) {
                $('#view_name').text(data.first_name + ' ' + data.last_name);
                $('#view_email').text(data.email);
                $('#view_mobile').text(data.mobile);
                $('#view_course').text(data.course_name);
                $('#view_date').text(data.formatted_date);
                
                // Status Badge in Modal
                if(data.status === 'Approved') $('#view_status_badge').html('<span class="badge bg-success">Approved</span>');
                else if(data.status === 'Rejected') $('#view_status_badge').html('<span class="badge bg-danger">Rejected</span>');
                else $('#view_status_badge').html('<span class="badge bg-warning text-dark">Pending</span>');

                // Dynamic Footer Buttons in Modal
                let footerHtml = '';
                if(data.status === 'Pending') {
                    footerHtml = `
                        <button type="button" class="btn btn-success btn-action" data-id="${data.application_id}" data-action="Approved">
                            <i class="fas fa-check me-1"></i> Approve
                        </button>
                        <button type="button" class="btn btn-danger btn-action" data-id="${data.application_id}" data-action="Rejected">
                            <i class="fas fa-times me-1"></i> Reject
                        </button>
                    `;
                } else {
                    footerHtml = `<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>`;
                }
                $('#modal_action_buttons').html(footerHtml);
                
                // Show Modal
                var viewModal = new bootstrap.Modal(document.getElementById('viewAppModal'));
                viewModal.show();
            }
        });
    });

    // 3. Status Action Logic (Handles Approve/Reject from BOTH the table and the modal)
    $(document).on('click', '.btn-action', function() {
        let appId = $(this).data('id');
        let newStatus = $(this).data('action'); // "Approved" or "Rejected"
        let confirmColor = (newStatus === 'Approved') ? '#198754' : '#dc3545';
        
        Swal.fire({
            title: 'Are you sure?',
            text: `You are about to mark this application as ${newStatus}.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: confirmColor,
            cancelButtonColor: '#6c757d',
            confirmButtonText: `Yes, ${newStatus} it!`
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/application_action.php',
                    type: 'POST',
                    data: { action: 'update_status', app_id: appId, status: newStatus },
                    success: function(response) {
                        let res = JSON.parse(response);
                        if(res.status === 'success') {
                            $('#viewAppModal').modal('hide');
                            $('.modal-backdrop').remove();
                            Swal.fire('Completed!', res.message, 'success');
                            table.ajax.reload(null, false); 
                        } else {
                            Swal.fire('Error!', res.message, 'error');
                        }
                    }
                });
            }
        });
    });

    // 4. Delete Logic
    $(document).on('click', '.btn-delete', function() {
        let appId = $(this).data('id');
        
        Swal.fire({
            title: 'Delete Application?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/application_action.php',
                    type: 'POST',
                    data: { action: 'delete', app_id: appId },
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