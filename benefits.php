<?php
include 'config.php';

// 2. Place the Stat Card logic here
$enrolled_count_query = "SELECT COUNT(DISTINCT id) as total FROM employee_benefits";
$enrolled_count_result = mysqli_fetch_assoc(mysqli_query($conn, $enrolled_count_query));
$total_enrolled = $enrolled_count_result['total'];

$total_emp_query = "SELECT COUNT(*) as total FROM employees";
$total_emp_result = mysqli_query($conn, $total_emp_query);
$total_emp_data = mysqli_fetch_assoc($total_emp_result);
$total_employees = $total_emp_data['total'];

$coverage_pct = ($total_employees > 0) ? round(($total_enrolled / $total_employees) * 100) : 0;

$cost_query = "SELECT SUM(approved_amount) as total 
               FROM benefit_claims 
               WHERE status = 'Approved'";

$cost_result = mysqli_query($conn, $cost_query);
$cost_data = mysqli_fetch_assoc($cost_result);
$total_benefit_cost = $cost_data['total'] ?? 0;
// 3. Your existing table queries (Claims result, etc.)
$claims_sql = "SELECT 
                c.*, 
                eb.employee_name, 
                eb.plan_name,
                e.first_name, 
                e.last_name
               FROM benefit_claims c
               JOIN employee_benefits eb ON c.enrollment_id = eb.id
               LEFT JOIN employees e ON c.submitted_by = e.id
               ORDER BY c.created_at DESC";

$claims_result = mysqli_query($conn, $claims_sql);

if (!$claims_result) {
    die("Query Failed: " . mysqli_error($conn));
}

$available_emp_query = "SELECT id, first_name, last_name FROM employees 
                        WHERE id NOT IN (SELECT emp_id FROM employee_benefits)";
$available_emp_result = mysqli_query($conn, $available_emp_query);
// Get Filter Values
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$category = isset($_GET['category']) ? $_GET['category'] : 'All Categories';
$status = isset($_GET['status']) ? $_GET['status'] : 'Active';
$date = isset($_GET['date']) ? $_GET['date'] : '';

// Build Query
$where_clauses = ["1=1"];
if (!empty($search)) $where_clauses[] = "(employee_name LIKE '%$search%' OR emp_id LIKE '%$search%')";
if ($category !== 'All Categories') $where_clauses[] = "benefit_type = '$category'";
if ($status !== 'All') $where_clauses[] = "status = '$status'";
if (!empty($date)) $where_clauses[] = "DATE(last_updated) = '$date'";

$where_sql = implode(" AND ", $where_clauses);
$sql = "SELECT * FROM employee_benefits WHERE $where_sql ORDER BY employee_name ASC";
$result = mysqli_query($conn, $sql);

// PIE CHART
$medical_count = 0; $dental_count = 0; $retirement_count = 0; $accidental_count = 0;

$query = "SELECT benefit_type, COUNT(*) as total FROM employee_benefits GROUP BY benefit_type";
$result = mysqli_query($conn, $query);
if($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Use the exact name from your database screenshot
        $type = trim($row['benefit_type']); 
        $total = (int)$row['total'];

        if ($type === 'Medical') {
            $medical_count += $total;
        } 
        elseif ($type === 'Dental') {
            $dental_count += $total;
        } 
        elseif ($type === 'Retirement Plan') {
            $retirement_count += $total;
        } 
        // Match the EXACT string from your phpMyAdmin screenshot
        elseif ($type === 'Accidental and Injury' || $type === 'Accidental Death and Dismemberment') {
            $accidental_count += $total;
        }
    }
}

$approved_claims_query = "SELECT COUNT(*) as total FROM benefit_claims WHERE status = 'Approved'";
$approved_claims_result = mysqli_query($conn, $approved_claims_query);
$approved_claims_data = mysqli_fetch_assoc($approved_claims_result);
$total_approved_count = $approved_claims_data['total'] ?? 0;

// Optional: Count pending claims for your subtext
$pending_claims_query = "SELECT COUNT(*) as total FROM benefit_claims WHERE status = 'Pending'";
$pending_result = mysqli_query($conn, $pending_claims_query);
$pending_data = mysqli_fetch_assoc($pending_result);
$total_pending = $pending_data['total'] ?? 0;


