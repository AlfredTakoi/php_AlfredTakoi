<?php
  // Connection to db mysql
  $host = "localhost";
  $user = "root";
  $password = "";
  $database = "testdb";
  $conn = mysqli_connect($host, $user, $password, $database);
  if (!$conn) {
    
    // Check Connection
    if (!$conn) {
      die("Koneksi gagal: " . mysqli_connect_error());
    }
  }
?>