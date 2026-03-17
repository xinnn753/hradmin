<?php
include 'config.php';

// 1. Get current page number 
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

// 2. Set records per page
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$offset = ($page - 1) * $limit;

// 3. Get total records for pagination math
$total_res = $conn->query("SELECT COUNT(*) as total FROM employees");
$total_employees = $total_res->fetch_assoc()['total'];
$total_pages = ceil($total_employees / $limit);

// 4. Fetch only the records for THIS page
$query = "SELECT * FROM employees ORDER BY last_name ASC LIMIT $limit OFFSET $offset";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/employeeStyle.css">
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
    
                <a  href="employee.php" class="active">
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
                    <span class="welcome-text">Welcome</span>
                </div>
            </header>

            <!-- Content -->
            <div class="employee-view-container">
                <div class="employee-page-header">
                    <h2>Employee Directory</h2>
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="employeeSearch" placeholder="Search by name or title..." onkeyup="filterEmployees()">
                    </div>
                </div>
            
                <div class="employee-table-wrapper">
                    <table class="employee-directory" id="employeeTable">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Full Name</th>
                                <th>Job Title</th>
                                <th>Daily Rate</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if ($result && $result->num_rows > 0): 
                                while($row = $result->fetch_assoc()): 
                                    // 1. Image logic: Use UI-Avatars as a professional fallback
                                    $name_slug = urlencode($row['first_name'] . ' ' . $row['last_name']);
                                    $default_img = "https://ui-avatars.com/api/?name=$name_slug&background=random&color=fff";
                                    $photo = (!empty($row['photo']) && file_exists('uploads/profile/'.$row['photo'])) 
                                            ? 'uploads/profile/'.$row['photo'] 
                                            : $default_img;
                                    
                                    $status = $row['status'] ?? 'Active';
                                    $dot_color = ($status == 'Active') ? '#2ecc71' : '#95a5a6';
                                    $fullname = htmlspecialchars($row['first_name'] . ' ' . $row['last_name']);
                            ?>
                                <tr>
                                    <td><img src="<?php echo $photo; ?>" alt="Profile" class="emp-img" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;"></td>
                                    <td class="emp-name"><?php echo $fullname; ?></td>
                                    <td><?php echo htmlspecialchars($row['job_title'] ?? 'Staff'); ?></td>
                                    <td class="rate">₱<?php echo number_format($row['daily_rate'], 2); ?></td>
                                    <td>
                                        <span class="active-dot" style="background-color: <?php echo $dot_color; ?>; display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 5px;"></span> 
                                        <?php echo htmlspecialchars($status); ?>
                                    </td>
                                </tr>
                            <?php 
                                endwhile; 
                            else: 
                            ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 20px;">No employees found in the directory.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pagination-container">
            <div class="pagination-info">
                Showing <span><?php echo $offset + 1; ?></span> 
                to <span><?php echo min($offset + $limit, $total_employees); ?></span> 
                of <span><?php echo $total_employees; ?></span> entries
            </div>

            <div class="pagination-controls">
                <a href="?page=<?php echo max(1, $page - 1); ?>&limit=<?php echo $limit; ?>" 
                class="pg-btn <?php echo ($page <= 1) ? 'disabled' : ''; ?>">Previous</a>

                <div class="pg-numbers">
                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>&limit=<?php echo $limit; ?>" 
                        class="pg-num <?php echo ($page == $i) ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </div>

                <a href="?page=<?php echo min($total_pages, $page + 1); ?>&limit=<?php echo $limit; ?>" 
                class="pg-btn <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">Next</a>
            </div>

            <div class="pg-limit">
                <select id="entryLimit" onchange="changeLimit(this.value)">
                    <option value="10" <?php echo ($limit == 10) ? 'selected' : ''; ?>>10 per page</option>
                    <option value="25" <?php echo ($limit == 25) ? 'selected' : ''; ?>>25 per page</option>
                    <option value="50" <?php echo ($limit == 50) ? 'selected' : ''; ?>>50 per page</option>
                </select>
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

            // SEARCH
            function filterEmployees() {
            let input = document.getElementById("employeeSearch");
            let filter = input.value.toUpperCase();
            let table = document.getElementById("employeeTable");
            let tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                let nameColumn = tr[i].getElementsByTagName("td")[1]; 
                let titleColumn = tr[i].getElementsByTagName("td")[2]; 
                
                if (nameColumn || titleColumn) {
                    let nameValue = nameColumn.textContent || nameColumn.innerText;
                    let titleValue = titleColumn.textContent || titleColumn.innerText;
                    
                    if (nameValue.toUpperCase().indexOf(filter) > -1 || titleValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }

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

        // FILTER EMPLOYEE
        function filterEmployees() {
        let input = document.getElementById('employeeSearch').value.toLowerCase();
        let table = document.getElementById('employeeTable');
        let tr = table.getElementsByTagName('tr');

        // Loop through all rows (skip the header at index 0)
        for (let i = 1; i < tr.length; i++) {
            let nameColumn = tr[i].getElementsByClassName('emp-name')[0];
            let titleColumn = tr[i].getElementsByTagName('td')[2]; 
            
            if (nameColumn || titleColumn) {
                let nameText = nameColumn.textContent || nameColumn.innerText;
                let titleText = titleColumn.textContent || titleColumn.innerText;
                
                if (nameText.toLowerCase().indexOf(input) > -1 || titleText.toLowerCase().indexOf(input) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }
        </script>
</body>
</html>
