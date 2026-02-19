<?php
    //MySQLi (กรณี Web Server./DB Server อยู่คนละเครื่องกัน)
    $host = "82.25.121.181";
    $username = "u231198616_dti268";
    $password = "Dti028074500";
    $dbname = "u231198616_dti268_db";

    //สร้างการเชื่อมต่อ
    $conn = new mysqli($host, $username, $password, $dbname);

    //ตรวจสอบการเชื่อมต่อ
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    echo "Connected successfully";
?>