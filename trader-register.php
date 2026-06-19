<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
?>
<h2>வரவேற்கிறோம் <?php echo $_SESSION['user']; ?> 👨‍🌾</h2>
<p>இது விவசாயி டாஷ்போர்டு</p>
<a href="../logout.php">வெளியேறு</a>
