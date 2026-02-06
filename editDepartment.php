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

$collegeStmt = $db->query("SELECT collid, collfullname FROM colleges");
$colleges = $collegeStmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['id'])) {
    $deptId = $_GET['id'];
    $stmt = $db->prepare("SELECT * FROM departments WHERE deptid = :id");
    $stmt->bindParam(':id', $deptId);
    $stmt->execute();
    $department = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$department) {
        echo "Department not found!";
        exit();
    }
} else {
    echo "No department selected!";
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deptName = $_POST['deptfullname'];
    $deptShortName = $_POST['deptshortname'];
    $deptCollegeId = $_POST['deptcollid'];

    if (!preg_match("/^[A-Za-z\s]+$/", $deptName)) {
        $error = "Department Name should only contain letters and spaces.";
    } elseif (!preg_match("/^[A-Za-z\s]*$/", $deptShortName)) {
        $error = "Short Name should only contain letters and spaces.";
    } else {
        try {
            $updateStmt = $db->prepare("UPDATE departments SET deptfullname = :deptfullname, deptshortname = :deptshortname, deptcollid = :deptcollid WHERE deptid = :deptid");
            $updateStmt->bindParam(':deptfullname', $deptName);
            $updateStmt->bindParam(':deptshortname', $deptShortName);
            $updateStmt->bindParam(':deptcollid', $deptCollegeId);
            $updateStmt->bindParam(':deptid', $deptId);
            $updateStmt->execute();

            $success = "Department updated successfully!";
        } catch (PDOException $e) {
            $error = "Error updating department: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Department</title>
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
    <div id="modal" class="modal">
        <div class="modal-content">
            <div class="icon">
                <?php if ($error): ?>
                    <span>&#x26A0;</span> 
                <?php elseif ($success): ?>
                    <span>&#x2714;</span> 
                <?php endif; ?>
            </div>
            <p id="modal-message"><?php echo htmlspecialchars($error) ?: htmlspecialchars($success); ?></p>
            <button onclick="closeModal()">Close</button>
        </div>
    </div>

    <div class="wrapper">
        <div class="header">
            <h1>Edit Department Information</h1>
        </div>

        <form method="POST" class="form-container">

            <div class="form-group">
                <label for="deptfullname">Department Name:</label>
                <input type="text" name="deptfullname" id="deptfullname" value="<?php echo htmlspecialchars($department['deptfullname']); ?>" required pattern="[A-Za-z\s]+" title="Only letters and spaces are allowed">
            </div>

            <div class="form-group">
                <label for="deptshortname">Short Name:</label>
                <input type="text" name="deptshortname" id="deptshortname" value="<?php echo htmlspecialchars($department['deptshortname']); ?>" pattern="[A-Za-z\s]+" title="Only letters and spaces are allowed">
            </div>

            <div class="form-group">
                <label for="deptcollid">College:</label>
                <select name="deptcollid" id="deptcollid" required>
                    <?php foreach ($colleges as $college): ?>
                        <option value="<?php echo htmlspecialchars($college['collid']); ?>" <?php echo ($college['collid'] == $department['deptcollid']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($college['collfullname']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="button-container">
                <button type="submit">Update Department</button>
                <button type="button" class="back-button" onclick="window.location.href='department.php'">Back</button>
            </div>
        </form>
    </div>

    <script>
        function closeModal() {
            const modal = document.getElementById('modal');
            modal.style.display = 'none';
            <?php if ($success): ?>
                window.location.href = 'department.php'; 
            <?php endif; ?>
        }

        <?php if ($error || $success): ?>
            document.getElementById('modal').style.display = 'flex';
        <?php endif; ?>
    </script>

</body>
</html>
