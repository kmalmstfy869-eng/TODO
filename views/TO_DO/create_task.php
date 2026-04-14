<?PHP
session_start();
$base = "/332/TODO-template/";
require_once($_SERVER["DOCUMENT_ROOT"].$base. "views/layout/header.php");
require_once($_SERVER["DOCUMENT_ROOT"].$base."core/function.php");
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
        <li class="breadcrumb-item active" aria-current="page">Create Task</li>
      </ol>
    </nav>

    <div class="form-container">
      <div class="text-center mb-4">
        <i class="fas fa-plus-circle task-icon"></i>
        <h2 class="mb-0">Add New Task</h2>
        <p class="text-muted">Fill in the details below to create a new task</p>
      </div>

      <form action="<?=$base?>controllers/controller_craete_task.php" method="post">
        <div class="mb-4">
          <label for="taskInput" class="form-label">
            <i class="fas fa-tasks me-2"></i>Task Description
          </label>
          <input
            type="text"
            class="form-control"
            id="taskInput"
            name="title"
            placeholder="Enter a clear and descriptive task..."
            maxlength="255"
            value="<?=$_SESSION["data"]["Task Description"]??""?>"
          />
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
            <option value="high">High Priority</option>
            <option value="medium">Medium Priority</option>
            <option value="low">Low Priority</option>
          </select>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
          <a href="<?=$base?>/index.php" class="btn btn-secondary me-md-2">
            <i class="fas fa-times me-2"></i>Cancel
          </a>
          <button type="submit" class="btn btn-primary" >
            <i class="fas fa-plus me-2"></i>Add Task
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="row">
      <div class="copyright">
        <p class="mb-0">
          &copy; 2024 Eraasoft. All rights reserved. |
          Designed with <i class="fas fa-heart text-danger"></i> by Eraasoft Team
        </p>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Enable/disable submit button based on task input
    document.getElementById('taskInput').addEventListener('input', function() {
      const submitBtn = document.querySelector('button[type="submit"]');
      const taskInput = this.value.trim();

      if (taskInput.length > 0) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-plus me-2"></i>Add Task';
      } else {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-plus me-2"></i>Add Task';
      }
    });
  </script>
</body>
</html>
