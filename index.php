<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></h1>
<a href="logout.php">Logout</a>
