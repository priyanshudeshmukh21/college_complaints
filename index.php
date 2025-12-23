<!DOCTYPE html>
<html>
<head>
    <title>College Complaint Portal</title>

    <!-- INTERNAL CSS (NO EXTRA FILE NEEDED) -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            margin: 0;
            padding: 0;
        }

        .dashboard-container {
            text-align: center;
            padding: 40px;
        }

        .logo {
            width: 120px;
            margin-bottom: 15px;
        }

        h1 {
            color: #ffffff;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #e0e0e0;
            margin-bottom: 40px;
        }

        .card-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .card {
            background: #ffffff;
            width: 260px;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 25px rgba(0,0,0,0.3);
        }

        .card h3 {
            color: #333;
        }

        .card p {
            color: #666;
            font-size: 14px;
        }

        .card a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            text-decoration: none;
            background: #4facfe;
            color: #fff;
            border-radius: 25px;
            transition: background 0.3s;
        }

        .card a:hover {
            background: #00c6ff;
        }

        .admin a {
            background: #ff5722;
        }

        .admin a:hover {
            background: #e64a19;
        }
    </style>
</head>

<body>

<div class="dashboard-container">

    <!-- LOGO (put image in images folder) -->
    <img src="images/college.png" alt="College Logo" class="logo">

    <h1>College Complaint Management System</h1>
    <p class="subtitle">Submit complaints • Track status • Get solutions</p>

    <div class="card-container">

        <!-- Student Register -->
        <div class="card">
            <h3>Student Register</h3>
            <p>Create a new student account</p>
            <a href="register.php">Register</a>
        </div>

        <!-- Student Login -->
        <div class="card">
            <h3>Student Login</h3>
            <p>Login to submit complaints</p>
            <a href="login.php">Login</a>
        </div>

        <!-- Admin Login -->
        <div class="card admin">
            <h3>Admin Login</h3>
            <p>Manage and resolve complaints</p>
            <a href="admin/admin_login.php">Admin</a>
        </div>

    </div>

</div>

</body>
</html>
