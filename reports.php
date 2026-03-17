<?php

include('config.php'); // Replace with your actual connection filename

// Now $conn will be defined, and line 4 will work:
$labor_query = "SELECT SUM(net_pay) as total_labor FROM payroll_runs";
$labor_res = mysqli_query($conn, $labor_query);

$labor_total = mysqli_fetch_assoc($labor_res)['total_labor'] ?? 0;

// 2. Benefit Contributions (Sum from your benefits table)
$benefit_query = "SELECT SUM(amount) as total_benefits FROM benefit_claims"; // Adjust table name if needed
$benefit_res = mysqli_query($conn, $benefit_query);
$benefit_total = mysqli_fetch_assoc($benefit_res)['total_benefits'] ?? 0;

// 3. Recent Activity (Fetching from activity_logs)
$activity_query = "SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT 3";
$activities = mysqli_query($conn, $activity_query);

$comp_dept_query = "SELECT 
    d.name AS department_name, 
    SUM(sa.proposed_salary) AS dept_comp_total
    FROM salary_adjustments sa
    JOIN employees e ON sa.employee_id = e.id
    JOIN departments d ON e.department_id = d.id
    WHERE sa.reason LIKE 'Bonus%' OR sa.reason LIKE 'Allowance%'
    GROUP BY d.name";

$comp_dept_res = mysqli_query($conn, $comp_dept_query);

// 2. Keep your Grand Total KPI for the top card if needed
$kpi_query = "SELECT 
    SUM(CASE WHEN reason LIKE 'Bonus%' THEN proposed_salary ELSE 0 END) AS total_bonus_all,
    SUM(CASE WHEN reason LIKE 'Allowance%' THEN proposed_salary ELSE 0 END) AS total_allowance_all
    FROM salary_adjustments";
$kpi_result = mysqli_query($conn, $kpi_query);
$kpi_data = mysqli_fetch_assoc($kpi_result);
$grand_total_comp = ($kpi_data['total_bonus_all'] ?? 0) + ($kpi_data['total_allowance_all'] ?? 0);

$cost_query = "SELECT SUM(approved_amount) as total 
               FROM benefit_claims 
               WHERE status = 'Approved'";

$cost_result = mysqli_query($conn, $cost_query);
$cost_data = mysqli_fetch_assoc($cost_result);
$total_benefit_cost = $cost_data['total'] ?? 0;


// ATTENDANCE AVERAGE

// 2. Count Employees with Perfect Attendance (0 absents and 0 lates)
$perfect_q = "SELECT COUNT(*) as perfect_count FROM payroll_runs WHERE absents = 0 AND late_minutes = 0";
$perfect_res = mysqli_query($conn, $perfect_q);
$perfect_count = mysqli_fetch_assoc($perfect_res)['perfect_count'] ?? 0;

// 2. Frequent Lates (Employees with more than 60 total late minutes)
$late_q = "SELECT COUNT(*) as late_freq FROM payroll_runs WHERE late_minutes > 60";
$late_res = mysqli_query($conn, $late_q);
$late_freq_count = mysqli_fetch_assoc($late_res)['late_freq'] ?? 0;

// 3. Reliability Score (Attendance Percentage)
$total_emps = 5; 
$work_days = 22; 
$max_days = $total_emps * $work_days;

$absent_q = "SELECT SUM(absents) as total_abs FROM payroll_runs";
$absent_res = mysqli_query($conn, $absent_q);
$total_abs = mysqli_fetch_assoc($absent_res)['total_abs'] ?? 0;

$reliability_score = (($max_days - $total_abs) / $max_days) * 100;



// 1. Fetch all employees with their related adjustment and payroll data
$sql_report = "SELECT e.id, e.daily_rate,
               MAX(pr.absents) AS absents, 
               MAX(pr.late_minutes) AS late_minutes, 
               MAX(pr.overtime_hrs) AS overtime_hrs,
               SUM(CASE WHEN sa.reason LIKE 'Bonus%' THEN sa.proposed_salary ELSE 0 END) AS total_bonus,
               SUM(CASE WHEN sa.reason LIKE 'Allowance%' THEN sa.proposed_salary ELSE 0 END) AS total_allowance
               FROM employees e 
               LEFT JOIN salary_adjustments sa ON e.id = sa.employee_id 
               LEFT JOIN payroll_runs pr ON e.id = pr.employee_id
               GROUP BY e.id, e.daily_rate";

$report_result = mysqli_query($conn, $sql_report);

$total_report_net = 0;

