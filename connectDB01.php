<?php
    //MySQLi (กรณี Web Server./DB Server อยู่ในเครื่องเดียวกัน)
    $host = "localhost";
    $username = "root";
    $password = "";
    $dbname = "test_sau_db";

    //สร้างการเชื่อมต่อ
    $conn = new mysqli($host, $username, $password, $dbname);

    //ตรวจสอบการเชื่อมต่อ
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    echo "Connected successfully";
?>