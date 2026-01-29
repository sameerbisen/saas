<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'server.php';

    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? '';

    if (!empty($name) && !empty($age)) {
        // Escape inputs to prevent SQL injection (still not as safe as prepared statements)
        $name = mysqli_real_escape_string($conn, $name);
        $age = (int)$age; // Cast age to integer

        $sql = "INSERT INTO users (name, age) VALUES ('$name', $age)";

        if (mysqli_query($conn, $sql)) {
            echo "Data inserted successfully.";
        } else {
            echo "Error inserting data: " . mysqli_error($conn);
        }
    } else {
        echo "Please fill in all fields.";
    }

    mysqli_close($conn);
}
?>
