<?php
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate"); 
header("Pragma: no-cache"); 
header("Expires: 0"); 
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}
try {
    $dsn = "mysql:host=localhost;dbname=usjr;charset=utf8";
    $username = "root"; 
    $password = "root"; 

    $db = new PDO($dsn, $username, $password);

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$error = '';
$usernameValue = '';
$passwordValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameValue = $_POST['username'];
    $passwordValue = $_POST['password'];

    try {
        $sql = "SELECT password FROM loguser WHERE name = ?";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(1, $usernameValue, PDO::PARAM_STR);
        $stmt->execute();

        $hashedPassword = $stmt->fetchColumn();

        if ($hashedPassword) {
            if (password_verify($passwordValue, $hashedPassword)) {
                $_SESSION['username'] = $usernameValue;
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "Username does not exist.";
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<style>


        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .wrapper {
            width: 300px;
            margin: 100px auto;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            background-color: #f9f9f9;
        }
        .header {
            background-color: black;
            color: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .form-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .form-group label {
            flex: 0 0 28%;
            text-align: center;
            margin-right: 10px;
            font-weight: bold;
            font-size: 18px;
        }
        .form-group input {
            flex: 1;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .button-container {
            text-align: center;
            margin-top: 20px;
        }
        .button-container button {
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .button-container button[type="submit"] {
            background-color: red;
            color: white;
        }
  

        .error-message {
            color: #e22134;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        p {
            font-size: 0.9rem;
            color: black;
            margin-top: 15px;
        }

        p a {
            color: #1e90ff;
            text-decoration: none;
            font-weight: bold;
        }

        p a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            form {
                padding: 20px;
            }

            input[type="text"],
            input[type="password"],
            button {
                font-size: 1rem;
                padding: 10px;
            }

    
        }

</style>

<body>

<div class="wrapper">
        <div class="header">
            <h1>User Login</h1>
        </div>
        <form method="POST" action="">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($usernameValue); ?>" required><br><br>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br><br>
        </div>


        <div class="button-container">
            <button type="submit">Login</button>
        </div>
    </form>
   
    <br>
    <p>Don't have an account? <a href="Registration.php">Register here</a></p>

    <?php if ($error): ?>
        <p class="error-message"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
</div>
    
  
</body>
</html>
