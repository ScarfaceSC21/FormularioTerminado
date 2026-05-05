<?php
    include('config/db.php');
    
    if ($conn->connect_error) 
    {
        die("Connection failed: " . $conn->connect_error);
    }
    else{
        echo 'Conexion exitosa!';
    }
?>