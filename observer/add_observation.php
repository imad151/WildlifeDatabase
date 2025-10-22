<?php

session_start();
require_once '../includes/session_check.php';
require_once '../config/database.php';

$success = '';
$error = '';

// Create database connection
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $species_id = $_POST['species_id'];
    $location = trim($_POST['location']);
    $description = trim($_POST['description']);
    $user_id = $_SESSION['user_id'];
    
    // Validate inputs
    if (empty($species_id) || empty($location)) {
        $error = "Please fill in all required fields";
    } else {
        // Insert observation
        $stmt = $conn->prepare("INSERT INTO observations (species_id, user_id, location, description, status) 
                               VALUES (?, ?, ?, ?, 'pending')");
        $stmt->bind_param("iiss", $species_id, $user_id, $location, $description);
        
        if ($stmt->execute()) {
            $success = "Observation submitted successfully! Awaiting approval.";
            // Clear form
            $_POST = array();
        } else {
            $error = "Error submitting observation. Please try again.";
        }
        
        $stmt->close();
    }
}

// Get species list for dropdown
$species_result = $conn->query("SELECT id, common_name, scientific_name FROM species ORDER BY common_name");

include '../includes/header.php';
?>

<h2>Add New Observation</h2>
<p>Report a wildlife sighting in Jirisan National Park</p>

<?php if ($success): ?>
    <div class="success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="error"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST" action="">
    <div class="form-group">
        <label for="species_id">Species: <span class="required">*</span></label>
        <select id="species_id" name="species_id" required>
            <option value="">-- Select Species --</option>
            <?php while ($species = $species_result->fetch_assoc()): ?>
                <option value="<?php echo $species['id']; ?>">
                    <?php echo htmlspecialchars($species['common_name']); ?> 
                    (<?php echo htmlspecialchars($species['scientific_name']); ?>)
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label for="location">Location: <span class="required">*</span></label>
        <input type="text" id="location" name="location" 
               placeholder="e.g., Cheonwangbong Peak Trail, Section 2" required>
    </div>
    
    <div class="form-group">
        <label for="description">Description:</label>
        <textarea id="description" name="description" rows="5" 
                  placeholder="Describe what you observed, behavior, approximate count, etc."></textarea>
    </div>
    
    <button type="submit">Submit Observation</button>
    <a href="dashboard.php" class="button button-secondary">Cancel</a>
</form>

<?php
$conn->close();
include '../includes/footer.php';
?>