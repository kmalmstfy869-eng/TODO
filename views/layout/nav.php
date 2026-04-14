<?PHP $base = "/332/TODO-template/"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Todo List - Eraasoft</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="<?=$base?>assets/index.css">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="<?=$base?>assets/logo.png" alt="Eraasoft" width="40" height="32">
                Eraasoft
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?=$base?>/index.php">
                            <i class="fas fa-home me-2"></i>Dashboard
                        </a>
                    </li>
                </ul>

                <div class="d-flex">
                    <a href="<?=$base?>views/TO_DO/create_task.php" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create Task
                    </a>
                </div>
            </div>
        </div>
    </nav>