$chart_labels = [];
$chart_data = [];

// 2. Fetch the sum of approved claims grouped by month
// Only fetching months from the start of the year up to the CURRENT month
$query = "SELECT MONTHNAME(created_at) as month_name, 
                 MONTH(created_at) as month_num, 
                 COUNT(*) as total_claims 
          FROM benefit_claims 
          WHERE status = 'Approved' 
          AND YEAR(created_at) = 2026
          AND MONTH(created_at) <= MONTH(CURRENT_DATE)
          GROUP BY MONTH(created_at)
          ORDER BY MONTH(created_at) ASC";

$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)) {
    $chart_labels[] = substr($row['month_name'], 0, 3); // Get 'Jan', 'Feb', etc.
    $chart_data[] = (int)$row['total_claims'];
}

$currentMonth = date('m');
$currentYear = date('Y');

// 1. Count Approved Claims for THIS MONTH ONLY
$sql_approved = "SELECT COUNT(*) as total FROM benefit_claims 
                 WHERE status = 'Approved' 
                 AND MONTH(created_at) = '$currentMonth' 
                 AND YEAR(created_at) = '$currentYear'";
$res_approved = mysqli_query($conn, $sql_approved);
$total_approved_count = mysqli_fetch_assoc($res_approved)['total'] ?? 0;

// 2. Count Pending Claims for THIS MONTH ONLY
$sql_pending = "SELECT COUNT(*) as total FROM benefit_claims 
                WHERE status = 'Pending' 
                AND MONTH(created_at) = '$currentMonth' 
                AND YEAR(created_at) = '$currentYear'";
$res_pending = mysqli_query($conn, $sql_pending);
$total_pending = mysqli_fetch_assoc($res_pending)['total'] ?? 0;

// 3. Sum Approved Amount for THIS MONTH ONLY
$sql_cost = "SELECT SUM(approved_amount) as total_cost FROM benefit_claims 
             WHERE status = 'Approved' 
             AND MONTH(created_at) = '$currentMonth' 
             AND YEAR(created_at) = '$currentYear'";
