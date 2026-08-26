<h4 class="fw-bold mb-4">Create New Instructor</h4>
<div class="custom-card">
    <div class="card-header-custom">
        <h6 class="mb-0 fw-bold">Instructor Information</h6>
    </div>
    <div class="card-body p-4">
        <form id="createInstructorForm">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text" name="full_name" class="form-control" placeholder="e.g. Dr. Nuwan Senanayake" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="nuwan.s@lankatech.lk" required>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Phone Number</label>
                    <input type="tel" name="phone" class="form-control" placeholder="+94 77 123 4567" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label fw-semibold">Expertise / Domain</label>
                <input type="text" name="expertise" class="form-control" placeholder="e.g. Cloud Security, Microservices, Kubernetes" required>
            </div>
            
            <hr>
            
            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-user-plus me-2"></i> Register Instructor
            </button>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#createInstructorForm').submit(function(e) {
        e.preventDefault();
        
        // Serialize the form data and append the action
        let formData = $(this).serialize() + '&action=create';
        
        // Button loading state
        let submitBtn = $(this).find('button[type="submit"]');
        let originalBtnHtml = submitBtn.html();
        submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i> Registering...').prop('disabled', true);

        $.ajax({
            url: 'ajax/instructor_action.php',
            type: 'POST',
            data: formData,
            success: function(response) {
                try {
                    let res = JSON.parse(response);
                    if(res.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Registered!',
                            text: res.message,
                            confirmButtonColor: '#0d6efd'
                        });
                        $('#createInstructorForm')[0].reset(); // Clear the form
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Registration Failed',
                            text: res.message,
                            confirmButtonColor: '#dc3545'
                        });
                    }
                } catch(e) {
                    Swal.fire('Error', 'Invalid server response.', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Could not connect to the server.', 'error');
            },
            complete: function() {
                // Restore button state
                submitBtn.html(originalBtnHtml).prop('disabled', false);
            }
        });
    });
});
</script>