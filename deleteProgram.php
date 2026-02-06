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

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $progid = intval($_GET['id']); 

    try {
        $stmt = $db->prepare("DELETE FROM programs WHERE progid = :progid");
        $stmt->bindParam(':progid', $progid, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header("Location: program.php?status=success&message=Program%20deleted%20successfully.");
            exit();
        } else {
            header("Location: program.php?status=error&message=Failed%20to%20delete%20program.");
            exit();
        }
    } catch (PDOException $e) {
        header("Location: program.php?status=error&message=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    header("Location: program.php?status=error&message=Invalid%20program%20ID.");
    exit();
}
?>
