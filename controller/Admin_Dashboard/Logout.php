<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    session_destroy();
    
    header("Location: /Article/view/?page=Admin");
    exit();
}
?>
