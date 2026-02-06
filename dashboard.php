<?php
// Start session
session_start();

// Redirect to login if the user is not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Dashboard</title>
    <style>
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #2d3436;
            padding: 20px;
            color: #fff;
        }

        .header .logo {
            display: flex;
            align-items: center;
        }

        .header .logo img {
            width: 50px;
            height: auto;
            margin-right: 10px;
        }

        .header .logo h1 {
            font-size: 1.8em;
            margin: 0;
        }

        .logout a {
            background-color: #e74c3c;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }

        .logout a:hover {
            background-color: #c0392b;
        }

        .main-content {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin: 50px;
        }

        .container {
            position: relative;
            width: 100%;
        }

        .container img {
            width: 100%;
            height: 78%;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
        }

        .middle {
            transition: .5s ease;
            opacity: 0;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }

        .container:hover img {
            opacity: 0.3;
        }

        .container:hover .middle {
            opacity: 1;
        }

        .text {
            background-color: #04AA6D;
            color: white;
            font-size: 16px;
            padding: 16px 32px;
            cursor: pointer;
            text-decoration: none;
        }

        .text:hover {
            background-color: #028a4f;
        }

        @media (max-width: 768px) {
            .main-content {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                grid-template-columns: 1fr;
            }
        }

        
    </style>
</head>
<body>

    <header class="header">
            <div class="logo">
                <img src="logo.png" alt="Logo">
                <h1>Academic Administration Dashboard</h1>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span>Welcome, <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest'; ?></span>
                <div class="logout">
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>
    </header>

    <section class="main-content">
        <div class="container">
           <img src="classmate.jpg" alt="classmate">
            <div class="middle">
                <a href="student.php" class="text">Student</a>
            </div>
        </div>


        <div class="container">
            <img src="college.png" alt="College">
            <div class="middle">
                <a href="college.php" class="text">College</a>
            </div>
        </div>

        <div class="container">
            <img src="program.jpg" alt="Programs">
            <div class="middle">
                <a href="program.php" class="text">Program</a>
            </div>
        </div>

        <div class="container">
            <img src="department.jpg" alt="Departments">
            <div class="middle">
                <a href="department.php" class="text">Department</a>
            </div>
        </div>
    </section>


</body>
</html>
