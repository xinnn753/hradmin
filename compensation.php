<?php
session_start();
include 'config.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$kpi_query = "SELECT 
    SUM(CASE WHEN reason LIKE 'Bonus%' THEN proposed_salary ELSE 0 END) AS total_bonus_all,
    SUM(CASE WHEN reason LIKE 'Allowance%' THEN proposed_salary ELSE 0 END) AS total_allowance_all
    FROM salary_adjustments";

$kpi_result = mysqli_query($conn, $kpi_query);
$kpi_data = mysqli_fetch_assoc($kpi_result);

$total_bonus = $kpi_data['total_bonus_all'] ?? 0;
$total_allowance = $kpi_data['total_allowance_all'] ?? 0;

// 2 CARDS

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/compensationStyle.css">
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
            <a href="dashboard.php" >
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

            <a href="compensation.php" class="active">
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
                    <span class="welcome-text">Welcome</span>
                </div>
            </header>

            <!-- Content -->
            <div class="comp-header">
                <div class="header-content">
                    <h1>Compensation Planning</h1>
                    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
                <script>
                    Swal.fire({
                        title: 'Submitted!',
                        text: 'The salary adjustment proposal has been saved.',
                        icon: 'success',
                        background: '#1e1e1e',
                        color: '#fff'
                    });
                </script>
            <?php endif; ?>
                    <p>Analyze service staff salary structures to maintain competitive labor costs.</p>
                </div>
            </div>
            
            <div class="comp-stats-grid">
            <div class="comp-card">
                <span class="card-label ">Total Bonus Distributed</span>
                <h2 class="card-value text-success">₱<?php echo number_format($total_bonus, 2); ?></h2>
                <span class="card-trend ">
                    <i class="fas fa-gift"></i> Performance Incentives
                </span>
            </div>

            <div class="comp-card">
                <span class="card-label">Total Employee Allowances</span>
                <h2 class="card-value text-success">₱<?php echo number_format($total_allowance, 2); ?></h2>
                <span class="card-trend text-primary">
                    <i class="fas fa-hand-holding-usd"></i> Benefits & Stipends
                </span>
            </div>
                <div class="comp-card">
                    <span class="card-label">Total Merit Bonus PooL</span>
                    <h2 class="card-value text-success">₱<?php echo number_format($total_bonus + $total_allowance, 2); ?></h2>
                    <span class="card-trend">
                        <i class="fas fa-calendar-check"></i> Approved for Q1
                </span>
                </div>
            </div>

            <!-- SEARCH -->
            <div class="table-controls" style="display: flex; justify-content: flex-end; margin-bottom: 15px;">
            <form action="compensation.php" method="GET" style="display: flex; gap: 10px;">
                <input type="text" name="search" placeholder="Search employee name..." 
                    value="<?php echo htmlspecialchars($search); ?>" 
                    >
                <button type="submit" class="btn-primary" style="padding: 8px 20px;">Search</button>
            </form>
        </div>
            <!-- TABLE -->
             <div class="table-container">
             <table class="payroll-table">

                <thead>
                <tr>
                <th>Employee</th>
                <th>Base Salary</th>
                <th>Bonus</th>
                <th>Allowances</th>
                <th>Total Compensation</th>
                <th>Action</th>
                </tr>
                    </thead>
                
                    <tbody>
                        <?php
                        $limit = 5; 
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        $start = ($page - 1) * $limit;
                        
                        // 2. Search Logic
                        $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                        $search_query = !empty($search) ? "WHERE e.first_name LIKE '%$search%' OR e.last_name LIKE '%$search%'" : "";
                        
                        $total_res = mysqli_query($conn, "SELECT COUNT(*) AS id FROM employees e $search_query");
                        $total_rows = mysqli_fetch_assoc($total_res)['id'];
                        $pages = ceil($total_rows / $limit); 

                       
                        $sql = "SELECT e.id, e.first_name, e.last_name, e.daily_rate,
                        SUM(CASE WHEN sa.reason LIKE 'Bonus%' THEN sa.proposed_salary ELSE 0 END) AS total_bonus,
                        SUM(CASE WHEN sa.reason LIKE 'Allowance%' THEN sa.proposed_salary ELSE 0 END) AS total_allowance,
                        MAX(sa.status) AS latest_status
                        FROM employees e 
                        LEFT JOIN salary_adjustments sa ON e.id = sa.employee_id 
                        $search_query
                        GROUP BY e.id, e.first_name, e.last_name, e.daily_rate
                        ORDER BY e.last_name ASC
                        LIMIT $start, $limit";

                        $result = mysqli_query($conn, $sql);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                $fullName = $row['first_name'] . " " . $row['last_name'];
                                $dailyRate = $row['daily_rate'];
                                
                               
                                $displayBonus = $row['total_bonus'] ?? 0;
                                $displayAllowance = $row['total_allowance'] ?? 0;
                                
                                $status = $row['latest_status'] ?? 'No Record';
                                $statusClass = ($status == 'Approved') ? 'approved' : (($status == 'No Record') ? 'draft' : 'pending');
                            
                                echo "<tr>
                                        <td>{$fullName}</td>
                                        <td>₱" . number_format($dailyRate, 2) . "</td> 
                                        <td class='text-success'>₱" . number_format($displayBonus, 2) . "</td>
                                        <td class='text-info'>₱" . number_format($displayAllowance, 2) . "</td>
                                        <td>₱" . number_format($displayBonus + $displayAllowance, 2) . "</td>
                                        <td>
                                            <button class='edit' onclick='selectEmployeeForAdjustment({$row['id']}, \"{$fullName}\")'>
                                                Propose
                                            </button>
                                        </td>
                                    </tr>";
                            }
                        }
                        ?>
                    </tbody>                                 
                </table>
                </div>
                
                <div class="pagination" style="display: flex; justify-content: center; align-items: center; gap: 10px; margin-top: 20px;">
    
                <?php if($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>" class="btn-pagination">
                        &laquo; Previous
                    </a>
                <?php else: ?>
                    <span class="btn-pagination disabled">&laquo; Previous</span>
                <?php endif; ?>

                <?php for($i = 1; $i <= $pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" 
                    class="btn-pagination <?php echo ($i == $page) ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                    </a>
                <?php endfor; ?>

                <?php if($page < $pages): ?>
                    <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>" class="btn-pagination">
                        Next &raquo;
                    </a>
                <?php else: ?>
                    <span class="btn-pagination disabled">Next &raquo;</span>
                <?php endif; ?>

            </div>

        <script src="theme.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script src="index.js"></script>

        <script>
            function toggleSidebar() { 
                document.getElementById("sidebar").classList.toggle("collapsed");
            }
            document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salaryComparisonChart');
            
            if (ctx) {
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Executive Kitchen', 'Line Cooks', 'Waitstaff', 'Bar/Mixology', 'Stewarding'],
                        datasets: [{
                            label: 'Gap vs Market (%)',
                            data: [-5, -12, 2, -8, -15],
                            backgroundColor: (context) => {
                                const value = context.raw;
                                return value < 0 ? 'rgba(255, 68, 68, 0.8)' : 'rgba(0, 86, 179, 0.8)';
                            },
                            borderColor: (context) => {
                                const value = context.raw;
                                return value < 0 ? '#ff4444' : '#0056b3';
                            },
                            borderWidth: 1,
                            borderRadius: 5
                        }]
                    },
                    options: {
                        indexAxis: 'y', 
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (item) => `Market Gap: ${item.raw}%`
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { color: '#333' },
                                ticks: { color: '#888', callback: (value) => value + '%' },
                                suggestedMin: -20,
                                suggestedMax: 10
                            },
                            y: {
                                grid: { display: false },
                                ticks: { color: '#fff' }
                            }
                        }
                    }
                });
            }
        });

        // CONFIRMATION
        function confirmLogout() {
            // Ensure Swal is defined (Library is loaded)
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
        function selectEmployeeForAdjustment(id, name) {
            Swal.fire({
                title: `<span style="color: #00d1b2;">Propose Adjustment for ${name}</span>`,
                background: '#1e1e1e',
                color: '#fff',
                html: `
                    <div style="text-align: left; padding: 10px;">
                        <div style="margin-bottom: 15px;">
                            <label style="display: block; color: #00ff88; margin-bottom: 8px; font-weight: 600;">Adjustment Type</label>
                            <select id="swal-adjustment-category" class="swal2-input" style="width: 100%; margin: 0; background: #2a2a2a; color: white; border: 1px solid #444;">
                                <option value="Daily Rate">Daily Rate (Promotion)</option>
                                <option value="Bonus">Bonus</option>
                                <option value="Allowance">Allowance</option>
                            </select>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <label style="display: block; color: #00ff88; margin-bottom: 8px; font-weight: 600;">Amount (₱)</label>
                            <input type="number" id="swal-proposed-amount" class="swal2-input" style="width: 100%; margin: 0; background: #2a2a2a; color: white; border: 1px solid #444;" placeholder="Enter amount">
                        </div>

                        <div style="margin-bottom: 15px;">
                            <label style="display: block; color: #00ff88; margin-bottom: 8px; font-weight: 600;">Reason for Adjustment</label>
                            <textarea id="swal-reason" class="swal2-textarea" style="width: 100%; margin: 0; background: #2a2a2a; color: white; border: 1px solid #444; height: 100px;" placeholder="Justification..."></textarea>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#00d1b2',
                confirmButtonText: 'Submit Proposal',
                cancelButtonColor: '#d33',
                preConfirm: () => {
                    const category = document.getElementById('swal-adjustment-category').value;
                    const amount = document.getElementById('swal-proposed-amount').value;
                    const reason = document.getElementById('swal-reason').value;

                    if (!amount || amount <= 0) {
                        Swal.showValidationMessage('Please enter a valid amount');
                        return false;
                    }
                    if (!reason) {
                        Swal.showValidationMessage('Please provide a reason');
                        return false;
                    }

                    return {
                        employee_id: id,
                        adjustment_category: category,
                        proposed_amount: amount,
                        reason: reason
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    submitAdjustment(result.value);
                }
            });
        }

        function submitAdjustment(data) {
            Swal.fire({
                title: 'Submitting...',
                background: '#1e1e1e',
                color: '#fff',
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const formData = new URLSearchParams();
            for (const key in data) {
                formData.append(key, data[key]);
            }

            fetch('submit_adjustment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: formData.toString()
            })
            .then(response => {
                if (response.redirected) {
                    window.location.href = response.url;
                } else {
                    return response.text();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'Something went wrong while submitting the proposal.',
                    icon: 'error',
                    background: '#1e1e1e',
                    color: '#fff'
                });
            });
        }

        </script>
</body>
</html>
