<?php
include "config.php";

/* 🔍 DEBUG — TEMP */
if(!isset($_SESSION['uid'])){
    echo "SESSION LOST";
    exit;
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Submit Complaint</h2>

<form method="post">
<select name="category" required>
<option>Hostel</option>
<option>Library</option>
<option>Exam</option>
<option>Fees</option>
</select><br><br>

<textarea name="message" required></textarea><br><br>

<button name="submit">Submit</button>
</form>

<?php
if(isset($_POST['submit'])){
    $uid = $_SESSION['uid'];
    $cat = $_POST['category'];
    $msg = $_POST['message'];

    mysqli_query($conn,
        "INSERT INTO complaints (user_id,category,message)
         VALUES ($uid,'$cat','$msg')"
    );

    echo "Complaint Submitted";
}
?>

</body>
</html>
