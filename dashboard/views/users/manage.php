<h4 class="fw-bold mb-4">Manage System Users</h4>

<!-- Main Table Card -->
<div class="custom-card">
    <div class="card-body p-4">
        <table id="usersDataTable" class="table table-hover align-middle w-100">
            <thead class="table-light">
                <tr>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>Email Address</th>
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

<!-- AJAX Logic specific to this view -->
<script>
$(document).ready(function() {
    
    // 1. Initialize DataTable
    var table = $('#usersDataTable').DataTable({
        responsive: true,
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        ajax: {
            url: 'ajax/user_action.php?action=fetch_all',
            dataSrc: ''
        },
        columns: [
            { data: 'user_id' },
            { 
                data: 'username',
                render: function(data) { return '<span class="fw-bold text-primary">@' + data + '</span>'; }
            },
            { data: 'email' },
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
                    // Decide toggle button icon/color based on current status
                    let toggleIcon = (row.status === 'Active') ? 'fa-toggle-on text-success' : 'fa-toggle-off text-secondary';
                    
                    return `
                        <!-- Toggle Status Button -->
                        <button class="btn btn-sm btn-light border me-1 btn-toggle-status" data-id="${row.user_id}" data-status="${row.status}" title="Toggle Status">
                            <i class="fas ${toggleIcon} fs-5 align-middle"></i>
                        </button>
                        
                        <!-- Delete Button -->
                        <button class="btn btn-sm btn-outline-danger btn-delete" data-id="${row.user_id}" title="Delete User">
                            <i class="fas fa-trash"></i>
                        </button>
                    `;
                }
            }
        ],
        language: { search: "_INPUT_", searchPlaceholder: "Search users..." }
    });

    // 2. Toggle Status Logic
    $(document).on('click', '.btn-toggle-status', function() {
        let userId = $(this).data('id');
        let currentStatus = $(this).data('status');
        
        $.ajax({
            url: 'ajax/user_action.php',
            type: 'POST',
            data: { action: 'toggle_status', user_id: userId, current_status: currentStatus },
            success: function(response) {
                let res = JSON.parse(response);
                if(res.status === 'success') {
                    // Show a tiny non-intrusive toast alert
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'User is now ' + res.new_status,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    // Reload table silently
                    table.ajax.reload(null, false);
                } else {
                    Swal.fire('Error!', res.message, 'error');
                }
            }
        });
    });

    // 3. Delete Logic
    $(document).on('click', '.btn-delete', function() {
        let userId = $(this).data('id');
        
        Swal.fire({
            title: 'Delete User?',
            text: "This user account will be permanently removed!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/user_action.php',
                    type: 'POST',
                    data: { action: 'delete', user_id: userId },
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