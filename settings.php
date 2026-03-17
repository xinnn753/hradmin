
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/settingsStyle.css">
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

            <a href="reports.php">
                <li>
                    <i class="fa-solid fa-file"></i>
                    <span class="menu-text">Reports</span>
                </li>
            </a>

            <a href="settings.php"  class="active">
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
            <div class="settings-section">
            <h3 class="section-title"><i class="fas fa-user-shield"></i> Account Security</h3>
            
            <div class="account-grid">
                <form id="profileForm" class="account-card profile-card">
                    <input type="hidden" name="update_type" value="profile">
                    <div class="avatar-upload">
                    </div>
                    <div class="input-group">
                        <label>Admin Name</label>
                        <input type="text" name="admin_name" placeholder="username" value="Admin" autocomplete="off" required>
                    </div>
                    <div class="input-group">
                        <label>Email Address</label>
                        <input type="email" name="admin_email" placeholder="email" value="admin@company.com" autocomplete="new-password" required>
                    </div>
                    <button type="submit" class="btn-action">Save Profile</button>
                </form>

                <form id="passwordForm" class="account-card">
                    <input type="hidden" name="update_type" value="password">
                    <h4>Update Password</h4>
                    <div class="input-group">
                        <input type="password" name="current_password" placeholder="Current Password" required>
                    </div>
                    <div class="input-group">
                        <input type="password" name="new_password" placeholder="New Password" required>
                    </div>
                    <button type="submit" class="btn-action">Update Security</button>
                </form>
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

        // ALERT
        document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Stop page from reloading
            
            const formData = new FormData(this);

            console.log('Sending data to update_account.php...');

            fetch('update_account.php', { // Ensure no leading slashes if in the same folder
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: data.message,
                        background: '#1a1a1a',
                        color: '#fff',
                        confirmButtonColor: '#00d1b2'
                    });
                    // If it was the password form, clear the inputs after success
                    if(formData.get('update_type') === 'password') form.reset();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: data.message,
                        background: '#1a1a1a',
                        color: '#fff',
                        confirmButtonColor: '#ff3860'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'System Error',
                    text: 'Could not connect to the server.',
                    background: '#1a1a1a',
                    color: '#fff'
                });
            });
        });
    });
        </script>
</body>
</html>
