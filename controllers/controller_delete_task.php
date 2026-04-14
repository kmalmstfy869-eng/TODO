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


$id = $_POST["task_id"] ?? "";

if ($message = delete_task($conn, $id)) {
    set_message("success", "Task deleted successfully 🗑️", $base . "index.php");
}
set_message("error", "try later", $base . "index.php");





?>