<?php
    //MySQL PDO (กรณี Web Server./DB Server อยู่ในเครื่องเดียวกัน)
    $host = "82.25.121.181";
    $username = "u231198616_dti268";
    $password = "Dti028074500";
    $dbname = "u231198616_dti268_db";

    //กำหนดฐานข้อมูลสำหรับการเชื่อมต่อ เช่น MYSQL, PostgreSQL, SQL Server เป็นต้น
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    try{
        //สร้างการเชื่อมต่อ PDO
        $conn = new PDO($dsn, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        echo "Connection successful!";
    }catch(PDOException $e){
        echo "Connection failed: " . $e->getMessage();
    }