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

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $deleteId = $_GET['delete'];

    try {
        $db->beginTransaction();

        $deleteProgramQuery = "DELETE FROM programs WHERE progid = :progid";
        $stmt = $db->prepare($deleteProgramQuery);
        $stmt->bindParam(':progid', $deleteId, PDO::PARAM_INT);
        $stmt->execute();

        $db->commit();

        header("Location: program.php");
        exit();
    } catch (PDOException $e) {
        $db->rollBack();
        die("Error deleting program: " . $e->getMessage());
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program List</title>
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

        .actions img {
            width: 25px;
            height: 25px;
        }

        @media (max-width: 768px) {
            th, td {
                font-size: 1rem; 
                padding: 10px;
            }

            header h1 {
                font-size: 1.4rem;
            }

            header a {
                font-size: 0.9rem;
                padding: 8px 15px;
            }

            .add-student-btn {
                font-size: 1rem;
                padding: 8px 15px;
            }
        }

        /* Modal Styles */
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
        }

        .modal-buttons button {
            margin: 10px;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
        }

        .confirm-btn {
            background-color: #e22134;
            color: white;
        }

        .cancel-btn {
            background-color: #1DB954;
            color: white;
        }

        body td {
            font-size: 0.9rem; /* Adjust the font size */
            padding: 5px; /* Reduce padding */
        }

        @media (max-width: 768px) {
            tbody td {
                font-size: 2rem; 
                padding: 4px; /
            }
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
        <a href="addProgram.php" class="add-student-btn">Add New Program</a>
        <a href="dashboard.php" class="back-button">Dashboard</a>
    </div>


        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Program Full Name</th>
                    <th>Short Name</th>
                    <th>College</th>
                    <th>Department</th>
                    <th>Actions</th>
                </tr>
            </thead>
            
            <tbody>
                <?php
                $stmt = $db->query("SELECT p.progid, p.progfullname, p.progshortname, c.collfullname, d.deptfullname
                                    FROM programs p
                                    JOIN colleges c ON p.progcollid = c.collid
                                    JOIN departments d ON p.progcolldeptid = d.deptid");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>
                        <td>{$row['progid']}</td>
                        <td>{$row['progfullname']}</td>
                        <td>{$row['progshortname']}</td>
                        <td>{$row['collfullname']}</td>
                        <td>{$row['deptfullname']}</td>
                        <td class='actions'>
                            <button class='edit-btn' onclick=\"location.href='editProgram.php?id={$row['progid']}'\">
                                <img src='editor.png' alt='Edit'/>
                            </button>
                            <button class='delete-btn' onclick=\"openModal({$row['progid']})\">
                                <img src='trashbin.png' alt='Delete'/>
                            </button>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
   

    <!-- Modal Structure -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <p>Are you sure you want to delete this program?</p>
            <div class="modal-buttons">
                <button class="confirm-btn" onclick="confirmDelete()">Delete</button>
                <button class="cancel-btn" onclick="closeModal()">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        let deleteId = null;

        function openModal(id) {
            deleteId = id;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        function closeModal() {
            deleteId = null;
            document.getElementById('deleteModal').style.display = 'none';
        }

        function confirmDelete() {
            window.location.href = `program.php?delete=${deleteId}`;
        }
    </script>

</body>
</html>
