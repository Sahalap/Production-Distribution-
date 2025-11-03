<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $department_id = $_POST['department_id'];
    $employee_names = explode(",", $_POST['employee_name']);

    foreach ($employee_names as $name) {
        $name = trim($name); // Remove any extra spaces
        $sql = "INSERT INTO employees (employee_name, department_id) VALUES ('$name', '$department_id')";

        if (!$conn->query($sql)) {
            echo "Error: " . $sql . "<br>" . $conn->error;
            break;
        }
    }
    echo "Employees added successfully.";
}

$conn->close();
?>
