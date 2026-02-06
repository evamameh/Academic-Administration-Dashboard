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

$colleges = [];
try {
    $stmt = $db->query("SELECT collid, collfullname FROM colleges");
    $colleges = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching colleges: " . $e->getMessage());
}

$programs = [];
try {
    $stmt = $db->query("SELECT progid, progfullname, progcollid FROM programs");
    $programs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching programs: " . $e->getMessage());
}

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studid = $_POST['studid'];
    $studfirstname = $_POST['studfirstname'];
    $studlastname = $_POST['studlastname'];
    $studmidname = $_POST['studmidname'];
    $studprogid = $_POST['studprogid'];
    $studcollid = $_POST['studcollid'];
    $studyear = $_POST['studyear'];

    if (!preg_match("/^[A-Za-z\s]+$/", $studfirstname) || !preg_match("/^[A-Za-z\s]+$/", $studlastname) || 
        ($studmidname && !preg_match("/^[A-Za-z\s]+$/", $studmidname))) {
        $error = "Name should only contain letters and spaces.";
    } else {
        try {
            $checkSql = "SELECT COUNT(*) FROM students WHERE studid = :studid";
            $checkStmt = $db->prepare($checkSql);
            $checkStmt->execute(['studid' => $studid]);
            $exists = $checkStmt->fetchColumn();

            if ($exists) {
                $error = "Student ID already exists. Please use a unique ID.";
            } else {
                $sql = "INSERT INTO students (studid, studfirstname, studlastname, studmidname, studprogid, studcollid, studyear)
                        VALUES (:studid, :studfirstname, :studlastname, :studmidname, :studprogid, :studcollid, :studyear)";
                $stmt = $db->prepare($sql);
                $stmt->execute([
                    'studid' => $studid,
                    'studfirstname' => $studfirstname,
                    'studlastname' => $studlastname,
                    'studmidname' => $studmidname,
                    'studprogid' => $studprogid,
                    'studcollid' => $studcollid,
                    'studyear' => $studyear
                ]);
                $success = "Student added successfully!";
            }
        } catch (PDOException $e) {
            $error = "Error adding student: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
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
            text-align: center;
            color: #fff;
        }

        .modal-content button {
            margin-top: 10px;
        }
    </style>
    <script>
        function filterPrograms() {
            var collegeSelect = document.getElementById("studcollid");
            var programSelect = document.getElementById("studprogid");
            var selectedCollegeId = collegeSelect.value;

            programSelect.innerHTML = '<option value="" disabled selected>-- Select Program --</option>';

            var programs = <?php echo json_encode($programs); ?>;

            var filteredPrograms = programs.filter(function(program) {
                return program.progcollid == selectedCollegeId;
            });

            filteredPrograms.forEach(function(program) {
                var option = document.createElement("option");
                option.value = program.progid;
                option.text = program.progfullname;
                programSelect.appendChild(option);
            });
        }

        function closeModal() {
            document.getElementById('modal').style.display = 'none';
        }
    </script>
</head>
<body>
    <!-- Modal -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <p><?= htmlspecialchars($error ?: $success); ?></p>
            <button onclick="closeModal()">Close</button>
        </div>
    </div>

    <div class="wrapper">
        <div class="header">
            <h1>Student Information Data Entry</h1>
        </div>

        <form method="POST">
   
            <div class="form-group">
                <label for="studid">Student ID:</label>
                <input type="number" id="studid" name="studid" required>
            </div>

            <div class="form-group">
                <label for="studfirstname">First Name:</label>
                <input type="text" id="studfirstname" name="studfirstname" required>
            </div>

            <div class="form-group">
                <label for="studlastname">Last Name:</label>
                <input type="text" id="studlastname" name="studlastname" required>
            </div>

            <div class="form-group">
                <label for="studmidname">Middle Name:</label>
                <input type="text" id="studmidname" name="studmidname">
            </div>

            <div class="form-group">
                <label for="studcollid">College:</label>
                <select id="studcollid" name="studcollid" required onchange="filterPrograms()">
                    <option value="" disabled selected>-- Select College --</option>
                    <?php foreach ($colleges as $college): ?>
                        <option value="<?= htmlspecialchars($college['collid']); ?>"><?= htmlspecialchars($college['collfullname']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="studprogid">Program:</label>
                <select id="studprogid" name="studprogid" required>
                    <option value="" disabled selected>-- Select Program --</option>
                </select>
            </div>

            <div class="form-group">
                <label for="studyear">Year:</label>
                <input type="number" id="studyear" name="studyear" min="1" max="5" required>
            </div>

            <div class="button-container">
                <button type="button" class="back-button" onclick="window.location.href='student.php'">Back</button>
                <button type="submit">Add Student</button>
            </div>
        </form>
    </div>

    <?php if ($error || $success): ?>
        <script>
            document.getElementById('modal').style.display = 'flex';
        </script>
    <?php endif; ?>
</body>
</html>
                