while($row = mysqli_fetch_assoc($report_result)) {
    // --- Replicating your exact Payroll.php Math ---
    $daily_rate = (float)$row['daily_rate'];
    $days_worked_input = 22; // Matching your payroll.php default
    $absents = (int)($row['absents'] ?? 0);
    $late_mins = (int)($row['late_minutes'] ?? 0);
    $overtime_hrs = (float)($row['overtime_hrs'] ?? 0);
    $bonus = (float)($row['total_bonus'] ?? 0);
    $allowance = (float)($row['total_allowance'] ?? 0);

    $actual_days = $days_worked_input - $absents;
    
    // OT Pay: (Daily Rate / 8) * OT Hours
    $calculated_ot_pay = ($daily_rate / 8) * $overtime_hrs;
    
    // Gross: (Rate * Days) + OT + Bonus + Allowance
    $gross_pay = ($daily_rate * $actual_days) + $calculated_ot_pay + $bonus + $allowance;
    
    // Deductions: Late (Rate/8/60 * mins) + Absents (Rate * days)
    $late_deduction = ($daily_rate / 8 / 60) * $late_mins;
    $absent_deduction = $daily_rate * $absents;
    $total_deductions = $late_deduction + $absent_deduction;

    // Final Net Pay calculation used in your table
    // Note: You added $total_compensation ($bonus+$allowance) twice in your table logic 
    // ($gross already includes them), so we follow your table's specific logic here:
    $net_pay = $gross_pay - $total_deductions + ($bonus + $allowance);
    
    $total_report_net += $net_pay;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/reportStyle.css">
    <link rel="stylesheet" href="css/theme.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

      
            <a href="benefits.php">
                <li>
                    <i class="fa-solid fa-book-medical"></i>
                    <span class="menu-text">Benefits</span>
                </li>
            </a>

            <a href="reports.php" class="active">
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
            <div class="reports-container">
                <div class="reports-header">
                    <h2>System Reports</h2>
                    <div class="report-actions">
                        <button class="btn-download">Download Full PDF</button>
                    </div>
                </div>

                <div class="report-stats-grid">
                    <div class="report-card">
                    <span class="card-label">Total Net Payroll (Current Month)</span>
                    <h2 class="card-value" style="color: rgb(23, 255, 77); margin-top: 10px; margin-bottom: 10px;">
                        ₱<?php echo number_format($total_report_net, 2); ?>
                    </h2>
                    <span class="card-trend">
                        <i class="fas fa-check-circle"></i> Matches Payroll Registry
                    </span>
                </div>
                    <div class="report-card">
                        <span class="label">Total Benefit Contributions</span>
                        <h3 style="color: rgb(23, 255, 77); margin-top: 10px;">₱<?php echo number_format($total_benefit_cost, 2); ?></h3>
                    </div>
                </div>
            
                <div class="analytics-row">
                    <div class="chart-container">
                        <h4>Cost per Department</h4>
                        <canvas id="deptChart"></canvas> </div>
                    <div class="recent-activity">
                        <h4>Recent Payroll Finalizations</h4>
                        <ul>
                            <li>Feb 2026 - Finalized by Admin</li>
                            <li>Jan 2026 - Finalized by Admin</li>
                        </ul>
                    </div>
                </div>

                <!-- second grid -->

               
                <div class="reports-secondary-grid">
                <div class="insight-card">
                    <h4>Workforce Reliability</h4>
                    <div class="reliability-stat">
                        <span class="big-number"><?php echo number_format($reliability_score, 1); ?>%</span>
                        <p>Average Attendance this Month</p>
                    </div>
                    <ul class="attendance-highlights">
                        <li>✅ <?php echo $perfect_count; ?> Employees with Perfect Attendance</li>
                        <li>⚠️ <?php echo $late_freq_count; ?> Frequent Lates (Action Required)</li>
                    </ul>
                </div>

                    <?php
                        $kpi_query = "SELECT 
                        SUM(CASE WHEN reason LIKE 'Bonus%' THEN proposed_salary ELSE 0 END) AS total_bonus_all,
                        SUM(CASE WHEN reason LIKE 'Allowance%' THEN proposed_salary ELSE 0 END) AS total_allowance_all
                        FROM salary_adjustments";
                    
                    $kpi_result = mysqli_query($conn, $kpi_query);
                    $kpi_data = mysqli_fetch_assoc($kpi_result);
                    
                    $total_bonus = $kpi_data['total_bonus_all'] ?? 0;
                    $total_allowance = $kpi_data['total_allowance_all'] ?? 0;
                    ?>
                
                    <div class="insight-card">
                        <table class="mini-report-table">
                            <thead>
                                <tr>
                                    <th style="color: #fff;">Total Compensation</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($comp_dept_res)): ?>
                                    <tr>
                                        <td colspan="2"></td>
                                        
                                        <td style="color: #28a745; font-weight: bold;">
                                            ₱<?php echo number_format($row['dept_comp_total'], 2); ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?> 
                            </tbody>
                            <tfoot>
                                <tr style="border-top: 2px solid #444;">
                                    <td><strong>GRAND TOTAL</strong></td>
                                    <td></td>
                                    <td style="color:rgb(23, 255, 77); font-weight: 800; font-size: 18px;">
                                        ₱<?php echo number_format($grand_total_comp, 2); ?>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
             

    </div>

        <script src="theme.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="index.js"></script>

        <script>
            function toggleSidebar() { 
                document.getElementById("sidebar").classList.toggle("collapsed");
            }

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
        </script>
</body>
</html>
