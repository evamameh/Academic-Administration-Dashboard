<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$dsn = "mysql:host=localhost;dbname=usjr;charset=utf8";
$username = "root";
$password = "root";

try {
    $db = new PDO($dsn, $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$colleges = $db->query("SELECT collid, collfullname FROM colleges")->fetchAll(PDO::FETCH_ASSOC);
$departments = $db->query("SELECT deptid, deptfullname FROM departments")->fetchAll(PDO::FETCH_ASSOC);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $progid = $_POST['progid'];
    $fullname = $_POST['progfullname'];
    $shortname = $_POST['progshortname'];
    $collegeId = $_POST['progcollid'];
    $deptId = $_POST['progcolldeptid'];

    if (!preg_match("/^[A-Za-z\s]+$/", $fullname)) {
        $error = "Program Name should only contain letters and spaces.";
    } elseif (!preg_match("/^[A-Za-z\s]*$/", $shortname)) {
        $error = "Short Name should only contain letters and spaces.";
    } else {
        try {
            $stmt = $db->prepare("INSERT INTO programs (progid, progfullname, progshortname, progcollid, progcolldeptid)
                                  VALUES (:id, :fullname, :shortname, :collegeId, :deptId)");
            $stmt->bindParam(':id', $progid);
            $stmt->bindParam(':fullname', $fullname);
            $stmt->bindParam(':shortname', $shortname);
            $stmt->bindParam(':collegeId', $collegeId);
            $stmt->bindParam(':deptId', $deptId);
            $stmt->execute();

            $success = "Program added successfully!";
        } catch (PDOException $e) {
            $error = "Error adding program: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Program</title>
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
            text-align: center;
            color: #fff;
        }

        .modal-content button {
            margin-top: 10px;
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
    <div id="modal" class="modal">
        <div class="modal-content">
            <p><?= htmlspecialchars($error ?: $success); ?></p>
            <button onclick="closeModal()">Close</button>
        </div>
    </div>

    <div class="wrapper">
        <div class="header">
            <h1>Program Information Data Entry</h1>
        </div>

        <form method="POST">

            <div class="form-group">
                <label for="progid">Program ID</label>
                <input type="number" name="progid" id="progid" required>
            </div>

            <div class="form-group">
                <label for="progfullname">Program Full Name</label>
                <input type="text" name="progfullname" id="progfullname" required>
            </div>

            <div class="form-group">
                <label for="progshortname">Program Short Name</label>
                <input type="text" name="progshortname" id="progshortname">
            </div>

            <div class="form-group">
                <label for="progcollid">College</label>
                <select name="progcollid" id="progcollid" required>
                    <option value="" disabled selected>Select a College</option>
                    <?php foreach ($colleges as $college): ?>
                        <option value="<?= htmlspecialchars($college['collid']) ?>">
                            <?= htmlspecialchars($college['collfullname']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="progcolldeptid">Department</label>
                <select name="progcolldeptid" id="progcolldeptid" required>
                    <option value="" disabled selected>Select a Department</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= htmlspecialchars($dept['deptid']) ?>">
                            <?= htmlspecialchars($dept['deptfullname']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="button-container">
                <button type="button" class="back-button" onclick="window.location.href='program.php'">Back</button>
                <button type="submit">Add Program</button>
            </div>
        </form>
    </div>

    <script>
        const modal = document.getElementById('modal');
        const hasMessage = <?= json_encode(!empty($error) || !empty($success)) ?>;

        if (hasMessage) {
            modal.style.display = 'flex';
        }

        function closeModal() {
            modal.style.display = 'none';
            <?php if ($success): ?>
                window.location.href = 'program.php';
            <?php endif; ?>
        }
    </script>
</body>
</html>
