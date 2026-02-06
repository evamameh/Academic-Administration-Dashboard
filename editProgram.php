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

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id'])) {
    $progid = $_GET['id'];
    $fullname = $_POST['progfullname'];
    $shortname = $_POST['progshortname'];
    $collegeId = $_POST['progcollid'];
    $deptId = $_POST['progcolldeptid'];

    if (!preg_match("/^[A-Za-z\s]+$/", $fullname)) {
        $error = "Program Full Name should only contain letters and spaces.";
    } elseif (!preg_match("/^[A-Za-z\s]*$/", $shortname)) {
        $error = "Program Short Name should only contain letters and spaces.";
    } else {
        try {
            $stmt = $db->prepare("UPDATE programs 
                                  SET progfullname = :fullname, progshortname = :shortname, progcollid = :collegeId, progcolldeptid = :deptId
                                  WHERE progid = :progid");
            $stmt->bindParam(':fullname', $fullname);
            $stmt->bindParam(':shortname', $shortname);
            $stmt->bindParam(':collegeId', $collegeId);
            $stmt->bindParam(':deptId', $deptId);
            $stmt->bindParam(':progid', $progid);
            $stmt->execute();

            $success = "Program updated successfully!";
        } catch (PDOException $e) {
            $error = "Error updating program: " . $e->getMessage();
        }
    }
}

if (isset($_GET['id'])) {
    $stmt = $db->prepare("SELECT * FROM programs WHERE progid = :id");
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    $program = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$program) {
        die("Program not found.");
    }
}

$colleges = $db->query("SELECT collid, collfullname FROM colleges")->fetchAll(PDO::FETCH_ASSOC);
$departments = $db->query("SELECT deptid, deptfullname FROM departments")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Program</title>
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
            form {
                padding: 15px;
            }

            h2 {
                font-size: 1.5rem;
            }

            input, select, button {
                font-size: 14px;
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
            <h1>Edit Program Information</h1>
        </div>

        <form method="POST" class="form-container">
        
            <?php if (isset($error) && $error): ?>
                <p class="error"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>

            
            
            <div class="form-group">
                <label for="progfullname">Program Full Name:</label>
                <input type="text" id="progfullname" name="progfullname" value="<?= htmlspecialchars($program['progfullname']); ?>" required>
            </div>

            <div class="form-group">
                <label for="progshortname">Short Name:</label>
                <input type="text" id="progshortname" name="progshortname" value="<?= htmlspecialchars($program['progshortname']); ?>" required>
            </div>

            <div class="form-group">
                <label for="progcollid">College:</label>
                <select name="progcollid" id="progcollid" required>
                    <?php foreach ($colleges as $college): ?>
                        <option value="<?= $college['collid'] ?>" <?= $college['collid'] == $program['progcollid'] ? 'selected' : '' ?>>
                            <?= $college['collfullname'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="progcolldeptid">Department:</label>
                <select name="progcolldeptid" id="progcolldeptid" required>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['deptid'] ?>" <?= $dept['deptid'] == $program['progcolldeptid'] ? 'selected' : '' ?>>
                            <?= $dept['deptfullname'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="button-container">
                <button type="button" class="back-button" onclick="window.location.href='program.php'">Back</button>
                <button type="submit">Update Program</button>
            </div>
        </form>
    </div>

    <script>
        function closeModal() {
            const modal = document.getElementById('modal');
            modal.style.display = 'none';
            <?php if ($success): ?>
                window.location.href = 'program.php'; 
            <?php endif; ?>
        }

        <?php if ($error || $success): ?>
            document.getElementById('modal').style.display = 'flex';
        <?php endif; ?>
    </script>

</body>
</html>
