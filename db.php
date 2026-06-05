<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "isp_dashboard";

// কানেকশন তৈরি করা
$conn = new mysqli($servername, $username, $password, $dbname);

// কানেকশন চেক করা
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>