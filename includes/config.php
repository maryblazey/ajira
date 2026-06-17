<?php
// Variables
$server = 'localhost';
$username = 'root';
$password = '';
$dbname = 'ajira';

// Creat connection

$conn = new mysqli($server, $username, $password, $dbname);

// Check connection
if($conn->connect_error){
    die ("Failed." .$conn->connect_error);
    
}