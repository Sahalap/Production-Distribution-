<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $department_id = $_POST['department_id'];
    $manager_name = $_POST['manager_name'];
    $sql = "INSERT INTO managers (manager_name, department_id) VALUES ('$manager_name', '$department_id')";
    if ($conn->query($sql) === TRUE) {
        echo "Manager added successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>