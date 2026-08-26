<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Executive Dashboard</h4>
    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
        <i class="fas fa-calendar-alt me-1"></i> Current Year
    </span>
</div>

<!-- KPI Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card bg-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1 small fw-bold">TOTAL ENROLLED</h6>
                    <h3 class="fw-bold mb-0" id="kpi_total_students"><i class="fas fa-spinner fa-spin fs-5 text-muted"></i></h3>
                    <small class="text-success"><i class="fas fa-arrow-up me-1"></i>Registered Students</small>
                </div>
                <div class="icon-circle bg-primary bg-opacity-10 text-primary"><i class="fas fa-user-graduate"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card bg-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1 small fw-bold">PENDING APPLICATIONS</h6>
                    <h3 class="fw-bold mb-0" id="kpi_pending_apps"><i class="fas fa-spinner fa-spin fs-5 text-muted"></i></h3>
                    <small class="text-warning"><i class="fas fa-clock me-1"></i>Action required</small>
                </div>
                <div class="icon-circle bg-warning bg-opacity-10 text-warning"><i class="fas fa-file-signature"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card bg-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1 small fw-bold">ACTIVE COURSES</h6>
                    <h3 class="fw-bold mb-0" id="kpi_active_courses"><i class="fas fa-spinner fa-spin fs-5 text-muted"></i></h3>
                    <small class="text-info"><i class="fas fa-book-reader me-1"></i>Running Batches</small>
                </div>
                <div class="icon-circle bg-info bg-opacity-10 text-info"><i class="fas fa-chalkboard"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card bg-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1 small fw-bold">ACTIVE INSTRUCTORS</h6>
                    <h3 class="fw-bold mb-0" id="kpi_active_instructors"><i class="fas fa-spinner fa-spin fs-5 text-muted"></i></h3>
                    <small class="text-success"><i class="fas fa-chalkboard-teacher me-1"></i>Assigned Faculty</small>
                </div>
                <div class="icon-circle bg-success bg-opacity-10 text-success"><i class="fas fa-id-badge"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="custom-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Monthly Student Registrations</h5>
                <span class="text-muted small">Live DB Data</span>
            </div>
            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="enrollmentChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="custom-card p-4 h-100">
            <h5 class="fw-bold mb-3">Course Distribution</h5>
            <div style="position: relative; height: 260px; width: 100%;">
                <canvas id="courseDistributionChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Professional Advertisement Area -->


<script>
// Declare globally to prevent "Canvas is already in use" errors during SPA navigation
var enrollChart = null;
var distChart = null;

$(document).ready(function() {
    
    // Fetch data using AJAX
    $.ajax({
        url: 'ajax/dashboard_action.php',
        type: 'GET',
        data: { action: 'fetch_dashboard_data' },
        dataType: 'json',
        success: function(response) {
            
            // 1. Update KPI UI
            $('#kpi_total_students').text(response.kpi.students);
            $('#kpi_pending_apps').text(response.kpi.pending);
            $('#kpi_active_courses').text(response.kpi.courses);
            $('#kpi_active_instructors').text(response.kpi.instructors);

            // 2. Line Chart Logic
            // Convert {"1": 0, "2": 5...} into a clean array [0, 5...]
            const monthlyValues = Object.values(response.monthly); 
            
            const ctx1 = document.getElementById('enrollmentChart');
            if (ctx1) {
                if(enrollChart) enrollChart.destroy();
                
                enrollChart = new Chart(ctx1.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [{
                            label: 'New Registrations',
                            data: monthlyValues,
                            borderColor: '#0d6efd',
                            backgroundColor: 'rgba(13, 110, 253, 0.08)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 3,
                            pointRadius: 4,
                            pointBackgroundColor: '#0d6efd'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { borderDash: [4, 4] } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }

            // 3. Doughnut Chart Logic
            // Extract titles and counts from the array of objects
            const distLabels = response.distribution.map(item => item.title);
            const distValues = response.distribution.map(item => item.count);
            
            const ctx2 = document.getElementById('courseDistributionChart');
            if (ctx2) {
                if(distChart) distChart.destroy();
                
                const bgColors = ['#0d6efd', '#10b981', '#f59e0b', '#06b6d4', '#8b5cf6', '#ef4444', '#14b8a6', '#f97316'];
                
                distChart = new Chart(ctx2.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: distLabels,
                        datasets: [{
                            data: distValues,
                            backgroundColor: bgColors.slice(0, distLabels.length),
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom' } }
                    }
                });
            }
        },
        error: function() {
            console.error("AJAX Error: Failed to fetch dashboard data.");
            $('#kpi_total_students, #kpi_pending_apps, #kpi_active_courses, #kpi_active_instructors').text("Error");
        }
    });
});
</script>