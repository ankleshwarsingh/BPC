<?php session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            display: flex;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #343a40;
            padding-top: 20px;
            position: fixed;
            transition: transform 0.3s ease-in-out;
        }

        .sidebar a {
            padding: 10px 15px;
            display: block;
            color: white;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #495057;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
            width: 100%;
            transition: margin-left 0.3s ease-in-out;
        }

        .toggle-btn {
            display: none;
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            z-index: 1000;
            font-size: 24px;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .content {
                margin-left: 0;
            }

            .toggle-btn {
                display: block;
            }
        }

        .sidebar.show {
            transform: translateX(0);
        }
    </style>
</head>

<body>
    <button class="toggle-btn" id="toggleBtn" onclick="toggleSidebar()">☰</button>
    <div class="sidebar" id="sidebar">
        <h4 class="text-white text-center">Admin Panel</h4>
        
        <a href="?page=insert-staff" class="nav-link">Insert Staff</a>

        <a href="?page=dashboard" class="nav-link">Dashboard</a>
        <a href="?page=users" class="nav-link">Users</a>
        <a href="?page=settings" class="nav-link">Settings</a>
        <a href="logout.php" class="nav-link">Logout</a>
    </div>

    <div class="content container-fluid">
        <div class="row">
            <div class="col" id="content-area">
                <?php
                if (isset($_GET['page'])) {
                    $page = $_GET['page'];
                    if ($page == "dashboard") {
                        echo "<h2>Dashboard</h2><p>Welcome to the admin dashboard.</p>";
                    } 
                    
                    elseif ($page == "users") {
                        echo "<h2>Users</h2><p>Manage users here.</p>";
                    } 
                    
                    
                    elseif ($page == "insert-staff") {
                        include "insert-staff.php";
                    } 
                    
                    elseif ($page == "settings") {
                        include "settings.php";
                    } 
                    
                    
                    else {
                        echo "<h2>404</h2><p>Page not found.</p>";
                    }
                } else {
                    echo "<h2>Dashboard</h2><p>Welcome to the admin dashboard.</p>";
                }
                ?>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            var sidebar = document.getElementById("sidebar");
            var toggleBtn = document.getElementById("toggleBtn");
            sidebar.classList.toggle("show");
            if (sidebar.classList.contains("show")) {
                toggleBtn.textContent = "✖";
            } else {
                toggleBtn.textContent = "☰";
            }
        }
    </script>
</body>

</html>