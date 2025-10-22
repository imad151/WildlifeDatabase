<?php

session_start();
require_once '../config/database.php';

// Create database connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to get all approved observations
$sql = "SELECT o.id, s.common_name, s.scientific_name, o.location, 
               o.description, o.observation_date, u.username 
        FROM observations o 
        JOIN species s ON o.species_id = s.id 
        JOIN users u ON o.user_id = u.id 
        WHERE o.status = 'approved' 
        ORDER BY o.observation_date DESC";

$result = $conn->query($sql);

include '../includes/header.php';
?>

<h2>Approved Wildlife Observations</h2>
<p>Browse verified wildlife sightings in Jirisan National Park</p>

<?php if ($result && $result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Species</th>
                <th>Scientific Name</th>
                <th>Location</th>
                <th>Description</th>
                <th>Date</th>
                <th>Observer</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['common_name']); ?></td>
                    <td><em><?php echo htmlspecialchars($row['scientific_name']); ?></em></td>
                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td><?php echo date('M d, Y H:i', strtotime($row['observation_date'])); ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No approved observations yet. Check back later!</p>
<?php endif; ?>

<?php
$conn->close();
include '../includes/footer.php';
?>