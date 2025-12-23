<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<body>
<h2>Student Register</h2>

<form method="post">
<input type="text" name="name" placeholder="Name" required><br><br>
<input type="email" name="email" placeholder="Email" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>
<button name="register">Register</button>
</form>

<?php
if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = trim($_POST['password']);

    mysqli_query($conn,
    "INSERT INTO users (name,email,password,role)
     VALUES ('$name','$email','$pass','student')");

    echo "✅ Registration Successful";
}
?>
</body>
</html>
