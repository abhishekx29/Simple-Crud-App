<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CRUD Dashboard</title>

    <!-- Base stylesheet (your existing styles) -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Modern Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Header-specific modern styles -->
    </head>
<body>
    <div id="wrapper">
        <div class="app-shell">
            <header id="header">
                <div class="header-inner">
                    <div class="brand">
                        <div class="brand-mark">
                            <div class="brand-mark-inner">
                                CRUD
                            </div>
                        </div>
                        <div>
                            <div class="brand-text-main">CRUD Management</div>
                            <div class="brand-text-sub">Create · Read · Update · Delete</div>
                        </div>
                    </div>

                    <nav id="menu">
                        <ul>
                            <li>
                                <a href="index.php" class="nav-primary">
                                    <span class="bullet"></span>
                                    <span class="label">Home</span>
                                </a>
                            </li>
                            <li>
                                <a href="add.php">
                                    <span class="bullet"></span>
                                    <span class="label">Add</span>
                                </a>
                            </li>
                            <li>
                                <a href="update.php">
                                    <span class="bullet"></span>
                                    <span class="label">Update</span>
                                </a>
                            </li>
                            <li>
                                <a href="delete.php">
                                    <span class="bullet"></span>
                                    <span class="label">Delete</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </header>
        </div>
