<?PHP
session_start();
$base = "/332/TODO-template/";

require_once($_SERVER["DOCUMENT_ROOT"] . $base . "views/layout/header.php");
require_once($_SERVER["DOCUMENT_ROOT"] . $base . "core/function.php");
require_once($_SERVER["DOCUMENT_ROOT"] . $base . "confing/db.php");

get_message();

?>

<!-- Main Content -->
<div class="container main-content">
  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="<?=$base?>/index.php">
          <i class="fas fa-home me-1"></i>Dashboard
        </a>
      </li>
      <li class="breadcrumb-item">
        <a href="<?=$base?>/index.php">Tasks</a>
      </li>
      <li class="breadcrumb-item active" aria-current="page">Update Task</li>
    </ol>
  </nav>

  <div class="form-container">
    <!-- Task Info Badge -->
    <div class="task-info-badge">
      <h6><i class="fas fa-info-circle me-2"></i>Task Information</h6>
      <div class="row">
        <div class="col-md-6">
          <small><strong>Created:</strong> <?=$_SESSION["datatask"]["time"] ??"00:00"?></small>
        </div>
      </div>
    </div>

    <div class="text-center mb-4">
      <i class="fas fa-edit task-icon"></i>
      <h2 class="mb-0">Update Task</h2>
      <p class="text-muted">Modify the details below to update your task</p>
    </div>

    <form action="<?= $base ?>controllers/controller_update_task.php" method="post">
      <div class="mb-4">
        <label for="taskInput" class="form-label">
          <i class="fas fa-tasks me-2"></i>Task Description
        </label>
        <input type="text" class="form-control" id="taskInput" name="title"
          placeholder="Enter a clear and descriptive task..." maxlength="255"
          value="<?=$_SESSION["data"]["Task Description"]?? $_SESSION["datatask"]["title"] ?? "" ?>" />
        <div class="form-text">
          <i class="fas fa-info-circle me-1"></i>
          Describe what needs to be done clearly and concisely
        </div>
      </div>

      <div class="mb-4">
        <label for="taskPriority" class="form-label">
          <i class="fas fa-flag me-2"></i>Priority Level
        </label>
        <select class="form-control" name="priority" id="taskPriority">
          <option value="">Select priority level</option>
          <option value="high" <?= $_SESSION["datatask"]["is_completed"] == "high" ? "selected" : "" ?>>High Priority
          </option>
          <option value="medium" <?= $_SESSION["datatask"]["is_completed"] == "medium" ? "selected" : "" ?>>Medium Priority
          </option>
          <option value="low" <?= $_SESSION["datatask"]["is_completed"] == "low" ? "selected" : "" ?>>Low Priority</option>
        </select>
      </div>

      <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <a href="<?= $base ?>/index.php" class="btn btn-secondary me-md-2">
          <i class="fas fa-times me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save me-2"></i>Update Task
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Footer -->
<?php
require_once($_SERVER["DOCUMENT_ROOT"] . $base . "views/layout/header.php");
?>>