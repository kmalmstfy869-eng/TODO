<?php
session_start();
$base = "/332/TODO-template/";

require_once($_SERVER["DOCUMENT_ROOT"] . $base . "core/validation.php");
require_once($_SERVER["DOCUMENT_ROOT"] . $base . "core/function.php");
require_once($_SERVER["DOCUMENT_ROOT"] . $base . "confing/db.php");


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("location:" . $base . "views/TO_DO/create_task.php");
    exit;
}


$title = $_POST["title"] ?? "";
$priority = $_POST["priority"] ?? "";

$_SESSION["data"] = [
    "Task Description" => $title,
    "Priority Level" => $priority
];

if ($error = validaterequired($_SESSION["data"])) {
    set_message("error", $error, $base . "views/TO_DO/create_task.php");
}

if (create_task($title, $priority, $conn)) {
    set_message("success", "✅ Task added successfully", $base . "views/TO_DO/create_task.php");
}


?>