<?php

$conn = mysqli_connect("localhost", "root", "", "filedatabase");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>