<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Management - Admin</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <span class="navbar-brand">Product Management</span>
        </div>
    </nav>

    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <span class="brand-text fw-light">Admin Panel</span>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column">

                    <li class="nav-item">
                        <?= $this->Html->link(
                            '<i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>',
                            ['prefix' => 'Admin', 'controller' => 'Dashboard', 'action' => 'index'],
                            ['class' => 'nav-link active', 'escape' => false]
                        ) ?>
                    </li>

                </ul>
            </nav>
        </div>

    </aside>

    <main class="app-main">

        <div class="app-content">
            <div class="container-fluid pt-3">

                <?= $this->Flash->render() ?>

                <?= $this->fetch('content') ?>

            </div>
        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"></script>

</body>
</html>
