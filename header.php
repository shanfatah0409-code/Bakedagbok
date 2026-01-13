<?php
if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" name="viewport"/>
    <title>Bakedagbok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
        }
    </style>
</head>

<body>
    <header class="mb-3">
        <nav class="navbar bg-body-tertiary" style="min-height: 100px;">
            <div class="container-fluid justify-content-center">
                <span class="navbar-brand mb-0 h1" style="font-family: Quicksand, sans-serif;">Bakedagbok: Hold oversikt over baksten!</span>
            </div>
        </nav>

        <nav class="navbar navbar-expand-lg navbar-light bg-light p-0">
            <div class="container-fluid">

                <ul class="navbar-nav w-100">
                    <li class="nav-item">
                        <a class="nav-link" href="bakedagbok.php">Hjem</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="popOppskrift.php">Populære oppskrifter</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kontakt.php">Kontaktinformasjon</a>
                    </li>

                   

                    <?php if(isset($_SESSION["loggedIn"]) && $_SESSION["loggedIn"] == true):?>
                    
                    <?php if(isset($_SESSION["IsAdmin"]) && $_SESSION["IsAdmin"] == 1): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php" style="color: #c7926b; font-weight: bold;">
                            Admin Panel
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item ms-auto dropdown">
                        <button class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Velkommen, <?php echo htmlspecialchars($_SESSION["brukernavn"]); ?>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="bruker_bakedagbok.php">Min bakedagbok</a></li>
                            <li><a class="dropdown-item" href="profil.php">Profil</a></li>
                            <li><a class="dropdown-item" href="loggUt.php">Logg ut</a></li>
                        </ul>
                    </li>

                    <?php else: ?>

                    <li class="nav-item ms-auto">
                        <a class="nav-link" href="loggIn.php">Logg inn</a>
                    </li>
                     <?php endif; ?>
                </ul>
            </div>
        </nav>
    </header>
</body>
</html>