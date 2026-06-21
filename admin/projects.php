<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$page_title = 'Manage Projects - Admin Panel';
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['user_role'] !== 'admin') {
    header("Location: ../dashboard.php");
    exit();
}

$message = '';
$error = '';

// Handle Add/Edit project
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $client = mysqli_real_escape_string($conn, $_POST['client']);
        $project_name = mysqli_real_escape_string($conn, $_POST['project_name']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $location = mysqli_real_escape_string($conn, $_POST['location']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        $date_completed = !empty($_POST['date_completed']) ? $_POST['date_completed'] : NULL;
        
        $sql = "INSERT INTO projects (client, project_name, description, location, status, date_completed) 
                VALUES ('$client', '$project_name', '$description', '$location', '$status', " . ($date_completed ? "'$date_completed'" : "NULL") . ")";
        
        if (mysqli_query($conn, $sql)) {
            $message = "Project added successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
    
    elseif ($_POST['action'] == 'edit') {
        $id = intval($_POST['id']);
        $client = mysqli_real_escape_string($conn, $_POST['client']);
        $project_name = mysqli_real_escape_string($conn, $_POST['project_name']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $location = mysqli_real_escape_string($conn, $_POST['location']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        $date_completed = !empty($_POST['date_completed']) ? $_POST['date_completed'] : NULL;
        
        $sql = "UPDATE projects SET 
                client='$client', 
                project_name='$project_name', 
                description='$description', 
                location='$location', 
                status='$status', 
                date_completed=" . ($date_completed ? "'$date_completed'" : "NULL") . " 
                WHERE id=$id";
        
        if (mysqli_query($conn, $sql)) {
            $message = "Project updated successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM projects WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $message = "Project deleted successfully!";
    } else {
        $error = "Error deleting project: " . mysqli_error($conn);
    }
}

// Get edit data
$edit_project = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM projects WHERE id = $id");
    $edit_project = mysqli_fetch_assoc($result);
}

// Get all projects
$result = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
$projects = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $projects[] = $row;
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
        z-index: 100;
    }
    
    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 24px;
        color: rgba(255,255,255,0.8);
        transition: all 0.3s ease;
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
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #1E3A8A, #2563EB);
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(37,99,235,0.3);
    }
    
    .btn-danger {
        background: #EF4444;
        color: white;
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 12px;
    }
    
    .btn-warning {
        background: #F59E0B;
        color: white;
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 12px;
    }
    
    .form-input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        margin-top: 4px;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #2563EB;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
    }
    
    .table-container {
        overflow-x: auto;
        background: white;
        border-radius: 16px;
        padding: 20px;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    th {
        text-align: left;
        padding: 12px;
        background: #F9FAFB;
        font-weight: 600;
    }
    
    td {
        padding: 12px;
        border-bottom: 1px solid #E5E7EB;
    }
    
    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .badge-completed {
        background: #D1FAE5;
        color: #065F46;
    }
    
    .badge-ongoing {
        background: #FEF3C7;
        color: #92400E;
    }
    
    .badge-planning {
        background: #DBEAFE;
        color: #1E40AF;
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
    
    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
        }
    }
</style>

<div class="flex">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-8 pb-4 border-b border-white/20">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-oil-can text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold">AIPATECH Energy</h2>
                    <p class="text-xs opacity-75">Admin Portal</p>
                </div>
            </div>
            
            <nav class="space-y-1">
                <a href="dashboard.php" class="sidebar-link">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="users.php" class="sidebar-link">
                    <i class="fas fa-users w-5"></i>
                    <span>Users</span>
                </a>
                <a href="projects.php" class="sidebar-link active">
                    <i class="fas fa-project-diagram w-5"></i>
                    <span>Projects</span>
                </a>
                <a href="services.php" class="sidebar-link">
                    <i class="fas fa-cogs w-5"></i>
                    <span>Services</span>
                </a>
                <a href="messages.php" class="sidebar-link">
                    <i class="fas fa-envelope w-5"></i>
                    <span>Messages</span>
                </a>
                <hr class="my-4 border-white/20">
                <a href="../logout.php" class="sidebar-link">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Manage Projects</h1>
            <p class="text-gray-500 mt-1">Add, edit, or remove company projects</p>
        </div>

        <?php if ($message): ?>
            <div class="message-success">✓ <?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="message-error">✗ <?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Add/Edit Form -->
        <div class="card">
            <h2 class="text-xl font-bold mb-4"><?php echo $edit_project ? 'Edit Project' : 'Add New Project'; ?></h2>
            <form method="POST">
                <input type="hidden" name="action" value="<?php echo $edit_project ? 'edit' : 'add'; ?>">
                <?php if ($edit_project): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_project['id']; ?>">
                <?php endif; ?>
                
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Client Name *</label>
                        <input type="text" name="client" required class="form-input" value="<?php echo $edit_project['client'] ?? ''; ?>">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Project Name *</label>
                        <input type="text" name="project_name" required class="form-input" value="<?php echo $edit_project['project_name'] ?? ''; ?>">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-semibold mb-1">Description</label>
                        <textarea name="description" rows="3" class="form-input"><?php echo $edit_project['description'] ?? ''; ?></textarea>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Location</label>
                        <input type="text" name="location" class="form-input" value="<?php echo $edit_project['location'] ?? ''; ?>">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Status</label>
                        <select name="status" class="form-input">
                            <option value="Completed" <?php echo (($edit_project['status'] ?? '') == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                            <option value="Ongoing" <?php echo (($edit_project['status'] ?? '') == 'Ongoing') ? 'selected' : ''; ?>>Ongoing</option>
                            <option value="Planning" <?php echo (($edit_project['status'] ?? '') == 'Planning') ? 'selected' : ''; ?>>Planning</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Date Completed</label>
                        <input type="date" name="date_completed" class="form-input" value="<?php echo $edit_project['date_completed'] ?? ''; ?>">
                    </div>
                </div>
                <div class="mt-4 flex gap-3">
                    <button type="submit" class="btn-primary"><?php echo $edit_project ? 'Update Project' : 'Add Project'; ?></button>
                    <?php if ($edit_project): ?>
                        <a href="projects.php" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Projects List -->
        <div class="table-container">
            <h2 class="text-xl font-bold mb-4">All Projects</h2>
            <?php if (empty($projects)): ?>
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-database text-4xl mb-2 block"></i>
                    <p>No projects found. Add your first project above!</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Project</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($projects as $project): ?>
                        <tr>
                            <td><?php echo $project['id']; ?></td>
                            <td class="font-semibold"><?php echo htmlspecialchars($project['client']); ?></td>
                            <td><?php echo htmlspecialchars($project['project_name']); ?></td>
                            <td><?php echo htmlspecialchars($project['location'] ?? 'N/A'); ?></td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($project['status']); ?>">
                                    <?php echo $project['status']; ?>
                                </span>
                            </td>
                            <td><?php echo $project['date_completed'] ?? 'Ongoing'; ?></td>
                            <td>
                                <a href="?edit=<?php echo $project['id']; ?>" class="btn-warning inline-block mr-2">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="?delete=<?php echo $project['id']; ?>" onclick="return confirm('Delete this project?')" class="btn-danger inline-block">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>