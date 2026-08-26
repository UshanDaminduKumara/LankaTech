</div> <!-- Close Wrapper from header -->

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js for Dashboard Charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <script>
        $(document).ready(function() {
            // 1. Sidebar Toggle Mobile
            $("#menu-toggle").click(function(e) {
                e.preventDefault();
                $("#wrapper").toggleClass("toggled");
            });

            // 2. AJAX Routing Logic
            $('.nav-trigger').click(function(e) {
                e.preventDefault();
                
                // Update active state
                $('.nav-trigger').removeClass('active');
                $(this).addClass('active');

                // Get the file path to load
                let pageToLoad = $(this).attr('data-page');

                if (pageToLoad) {
                    // Show a simple loading state
                    $('#main-content').html('<div class="d-flex justify-content-center mt-5"><div class="spinner-border text-primary" role="status"></div></div>');
                    
                    // Fetch the PHP file via AJAX
                    $.ajax({
                        url: pageToLoad,
                        type: 'GET',
                        success: function(response) {
                            $('#main-content').html(response); // Inject the PHP file's HTML
                            
                            // Re-initialize DataTables if the newly loaded view contains a table
                            if ($('.data-table').length) {
                                $('.data-table').DataTable({
                                    responsive: true,
                                    pageLength: 5,
                                    lengthMenu: [5, 10, 25, 50],
                                    language: {
                                        search: "_INPUT_",
                                        searchPlaceholder: "Quick filter..."
                                    }
                                });
                            }

                            // Re-initialize Charts if the dashboard view is loaded
                            if ($('#enrollmentChart').length) {
                                initDashboardCharts();
                            }
                        },
                        error: function() {
                            $('#main-content').html('<div class="alert alert-danger mt-4">Failed to load module. Please check if the file exists.</div>');
                        }
                    });
                }

                if ($(window).width() <= 768) {
                    $("#wrapper").removeClass("toggled");
                }
            });

            // Load the default dashboard page automatically when index.php opens
            $('.sidebar-link.active').trigger('click');

            // 3. Global Form Submissions (Delegated for dynamically loaded content)
            $(document).on('submit', 'form', function(e) {
                e.preventDefault();
                Swal.fire({
                    icon: 'success',
                    title: 'Action Triggered!',
                    text: 'In the real app, this will send data to your PHP CRUD classes.',
                    confirmButtonColor: '#0d6efd'
                });
                this.reset();
            });

            // 4. Global Delete & Approve Interactions (Delegated)
            $(document).on('click', '.btn-delete, .btn-reject', function() {
                let row = $(this).closest('tr');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You are about to delete or reject this record!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, proceed'
                }).then((result) => {
                    if (result.isConfirmed) {
                        row.fadeOut(300, function() { $(this).remove(); });
                        Swal.fire('Completed', 'The record has been updated.', 'success');
                    }
                });
            });

            $(document).on('click', '.btn-approve', function() {
                let row = $(this).closest('tr');
                Swal.fire({
                    icon: 'success',
                    title: 'Student Approved',
                    text: 'Application approved! Student profile created.',
                    timer: 1800,
                    showConfirmButton: false
                });
                row.find('td:eq(4)').html('<span class="badge bg-success">Approved</span>');
                $(this).prop('disabled', true);
            });

            // Function to load charts only when Dashboard is active
            function initDashboardCharts() {
                const ctx1 = document.getElementById('enrollmentChart');
                if (ctx1) {
                    new Chart(ctx1.getContext('2d'), {
                        type: 'line',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
                            datasets: [{
                                label: 'New Registrations',
                                data: [65, 85, 120, 140, 190, 210, 290, 380],
                                borderColor: '#0d6efd',
                                backgroundColor: 'rgba(13, 110, 253, 0.08)',
                                fill: true, tension: 0.35, borderWidth: 3, pointRadius: 4, pointBackgroundColor: '#0d6efd'
                            }]
                        },
                        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { grid: { borderDash: [4, 4] } }, x: { grid: { display: false } } } }
                    });
                }

                const ctx2 = document.getElementById('courseDistributionChart');
                if (ctx2) {
                    new Chart(ctx2.getContext('2d'), {
                        type: 'doughnut',
                        data: {
                            labels: ['Full-Stack Dev', 'Cyber Security', 'Data Science', 'Cloud DevOps'],
                            datasets: [{ data: [42, 28, 18, 12], backgroundColor: ['#0d6efd', '#10b981', '#f59e0b', '#06b6d4'], borderWidth: 0 }]
                        },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
                    });
                }
            }
        });
    </script>
</body>
</html>