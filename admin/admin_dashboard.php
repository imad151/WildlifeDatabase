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

// Create database connection
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle moderation actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $observation_id = $_POST['observation_id'];
    $action = $_POST['action'];
    
    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE observations SET status = 'approved' WHERE id = ?");
        $stmt->bind_param("i", $observation_id);
        if ($stmt->execute()) {
            $message = "Observation approved successfully";
        }
        $stmt->close();
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("UPDATE observations SET status = 'rejected' WHERE id = ?");
        $stmt->bind_param("i", $observation_id);
        if ($stmt->execute()) {
            $message = "Observation rejected";
        }
        $stmt->close();
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM observations WHERE id = ?");
        $stmt->bind_param("i", $observation_id);
        if ($stmt->execute()) {
            $message = "Observation deleted";
        }
        $stmt->close();
    }
}

// Get all observations
$sql = "SELECT o.id, s.common_name, u.username, o.location, o.description, 
               o.observation_date, o.status 
        FROM observations o 
        JOIN species s ON o.species_id = s.id 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.observation_date DESC";
$result = $conn->query($sql);

include '../includes/header.php';
?>

<h2>Admin Dashboard - Moderate Observations</h2>

<?php if ($message): ?>
    <div class="success"><?php echo $message; ?></div>
<?php endif; ?>

<div class="stats">
    <?php
    $pending = $conn->query("SELECT COUNT(*) as count FROM observations WHERE status = 'pending'")->fetch_assoc()['count'];
    $approved = $conn->query("SELECT COUNT(*) as count FROM observations WHERE status = 'approved'")->fetch_assoc()['count'];
    $rejected = $conn->query("SELECT COUNT(*) as count FROM observations WHERE status = 'rejected'")->fetch_assoc()['count'];
    ?>
    <p><strong>Pending:</strong> <?php echo $pending; ?> | 
       <strong>Approved:</strong> <?php echo $approved; ?> | 
       <strong>Rejected:</strong> <?php echo $rejected; ?></p>
</div>

<?php if ($result && $result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Species</th>
                <th>Observer</th>
                <th>Location</th>
                <th>Description</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['common_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td><?php echo date('M d, Y H:i', strtotime($row['observation_date'])); ?></td>
                    <td>
                        <span class="status-<?php echo $row['status']; ?>">
                            <?php echo ucfirst($row['status']); ?>
                        </span>
                    </td>
                    <td class="actions">
                        <?php if ($row['status'] === 'pending'): ?>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="observation_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="btn-approve">Approve</button>
                            </form>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="observation_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="btn-reject">Reject</button>
                            </form>
                        <?php endif; ?>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="observation_id" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="btn-delete" 
                                    onclick="return confirm('Are you sure you want to delete this observation?')">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No observations in the system yet.</p>
<?php endif; ?>

<?php
$conn->close();
include '../includes/footer.php';
?>