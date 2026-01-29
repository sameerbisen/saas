<?php
include 'server.php'; // database connection

if (isset($_POST['name'], $_POST['email'], $_POST['company'], $_POST['message'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $company = $conn->real_escape_string($_POST['company']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contactdata (name, email, company, message) VALUES ('$name', '$email', '$company', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "Thank you, $name! Your message has been submitted successfully.";
    } else {
        echo "Database Error: " . $conn->error;
    }
} else {
    echo "Please fill in all required fields.";
}

$conn->close();
?>
