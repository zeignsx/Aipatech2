<?php
// admin/dashboard.php - Premium Admin Dashboard
session_start();

// Check if user is logged in (simple authentication example)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Database connection
require_once '../config/database.php';

// Get statistics
$stats = [];

// Total services
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM services");
$stats['services'] = mysqli_fetch_assoc($result)['count'];

// Total projects
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM projects");
$stats['projects'] = mysqli_fetch_assoc($result)['count'];

// Total users (if exists)
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
$stats['users'] = mysqli_fetch_assoc($result)['count'];

// Recent projects
$recent_projects = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC LIMIT 5");

// Recent services
$recent_services = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | AIPATECH Energy</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #F1F5F9;
            color: #1E293B;
            overflow-x: hidden;
        }

        /* ========== DASHBOARD LAYOUT ========== */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* ========== SIDEBAR ========== */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #0F172A 0%, #1E293B 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s ease;
            z-index: 100;
        }

        .sidebar-header {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 24px;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-logo-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-logo-icon i {
            font-size: 22px;
        }

        .sidebar-logo-text {
            font-size: 1.3rem;
            font-weight: 800;
        }

        .sidebar-logo-text span {
            color: #2563EB;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0 16px;
        }

        .sidebar-menu-item {
            margin-bottom: 8px;
        }

        .sidebar-menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #94A3B8;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .sidebar-menu-link:hover,
        .sidebar-menu-link.active {
            background: rgba(37,99,235,0.15);
            color: white;
        }

        .sidebar-menu-link i {
            width: 22px;
            font-size: 1.1rem;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 20px 24px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #EF4444;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(239,68,68,0.15);
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 24px 32px;
        }

        /* ========== TOP BAR ========== */
        .top-bar {
            background: white;
            border-radius: 24px;
            padding: 16px 24px;
            margin-bottom: 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid #E2E8F0;
        }

        .page-title h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1E293B;
        }

        .page-title p {
            color: #64748B;
            font-size: 0.85rem;
            margin-top: 4px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .admin-avatar {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.2rem;
        }

        /* ========== STATS CARDS ========== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            border: 1px solid #E2E8F0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--color-start), var(--color-end));
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 30px -15px rgba(0,0,0,0.1);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: #1E293B;
            margin-bottom: 4px;
        }

        .stat-label {
            color: #64748B;
            font-size: 0.85rem;
        }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 0.75rem;
            margin-top: 12px;
        }

        .trend-up { color: #10B981; }
        .trend-down { color: #EF4444; }

        /* ========== CHARTS SECTION ========== */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-bottom: 32px;
        }

        .chart-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            border: 1px solid #E2E8F0;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-header h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1E293B;
        }

        .chart-header p {
            color: #64748B;
            font-size: 0.75rem;
        }

        canvas {
            max-height: 280px;
        }

        /* ========== TABLES SECTION ========== */
        .tables-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .table-card {
            background: white;
            border-radius: 24px;
            border: 1px solid #E2E8F0;
            overflow: hidden;
        }

        .table-header {
            padding: 20px 24px;
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1E293B;
        }

        .table-header a {
            color: #2563EB;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .data-table {
            width: 100%;
            padding: 0 24px 24px;
        }

        .data-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            text-align: left;
            padding: 12px 0;
            color: #64748B;
            font-weight: 600;
            font-size: 0.75rem;
            border-bottom: 1px solid #E2E8F0;
        }

        .data-table td {
            padding: 12px 0;
            border-bottom: 1px solid #F1F5F9;
            font-size: 0.85rem;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .status-active { background: #D1FAE5; color: #059669; }
        .status-inactive { background: #FEE2E2; color: #DC2626; }
        .status-completed { background: #D1FAE5; color: #059669; }
        .status-ongoing { background: #FEF3C7; color: #D97706; }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .action-btn.edit { color: #2563EB; }
        .action-btn.delete { color: #EF4444; }
        .action-btn:hover { background: #F1F5F9; }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .charts-grid {
                grid-template-columns: 1fr;
            }
            .tables-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 16px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #E2E8F0;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #94A3B8;
            border-radius: 10px;
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <div class="sidebar-logo-icon">
                    <i class="fas fa-oil-can"></i>
                </div>
                <div class="sidebar-logo-text">AIPATECH <span>Energy</span></div>
            </div>
        </div>
        
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-cogs"></i>
                    <span>Services</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-project-diagram"></i>
                    <span>Projects</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-image"></i>
                    <span>Media Gallery</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-chart-line"></i>
                    <span>Analytics</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-envelope"></i>
                    <span>Messages</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li>
        </ul>
        
        <div class="sidebar-footer">
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="page-title">
                <h1>Welcome back, Admin</h1>
                <p>Here's what's happening with your business today</p>
            </div>
            <div class="admin-info">
                <div class="admin-avatar">A</div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card" style="--color-start: #2563EB; --color-end: #06B6D4;">
                <div class="stat-header">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #2563EB, #06B6D4);">
                        <i class="fas fa-cogs text-white text-2xl"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo $stats['services']; ?></div>
                <div class="stat-label">Total Services</div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up trend-up"></i>
                    <span class="trend-up">+12%</span>
                    <span style="color:#94A3B8"> vs last month</span>
                </div>
            </div>
            
            <div class="stat-card" style="--color-start: #7C3AED; --color-end: #EC4899;">
                <div class="stat-header">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #7C3AED, #EC4899);">
                        <i class="fas fa-project-diagram text-white text-2xl"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo $stats['projects']; ?></div>
                <div class="stat-label">Total Projects</div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up trend-up"></i>
                    <span class="trend-up">+8%</span>
                    <span style="color:#94A3B8"> vs last month</span>
                </div>
            </div>
            
            <div class="stat-card" style="--color-start: #F97316; --color-end: #FBBF24;">
                <div class="stat-header">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #F97316, #FBBF24);">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo $stats['users']; ?></div>
                <div class="stat-label">Active Users</div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up trend-up"></i>
                    <span class="trend-up">+5%</span>
                    <span style="color:#94A3B8"> vs last month</span>
                </div>
            </div>
            
            <div class="stat-card" style="--color-start: #10B981; --color-end: #14B8A6;">
                <div class="stat-header">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #10B981, #14B8A6);">
                        <i class="fas fa-eye text-white text-2xl"></i>
                    </div>
                </div>
                <div class="stat-value">12.5K</div>
                <div class="stat-label">Total Views</div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up trend-up"></i>
                    <span class="trend-up">+23%</span>
                    <span style="color:#94A3B8"> vs last month</span>
                </div>
            </div>
        </div>
        
        <!-- Charts -->
        <div class="charts-grid">
            <div class="chart-card">
                <div class="chart-header">
                    <div>
                        <h3>Revenue Overview</h3>
                        <p>Monthly revenue for the current year</p>
                    </div>
                    <select style="border: 1px solid #E2E8F0; border-radius: 8px; padding: 6px 12px; background: white;">
                        <option>2024</option>
                        <option>2023</option>
                    </select>
                </div>
                <canvas id="revenueChart"></canvas>
            </div>
            
            <div class="chart-card">
                <div class="chart-header">
                    <div>
                        <h3>Project Distribution</h3>
                        <p>Projects by category and status</p>
                    </div>
                </div>
                <canvas id="projectsChart"></canvas>
            </div>
        </div>
        
        <!-- Tables -->
        <div class="tables-grid">
            <!-- Recent Projects -->
            <div class="table-card">
                <div class="table-header">
                    <h3><i class="fas fa-project-diagram" style="color: #2563EB; margin-right: 8px;"></i> Recent Projects</h3>
                    <a href="#">View All <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr><th>Project</th><th>Client</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php while($project = mysqli_fetch_assoc($recent_projects)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars(substr($project['project_name'], 0, 20)); ?>...</td>
                                <td><?php echo htmlspecialchars($project['client']); ?></td>
                                <td><span class="status-badge <?php echo $project['status'] == 'Completed' ? 'status-completed' : 'status-ongoing'; ?>"><?php echo $project['status']; ?></span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="action-btn edit"><i class="fas fa-edit"></i></button>
                                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Recent Services -->
            <div class="table-card">
                <div class="table-header">
                    <h3><i class="fas fa-cogs" style="color: #7C3AED; margin-right: 8px;"></i> Recent Services</h3>
                    <a href="#">View All <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr><th>Service Name</th><th>Icon</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php while($service = mysqli_fetch_assoc($recent_services)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($service['service_name']); ?></td>
                                <td><i class="fas <?php echo $service['icon']; ?>"></i></td>
                                <td><span class="status-badge status-active">Active</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="action-btn edit"><i class="fas fa-edit"></i></button>
                                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Revenue (₦ Million)',
                data: [12, 19, 15, 17, 22, 24, 28, 32, 35, 38, 42, 48],
                borderColor: '#2563EB',
                backgroundColor: 'rgba(37, 99, 235, 0.05)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#2563EB',
                pointBorderColor: 'white',
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'top' }
            }
        }
    });
    
    // Projects Distribution Chart
    const projectsCtx = document.getElementById('projectsChart').getContext('2d');
    new Chart(projectsCtx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'In Progress', 'Planning', 'On Hold'],
            datasets: [{
                data: [45, 32, 18, 5],
                backgroundColor: ['#10B981', '#2563EB', '#F97316', '#EF4444'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>

</body>
</html>