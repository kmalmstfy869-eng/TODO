<?php
function set_message($type, $massege, $path)
{
    $_SESSION["message"] = [
        "type" => $type,
        "text" => $massege
    ];
    header("location:$path");
    exit;
}
;
function get_message()
{
    if (isset($_SESSION["message"])) {
        $type = $_SESSION["message"]["type"];
        $text = $_SESSION["message"]["text"];
        echo "<div class='{$type}-message'>{$text}</div>";
        unset($_SESSION['message']);
    }
}

function create_task($title, $priority, $conn)
{
    try {
        $sql = "INSERT INTO tasks(`title`,`is_completed`) values(?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$title, $priority]);
        unset($_SESSION["data"]);
        return true;
    } catch (PDOException $e) {
        header("location:/332/TODO-template/views/TO_DO/mentainance.php");
        exit;
    }
}

function get_datatasks($conn)
{
    try {
        $sql = "SELECT `id`,`title`,`is_completed`,`create_at` FROM `tasks`;";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $tasks = $stmt->fetchall(PDO::FETCH_ASSOC);
        return $tasks;
    } catch (PDOException $e) {
        header("location:/332/TODO-template/views/TO_DO/mentainance.php");
        exit;
    }
}
function delete_task ($conn,$id)
{
    try {
        $sql = "DELETE FROM `tasks` WHERE `id`=?;";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]);
        return true;
    } catch (PDOException $e) {
        header("location:/332/TODO-template/views/TO_DO/mentainance.php");
        exit;
    }
}


function get_onetask($conn,$id)
{
    try {
        $sql = "SELECT `id`,`title`,`is_completed`,`create_at` FROM `tasks` WHERE `ID`=?;";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]);
        $task = $stmt->fetchall(PDO::FETCH_ASSOC);
        return $task;
    } catch (PDOException $e) {
        header("location:/332/TODO-template/views/TO_DO/mentainance.php");
        exit;
    }
}

function cupdate_task($title, $priority, $conn,$id,$time)
{
    try {
        $sql = "UPDATE `tasks` SET `title`=?,`is_completed`=?,`create_at`=? WHERE`id`= ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$title, $priority,$time,$id]);
        unset($_SESSION["data"]);
        unset($_SESSION["datatask"]);
        return true;
    } catch (PDOException $e) {
        header("location:/332/TODO-template/views/TO_DO/mentainance.php");
        exit;
    }
}
?>