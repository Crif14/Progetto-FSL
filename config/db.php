<?php
//  config/db.php  —  Connessione al database

define('DB_SERVER',   'sql303.infinityfree.com');
define('DB_USERNAME', 'if0_41972051');
define('DB_PASSWORD', 'LineaTempo2026'); 
define('DB_NAME',     'if0_41972051_if0_41972051_fsl_db');

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>