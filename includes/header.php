<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jirisan Wildlife Observation System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Jirisan Wildlife Observation System</h1>
            <nav>
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="../admin/admin_dashboard.php">Admin Dashboard</a>
                        <a href="../admin/manage_species.php">Manage Species</a>
                    <?php else: ?>
                        <a href="../observer/dashboard.php">My Dashboard</a>
                        <a href="../observer/add_observation.php">Add Observation</a>
                    <?php endif; ?>
                    <a href="../public/index.php">Public View</a>
                    <a href="../observer/logout.php">Logout</a>
                <?php else: ?>
                    <a href="../public/index.php">Home</a>
                    <a href="../observer/login.php">Login</a>
                <?php endif; ?>
            </nav>
        </header>
        <main>