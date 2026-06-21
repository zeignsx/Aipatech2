<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$page_title = 'Manage Services - Admin Panel';
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = '';
$error = '';

// Handle Add/Edit service
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
        $icon = mysqli_real_escape_string($conn, $_POST['icon']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        
        $sql = "INSERT INTO services (service_name, icon, description) VALUES ('$service_name', '$icon', '$description')";
        if (mysqli_query($conn, $sql)) {
            $message = "Service added successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
    
    elseif ($_POST['action'] == 'edit') {
        $id = intval($_POST['id']);
        $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
        $icon = mysqli_real_escape_string($conn, $_POST['icon']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        
        $sql = "UPDATE services SET service_name='$service_name', icon='$icon', description='$description' WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            $message = "Service updated successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM services WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $message = "Service deleted successfully!";
    } else {
        $error = "Error deleting service: " . mysqli_error($conn);
    }
}

// Get edit data
$edit_service = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM services WHERE id = $id");
    $edit_service = mysqli_fetch_assoc($result);
}

// Get all services
$result = mysqli_query($conn, "SELECT * FROM services ORDER BY id ASC");
$services = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $services[] = $row;
    }
}

include '../includes/header.php';
?>

<style>
    .sidebar {
        background: linear-gradient(180deg, #0A2472, #061B33);
        min-height: 100vh;
        position: fixed;
        width: 280px;
        color: white;
    }
    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 24px;
        color: rgba(255,255,255,0.8);
        transition: all 0.3s;
        border-left: 3px solid transparent;
    }
    .sidebar-link:hover, .sidebar-link.active {
        background: rgba(255,255,255,0.1);
        color: white;
        border-left-color: #3B82F6;
    }
    .main-content {
        margin-left: 280px;
        padding: 24px;
        background: #F3F4F6;
        min-height: 100vh;
    }
    .card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
    }
    .btn-primary {
        background: linear-gradient(135deg, #1E3A8A, #2563EB);
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }
    .btn-danger {
        background: #EF4444;
        color: white;
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }
    .btn-warning {
        background: #F59E0B;
        color: white;
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }
    .form-input {
        width: 100%;
        padding: 10px;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #E5E7EB;
    }
    th {
        background: #F9FAFB;
    }
    .message-success {
        background: #D1FAE5;
        color: #065F46;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .message-error {
        background: #FEE2E2;
        color: #991B1B;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
</style>

<div class="flex">
    <div class="sidebar">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-8">
                <i class="fas fa-oil-can text-2xl"></i>
                <h2 class="text-xl font-bold">Admin Panel</h2>
            </div>
            <nav>
                <a href="dashboard.php" class="sidebar-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="users.php" class="sidebar-link"><i class="fas fa-users"></i> Users</a>
                <a href="projects.php" class="sidebar-link"><i class="fas fa-project-diagram"></i> Projects</a>
                <a href="services.php" class="sidebar-link active"><i class="fas fa-cogs"></i> Services</a>
                <a href="messages.php" class="sidebar-link"><i class="fas fa-envelope"></i> Messages</a>
                <a href="../logout.php" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <a href="image_manager.php" class="sidebar-link">
                    <i class="fas fa-images"></i> Image Manager
            </nav>
        </div>
    </div>

    <div class="main-content">
        <h1 class="text-3xl font-bold mb-6">Manage Services</h1>

        <?php if ($message): ?>
            <div class="message-success">✓ <?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="message-error">✗ <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <h2 class="text-xl font-bold mb-4"><?php echo $edit_service ? 'Edit Service' : 'Add New Service'; ?></h2>
            <form method="POST">
                <input type="hidden" name="action" value="<?php echo $edit_service ? 'edit' : 'add'; ?>">
                <?php if ($edit_service): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_service['id']; ?>">
                <?php endif; ?>
                
                <div class="mb-4">
                    <label class="block mb-1">Service Name</label>
                    <input type="text" name="service_name" required class="form-input" value="<?php echo $edit_service['service_name'] ?? ''; ?>">
                </div>
                <div class="mb-4">
                    <label class="block mb-1">Icon (Font Awesome)</label>
                    <input type="text" name="icon" class="form-input" value="<?php echo $edit_service['icon'] ?? 'fa-cogs'; ?>">
                    <small class="text-gray-500">Example: fa-industry, fa-cogs, fa-chart-line</small>
                </div>
                <div class="mb-4">
                    <label class="block mb-1">Description</label>
                    <textarea name="description" rows="3" class="form-input"><?php echo $edit_service['description'] ?? ''; ?></textarea>
                </div>
                <button type="submit" class="btn-primary"><?php echo $edit_service ? 'Update' : 'Add'; ?> Service</button>
                <?php if ($edit_service): ?>
                    <a href="services.php" class="bg-gray-300 px-4 py-2 rounded-lg ml-2">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card">
            <h2 class="text-xl font-bold mb-4">All Services</h2>
            <table>
                <thead>
                    <tr><th>ID</th><th>Icon</th><th>Service Name</th><th>Description</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach($services as $service): ?>
                    <tr>
                        <td><?php echo $service['id']; ?></td>
                        <td><i class="fas <?php echo $service['icon']; ?> text-blue-600 text-xl"></i></td>
                        <td><?php echo htmlspecialchars($service['service_name']); ?></td>
                        <td><?php echo htmlspecialchars(substr($service['description'], 0, 80)); ?>...</td>
                        <td>
                            <a href="?edit=<?php echo $service['id']; ?>" class="btn-warning inline-block px-3 py-1 rounded">Edit</a>
                            <a href="?delete=<?php echo $service['id']; ?>" onclick="return confirm('Delete?')" class="btn-danger inline-block px-3 py-1 rounded">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>