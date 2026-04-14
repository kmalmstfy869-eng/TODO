<?PHP
session_start();
$base = "/332/TODO-template/";

require_once($_SERVER["DOCUMENT_ROOT"].$base. "views/layout/header.php");
require_once($_SERVER["DOCUMENT_ROOT"] . $base . "core/function.php");
require_once($_SERVER["DOCUMENT_ROOT"] . $base . "confing/db.php");

$tasks=get_datatasks($conn);
get_message();

?>

<!-- Main Content -->
<div class="container main-content">
  <div class="table-container">
    <div class="table-responsive">
      <table class="table table-striped mb-0">
        <thead class="table-dark">
          <tr>
            <th><i class="fas fa-hashtag me-2"></i>ID</th>
            <th><i class="fas fa-tasks me-2"></i>Task</th>
            <th><i class="fas fa-flag me-2"></i>Priority</th>
            <th><i class="fas fa-calendar me-2"></i>Created At</th>
            <th><i class="fas fa-cogs me-2"></i>Action</th>
          </tr>
        </thead>
        
        <tbody>
          <tr>
            <?php
            $id=1;
            foreach($tasks as $key=> $name):
              
              $type=match($name["is_completed"]){
                "medium"=>"badge bg-warning",
                "high"=>"badge bg-danger",
                default=>"badge bg-success"
              };
            ?>
            <td><?=$id?></td>
            <td>
              <div class="d-flex align-items-center">
                <?=$name["title"] ?>
              </div>
            </td>
            <td>
              <span class="<?= $type?> ">
                <i class="fas fa-exclamation me-1"></i><?=$name["is_completed"]?>
              </span>
            </td>
            <td>
              <small class="text-muted">
                <i class="fas fa-clock me-1"></i>
                <?=$name["create_at"]??"00:00"?>
              </small>
            </td>
            <td>
              <a href="<?=$base?>controllers/controller_update_task.php?id=<?= urlencode($name["id"])?>" class="btn btn-sm btn-warning action-btn">
                <i class="fas fa-edit me-1"></i>Edit
              </a>
              <form class="d-inline" action="<?=$base?>controllers/controller_delete_task.php" method="post" onclick="return confirm('Are you sure you want to delete this task?')">
                <input type="hidden" name="task_id" value=<?=$name["id"]?>>
                <button type="submit" class="btn btn-sm btn-danger action-btn">
                  <i class="fas fa-trash me-1"></i>Delete
                </button>
              </form>
            </td>
          </tr>
          <?php 
          $id++;
          endforeach
          ?>
          
        </tbody>
      </table>
    </div>
  </div>
</div>
<!-- <script>
  history.pushState(null, null, location.href);

  window.onpopstate = function () {
    history.pushState(null, null, location.href);
  };
</script> -->

<?php
require_once($_SERVER["DOCUMENT_ROOT"].$base. "views/layout/header.php");
?>