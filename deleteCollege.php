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

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $collegeId = $_GET['id'];

    try {
        $db->beginTransaction();

        $deleteProgramsQuery = "DELETE FROM programs WHERE progcollid = :collegeId";
        $stmt = $db->prepare($deleteProgramsQuery);
        $stmt->bindParam(':collegeId', $collegeId, PDO::PARAM_INT);
        $stmt->execute();

        $deleteDepartmentsQuery = "DELETE FROM departments WHERE deptcollid = :collegeId";
        $stmt = $db->prepare($deleteDepartmentsQuery);
        $stmt->bindParam(':collegeId', $collegeId, PDO::PARAM_INT);
        $stmt->execute();

        $deleteCollegeQuery = "DELETE FROM colleges WHERE collid = :collegeId";
        $stmt = $db->prepare($deleteCollegeQuery);
        $stmt->bindParam(':collegeId', $collegeId, PDO::PARAM_INT);
        $stmt->execute();

        $db->commit();

        header("Location: college.php");
        exit();
    } catch (PDOException $e) {
        $db->rollBack();
        die("Error deleting college: " . $e->getMessage());
    }
} else {
    echo "Invalid college ID.";
}
?>
