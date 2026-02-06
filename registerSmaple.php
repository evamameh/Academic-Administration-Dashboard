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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($password !== $confirmPassword) {
        echo "Passwords do not match.";
    } else {
        try {
            $checkSql = "SELECT COUNT(*) FROM appusers WHERE name = ?";
            $checkPreparedStatement = $db->prepare($checkSql);
            $checkPreparedStatement->bindParam(1, $username, PDO::PARAM_STR);
            $checkPreparedStatement->execute();
            $userExists = $checkPreparedStatement->fetchColumn();

            if ($userExists) {
                echo "Username is already taken. Please choose another username.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                $sql = "INSERT INTO appusers (uid, name, password) VALUES (NULL, ?, ?)";
                $insertPreparedStatement = $db->prepare($sql);

                $insertPreparedStatement->bindParam(1, $username, PDO::PARAM_STR);
                $insertPreparedStatement->bindParam(2, $hashedPassword, PDO::PARAM_STR);

                $result = $insertPreparedStatement->execute();

                if ($result) {
                    echo "New user is added to the table.";
                } else {
                    echo "User was not added to the table.";
                }
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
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
            margin: 20px;
        }
        form {
            max-width: 400px;
            margin: auto;
        }
        label, input {
            display: block;
            width: 100%;
            margin-bottom: 10px;
        }
        button {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <h2>Register</h2>
    <form method="POST">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <button type="submit">Register</button>
    </form>
</body>
</html>
