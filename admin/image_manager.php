<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$page_title = 'Image Manager - Admin Panel';
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = '';
$error = '';

// Create uploads directory if not exists
$upload_dir = '../assets/uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'upload') {
        $image_key = mysqli_real_escape_string($conn, $_POST['image_key']);
        $section = mysqli_real_escape_string($conn, $_POST['section']);
        $image_alt = mysqli_real_escape_string($conn, $_POST['image_alt']);
        
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $filename = $_FILES['image_file']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                $new_filename = $image_key . '_' . time() . '.' . $ext;
                $destination = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $destination)) {
                    $image_path = 'assets/uploads/' . $new_filename;
                    
                    // Check if image key exists
                    $check = mysqli_query($conn, "SELECT id FROM site_images WHERE image_key = '$image_key'");
                    if (mysqli_num_rows($check) > 0) {
                        // Update existing
                        $sql = "UPDATE site_images SET image_path = '$image_path', image_alt = '$image_alt', updated_at = NOW() WHERE image_key = '$image_key'";
                    } else {
                        // Insert new
                        $sql = "INSERT INTO site_images (image_key, image_path, image_alt, section) VALUES ('$image_key', '$image_path', '$image_alt', '$section')";
                    }
                    
                    if (mysqli_query($conn, $sql)) {
                        $message = "Image uploaded successfully!";
                    } else {
                        $error = "Database error: " . mysqli_error($conn);
                    }
                } else {
                    $error = "Failed to upload file";
                }
            } else {
                $error = "Invalid file type. Allowed: jpg, jpeg, png, gif, webp";
            }
        } else {
            $error = "Please select a file to upload";
        }
    }
    
    // Delete image
    elseif ($_POST['action'] == 'delete') {
        $id = intval($_POST['id']);
        $result = mysqli_query($conn, "SELECT image_path FROM site_images WHERE id = $id");
        $image = mysqli_fetch_assoc($result);
        
        if ($image) {
            $file_path = '../' . $image['image_path'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            
            $sql = "UPDATE site_images SET image_path = 'assets/images/placeholder.jpg', updated_at = NOW() WHERE id = $id";
            if (mysqli_query($conn, $sql)) {
                $message = "Image removed successfully";
            } else {
                $error = "Database error";
            }
        }
    }
    
    // Update display order
    elseif ($_POST['action'] == 'update_order') {
        $id = intval($_POST['id']);
        $order = intval($_POST['order']);
        $sql = "UPDATE site_images SET display_order = $order WHERE id = $id";
        mysqli_query($conn, $sql);
    }
}

// Get all images grouped by section
$sections = ['hero', 'about', 'services', 'projects', 'team', 'locations', 'clients'];
$images_by_section = [];

