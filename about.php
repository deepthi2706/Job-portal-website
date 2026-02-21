<?php
// admin/about-content.php
require_once __DIR__ . '/../config.php';

// Define admin check function if it doesn't exist
if (!function_exists('isAdmin')) {
    function isAdmin() {
        return (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin');
    }
}

// Check if user is admin
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    $_SESSION['error_msg'] = 'You must be an admin to access this page.';
    header("Location: ../login.php");
    exit();
}

$page_title = 'Manage About Page';

// Define sanitize function if it doesn't exist
if (!function_exists('sanitize')) {
    function sanitize($data) {
        global $conn;
        return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
    }
}

// Handle form submissions with prepared statements
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Update team member
    if (isset($_POST['update_team']) && isset($_POST['member_id'])) {
        $id = (int)$_POST['member_id'];
        $name = sanitize($_POST['name']);
        $position = sanitize($_POST['position']);
        $bio = sanitize($_POST['bio']);
        
        // Handle photo upload if provided
        $photo_update = "";
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $target_dir = "../uploads/team/";
            
            // Create directory if it doesn't exist
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($file_extension, $allowed_extensions)) {
                $new_filename = time() . '_' . uniqid() . '.' . $file_extension;
                $target_file = $target_dir . $new_filename;
                
                if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                    $photo_update = ", photo='$new_filename'";
                }
            }
        }
        
        $update_query = "UPDATE team_members SET full_name=?, position=?, bio=? $photo_update WHERE id=?";
        $stmt = mysqli_prepare($conn, $update_query);
        
        if ($photo_update) {
            mysqli_stmt_bind_param($stmt, "sssi", $name, $position, $bio, $id);
        } else {
            mysqli_stmt_bind_param($stmt, "sssi", $name, $position, $bio, $id);
        }
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success_msg'] = "Team member updated successfully!";
        } else {
            $_SESSION['error_msg'] = "Error updating team member: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
    
    // Add new team member
    if (isset($_POST['add_team'])) {
        $name = sanitize($_POST['name']);
        $position = sanitize($_POST['position']);
        $bio = sanitize($_POST['bio']);
        $display_order = isset($_POST['display_order']) ? (int)$_POST['display_order'] : 0;
        $photo = '';
        
        // Handle photo upload
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $target_dir = "../uploads/team/";
            
            // Create directory if it doesn't exist
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($file_extension, $allowed_extensions)) {
                $new_filename = time() . '_' . uniqid() . '.' . $file_extension;
                $target_file = $target_dir . $new_filename;
                
                if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                    $photo = $new_filename;
                }
            }
        }
        
        $insert_query = "INSERT INTO team_members (full_name, position, bio, photo, display_order) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "ssssi", $name, $position, $bio, $photo, $display_order);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success_msg'] = "New team member added successfully!";
        } else {
            $_SESSION['error_msg'] = "Error adding team member: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
    
    // Delete team member
    if (isset($_POST['delete_team']) && isset($_POST['member_id'])) {
        $id = (int)$_POST['member_id'];
        
        // First get the photo to delete it
        $select_query = "SELECT photo FROM team_members WHERE id=?";
        $stmt = mysqli_prepare($conn, $select_query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $member = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        
        // Delete the record
        $delete_query = "DELETE FROM team_members WHERE id=?";
        $stmt = mysqli_prepare($conn, $delete_query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            // Delete photo file if exists
            if (!empty($member['photo']) && file_exists("../uploads/team/" . $member['photo'])) {
                unlink("../uploads/team/" . $member['photo']);
            }
            $_SESSION['success_msg'] = "Team member deleted successfully!";
        } else {
            $_SESSION['error_msg'] = "Error deleting team member: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
    
    // Update statistic
    if (isset($_POST['update_stat']) && isset($_POST['stat_id'])) {
        $id = (int)$_POST['stat_id'];
        $label = sanitize($_POST['label']);
        $value = sanitize($_POST['value']);
        $icon = sanitize($_POST['icon']);
        
        $update_query = "UPDATE company_statistics SET label=?, value=?, icon=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "sssi", $label, $value, $icon, $id);
        
        if (!mysqli_stmt_execute($stmt)) {
            $_SESSION['error_msg'] = "Error updating statistic: " . mysqli_error($conn);
        } else {
            $_SESSION['success_msg'] = "Statistic updated successfully!";
        }
        mysqli_stmt_close($stmt);
    }
    
    // Add new statistic
    if (isset($_POST['add_stat'])) {
        $label = sanitize($_POST['label']);
        $value = sanitize($_POST['value']);
        $icon = sanitize($_POST['icon']);
        $display_order = isset($_POST['display_order']) ? (int)$_POST['display_order'] : 0;
        
        $insert_query = "INSERT INTO company_statistics (label, value, icon, display_order) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "sssi", $label, $value, $icon, $display_order);
        
        if (!mysqli_stmt_execute($stmt)) {
            $_SESSION['error_msg'] = "Error adding statistic: " . mysqli_error($conn);
        } else {
            $_SESSION['success_msg'] = "Statistic added successfully!";
        }
        mysqli_stmt_close($stmt);
    }
    
    // Delete statistic
    if (isset($_POST['delete_stat']) && isset($_POST['stat_id'])) {
        $id = (int)$_POST['stat_id'];
        
        $delete_query = "DELETE FROM company_statistics WHERE id=?";
        $stmt = mysqli_prepare($conn, $delete_query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (!mysqli_stmt_execute($stmt)) {
            $_SESSION['error_msg'] = "Error deleting statistic: " . mysqli_error($conn);
        } else {
            $_SESSION['success_msg'] = "Statistic deleted successfully!";
        }
        mysqli_stmt_close($stmt);
    }
    
    // Update core value
    if (isset($_POST['update_value']) && isset($_POST['value_id'])) {
        $id = (int)$_POST['value_id'];
        $title = sanitize($_POST['title']);
        $description = sanitize($_POST['description']);
        $icon = sanitize($_POST['icon']);
        
        $update_query = "UPDATE core_values SET title=?, description=?, icon=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "sssi", $title, $description, $icon, $id);
        
        if (!mysqli_stmt_execute($stmt)) {
            $_SESSION['error_msg'] = "Error updating core value: " . mysqli_error($conn);
        } else {
            $_SESSION['success_msg'] = "Core value updated successfully!";
        }
        mysqli_stmt_close($stmt);
    }
    
    // Redirect to prevent form resubmission
    header("Location: about-content.php");
    exit();
}

// Get all data using prepared statements
$team_query = "SELECT * FROM team_members ORDER BY display_order ASC, id ASC";
$team_result = mysqli_query($conn, $team_query);
if (!$team_result) {
    // Create table if it doesn't exist
    $create_team_table = "CREATE TABLE IF NOT EXISTS team_members (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(255) NOT NULL,
        position VARCHAR(255),
        bio TEXT,
        photo VARCHAR(255),
        display_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $create_team_table);
    $team_result = mysqli_query($conn, $team_query);
}

$stats_query = "SELECT * FROM company_statistics ORDER BY display_order ASC, id ASC";
$stats_result = mysqli_query($conn, $stats_query);
if (!$stats_result) {
    // Create table if it doesn't exist
    $create_stats_table = "CREATE TABLE IF NOT EXISTS company_statistics (
        id INT AUTO_INCREMENT PRIMARY KEY,
        label VARCHAR(255) NOT NULL,
        value VARCHAR(255) NOT NULL,
        icon VARCHAR(100),
        display_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $create_stats_table);
    $stats_result = mysqli_query($conn, $stats_query);
}

$values_query = "SELECT * FROM core_values ORDER BY display_order ASC, id ASC";
$values_result = mysqli_query($conn, $values_query);
if (!$values_result) {
    // Create table if it doesn't exist
    $create_values_table = "CREATE TABLE IF NOT EXISTS core_values (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        icon VARCHAR(100),
        display_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $create_values_table);
    $values_result = mysqli_query($conn, $values_query);
}

include '../header.php';
?>

<style>
    .admin-container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 2rem;
    }

    .admin-container h1 {
        color: #333;
        margin-bottom: 2rem;
        font-size: 2rem;
    }

    .admin-section {
        background: white;
        border-radius: 10px;
        padding: 2rem;
        margin-bottom: 3rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .admin-section h2 {
        color: #4a90e2;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #4a90e2;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 2rem;
    }

    .admin-table th {
        background: #f8f9fa;
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        color: #555;
    }

    .admin-table td {
        padding: 1rem;
        border-bottom: 1px solid #eee;
        vertical-align: middle;
    }

    .admin-table input[type="text"],
    .admin-table input[type="number"],
    .admin-table textarea {
        width: 100%;
        padding: 0.5rem;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 0.9rem;
    }

    .admin-table textarea {
        min-height: 60px;
        resize: vertical;
    }

    .admin-table button {
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 0.9rem;
        margin: 0 0.25rem;
    }

    .btn-update {
        background-color: #4a90e2;
        color: white;
    }

    .btn-update:hover {
        background-color: #357abd;
    }

    .btn-add {
        background-color: #28a745;
        color: white;
    }

    .btn-add:hover {
        background-color: #218838;
    }

    .btn-delete {
        background-color: #dc3545;
        color: white;
    }

    .btn-delete:hover {
        background-color: #c82333;
    }

    .photo-preview {
        max-width: 50px;
        max-height: 50px;
        border-radius: 5px;
        object-fit: cover;
    }

    .file-input {
        padding: 0.3rem;
    }

    .message {
        padding: 1rem;
        border-radius: 5px;
        margin-bottom: 1rem;
    }

    .success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .add-form {
        background-color: #f8f9fa;
        padding: 1rem;
        border-radius: 5px;
        margin-top: 1rem;
    }

    .add-form h3 {
        color: #333;
        margin-bottom: 1rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #555;
        font-weight: 500;
    }

    .form-group input[type="text"],
    .form-group input[type="number"],
    .form-group textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 1rem;
    }

    .form-group textarea {
        min-height: 100px;
    }

    @media (max-width: 768px) {
        .admin-table {
            display: block;
            overflow-x: auto;
        }
        
        .admin-table td {
            min-width: 200px;
        }
    }
