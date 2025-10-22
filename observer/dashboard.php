<?php
session_start();
require_once '../includes/session_check.php';
require_once '../config/database.php';

// Create database connection
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get observer's observations
$stmt = $conn->prepare("SELECT o.id, s.common_name, o.location, o.description, 
                               o.observation_date, o.status 
                        FROM observations o 
                        JOIN species s ON o.species_id = s.id 
                        WHERE o.user_id = ? 
                        ORDER BY o.observation_date DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

include '../includes/header.php';
?>

<h2>My Observations</h2>
<p>View your submitted wildlife observations and their approval status</p>

<div class="action-buttons">
    <a href="add_observation.php" class="button">Add New Observation</a>
</div>

<?php if ($result && $result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Species</th>
                <th>Location</th>
                <th>Description</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['common_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td><?php echo date('M d, Y H:i', strtotime($row['observation_date'])); ?></td>
                    <td>
                        <span class="status-<?php echo $row['status']; ?>">
                            <?php echo ucfirst($row['status']); ?>
                        </span>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>You haven't submitted any observations yet. Click "Add New Observation" to get started!</p>
<?php endif; ?>

<?php
$stmt->close();
$conn->close();
include '../includes/footer.php';
?>