foreach ($sections as $section) {
    $result = mysqli_query($conn, "SELECT * FROM site_images WHERE section = '$section' ORDER BY display_order ASC");
    $images_by_section[$section] = mysqli_fetch_all($result, MYSQLI_ASSOC);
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
    
    .image-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }
    
    .image-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .image-preview {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: #F3F4F6;
    }
    
    .section-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .badge-hero { background: #DBEAFE; color: #1E40AF; }
    .badge-about { background: #D1FAE5; color: #065F46; }
    .badge-services { background: #FEF3C7; color: #92400E; }
    .badge-projects { background: #EDE9FE; color: #5B21B6; }
    .badge-team { background: #FCE7F3; color: #9D174D; }
    .badge-locations { background: #CCFBF1; color: #0F766E; }
    .badge-clients { background: #E0E7FF; color: #3730A3; }
    
    .btn-upload {
        background: linear-gradient(135deg, #1E3A8A, #2563EB);
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }
    
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        justify-content: center;
        align-items: center;
    }
    
    .modal-content {
        background: white;
        border-radius: 16px;
        padding: 24px;
        max-width: 500px;
        width: 90%;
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
    
    .grid-images {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 24px;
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
                    <i class="fas fa-image text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold">Image Manager</h2>
                    <p class="text-xs opacity-75">Upload & Manage Images</p>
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
                <a href="projects.php" class="sidebar-link">
                    <i class="fas fa-project-diagram w-5"></i>
                    <span>Projects</span>
                </a>
                <a href="services.php" class="sidebar-link">
                    <i class="fas fa-cogs w-5"></i>
                    <span>Services</span>
                </a>
                <a href="image_manager.php" class="sidebar-link active">
                    <i class="fas fa-images w-5"></i>
                    <span>Image Manager</span>
                </a>
                <a href="messages.php" class="sidebar-link">
                    <i class="fas fa-envelope w-5"></i>
                    <span>Messages</span>
                </a>
                <hr class="my-4 border-white/20">
                <a href="../index.php" class="sidebar-link">
                    <i class="fas fa-home w-5"></i>
                    <span>View Website</span>
                </a>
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
            <h1 class="text-3xl font-bold text-gray-900">Image Manager</h1>
            <p class="text-gray-500 mt-1">Upload and manage images for your landing page</p>
        </div>

        <?php if ($message): ?>
            <div class="message-success">✓ <?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="message-error">✗ <?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Upload Modal Trigger -->
        <div class="mb-6">
            <button onclick="openUploadModal()" class="btn-upload">
                <i class="fas fa-upload mr-2"></i> Upload New Image
            </button>
        </div>

        <!-- Images by Section -->
        <?php foreach ($sections as $section): ?>
            <?php if (!empty($images_by_section[$section])): ?>
                <div class="mb-8">
                    <div class="flex items-center gap-3 mb-4">
                        <h2 class="text-2xl font-bold capitalize"><?php echo ucfirst($section); ?> Section</h2>
                        <span class="section-badge badge-<?php echo $section; ?>"><?php echo count($images_by_section[$section]); ?> images</span>
                    </div>
                    
                    <div class="grid-images">
                        <?php foreach ($images_by_section[$section] as $image): ?>
                            <div class="image-card">
                                <?php if (file_exists('../' . $image['image_path'])): ?>
                                    <img src="../<?php echo $image['image_path']; ?>" alt="<?php echo htmlspecialchars($image['image_alt']); ?>" class="image-preview">
                                <?php else: ?>
                                    <div class="image-preview flex items-center justify-center bg-gray-100">
                                        <i class="fas fa-image text-4xl text-gray-400"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="p-4">
                                    <p class="font-semibold text-gray-800 mb-1">Key: <?php echo $image['image_key']; ?></p>
                                    <p class="text-sm text-gray-500 mb-2">Alt: <?php echo htmlspecialchars($image['image_alt']); ?></p>
                                    <div class="flex gap-2 mt-3">
                                        <button onclick="openUploadModal('<?php echo $image['image_key']; ?>', '<?php echo $image['section']; ?>', '<?php echo htmlspecialchars($image['image_alt']); ?>')" 
                                                class="bg-blue-500 text-white px-3 py-1 rounded text-sm">
                                            <i class="fas fa-sync-alt"></i> Update
                                        </button>
                                        <button onclick="deleteImage(<?php echo $image['id']; ?>)" 
                                                class="bg-red-500 text-white px-3 py-1 rounded text-sm">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>

<!-- Upload Modal -->
<div id="uploadModal" class="modal">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold" id="modalTitle">Upload Image</h3>
            <button onclick="closeUploadModal()" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        
        <form method="POST" enctype="multipart/form-data" id="uploadForm">
            <input type="hidden" name="action" value="upload">
            <input type="hidden" name="image_key" id="image_key">
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Section</label>
                <select name="section" id="section" class="w-full px-3 py-2 border rounded-lg" required>
                    <option value="hero">Hero Section</option>
                    <option value="about">About Section</option>
                    <option value="services">Services Section</option>
                    <option value="projects">Projects Section</option>
                    <option value="team">Team Section</option>
                    <option value="locations">Locations Section</option>
                    <option value="clients">Clients Section</option>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Image Key (Identifier)</label>
                <input type="text" name="image_key_display" id="image_key_display" class="w-full px-3 py-2 border rounded-lg bg-gray-100" readonly>
                <small class="text-gray-500">This identifies where the image will be used</small>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Alternative Text (SEO)</label>
                <input type="text" name="image_alt" id="image_alt" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Select Image</label>
                <input type="file" name="image_file" id="image_file" accept="image/*" required class="w-full px-3 py-2 border rounded-lg">
                <small class="text-gray-500">Recommended: JPG, PNG, WebP. Max size: 5MB</small>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="btn-upload w-full">
                    <i class="fas fa-upload mr-2"></i> Upload Image
                </button>
                <button type="button" onclick="closeUploadModal()" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Form -->
<form id="deleteForm" method="POST" style="display: none;">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" id="delete_id">
</form>

<script>
function openUploadModal(key = '', section = '', alt = '') {
    const modal = document.getElementById('uploadModal');
    const modalTitle = document.getElementById('modalTitle');
    const imageKey = document.getElementById('image_key');
    const imageKeyDisplay = document.getElementById('image_key_display');
    const sectionSelect = document.getElementById('section');
    const imageAlt = document.getElementById('image_alt');
    const imageFile = document.getElementById('image_file');
    
    if (key) {
        modalTitle.innerHTML = 'Update Image';
        imageKey.value = key;
        imageKeyDisplay.value = key;
        sectionSelect.value = section;
        imageAlt.value = alt;
        imageFile.required = false;
    } else {
        modalTitle.innerHTML = 'Upload New Image';
        imageKey.value = '';
        imageKeyDisplay.value = '';
        sectionSelect.value = 'hero';
        imageAlt.value = '';
        imageFile.required = true;
    }
    
    modal.style.display = 'flex';
}

function closeUploadModal() {
    document.getElementById('uploadModal').style.display = 'none';
    document.getElementById('uploadForm').reset();
}

function deleteImage(id) {
    if (confirm('Are you sure you want to remove this image? The placeholder will be restored.')) {
        document.getElementById('delete_id').value = id;
        document.getElementById('deleteForm').submit();
    }
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('uploadModal');
    if (event.target == modal) {
        closeUploadModal();
    }
}
</script>

<?php include '../includes/footer.php'; ?>