</style>

<div class="admin-container">
    <h1>Manage About Page Content</h1>
    
    <?php if (isset($_SESSION['success_msg'])): ?>
        <div class="message success"><?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error_msg'])): ?>
        <div class="message error"><?php echo $_SESSION['error_msg']; unset($_SESSION['error_msg']); ?></div>
    <?php endif; ?>
    
    <!-- Team Members Section -->
    <div class="admin-section">
        <h2>Team Members</h2>
        
        <?php if ($team_result && mysqli_num_rows($team_result) > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Bio</th>
                        <th>Display Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($member = mysqli_fetch_assoc($team_result)): ?>
                    <tr>
                        <td>
                            <?php if (!empty($member['photo'])): ?>
                                <img src="../uploads/team/<?php echo htmlspecialchars($member['photo']); ?>" 
                                     alt="<?php echo htmlspecialchars($member['full_name']); ?>" 
                                     class="photo-preview">
                            <?php else: ?>
                                <span>No photo</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($member['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($member['position']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars(substr($member['bio'], 0, 100))); ?>...</td>
                        <td><?php echo $member['display_order']; ?></td>
                        <td>
                            <button onclick="editTeamMember(<?php echo $member['id']; ?>)" class="btn-update">Edit</button>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this team member?');">
                                <input type="hidden" name="member_id" value="<?php echo $member['id']; ?>">
                                <button type="submit" name="delete_team" class="btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        <!-- Add New Team Member Form -->
        <div class="add-form">
            <h3>Add New Team Member</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="position">Position *</label>
                    <input type="text" id="position" name="position" required>
                </div>
                
                <div class="form-group">
                    <label for="bio">Bio</label>
                    <textarea id="bio" name="bio" rows="4"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="photo">Photo</label>
                    <input type="file" id="photo" name="photo" accept="image/*" class="file-input">
                </div>
                
                <div class="form-group">
                    <label for="display_order">Display Order</label>
                    <input type="number" id="display_order" name="display_order" value="0" min="0">
                </div>
                
                <button type="submit" name="add_team" class="btn-add">Add Team Member</button>
            </form>
        </div>
    </div>

    <!-- Company Statistics Section -->
    <div class="admin-section">
        <h2>Company Statistics</h2>
        
        <?php if ($stats_result && mysqli_num_rows($stats_result) > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Label</th>
                        <th>Value</th>
                        <th>Icon</th>
                        <th>Display Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($stat = mysqli_fetch_assoc($stats_result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($stat['label']); ?></td>
                        <td><?php echo htmlspecialchars($stat['value']); ?></td>
                        <td><?php echo htmlspecialchars($stat['icon']); ?></td>
                        <td><?php echo $stat['display_order']; ?></td>
                        <td>
                            <button onclick="editStatistic(<?php echo $stat['id']; ?>)" class="btn-update">Edit</button>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this statistic?');">
                                <input type="hidden" name="stat_id" value="<?php echo $stat['id']; ?>">
                                <button type="submit" name="delete_stat" class="btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        <!-- Add New Statistic Form -->
        <div class="add-form">
            <h3>Add New Statistic</h3>
            <form method="POST">
                <div class="form-group">
                    <label for="stat_label">Label *</label>
                    <input type="text" id="stat_label" name="label" required>
                </div>
                
                <div class="form-group">
                    <label for="stat_value">Value *</label>
                    <input type="text" id="stat_value" name="value" required>
                </div>
                
                <div class="form-group">
                    <label for="stat_icon">Icon (Font Awesome class)</label>
                    <input type="text" id="stat_icon" name="icon" placeholder="e.g., fa-users">
                </div>
                
                <div class="form-group">
                    <label for="stat_order">Display Order</label>
                    <input type="number" id="stat_order" name="display_order" value="0" min="0">
                </div>
                
                <button type="submit" name="add_stat" class="btn-add">Add Statistic</button>
            </form>
        </div>
    </div>

    <!-- Core Values Section -->
    <div class="admin-section">
        <h2>Core Values</h2>
        
        <?php if ($values_result && mysqli_num_rows($values_result) > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Icon</th>
                        <th>Display Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($value = mysqli_fetch_assoc($values_result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($value['title']); ?></td>
                        <td><?php echo htmlspecialchars(substr($value['description'], 0, 100)); ?>...</td>
                        <td><?php echo htmlspecialchars($value['icon']); ?></td>
                        <td><?php echo $value['display_order']; ?></td>
                        <td>
                            <button onclick="editCoreValue(<?php echo $value['id']; ?>)" class="btn-update">Edit</button>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this core value?');">
                                <input type="hidden" name="value_id" value="<?php echo $value['id']; ?>">
                                <button type="submit" name="delete_value" class="btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        <!-- Add New Core Value Form -->
        <div class="add-form">
            <h3>Add New Core Value</h3>
            <form method="POST">
                <div class="form-group">
                    <label for="value_title">Title *</label>
                    <input type="text" id="value_title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="value_description">Description *</label>
                    <textarea id="value_description" name="description" rows="3" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="value_icon">Icon (Font Awesome class)</label>
                    <input type="text" id="value_icon" name="icon" placeholder="e.g., fa-handshake">
                </div>
                
                <div class="form-group">
                    <label for="value_order">Display Order</label>
                    <input type="number" id="value_order" name="display_order" value="0" min="0">
                </div>
                
                <button type="submit" name="add_value" class="btn-add">Add Core Value</button>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modals (you'll need to implement these) -->
<script>
function editTeamMember(id) {
    // You can implement a modal or redirect to an edit page
    window.location.href = 'edit-team-member.php?id=' + id;
}

function editStatistic(id) {
    window.location.href = 'edit-statistic.php?id=' + id;
}

function editCoreValue(id) {
    window.location.href = 'edit-core-value.php?id=' + id;
}
</script>

<?php include '../footer.php'; ?>