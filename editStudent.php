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
$student = [];

function validate_name($name) {
    return preg_match("/^[A-Za-z\s'-]+$/", $name);
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $studid = intval($_GET['id']);

    try {
        $stmt = $db->prepare("SELECT * FROM students WHERE studid = :studid");
        $stmt->bindParam(':studid', $studid, PDO::PARAM_INT);
        $stmt->execute();
        $student = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$student) {
            die("Student not found.");
        }
    } catch (PDOException $e) {
        die("Error fetching student: " . $e->getMessage());
    }
} else {
    die("Invalid student ID.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studid = $_POST['studid'];
    $studfirstname = $_POST['studfirstname'];
    $studlastname = $_POST['studlastname'];
    $studmidname = $_POST['studmidname'];
    $studprogid = $_POST['studprogid'];
    $studcollid = $_POST['studcollid'];
    $studyear = $_POST['studyear'];

    if (!validate_name($studfirstname)) {
        $error = "Invalid first name.";
    } elseif (!validate_name($studlastname)) {
        $error = "Invalid last name.";
    } elseif (!validate_name($studmidname)) {
        $error = "Invalid middle name.";
    } else {
        try {
            $stmt = $db->prepare("UPDATE students 
                                  SET studfirstname = :studfirstname, 
                                      studlastname = :studlastname, 
                                      studmidname = :studmidname, 
                                      studprogid = :studprogid, 
                                      studcollid = :studcollid, 
                                      studyear = :studyear 
                                  WHERE studid = :studid");
            $stmt->execute([
                ':studfirstname' => $studfirstname,
                ':studlastname' => $studlastname,
                ':studmidname' => $studmidname,
                ':studprogid' => $studprogid,
                ':studcollid' => $studcollid,
                ':studyear' => $studyear,
                ':studid' => $studid
            ]);

            $success = "Updated Successfully!";
        } catch (PDOException $e) {
            $error = "Error updating student: " . $e->getMessage();
        }
    }
}

$colleges = $db->query("SELECT collid, collfullname FROM colleges")->fetchAll(PDO::FETCH_ASSOC);
$programs = $db->query("SELECT progid, progfullname, progcollid FROM programs")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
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

        .icon span {
            font-size: 2rem;
            display: block;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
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
            <h1>Edit Student Information</h1>
        </div>

        <?php if ($error || $success): ?>
            <script>
                document.addEventListener("DOMContentLoaded", () => {
                    const modal = document.getElementById("modal");
                    modal.style.display = "flex";
                });
            </script>
        <?php endif; ?>

        <form method="POST" class="form-container">
            <input type="hidden" name="studid" value="<?= htmlspecialchars($student['studid']); ?>">

            <div class="form-group">
                <label for="studfirstname">First Name:</label>
                <input type="text" name="studfirstname" id="studfirstname" value="<?= htmlspecialchars($student['studfirstname']); ?>" required>
            </div>

            <div class="form-group">
                <label for="studlastname">Last Name:</label>
                <input type="text" name="studlastname" id="studlastname" value="<?= htmlspecialchars($student['studlastname']); ?>" required>
            </div>

            <div class="form-group">
                <label for="studmidname">Middle Name:</label>
                <input type="text" name="studmidname" id="studmidname" value="<?= htmlspecialchars($student['studmidname']); ?>">
            </div>

            <div class="form-group">
                <label for="studcollid">College:</label>
                <select name="studcollid" id="studcollid" required>
                    <option value="" disabled>-- Select College --</option>
                    <?php foreach ($colleges as $college): ?>
                        <option value="<?= htmlspecialchars($college['collid']); ?>" <?= $college['collid'] == $student['studcollid'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($college['collfullname']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            

            <div class="form-group">
                <label for="studprogid">Program:</label>
                <select name="studprogid" id="studprogid" required></select>
            </div>

            <div class="form-group">
                <label for="studyear">Year:</label>
                <input type="number" name="studyear" id="studyear" value="<?= htmlspecialchars($student['studyear']); ?>" required>
            </div>

            <div class="button-container">
                <button type="submit">Update</button>
                <button type="button" class="back-button" onclick="window.location.href='student.php'">Back</button>
            </div>
        </form>
    </div>

    <script>
        const programsData = <?= json_encode($programs); ?>;
        const programSelect = document.getElementById('studprogid');
        const collegeSelect = document.getElementById('studcollid');

        function updatePrograms(collegeId) {
            programSelect.innerHTML = '<option value="" disabled selected>-- Select Program --</option>';
            programsData.filter(p => p.progcollid == collegeId).forEach(p => {
                const option = document.createElement('option');
                option.value = p.progid;
                option.textContent = p.progfullname;
                programSelect.appendChild(option);
            });
        }

        collegeSelect.addEventListener('change', () => updatePrograms(collegeSelect.value));
        updatePrograms(collegeSelect.value);

        function closeModal() {
            const modal = document.getElementById("modal");
            modal.style.display = "none";
        }
    </script>
</body>
</html>
