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

try {
    $collegeStmt = $db->query("SELECT collid, collfullname FROM colleges");
    $colleges = $collegeStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching colleges: " . $e->getMessage());
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deptId = $_POST['deptid'];
    $deptName = $_POST['deptfullname'];
    $deptShortName = $_POST['deptshortname'];
    $deptCollegeId = $_POST['deptcollid'];

    if (!preg_match("/^[A-Za-z\s]+$/", $deptName)) {
        $error = "Department Name should only contain letters and spaces.";
    } elseif (!preg_match("/^[A-Za-z\s]*$/", $deptShortName)) {
        $error = "Short Name should only contain letters and spaces.";
    } else {
        $checkCollegeStmt = $db->prepare("SELECT collid FROM colleges WHERE collid = :collid");
        $checkCollegeStmt->bindParam(':collid', $deptCollegeId);
        $checkCollegeStmt->execute();

        if ($checkCollegeStmt->rowCount() == 0) {
            $error = "Error: College ID does not exist!";
        } else {
            $stmt = $db->prepare("INSERT INTO departments (deptid, deptfullname, deptshortname, deptcollid) 
                                  VALUES (:deptid, :deptfullname, :deptshortname, :deptcollid)");
            $stmt->bindParam(':deptid', $deptId);
            $stmt->bindParam(':deptfullname', $deptName);
            $stmt->bindParam(':deptshortname', $deptShortName);
            $stmt->bindParam(':deptcollid', $deptCollegeId);
            $stmt->execute();

            $success = "Department added successfully!";
            header("Location: department.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Department</title>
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
            <p id="modal-message"><?php echo htmlspecialchars($error) ?: htmlspecialchars($success); ?></p>
            <button onclick="closeModal()">Close</button>
        </div>
    </div>

    <div class="wrapper">
        <div class="header">
            <h1>Program Information Data Entry</h1>
        </div>

        <form method="POST">

            <div class="form-group">
                <label for="deptid">Department ID:</label>
                <input type="number" name="deptid" id="deptid" required>
            </div>
            
            <div class="form-group">
                <label for="deptfullname">Department Name:</label>
                <input type="text" name="deptfullname" id="deptfullname" required>
            </div>

            <div class="form-group">
                <label for="deptshortname">Short Name:</label>
                <input type="text" name="deptshortname" id="deptshortname" placeholder="Optional">
            </div>

            <div class="form-group">
                <label for="deptcollid">College:</label>
                <select name="deptcollid" id="deptcollid" required>
                    <option value="" disabled selected>-- Select College --</option>
                    <?php foreach ($colleges as $college): ?>
                        <option value="<?php echo htmlspecialchars($college['collid']); ?>">
                            <?php echo htmlspecialchars($college['collfullname']) ; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
                
            <div class="button-container">
                <button type="button" class="back-button" onclick="window.location.href='department.php'">Back</button>
                <button type="submit" class="submit-button">Add Department</button>
            </div>
        </form>
    </div>

    <script>
        const modal = document.getElementById('modal');
        const modalMessage = document.getElementById('modal-message');

        <?php if ($error || $success): ?>
            modal.style.display = 'flex';
        <?php endif; ?>

        function closeModal() {
            modal.style.display = 'none';
            <?php if ($success): ?>
                window.location.href = 'department.php'; // Redirect after success
            <?php endif; ?>
        }
    </script>
</body>
</html>
