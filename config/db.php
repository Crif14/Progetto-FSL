<?php
//  config/db.php  —  Connessione al database

define('DB_SERVER',   'db');
define('DB_USERNAME', 'fsl_user');
define('DB_PASSWORD', 'fsl_pass');
define('DB_NAME',     'fsl_portfolio');

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>