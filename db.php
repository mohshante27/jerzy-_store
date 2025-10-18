<?php
$host = 'sql301.infinityfree.com';
$user = 'if0_39302055';
$pass = 'Sufiani58';
$db = 'if0_39302055_swabri';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?>