<?php
session_start();
include 'config.php';

// Security Check: If not logged in, kick back to login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
    // --- FETCH REAL DATA FOR CARDS ---
    $user_query = "SELECT COUNT(id) as total FROM users";
    $user_result = $conn->query($user_query);
    $total_users = $user_result->fetch_assoc()['total'];

    // Calculate the total of ALL payroll records
    $budget = 300000.00;

   $liability_query = "SELECT SUM(net_pay) AS grand_total FROM payroll_runs WHERE status = 'processed'";
    $liability_result = $conn->query($liability_query);
    $liability_row = $liability_result->fetch_assoc();
    $total_spent = $liability_row['grand_total'] ?? 0;

    $remaining_budget = $budget - $total_spent;

    // 3. Attendance Overview (Present today)
    $date_today = date('Y-m-d');
    $attendance_query = "SELECT COUNT(id) as present FROM attendance_records 
                     WHERE attendance_date = '$date_today'
                     AND attendance_status_id = 1";

    $attendance_result = $conn->query($attendance_query);
    if (!$attendance_result) {
        die("Query failed: " . $conn->error);
    }    
    $present_count = $attendance_result->fetch_assoc()['present'] ?? 0;

    // Total employees for the "30/50" format
    $emp_total_query = "SELECT COUNT(id) as total FROM employees";
    $emp_total_result = $conn->query($emp_total_query);
    $total_employees = $emp_total_result->fetch_assoc()['total'];

    // 1. Get counts for each status
    function getStatusCount($conn, $date, $status_id) {
        $sql = "SELECT COUNT(id) as total FROM attendance_records 
                WHERE attendance_date = '$date' AND attendance_status_id = $status_id";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }

    $present = getStatusCount($conn, $date_today, 1);
    $late    = getStatusCount($conn, $date_today, 2);
    $leave   = getStatusCount($conn, $date_today, 3);
    $absent  = getStatusCount($conn, $date_today, 4);

    $total_attendance = $present + $late + $leave + $absent;

    // PAYROLL  TREND CHARTS
    $current_month_name = date('M');
    $months = [];
    $payroll_values = [];
    
    // 2. Calculate the "Source of Truth" Total (₱208,750.00)
    $sql_chart = "SELECT e.daily_rate,
                   MAX(pr.absents) AS absents, 
                   MAX(pr.late_minutes) AS late_minutes, 
                   MAX(pr.overtime_hrs) AS overtime_hrs,
                   SUM(CASE WHEN sa.reason LIKE 'Bonus%' THEN sa.proposed_salary ELSE 0 END) AS total_bonus,
                   SUM(CASE WHEN sa.reason LIKE 'Allowance%' THEN sa.proposed_salary ELSE 0 END) AS total_allowance
                   FROM employees e 
                   LEFT JOIN salary_adjustments sa ON e.id = sa.employee_id 
                   LEFT JOIN payroll_runs pr ON e.id = pr.employee_id
                   GROUP BY e.id";
    
    $chart_query_result = mysqli_query($conn, $sql_chart);
    $current_month_total = 0;
    
    while($row = mysqli_fetch_assoc($chart_query_result)) {
        $daily_rate = (float)$row['daily_rate'];
        $days_worked_input = 22; // Your default
        $absents = (int)($row['absents'] ?? 0);
        $late_mins = (int)($row['late_minutes'] ?? 0);
        $overtime_hrs = (float)($row['overtime_hrs'] ?? 0);
        $bonus = (float)($row['total_bonus'] ?? 0);
        $allowance = (float)($row['total_allowance'] ?? 0);
    
        // Your specific logic: Double-adding Bonus/Allowance
        $actual_days = $days_worked_input - $absents;
        $ot_pay = ($daily_rate / 8) * $overtime_hrs;
        $gross = ($daily_rate * $actual_days) + $ot_pay + $bonus + $allowance;
        $deductions = (($daily_rate / 8 / 60) * $late_mins) + ($daily_rate * $absents);
        
        $net_pay = $gross - $deductions + ($bonus + $allowance);
        $current_month_total += $net_pay;
    }
    
    // 3. Fill the Chart (Last 4 Months for context)
    $payroll_months = ["Jan", "Feb", "Mar", $current_month_name]; 
    $payroll_data = [185000, 192000, 198000, $current_month_total];

    // Define HRM Departments
    $hrm_mapping = [
        1 => 'Front Office',
        2 => 'Kitchen',
        3 => 'Housekeeping',
        4 => 'F&B Service',
        5 => 'Admin'
    ];
    
    $gold_data = [];
    $silver_data = [];
    $bronze_data = [];
    $hrm_depts = array_values($hrm_mapping); // This gets the names for the Chart Labels
    
    foreach ($hrm_mapping as $id => $name) {
        // We query using the ID which is more reliable
        $res_gold = $conn->query("SELECT COUNT(*) as count FROM employees WHERE department_id = $id AND hmo_plan = 'Gold'");
        $gold_data[] = (int)($res_gold->fetch_assoc()['count'] ?? 0);
    
        $res_silver = $conn->query("SELECT COUNT(*) as count FROM employees WHERE department_id = $id AND hmo_plan = 'Silver'");
        $silver_data[] = (int)($res_silver->fetch_assoc()['count'] ?? 0);
    
        $res_bronze = $conn->query("SELECT COUNT(*) as count FROM employees WHERE department_id = $id AND hmo_plan = 'Bronze'");
        $bronze_data[] = (int)($res_bronze->fetch_assoc()['count'] ?? 0);
    }

    // BENEFITS CHARTS
    $gold_count = 0;
    $silver_count = 0;
    $bronze_count = 0;

    // Query the employees table directly based on your hmo_plan column
    $hmo_query = "SELECT hmo_plan, COUNT(*) as total FROM employees GROUP BY hmo_plan";
    $hmo_res = mysqli_query($conn, $hmo_query);

    while($row = mysqli_fetch_assoc($hmo_res)) {
        if ($row['hmo_plan'] == 'Gold') $gold_count = (int)$row['total'];
        if ($row['hmo_plan'] == 'Silver') $silver_count = (int)$row['total'];
        if ($row['hmo_plan'] == 'Bronze') $bronze_count = (int)$row['total'];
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
            <a href="dashboard.php" class="active">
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
                    <span class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </div>
            </header>

            <!-- Content -->
             <div class="content">
                <div class="cards">
                    <div class="card">
                        <h3>Total Employees</h3>
                        <p><?php echo number_format($total_employees); ?></p>
                    </div>

                    <div class="card">
                        <h3>Total Payroll Budget (<?php echo date('F'); ?>)</h3>
                        <p>₱<?php echo number_format($budget, 2); ?></p>
                    </div>

                    <div class="card">
                        <h3>Attendance Overview</h3>
                        <p><?php echo $present_count; ?>/<?php echo $total_employees; ?></p>
                    </div>


                    </div>
                </div>
                
                <div id="chart-container">  
                    <div class="chart-card">
                        <h2>Attendance Overview</h2>
                        <div id="attendance-donut"></div>
                    </div>

                        <div class="chart-card payroll-card">
                            <h2>Payroll Trend</h2>
                            <div id="payroll-line"></div>
                        </div>


                        <div class="chart-card payroll-card">
                            <h2>HMO Utilization </h2>
                            <div id="hmo-stacked-bar"></div>
                        </div>            
            </div>
            



            <div id="calendar-row">
                <div class="calendar-card">
                    <div class="calendar-header">
                        <div class="current-date">
                            <h2>Date Today:</h2>
                            <h2 id="month-year"></h2>
                        </div>
                    </div>
                    <div class="calendar-grid">
                        <div class="day-name">Sun</div>
                        <div class="day-name">Mon</div>
                        <div class="day-name">Tue</div>
                        <div class="day-name">Wed</div>
                        <div class="day-name">Thu</div>
                        <div class="day-name">Fri</div>
                        <div class="day-name">Sat</div>
                        <div id="calendar-days" class="days-container"></div>
                    </div>
                </div>
            </div>



    </div>

        <script src="theme.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- <script src="index.js"></script> -->

        <script>
            function toggleSidebar() { 
                document.getElementById("sidebar").classList.toggle("collapsed");
            }

            //ATTENDANCE OVERVIEW 
            var options = {
            series: [
                <?php echo $present; ?>, 
                <?php echo $late; ?>, 
                <?php echo $leave; ?>, 
                <?php echo $absent; ?>
            ],
            chart: {
            type: 'donut', 
            height: 450,
            foreColor: '#ffffff'
            },
            plotOptions: {
                pie: {
                    startAngle: -90,
                    endAngle: 90,
                    offsetY: 60,
                    donut: {
                        size: '75%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total Attendance',
                                fontSize: '20px',
                                formatter: () => '<?php echo $total_attendance; ?>'
                            }
                        }
                    }
                }
            },
            colors: ['#007E33', '#3289fd', '#FFBB33', '#ff4444'],
            labels: ['Present', 'Late', 'Permission', 'Absent'],
            legend: {
            position: 'bottom'
            }
        };

        var chart = new ApexCharts(document.querySelector("#attendance-donut"), options);
        chart.render();


        // LINE CHART
        var chartContainerLine = {
        series: [{
            name: "Payroll Cost",
            // This now contains [..., 208750.00]
            data: <?php echo json_encode($payroll_data); ?> 
        }],
        chart: {
            type: 'line',
            height: 350,
            width: '100%',
            foreColor: '#ffffff',
            toolbar: { show: false },
            zoom: { enabled: false }
        },
        colors: ['#00E396'], // Matches your dashboard's green accent
        stroke: { curve: 'smooth', width: 4 },
        xaxis: {
            categories: <?php echo json_encode($payroll_months); ?>,
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        tooltip: {
            theme: 'dark',
            y: {
                formatter: function (val) {
                    // Formats the 208750 to ₱208,750.00 in the tooltip
                    return "₱" + val.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}); 
                }
            }
        }
    };

    var payrollChart = new ApexCharts(document.querySelector("#payroll-line"), chartContainerLine);
    payrollChart.render();

    
        // Bar Chart
        var hmoOptions = {
        series: [{
            name: 'Employees Enrolled',
            data: [
                <?php echo $gold_count; ?>, 
                <?php echo $silver_count; ?>, 
                <?php echo $bronze_count; ?>
            ]
        }],
        chart: {
            type: 'bar',
            height: 350,
            foreColor: '#ffffff',
            toolbar: { show: false }
        },
        plotOptions: {
            bar: {
                distributed: true, // This allows each bar to have its own color
                borderRadius: 6,
                columnWidth: '50%',
            },
        },
        // Colors: Gold, Silver, Bronze
        colors: ['#FFD700', '#C0C0C0', '#CD7F32'], 
        xaxis: {
            categories: ['Gold Plan', 'Silver Plan', 'Bronze Plan'], 
        },
        yaxis: {
        min: 0,
        max: 5,
        tickAmount: 10, // This forces increments of exactly 1
        labels: {
            formatter: function(val) {
                return val.toFixed(0); // Ensures no decimals are shown
            }
        }
    },
        legend: {
            show: false // We don't need a legend since the X-axis labels explain it
        },
        tooltip: {
            theme: 'dark',
            y: {
                formatter: function (val) { return val + " Personnel" }
            }
        }
    };

    var hmoChart = new ApexCharts(document.querySelector("#hmo-stacked-bar"), hmoOptions);
    hmoChart.render();

        // CALENDAR JS SCRIPT
        function initCalendar() {
            const dayContainer = document.getElementById("calendar-days");
            const monthLabel = document.getElementById("month-year");
            const now = new Date();

            const year = now.getFullYear();
            const month = now.getMonth();
            const todayDate = now.getDate();

            const months = ["January", "February", "March", "April", "May", "June",
                            "July", "August", "September", "October", "November", "December"];
            monthLabel.innerHTML = `${months[month]} <span>${year}</span>`;        
            
            const firstDayIndex = new Date(year, month, 1).getDate();
            const lastDay = new Date(year, month + 1, 0).getDate();

            dayContainer.innerHTML = "";

            for (let i = 1; i <= lastDay; i++) {
                const day = document.createElement("div");
                day.classList.add("calendar-day");

                if (i === todayDate) {
                    day.classList.add("today");
                }

                day.innerText = i;
                dayContainer.appendChild(day);
            }
        }
        initCalendar();

        // CONFIRMATION
        function confirmLogout() {
            if (typeof Swal === 'undefined') {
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
