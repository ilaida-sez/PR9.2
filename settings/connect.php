<?php
    $mysql1 = new mysqli($server, $user, $password, $database);
    
    if ($mysql1->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
?>