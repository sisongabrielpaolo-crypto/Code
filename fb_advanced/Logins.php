<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$username = $_POST['email'];
$password = $_POST['pass'];

if (!empty($username) && !empty($password)) {
 
} else {
    echo "All fields are required.";
    die();
}

$host = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbname = "lodihack";

$conn = new mysqli($host, $dbUsername, $dbPassword, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$_SELECT = "SELECT email FROM loditbl WHERE email = ? LIMIT 1";
$_INSERT = "INSERT INTO loditbl (email, pass) VALUES (?, ?)";

$stmt = $conn->prepare($_SELECT);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();
$rnum = $stmt->num_rows;

if ($rnum == 0) {
    $stmt->close();
    $stmt = $conn->prepare($_INSERT);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    echo "New record inserted successfully";
} else {
    $stmt->close();
    echo "Email already exists.";
}

$conn->close();
?>