<?php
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
$success = '';
$usernameValue = '';
$passwordValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['clear'])) {
        $usernameValue = '';
        $passwordValue = '';
        $error = '';
    } else {
        $usernameValue = $_POST['username'];
        $passwordValue = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];

        if ($passwordValue !== $confirmPassword) {
            $error = "Passwords do not match. Please try again.";
            $passwordValue = ''; 
        } else {
            try {
                $checkSql = "SELECT COUNT(*) FROM loguser WHERE name = ?";
                $checkPreparedStatement = $db->prepare($checkSql);
                $checkPreparedStatement->bindParam(1, $usernameValue, PDO::PARAM_STR);
                $checkPreparedStatement->execute();
                $userExists = $checkPreparedStatement->fetchColumn();

                if ($userExists) {
                    $error = "Username already exits. Please choose a another username.";
                } else {
                    $hashedPassword = password_hash($passwordValue, PASSWORD_BCRYPT);

                    $sql = "INSERT INTO loguser (uid, name, password) VALUES (NULL, ?, ?)";
                    $insertPreparedStatement = $db->prepare($sql);
                    $insertPreparedStatement->bindParam(1, $usernameValue, PDO::PARAM_STR);
                    $insertPreparedStatement->bindParam(2, $hashedPassword, PDO::PARAM_STR);

                    $result = $insertPreparedStatement->execute();

                    if ($result) {
                        $success = "Registration successful!";
                        $usernameValue = '';
                        $passwordValue = '';
                    } else {
                        $error = "User was not added to the table.";
                    }
                }
            } catch (PDOException $e) {
                $error = "Error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: black;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .wrapper {
            width: 400px;
            margin: 40px auto;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            background-color: #f8f9fc;
        }

        .form-group {
            margin-bottom: 20px;
        }


        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

       
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

    

        .button-container {
            text-align: center;
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
        }

        button[type="submit"], button[type="reset"], button[type="button"] {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        button[type="submit"] {
            background-color: red;
            color: white;
        }

        button[type="reset"] {
            background-color: blue;
            color: white;
        }

        button[type="button"] {
            background-color: saddlebrown;
            color: white;
        }

       

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            width: 80%;
            max-width: 400px;
        }

        .modal-content p {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: black;
        }

        .close-modal {
            background-color: #1DB954;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .close-modal:hover {
            background-color: #17a744;
        }

        p {
            font-size: 0.9rem;
            color: #000; 
            margin-top: 15px;
        }

        p a {
            color: #1E90FF;
            text-decoration: none;
            font-weight: bold;
        }

        p a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="wrapper">
        <div class="header">
            <h1>User Registration</h1>
        </div>

        <form method="POST">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($usernameValue); ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" value="<?= htmlspecialchars($passwordValue); ?>" required>
        </div>

        <div class="form-group">
            <label for="confirm_password">Verify Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>

         <div class="button-container">
            <button type="reset" class="clear-btn" name="clear">Clear</button>
            <button type="submit" name="submit">Register</button>
            <button type="button" name="cancel" onclick="window.location='login.php'">Cancel</button>
        </div>
    </form>

    <p>Already have an account? <a href="login.php">Log in here</a></p>

    </div>


    <!-- Modal -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <p id="modal-message"></p>
            <button class="close-modal" onclick="closeModal()">Close</button>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modal');
        const modalMessage = document.getElementById('modal-message');

        function showModal(message) {
            modalMessage.textContent = message;
            modal.style.display = 'flex';
        }

        function closeModal() {
            modal.style.display = 'none';
        }

        <?php if (!empty($error)) : ?>
            showModal("<?= htmlspecialchars($error); ?>");
        <?php endif; ?>

        <?php if (!empty($success)) : ?>
            showModal("<?= htmlspecialchars($success); ?>");
        <?php endif; ?>
    </script>
</body>
</html>