$res_cost = mysqli_query($conn, $sql_cost);
$total_benefit_cost = mysqli_fetch_assoc($res_cost)['total_cost'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/benefitsStyle.css">
    <link rel="stylesheet" href="css/theme.css">
  </head>
<body>
    <div class="layout">

        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <i class="fa-solid fa-layer-group brand-icon"></i>
                <h2>Admin Dashboard</h2>
            </div>

            <ul class="sidebar-menu">              
            <a href="dashboard.php">
                <li>
                    <i class="fa-solid fa-chart-line"></i>
                    <span class="menu-text">Dashboard</span>
                </li>
            </a>

            <a  href="employee.php">
                <li>
                    <i class="fa-solid fa-users"></i>
                    <span class="menu-text">Employee</span>
                 
                </li>
            </a>

            <a  href="payroll.php">
                <li>                    
                    <i class="fa-solid fa-wallet"></i>
                    <span class="menu-text">Payroll Processing</span>
                </li>
            </a>

            <a href="compensation.php">
                <li>                  
                    <i class="fa-solid fa-chart-line"></i>
                    <span class="menu-text">Compensation</span>
                </li>
            </a>

            <a href="benefits.php"  class="active">
                <li>
                    <i class="fa-solid fa-book-medical"></i>
                    <span class="menu-text">Benefits</span>
                </li>
            </a>
            

            <a href="reports.php">
                <li>
                    <i class="fa-solid fa-file"></i>
                    <span class="menu-text">Reports</span>
                </li>
            </a>

            <a href="settings.php">
                <li>
                    <i class="fa-solid fa-gear"></i>
                    <span class="menu-text">Settings</span>
                </li>
            </a>
            

                <li onclick="confirmLogout()" style="cursor: pointer;">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span class="menu-text">Logout</span>
                </li>
            </ul>
        </aside>

          <!-- Main --> 
        <div class="main">

            <header class="navbar">
                <button id="toggle-btn" onclick="toggleSidebar()">☰</button>
                <div class="nav-right">
                    <button class="theme-toggle" id="theme-toggle" type="button" aria-pressed="false">
                        <span class="toggle-track" aria-hidden="true">
                            <span class="toggle-thumb"></span>
                            <span class="toggle-stars"></span>
                        </span>
                    </button>
                    <span class="welcome-text">Welcome</span>
                </div>
            </header>

            <!-- Content -->
            <div class="benefits-header">
                <div class="header-text">
                    <h1>HMO & Benefits Administration</h1>
                    <p>Manage employee benefits, health plans, and benefit claims.</p>
                </div>
                <div class="header-actions">
                    <button class="btn-primary" onclick="addNewBenefit()">+ Add New Employee</button>
                </div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-label">Total Enrolled</span>
                    <h2 class="stat-value"><?php echo $total_enrolled; ?></h2> <span class="stat-subtext">Workforce Coverage</span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Claims (Month)</span>
                    <h2 class="stat-value approved-count"><?php echo $total_approved_count; ?></h2> 
                    
                    <span class="stat-subtext text-warning">
                        <?php echo $total_pending; ?> Pending Approval
                    </span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Total Benefit Cost</span>
                    <h2 class="stat-value">₱<?php echo number_format($total_benefit_cost, 2); ?></h2>
                    <span class="stat-subtext"> (<?php echo date('F'); ?>)</span>
                </div>
            </div>

                <div class="analytics-row">
                    <div class="chart-card">
                        <h4>Usage by Category</h4>
                        <div class="chart-box">
                            <canvas id="usageChart"></canvas> 
                        </div>
                        <div class="chart-legend">
                            <span><i class="dot medical"></i> Medical</span>
                            <span><i class="dot dental"></i> Dental</span>
                            <span><i class="dot retirement"></i> Retirement Plan</span>
                            <span><i class="dot accidental"></i> Accidental and Injury</span>
                        </div>
                    </div>
                
                    <div class="chart-card flex-grow">
                        <h4>Monthly Benefit Claims</h4>
                        <div class="chart-box">
                            <canvas id="claimsBarChart"></canvas>
                        </div>
                    </div>
                </div>

                

                <div class="table-container" style="margin-top: 30px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h3 style="color: #00d1b2; margin: 0;">Benefit Reimbursement Claims</h3>
                    <button class="btn-primary" onclick="openAddClaimModal()">
                        <i class="fas fa-plus-circle"></i> Add New Claim
                    </button>
                </div>
                    <table class="benefits-table">
                        <thead>
                            <tr>
                                <th>EMPLOYEE NAME</th>
                                <th>CLAIM AMOUNT (₱)</th>
                                <th>REIMBURSEMENT (₱)</th>
                                <th>EVIDENCE</th>
                                <th>STATUS</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="claimsTableBody">
                            <?php while($row = mysqli_fetch_assoc($claims_result)): 
                                // Logic remains the same
                                $plan = strtolower($row['plan_name']);
                                $multiplier = 0.5; // Default Bronze
                                if (strpos($plan, 'gold') !== false) $multiplier = 1.0;
                                elseif (strpos($plan, 'silver') !== false) $multiplier = 0.7;

                                $reimbursement = $row['amount'] * $multiplier;
                            ?>
                            <tr>                               
                                <td><strong><?php echo $row['employee_name']; ?></strong></td>                                
                                <td>₱<?php echo number_format($row['amount'], 2); ?></td>
                                <td style="color: #00d1b2; font-weight: bold;">₱<?php echo number_format($reimbursement, 2); ?></td>                              
                                <td>
                                    <button class="icon-btn" onclick="viewEvidence('uploads/receipts/<?php echo $row['provider_reference']; ?>')">
                                        <i class="fas fa-file-alt"></i> View OR
                                    </button>
                                </td>
                                
                                <td>
                                    <span class="status-badge <?php echo strtolower($row['status']); ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                
                                <td>
                                    <?php if($row['status'] == 'Pending'): ?>
                                        <button class="icon-btn approve" onclick="approveClaim(<?php echo $row['id']; ?>, <?php echo $reimbursement; ?>)">
                                            <i class="fas fa-check-circle"></i>
                                        </button>
                                        <button class="icon-btn delete" onclick="rejectClaim(<?php echo $row['id']; ?>)">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    <?php else: ?>
                                        <i class="fas fa-lock" title="Processed"></i>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- SECOND TABLE -->
                <div class="table-container">
                    <h3 style="color: #00d1b2; margin-bottom: 15px;">Enrolled Employee Benefits</h3>
                    <table class="benefits-table">
                        <thead>
                            <tr>
                                <th>EMPLOYEE NAME</th>
                                <th>BENEFIT TYPE</th>
                                <th>PLAN NAME</th>
                                <th>STATUS</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="benefitsTableBody">
                            <?php 
                            // Query for the main enrollment list
                            $admin_sql = "SELECT * FROM employee_benefits ORDER BY employee_name ASC";
                            $admin_result = mysqli_query($conn, $admin_sql);

                            if(mysqli_num_rows($admin_result) > 0):
                                while($row = mysqli_fetch_assoc($admin_result)): 
                            ?>
                            <tr>
                                <td><strong><?php echo $row['employee_name']; ?></strong></td>
                                <td><?php echo $row['benefit_type']; ?></td>
                                <td><?php echo $row['plan_name']; ?></td>
                                <td>
                                    <span class="status-badge <?php echo strtolower($row['status']); ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="icon-btn" onclick="editBenefit(<?php echo $row['id']; ?>)" title="Edit Plan">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php 
                                endwhile; 
                            else:
                            ?>
                                <tr><td colspan="5" style="text-align:center;">No enrolled employees found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
</div>
    </div>

        <script src="theme.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <!-- <script src="index.js"></script> -->

        <script>
            function toggleSidebar() { 
                document.getElementById("sidebar").classList.toggle("collapsed");
            }

            //charts 
            new Chart(document.getElementById('usageChart'), {
            type: 'doughnut',
            data: {
                labels: ['Medical', 'Dental', 'Retirement Plan', 'Accidental and Injury'],
                datasets: [{                    
                    data: [
                        <?php echo $medical_count; ?>, 
                        <?php echo $dental_count; ?>, 
                        <?php echo $retirement_count; ?>, 
                        <?php echo $accidental_count; ?>
                    ],
                    backgroundColor: ['#00ff88', '#00d1ff', '#ffcc00', '#ff4444'],
                    borderColor: '#1e1e1e',
                    borderWidth: 2,
                    hoverOffset: 15 
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                animation: {
                    animateRotate: true,   
                    animateScale: true,  
                    duration: 2000,        
                    easing: 'easeOutQuart' 
                },
                // -------------------------------------
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a1a1a',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.label + ': ' + context.raw + ' Claims';
                            }
                        }
                    }
                } 
            }
        });

        // Data for the Monthly Claims Bar Chart
        new Chart(document.getElementById('claimsBarChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>, // ['Jan', 'Feb', 'Mar']
            datasets: [{
                label: 'Approved Claims',
                data: <?php echo json_encode($chart_data); ?>, // [2, 1, 3]
                backgroundColor: '#00ff88',
                borderRadius: 8,
                barPercentage: 0.6,
                categoryPercentage: 0.6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 1500,
                easing: 'easeOutQuart'
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    ticks: { 
                        stepSize: 1,
                        precision: 0, // Since we are counting people/claims
                        color: '#888' 
                    },
                    grid: { color: '#333' }
                },
                x: { 
                    ticks: { color: '#888' },
                    grid: { display: false }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });

        // CONFIRMATION
        function confirmLogout() {
            // Ensure Swal is defined (Library is loaded)
            if (typeof Swal === 'undefined') {
                // Fallback if library fails to load
                if (confirm("Are you sure you want to logout?")) {
                    window.location.href = 'logout.php';
                }
                return;
            }

            Swal.fire({
                title: 'Are you sure?',
                text: "You will need to enter your OTP again to log back in!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2ecc71', 
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, logout!',
                background: '#1e1e1e', 
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'logout.php';
                }
            });
        }
        
        function viewBenefit(id) {
        // You can use AJAX to fetch the specific data from a separate PHP file
        Swal.fire({
            title: 'Benefit Details',
            html: `
                <div style="text-align: left; color: #fff;">
                    <p><strong>Health Insurance:</strong> Premium Nomad Plan</p>
                    <p><strong>Coverage:</strong> 100% covered by employer</p>
                    <p><strong>Medical Leave:</strong> Up to 6 weeks paid</p>
                </div>
            `,
            background: '#1a1a1a',
            confirmButtonColor: '#00d1b2'
        });
    }

        // SEARCH FUNCTION\
        function filterEmployees() {
        // 1. Get the search input and the table
        let input = document.getElementById("employeeSearch");
        let filter = input.value.toUpperCase();
        let table = document.querySelector(".benefits-table"); // Use your class name
        let tr = table.getElementsByTagName("tr");

        // 2. Loop through all table rows (starting at 1 to skip the header)
        for (let i = 1; i < tr.length; i++) {
            // Index [1] is Employee Name, Index [2] is Benefit Type
            let nameColumn = tr[i].getElementsByTagName("td")[1]; 
            let benefitColumn = tr[i].getElementsByTagName("td")[2]; 
            
            if (nameColumn || benefitColumn) {
                let nameValue = nameColumn.textContent || nameColumn.innerText;
                let benefitValue = benefitColumn.textContent || benefitColumn.innerText;
                
                // 3. Check if the filter matches Name OR Benefit Type
                if (nameValue.toUpperCase().indexOf(filter) > -1 || 
                    benefitValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = ""; // Show row
                } else {
                    tr[i].style.display = "none"; // Hide row
                }
            }
        }
    }

        // view evidence
        function viewEvidence(filePath) {
        Swal.fire({
            title: 'Receipt Evidence',
            imageAlt: 'Receipt Image',
            imageUrl: filePath,
            imageWidth: 400,
            background: '#1a1a1a',
            color: '#fff',                     
            confirmButtonColor: '#00d1b2',
            // Fallback in case the image doesn't load
            didOpen: () => {
                const img = Swal.getImage();
                img.onerror = () => {
                    Swal.update({
                        title: 'File Not Found',
                        text: 'The receipt image could not be located on the server.',
                        imageUrl: '' // Remove the broken link
                    });
                };
            }
        });
    }
        
        // 2. Approve Claim with Professional Success Popup
        function approveClaim(id, amount) {
        Swal.fire({
            title: 'Approve Reimbursement?',
            text: `Final amount to be paid: ₱${amount.toLocaleString()}`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#00d1b2',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Approve'
        }).then((result) => {
            if (result.isConfirmed) {
                updateClaimStatus(id, 'Approved', amount);
            }
        });
    }

        // REJECT BUTTON
        function rejectClaim(id) {
            Swal.fire({
                title: 'Reject Claim?',
                text: "Please provide a reason (optional):",
                input: 'text',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff4444',
                confirmButtonText: 'Confirm Rejection'
            }).then((result) => {
                if (result.isConfirmed) {
                    updateClaimStatus(id, 'Rejected', 0);
                }
            });
        }

        // UPDATE CLAIM
        function updateClaimStatus(id, status, approvedAmount) {
        fetch('process_claim.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `id=${id}&status=${status}&approved_amount=${approvedAmount}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire('Updated!', `Claim has been ${status}.`, 'success')
                .then(() => location.reload());
            }
        });
    }

        // ADD NEW BENEFIT BUTTON
        function addNewBenefit() {
        Swal.fire({
            title: '<span style="color: #00d1b2;">Enroll New Employee</span>',
            html: `
                <div style="text-align: left; padding: 10px;">
                    <label style="color: #aaa; font-size: 0.9em;">Select Employee</label>
                    <select id="swal-input-emp" class="swal2-input" style="width: 100%; margin-bottom: 20px; background: #222; color: #fff; border: 1px solid #444;">
                        <option value="">-- Choose Employee --</option>
                        <?php while($emp = mysqli_fetch_assoc($available_emp_result)): ?>
                            <option value="<?php echo $emp['id']; ?>">
                                <?php echo $emp['first_name'] . ' ' . $emp['last_name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <label style="color: #aaa; font-size: 0.9em;">Benefit Plan Tier</label>
                    <select id="swal-input-plan" class="swal2-input" style="width: 100%; background: #222; color: #fff; border: 1px solid #444;">
                        <option value="Gold Plan">Gold Plan (100% Coverage)</option>
                        <option value="Silver Plan">Silver Plan (50% Coverage)</option>
                        <option value="Bronze Plan">Bronze Plan (30% Coverage)</option>
                    </select>

                    <label style="color: #aaa; font-size: 0.9em;">Benefit Type</label>
                    <select id="swal-input-type" class="swal2-input" style="width: 100%; margin-bottom: 20px; background: #222; color: #fff; border: 1px solid #444;">
                        <option value="Medical">Medical</option>
                        <option value="Dental">Dental</option>
                        <option value="Retirement Plan">Retirement Plan</option>
                        <option value="Accidental and Injury">Accidental and Injury</option>
                    </select>

                    <label style="color: #aaa; font-size: 0.9em;">Benefit Plan Tier</label>
                </div>
            `,
            background: '#1a1a1a',
            showCancelButton: true,
            confirmButtonColor: '#00d1b2',
            confirmButtonText: 'Confirm Enrollment',
            preConfirm: () => {
                const empId = document.getElementById('swal-input-emp').value;
                const plan = document.getElementById('swal-input-plan').value;
                if (!empId) {
                    Swal.showValidationMessage('Please select an employee');
                }
                return { empId: empId, plan: plan };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Send data to your PHP save script
                saveNewEnrollment(result.value.empId, result.value.plan);
            }
        });
    }

    // EDIT BUTTON
    function editBenefit(id) {
    // Fetch current data first to pre-fill the modal
    fetch(`get_benefit_details.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            Swal.fire({
                title: '<span style="color: #00d1b2;">Edit Employee Benefit</span>',
                background: '#1a1a1a',
                color: '#fff',
                html: `
                    <div style="text-align: left; padding: 10px;">
                        <label>Benefit Type</label>
                        <select id="edit-type" class="swal2-input" style="background:#222; color:white; border:1px solid #444;">
                            <option value="Medical" ${data.benefit_type === 'Medical' ? 'selected' : ''}>Medical</option>
                            <option value="Dental" ${data.benefit_type === 'Dental' ? 'selected' : ''}>Dental</option>
                            <option value="Retirement Plan" ${data.benefit_type === 'Retirement Plan' ? 'selected' : ''}>Retirement Plan</option>
                            <option value="Accidental and Injury" ${data.benefit_type === 'Accidental and Injury' ? 'selected' : ''}>Accidental and Injury</option>
                        </select>
                        
                        <label>Plan Name</label>
                        <select id="edit-plan" class="swal2-input" style="background:#222; color:white; border:1px solid #444;">
                            <option value="Gold Plan" ${data.plan_name === 'Gold Plan' ? 'selected' : ''}>Gold Plan</option>
                            <option value="Silver Plan" ${data.plan_name === 'Silver Plan' ? 'selected' : ''}>Silver Plan</option>
                            <option value="Bronze Plan" ${data.plan_name === 'Bronze Plan' ? 'selected' : ''}>Bronze Plan</option>
                        </select>

                        <label>Status</label>
                        <select id="edit-status" class="swal2-input" style="background:#222; color:white; border:1px solid #444;">
                            <option value="Active" ${data.status === 'Active' ? 'selected' : ''}>Active</option>
                            <option value="Inactive" ${data.status === 'Inactive' ? 'selected' : ''}>Inactive</option>
                            <option value="Pending" ${data.status === 'Pending' ? 'selected' : ''}>Pending</option>
                        </select>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#00d1b2',
                preConfirm: () => {
                    return {
                        id: id,
                        type: document.getElementById('edit-type').value,
                        plan: document.getElementById('edit-plan').value,
                        status: document.getElementById('edit-status').value
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    saveBenefitUpdate(result.value);
                }
            });
        });
}

    function saveBenefitUpdate(data) {
        // Show a loading state
        Swal.fire({
            title: 'Updating...',
            didOpen: () => { Swal.showLoading(); }
        });

        fetch('update_benefit.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: 'Benefit details have been saved.',
                    background: '#1a1a1a',
                    color: '#fff'
                }).then(() => {
                    location.reload(); // Refresh to show new data in table
                });
            } else {
                Swal.fire('Error', 'Could not update record', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire('Error', 'Connection failed', 'error');
        });
    }

        // Make sure this function is defined first!
        function submitClaimFormData(formData) {
        Swal.fire({
            title: 'Uploading...',
            background: '#1a1a1a',
            color: '#fff',
            didOpen: () => { Swal.showLoading(); }
        });

        fetch('submit_claim.php', {
            method: 'POST',
            body: formData 
        })
        .then(response => response.text()) // Use text first to debug potential PHP errors
        .then(text => {
            try {
                const data = JSON.parse(text);
                if (data.status === 'success') {
                    Swal.fire({
                        title: 'Recorded!',
                        text: 'New reimbursement claim has been added.',
                        icon: 'success',
                        background: '#1a1a1a',
                        color: '#fff'
                    }).then(() => { location.reload(); });
                } else {
                    Swal.fire({ title: 'Error!', text: data.message, icon: 'error', background: '#1a1a1a' });
                }
            } catch (e) {
                console.error('Server Response:', text);
                Swal.fire({ title: 'PHP Error', text: 'Check console for server response', icon: 'error', background: '#1a1a1a' });
            }
        })
        .catch(error => {
            console.error('Fetch Error:', error);
            Swal.fire('Error', 'Connection failed', 'error');
        });
    }

    function openAddClaimModal() {
        Swal.fire({
            title: '<span style="color: #00d1b2; font-weight: bold;">Manual Claim Entry</span>',
            background: '#1a1a1a',
            color: '#fff',
            customClass: { popup: 'custom-swal-border' },
            html: `
                <style>
                /* Style for the custom border */
                .custom-swal-border {
                    border: 1px solid #05c685 !important;
                    padding: 20px !important;
                }
                /* Centers and stabilizes the layout to prevent scrollbars */
                .modal-container {
                    text-align: center;
                    width: 95%;
                    margin: 0 auto;
                }
                .modal-label {
                    color: #aaa; 
                    font-size: 0.85em; 
                    display: block; 
                    text-align: left;
                    margin-bottom: 5px;
                }
                .custom-input {
                    background: #222 !important; 
                    color: #fff !important; 
                    border: 1px solid #444 !important; 
                    width: 100% !important; 
                    margin: 0 0 20px 0 !important;
                    box-sizing: border-box !important;
                }
                /* Specific fix for file input appearance */
                .custom-file-input {
                    padding: 8px !important;
                    font-size: 12px !important;
                }
            </style>
                <div class="modal-container">
                    <label class="modal-label">Select Enrolled Employee</label>
                    <select id="claim-employee" class="swal2-input custom-input">
                        <option value="">-- Choose Staff Member --</option>
                        <?php 
                            // Pulling from the table that has data (image_06037b.png)
                            $query = "SELECT id, employee_name, plan_name FROM employee_benefits WHERE status = 'Active'";
                            $res = mysqli_query($conn, $query);
                            while($row = mysqli_fetch_assoc($res)) {
                                echo "<option value='".$row['id']."'>".$row['employee_name']." (".$row['plan_name'].")</option>";
                            }   
                        ?>
                    </select>
                    <label class="modal-label">Total Claim Amount (₱)</label>
                    <input type="number" id="claim-amount" class="swal2-input custom-input" placeholder="0.00">
                    <label class="modal-label">Receipt / Evidence (JPG/PNG)</label>
                    <input type="file" id="claim-evidence" class="swal2-file custom-input" accept="image/*" style="padding: 10px;">
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#05c685',
            confirmButtonText: 'Confirm Submission',
            preConfirm: () => {
                const select = document.getElementById('claim-employee');
                const amount = document.getElementById('claim-amount').value;
                const evidence = document.getElementById('claim-evidence').files[0];

                if (!select.value || !amount || !evidence) {
                    Swal.showValidationMessage('All fields are required');
                    return false;
                }

                const formData = new FormData();
                formData.append('enrollment_id', select.value);
                formData.append('plan', select.options[select.selectedIndex].getAttribute('data-plan'));
                formData.append('amount', amount);
                formData.append('evidence_image', evidence);

                return formData;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                submitClaimFormData(result.value);
            }
        });
    }
        </script>
</body>
</html>
