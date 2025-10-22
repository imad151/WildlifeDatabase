<?php

session_start();
require_once '../includes/session_check.php';

// Check if user is admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../observer/login.php");
    exit();
}

require_once '../config/database.php';

$message = '';
$error = '';

// Create database connection
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle add species
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_species'])) {
    $common_name = trim($_POST['common_name']);
    $scientific_name = trim($_POST['scientific_name']);
    $status = trim($_POST['status']);
    
    if (empty($common_name) || empty($scientific_name)) {
        $error = "Common name and scientific name are required";
    } else {
        $stmt = $conn->prepare("INSERT INTO species (common_name, scientific_name, status) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $common_name, $scientific_name, $status);
        
        if ($stmt->execute()) {
            $message = "Species added successfully";
        } else {
            $error = "Error adding species";
        }
        
        $stmt->close();
    }
}

// Handle delete species
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_species'])) {
    $species_id = $_POST['species_id'];
    
    // Check if species has observations
    $check = $conn->prepare("SELECT COUNT(*) as count FROM observations WHERE species_id = ?");
    $check->bind_param("i", $species_id);
    $check->execute();
    $result = $check->get_result()->fetch_assoc();
    
    if ($result['count'] > 0) {
        $error = "Cannot delete species - it has existing observations";
    } else {
        $stmt = $conn->prepare("DELETE FROM species WHERE id = ?");
        $stmt->bind_param("i", $species_id);
        
        if ($stmt->execute()) {
            $message = "Species deleted successfully";
        } else {
            $error = "Error deleting species";
        }
        
        $stmt->close();
    }
    
    $check->close();
}

// Get all species
$species_result = $conn->query("SELECT s.*, COUNT(o.id) as observation_count 
                                FROM species s 
                                LEFT JOIN observations o ON s.id = o.species_id 
                                GROUP BY s.id 
                                ORDER BY s.common_name");

include '../includes/header.php';
?>

<h2>Manage Species</h2>

<?php if ($message): ?>
    <div class="success"><?php echo $message; ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="section">
    <h3>Add New Species</h3>
    <form method="POST" action="">
        <div class="form-group">
            <label for="common_name">Common Name: <span class="required">*</span></label>
            <input type="text" id="common_name" name="common_name" required>
        </div>
        
        <div class="form-group">
            <label for="scientific_name">Scientific Name: <span class="required">*</span></label>
            <input type="text" id="scientific_name" name="scientific_name" required>
        </div>
        
        <div class="form-group">
            <label for="status">Conservation Status:</label>
            <select id="status" name="status">
                <option value="Least Concern">Least Concern</option>
                <option value="Near Threatened">Near Threatened</option>
                <option value="Vulnerable">Vulnerable</option>
                <option value="Endangered">Endangered</option>
                <option value="Critically Endangered">Critically Endangered</option>
            </select>
        </div>
        
        <button type="submit" name="add_species">Add Species</button>
    </form>
</div>

<div class="section">
    <h3>Existing Species</h3>
    <?php if ($species_result && $species_result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Common Name</th>
                    <th>Scientific Name</th>
                    <th>Status</th>
                    <th>Observations</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($species = $species_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $species['id']; ?></td>
                        <td><?php echo htmlspecialchars($species['common_name']); ?></td>
                        <td><em><?php echo htmlspecialchars($species['scientific_name']); ?></em></td>
                        <td><?php echo htmlspecialchars($species['status']); ?></td>
                        <td><?php echo $species['observation_count']; ?></td>
                        <td>
                            <?php if ($species['observation_count'] == 0): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="species_id" value="<?php echo $species['id']; ?>">
                                    <button type="submit" name="delete_species" class="btn-delete"
                                            onclick="return confirm('Are you sure you want to delete this species?')">Delete</button>
                                </form>
                            <?php else: ?>
                                <span class="disabled">Cannot delete (has observations)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No species in the database yet.</p>
    <?php endif; ?>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>