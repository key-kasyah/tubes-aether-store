<?php
session_start();
session_destroy();
setcookie('aether_remember', '', time() - 3600, "/");
header("Location: index.php");
exit;
?>
