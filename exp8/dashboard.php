<?php
session_start();

// AUTO LOGIN FROM COOKIE
if(!isset($_SESSION['user']) && isset($_COOKIE['user'])){
    $_SESSION['user'] = $_COOKIE['user'];
}

// SESSION TIMEOUT
$timeout = 300;

if(isset($_SESSION['last_activity'])){
    if(time() - $_SESSION['last_activity'] > $timeout){
        session_unset();
        session_destroy();
        header("Location:index.php?timeout=1");
        exit();
    }
}

$_SESSION['last_activity'] = time();

if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4">

<h3 class="mb-4 text-center">User Profile</h3>

<table class="table table-bordered text-center">
<tr>
<th>User ID</th>
<td><?php echo $_SESSION['user_id']; ?></td>
</tr>

<tr>
<th>Username</th>
<td><?php echo $_SESSION['user']; ?></td>
</tr>
</table>

<div class="text-center">
<a href="#" onclick="confirmLogout()" class="btn btn-danger mt-3">Logout</a>
</div>

</div>

</div>

<script>
function confirmLogout(){
    if(confirm("Are you sure you want to logout?")){
        window.location.href = "logout.php";
    }
}
</script>

</body>
</html>