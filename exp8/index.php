<!DOCTYPE html>
<html>
<head>
<title>Login System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
background:linear-gradient(135deg,#6366f1,#3b82f6);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}
.login-card{
width:350px;
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}
.input-group-text{
cursor:pointer;
}
</style>

</head>

<body>

<div class="login-card">

<h3 class="text-center mb-4">Login</h3>

<form action="login.php" method="POST">

<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

<div class="input-group mb-3">
<input type="password" id="loginPassword" name="password" class="form-control" placeholder="Password" required>
<span class="input-group-text" onclick="togglePassword('loginPassword', this)">
<i class="bi bi-eye"></i>
</span>
</div>

<div class="form-check mb-3">
<input type="checkbox" name="remember" class="form-check-input" id="rememberMe">
<label class="form-check-label" for="rememberMe">Remember Me</label>
</div>

<button class="btn btn-primary w-100">Login</button>

</form>

<?php if(isset($_GET['error'])){ ?>

<?php if($_GET['error'] == "nouser"){ ?>
<div class="alert alert-danger mt-3">User not found</div>
<?php } ?>

<?php if($_GET['error'] == "wrongpass"){ ?>
<div class="alert alert-danger mt-3">Incorrect password</div>
<?php } ?>

<?php } ?>

<?php if(isset($_GET['timeout'])){ ?>
<div class="alert alert-warning mt-3">Session expired due to inactivity</div>
<?php } ?>

<div class="text-center mt-3">
<a href="register.php">Create Account</a>
</div>

</div>

<script>
function togglePassword(id, el){
    let input = document.getElementById(id);
    let icon = el.querySelector("i");

    if(input.type === "password"){
        input.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}
</script>

</body>
</html>