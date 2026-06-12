<?php
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Player 1";
?>
<nav class="navbar">
    <a href="index.php" class="logo">🎯 DecisionMaker</a>
    <div class="nav-actions">
        <a href="index.php" class="btn btn-white">🏠 Home</a>
        <div class="user-status">👤 <?php echo htmlspecialchars($username); ?></div>
        <a href="logout.php" class="btn btn-white">Log Out</a>
    </div>
</nav>
