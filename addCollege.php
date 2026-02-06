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

// Handle Form Submission
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $collid = $_POST['collid'];
    $fullname = $_POST['collfullname'];
    $shortname = $_POST['collshortname'];

    // Validate inputs
    if (!preg_match("/^[A-Za-z\s]+$/", $fullname)) {
        $error = "Full Name should contain only letters and spaces.";
    } elseif (!preg_match("/^[A-Za-z\s]+$/", $shortname)) {
        $error = "Short Name should contain only letters and spaces.";
    } else {
        try {
            $stmt = $db->prepare("SELECT collid FROM colleges WHERE collid = :id");
            $stmt->bindParam(':id', $collid);
            $stmt->execute();
            $existingCollege = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($existingCollege) {
                $error = "The College ID already exists. Please choose a different ID.";
            } else {
                $stmt = $db->prepare("INSERT INTO colleges (collid, collfullname, collshortname) VALUES (:id, :fullname, :shortname)");
                $stmt->bindParam(':id', $collid);
                $stmt->bindParam(':fullname', $fullname);
                $stmt->bindParam(':shortname', $shortname);
                $stmt->execute();
                $success = "College added successfully!";
            }
        } catch (PDOException $e) {
            $error = "Error adding college: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add College</title>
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

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
            
        }

        .form-group {
            display: flex;
            flex-direction: row; 
            align-items: center; 
            font-weight: bold;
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

        button {
            background-color: red;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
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
    </style>
</head>
<body>

<div class="wrapper">
        <div class="header">
            <h1>College Information Data Entry</h1>
        </div>

    <form method="POST">

        <div class="form-group">
            <label for="collid">College ID:</label>
            <input type="number" id="collid" name="collid" required>
        </div>

        <div class="form-group">
            <label for="collfullname">Full Name:</label>
            <input type="text" id="collfullname" name="collfullname" required title="Only letters and spaces allowed">
        </div>

        <div class="form-group">
            <label for="collshortname">Short Name:</label>
            <input type="text" id="collshortname" name="collshortname" required title="Only letters and spaces allowed">
        </div>

        <div class="button-container">
            <button type="button" class="back-button" onclick="window.location.href='college.php'">Back</button>
            <button type="submit">Add College</button>
        </div>
    </form>
</div>

    <!-- Modal -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <p id="modal-message"></p>
            <button onclick="closeModal()">Close</button>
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
            if ("<?= $success ?>" !== "") {
                window.location.href = 'college.php';
            }
        }

        <?php if ($error): ?>
            showModal("<?= htmlspecialchars($error); ?>");
        <?php elseif ($success): ?>
            showModal("<?= htmlspecialchars($success); ?>");
        <?php endif; ?>
    </script>
</body>
</html>
