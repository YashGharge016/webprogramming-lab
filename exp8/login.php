<?php
session_start();
include 'db.php';

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s",$username);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 1){

    $user = $result->fetch_assoc();

    if(password_verify($password, $user['password'])){

        $_SESSION['user'] = $user['username'];
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['last_activity'] = time();

        // REMEMBER ME COOKIE
        if(isset($_POST['remember'])){
            setcookie("user", $user['username'], time() + (86400 * 7), "/");
        }

        header("Location: dashboard.php");
        exit();

    } else {
        header("Location:index.php?error=wrongpass");
        exit();
    }

} else {
    header("Location:index.php?error=nouser");
    exit();
}
?>