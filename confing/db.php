<?php
$host = "localhost";
$db = "to_do";
$user = "root";
$pass = "";
try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log(
        "[" . date("Y-m-d H:i:s") . "] " . $e->getMessage(),
        3,
        $_SERVER["DOCUMENT_ROOT"] . "/332/TODO-template/confing/errors.log"
    );
    header("location:/332/TODO-template/views/TO_DO/mentainance.php");
    exit;
}




