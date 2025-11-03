<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $department_id = $_POST['department_id'];
    $product_names = explode(",", $_POST['product_name']);

    foreach ($product_names as $name) {
        $name = trim($name);
        $sql = "INSERT INTO products (product_name, department_id) VALUES ('$name', '$department_id')";

        if (!$conn->query($sql)) {
            echo "Error: " . $sql . "<br>" . $conn->error;
            break;
        }
    }
    echo "Products added successfully.";
}

$conn->close();
?>
