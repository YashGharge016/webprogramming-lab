<?php
session_start();
session_destroy();

// DELETE COOKIE
setcookie("user", "", time() - 3600, "/");

header("Location:index.php");
?>