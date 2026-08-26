<h4 class="fw-bold mb-4">Create New Course</h4>
<div class="custom-card">
    <div class="card-header-custom">
        <h6 class="mb-0 fw-bold">Course Details</h6>
    </div>
    <div class="card-body p-4">
        <!-- Added enctype for file uploads and an ID for AJAX -->
        <form id="createCourseForm" enctype="multipart/form-data">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Course Title</label>
                    <!-- Added name="title" -->
                    <input type="text" name="title" class="form-control" placeholder="e.g. Advanced Cloud Architecture" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Category</label>
                    <!-- Added name="category_id" -->
                    <select name="category_id" class="form-select" required>
                        <option value="">Select Category...</option>
                        <!-- In a fully dynamic system, you would populate these from the DB using PHP -->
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
                    <!-- Added name="duration" -->
                    <input type="number" name="duration" class="form-control" placeholder="6" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Status</label>
                    <!-- Added name="status" -->
                    <select name="status" class="form-select">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <!-- Added name="description" -->
                <textarea name="description" class="form-control" rows="4" placeholder="Comprehensive course syllabus and details..." required></textarea>
            </div>
            
            <div class="mb-4">
                <label class="form-label fw-semibold">Upload Thumbnail</label>
                <!-- Added name="thumbnail" -->
                <input class="form-control" type="file" name="thumbnail" accept="image/*" required>
            </div>
            
            <hr>
            
            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-2"></i> Submit Course
            </button>
            <button type="reset" class="btn btn-light ms-2">Reset</button>
        </form>
    </div>
</div>

<!-- AJAX Submission Logic specific to this view -->
<script>
$(document).ready(function() {
    $('#createCourseForm').submit(function(e) {
        e.preventDefault();
        
        // Use FormData to capture all inputs and the file upload
        let formData = new FormData(this);
        formData.append('action', 'create'); // Tell the backend what to do

        // Optional: Show a loading state on the button
        let submitBtn = $(this).find('button[type="submit"]');
        let originalBtnHtml = submitBtn.html();
        submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i> Saving...').prop('disabled', true);

        $.ajax({
            url: 'ajax/course_action.php', // Points to the file we created earlier
            type: 'POST',
            data: formData,
            contentType: false, // Required for FormData (files)
            processData: false, // Required for FormData (files)
            success: function(response) {
                try {
                    let res = JSON.parse(response);
                    if(res.status === 'success') {
                        // Using your existing SweetAlert2 setup
                        Swal.fire({
                            icon: 'success',
                            title: 'Course Created!',
                            text: res.message,
                            confirmButtonColor: '#0d6efd'
                        });
                        $('#createCourseForm')[0].reset(); // Clear the form on success
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed',
                            text: res.message,
                            confirmButtonColor: '#dc3545'
                        });
                    }
                } catch(e) {
                    console.error("Invalid JSON response", response);
                    Swal.fire('Error', 'An unexpected error occurred.', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Server communication failed.', 'error');
            },
            complete: function() {
                // Restore the button state
                submitBtn.html(originalBtnHtml).prop('disabled', false);
            }
        });
    });
});
</script>