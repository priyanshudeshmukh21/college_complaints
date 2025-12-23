<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<body>

<h2>Login</h2>

<form method="post">
<input type="email" name="email" required>
<input type="password" name="password" required>
<button name="login">Login</button>
</form>

<?php
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $q = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email' AND password='$pass'"
    );

    if(mysqli_num_rows($q)==1){
        $row = mysqli_fetch_assoc($q);

        $_SESSION['uid'] = $row['id'];
        $_SESSION['role'] = $row['role'];

        header("Location: complaint.php");
        exit;
    }else{
        echo "Invalid login";
    }
}
?>

</body>
</html>
