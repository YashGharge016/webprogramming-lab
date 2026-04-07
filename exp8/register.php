<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="card p-4">

<h3>Register</h3>

<?php if(isset($error)){ ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<?php if(isset($success)){ ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php } ?>

<form method="POST" onsubmit="return validateForm()">

<input type="text" name="username" id="username" class="form-control mb-3" placeholder="Username" required>

<div class="input-group mb-3">
<input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
<span class="input-group-text" onclick="togglePassword('password', this)">
<i class="bi bi-eye"></i>
</span>
</div>

<div class="input-group mb-3">
<input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Confirm Password" required>
<span class="input-group-text" onclick="togglePassword('confirm_password', this)">
<i class="bi bi-eye"></i>
</span>
</div>

<button class="btn btn-success w-100">Register</button>

</form>

</div>
</div>

<script>
// PASSWORD MATCH VALIDATION
function validateForm(){
    let pass = document.getElementById("password").value;
    let confirm = document.getElementById("confirm_password").value;

    if(pass !== confirm){
        alert("Passwords do not match!");
        return false;
    }
    return true;
}

// TOGGLE FUNCTION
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

<?php

if(isset($_POST['username'])){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password !== $confirm){
        $error = "Passwords do not match!";
    } else {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users(username,password) VALUES(?,?)");
        $stmt->bind_param("ss",$username,$hashed);

        if($stmt->execute()){
            $success = "User Registered Successfully!";
        } else {
            $error = "Registration Failed!";
        }
    }
}
?>