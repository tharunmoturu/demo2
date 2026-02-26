<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: signin_page.html");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?> </h2>
    <a href="logout.php">Logout</a></br>
    <a href="users.php">View All Users</a></br>
    <a href="edit_profile.php">Edit Profile</a><br>
    <a href="delete_account.php" onclick="return confirm('Are you sure?');">
    Delete Account
    </a>

</body>
</html>