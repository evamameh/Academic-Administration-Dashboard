<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$dsn = "mysql:host=localhost;dbname=usjr;charset=utf8";
$username = "root";
$password = "root";

try {
    $db = new PDO($dsn, $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$error = '';
$success = '';
$showModal = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $collid = $_POST['collid'];
    $fullname = htmlspecialchars($_POST['fullname']);
    $shortname = htmlspecialchars($_POST['shortname']);

    try {
        $stmt = $db->prepare("UPDATE colleges SET collfullname = ?, collshortname = ? WHERE collid = ?");
        $stmt->execute([$fullname, $shortname, $collid]);
        $success = "College updated successfully.";
    } catch (PDOException $e) {
        $error = "Error updating college: " . $e->getMessage();
    }

    $showModal = true; // Show modal after form submission
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update College</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }
        
        .wrapper {
            width: 600px;
            margin: 40px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.8);
        }

        .header {
            background-color: black;
            color: white;
            padding: 10px;
            text-align: center;
            font-size: 22px;
            margin-bottom: 20px;
            border-radius: 10px;
        }


        .form-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: row; 
            align-items: center; 
            gap: 10px;  
        }

        .form-group label {
            font-size: 16px;
            text-align: left;
            margin-bottom: 5px;
            width: 120px;  
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
            text-align: left;
        }
       
        .button-container {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .button-container button[type="submit"] {
            background-color: red;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .button-container button:hover {
            background-color: #17a744;
        }
        
     
        .back-button {
            background-color: blue;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .back-button:hover {
            background-color: #17a744;
        }

        .error {
            color: #e22134;
            margin-bottom: 10px;
            font-weight: bold;
            text-align: center;
        }

        .success {
            color: #1DB954;
            margin-bottom: 10px;
            font-weight: bold;
            text-align: center;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #282828;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.5);
            text-align: center;
            color: #fff;
        }

        .modal-content button {
            margin-top: 10px;
        }

        .modal-content .icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            input, select, button {
                font-size: 14px;
            }

            .container {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

 
    <!-- Modal -->
    <div id="modal" class="modal" style="display: <?= $showModal ? 'flex' : 'none'; ?>;">
        <div class="modal-content">
            <div class="icon">
                <?= $error ? '&#x26A0;' : '&#x2714;'; ?>
            </div>
            <p id="modal-message"><?= htmlspecialchars($error) ?: htmlspecialchars($success); ?></p>
            <button onclick="closeModal()">Close</button>
        </div>
    </div>

    <div class="wrapper">
        <div class="header">
            <h1>Edit College Information</h1>
        </div>

        <form method="POST" class="form-container">
            <div class="form-group">
                <label for="collid">College ID:</label>
                <input type="text" name="collid" id="collid" value="<?= htmlspecialchars($_POST['collid'] ?? ''); ?>" readonly required>
            </div>
            <div class="form-group">
                <label for="fullname">College Full Name:</label>
                <input type="text" name="fullname" id="fullname" value="<?= htmlspecialchars($_POST['fullname'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="shortname">Short Name:</label>
                <input type="text" name="shortname" id="shortname" value="<?= htmlspecialchars($_POST['shortname'] ?? ''); ?>" required>
            </div>
            <div class="button-container">
                <button type="button" class="back-button" onclick="window.history.back()">Back</button>
                <button type="submit" name="update" class="submit-button">Update College</button>
            </div>
        </form>
    </div>

    <script>
        function closeModal() {
            const modal = document.getElementById('modal');
            modal.style.display = 'none';
            <?php if ($success): ?>
                window.location.href = 'college.php';
            <?php endif; ?>
        }
    </script>
</body>
</html>