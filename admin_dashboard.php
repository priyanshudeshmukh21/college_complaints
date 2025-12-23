<?php
include "../config.php";

if($_SESSION['role']!='admin'){
    header("Location: ../login.php");
    exit;
}
?>

<h2>Admin Panel - Complaints</h2>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>User ID</th>
<th>Category</th>
<th>Message</th>
<th>Status</th>
</tr>

<?php
$q = mysqli_query($conn,"SELECT * FROM complaints ORDER BY created_at DESC");

while($r=mysqli_fetch_assoc($q)){
echo "<tr>
<td>{$r['id']}</td>
<td>{$r['user_id']}</td>
<td>{$r['category']}</td>
<td>{$r['message']}</td>
<td>{$r['status']}</td>
</tr>";
}
?>
</table>
