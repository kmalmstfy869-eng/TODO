<?php
session_start();
$base = "/332/TODO-template/";

require_once($_SERVER["DOCUMENT_ROOT"] . $base . "core/validation.php");
require_once($_SERVER["DOCUMENT_ROOT"] . $base . "core/function.php");
require_once($_SERVER["DOCUMENT_ROOT"] . $base . "confing/db.php");


if ($_SERVER["REQUEST_METHOD"] == "GET") {

    $id = $_GET["id"];
    $datatask = get_onetask($conn, $id);
    foreach ($datatask as $key => $value) {
        $_SESSION["datatask"] = [
            "id" => $value["id"],
            "title" => $value["title"],
            "is_completed" => $value["is_completed"],
            "time" => $value["create_at"]
        ];

        header("location:" . $base . "views/TO_DO/update_task.php");
        exit;

    }
}




if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_SESSION["datatask"])) {
        set_message("error", "error! try later ❌", $base . "index.php");
        exit;
    }

    $time = date("Y-m-d H:i:s");
    $id = $_SESSION["datatask"]["id"];
    $title = $_POST["title"] ?? "";
    $priority = $_POST["priority"] ?? "";

    $_SESSION["data"] = [
        "Task Description" => $title,
        "Priority Level" => $priority
    ];


    if ($error = validaterequired($_SESSION["data"])) {
        set_message("error", $error, $base . "views/TO_DO/update_task.php");
    }

    if (cupdate_task($title, $priority, $conn, $id, $time)) {
        set_message("success", "✅ Task updated successfully", $base . "index.php");
    }
    header("location:/332/TODO-template/views/TO_DO/mentainance.php");
    exit; // علشان لو حصل اي حاجه
}
header("location:/332/TODO-template/views/TO_DO/mentainance.php");
exit; // علشان لو حصل اي حاجه