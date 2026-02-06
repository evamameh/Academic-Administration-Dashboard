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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
         * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333;
            text-align: center;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #2d3436;
            padding: 20px;
            color: #fff;
        }

        .header .logo {
            display: flex;
            align-items: center;
        }

        .header .logo img {
            width: 50px;
            height: auto;
            margin-right: 10px;
        }

        .header .logo h1 {
            font-size: 1.8em;
            margin: 0;
        }

        .logout a {
            background-color: #e74c3c;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }

        .logout a:hover {
            background-color: #c0392b;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .action-buttons a {
            background-color: #4caf50;
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-decoration: none;
        }

        .action-buttons a:hover {
            background-color: #45a049;
        }

      


        .add-student-btn {
            display: inline-block;
            background-color: #c4a69f;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
        }

        .add-student-btn:hover {
            background-color: #a88b80;
        }

        table {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            margin: 25px auto;
            text-align: center;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        th {
            color: #fff;
            background: black;
            padding: 15px;
        }


        .actions {
            text-align: center; 
        }

        .actions button {
            width: 40px;
            height: 40px;
            padding: 0; 
            margin: 0 5px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1.1rem;
            display: inline-flex; 
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }

        .actions button img {
            width: 20px;
            height: 20px;
        }

        
        .edit-btn {
            background-color: #1DB954;
            color: white;
        }

        .edit-btn:hover {
            background-color: #17a744;
        }

        .delete-btn {
            background-color: #e22134;
            color: white;
        }

        .delete-btn:hover {
            background-color: #c11c2a;
        }

        @media (max-width: 768px) {
            th, td {
                font-size: 0.9rem;
                padding: 8px;
            }

            header h1 {
                font-size: 1.4rem;
            }

            header a, .add-student-btn {
                font-size: 0.9rem;
                padding: 8px 15px;
            }
        }

        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            width: 300px;
            font-weight: bold;
        }

        .modal-buttons button {
            margin: 10px;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
        }

        .confirm-btn {
            background-color: red;
            color: white;
        }

        .cancel-btn {
            background-color: blue;
            color: white;
        }

       
    </style>
</head>
<body>

<header class="header">
    <div class="logo">
        <img src="logo.png" alt="Logo">
        <h1>Academic Administration Dashboard</h1>
    </div>
    <div style="display: flex; align-items: center; gap: 10px;">
        <span>Welcome, <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest'; ?></span>
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>
    </div>
</header>

    <div class="action-buttons">
        <a href="addstudent.php" class="add-student-btn">Add New Student</a>
        <a href="dashboard.php" class="back-button">Dashboard</a>
    </div>



        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Last Name</th>
                    <th>First Name</th>
                    <th>College</th>
                    <th>Program</th>
                    <th>Year</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT students.studid, students.studlastname, students.studfirstname, 
                          colleges.collfullname AS college, programs.progfullname AS program, 
                          students.studyear 
                          FROM students
                          INNER JOIN colleges ON students.studcollid = colleges.collid
                          INNER JOIN programs ON students.studprogid = programs.progid";

                $stmt = $db->query($query);
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>
                        <td>{$row['studid']}</td>
                        <td>{$row['studlastname']}</td>
                        <td>{$row['studfirstname']}</td>
                        <td>{$row['college']}</td>
                        <td>{$row['program']}</td>
                        <td>{$row['studyear']}</td>
                        <td class='actions'>
                            <button class='edit-btn' onclick=\"location.href='editStudent.php?id={$row['studid']}'\">
                                <img src='editor.png' alt='Edit' style='width: 30px; height: 30px;' />
                            </button>
                            <button class='delete-btn' onclick=\"confirmDelete({$row['studid']})\">
                                <img src='trashbin.png' alt='Delete' style='width: 30px; height: 30px;' />
                            </button>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
 

    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <p>Are you sure you want to delete this student?</p>
            <div class="modal-buttons">
                <button class="confirm-btn" onclick="confirmDeletion()">Delete</button>
                <button class="cancel-btn" onclick="closeModal()">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        let studentIdToDelete = null;

        function confirmDelete(studentId) {
            studentIdToDelete = studentId;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        function closeModal() {
            studentIdToDelete = null;
            document.getElementById('deleteModal').style.display = 'none';
        }

        function confirmDeletion() {
            if (studentIdToDelete) {
                axios.delete('deleteStudent.php', {
                    data: { studid: studentIdToDelete }
                })
                .then(response => {
                    alert(response.data.message);
                    closeModal();
                    location.reload();
                })
                .catch(error => {
                    alert(error.response?.data?.message || 'An error occurred.');
                    closeModal();
                });
            }
        }
    </script>
</body>
</html>
