<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION["brukerId"])) {
    header("Location: loggIn.php");
    die();
}

require_once 'database.php';

$feilmelding = '';



if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["slettBruker"])) {
    $brukerId = $_SESSION["brukerId"];
    
    // Start transaction for å sikre at alt eller ingenting slettes
    mysqli_begin_transaction($conn);
    
    try {
        // 1. Slett først alle brukerens oppskrifter
        $stmt1 = mysqli_prepare($conn, "DELETE FROM OPPSKRIFT1 WHERE BrukerId = ?");
        mysqli_stmt_bind_param($stmt1, "i", $brukerId);
        mysqli_stmt_execute($stmt1);
        mysqli_stmt_close($stmt1);
        
        // 2. Slett alle brukerens favoritter
        $stmt2 = mysqli_prepare($conn, "DELETE FROM FAVORITT WHERE BrukerId = ?");
        mysqli_stmt_bind_param($stmt2, "i", $brukerId);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);
        
        // 3. Slett brukeren selv
        $stmt3 = mysqli_prepare($conn, "DELETE FROM BRUKER1 WHERE BrukerId = ?");
        mysqli_stmt_bind_param($stmt3, "i", $brukerId);
        mysqli_stmt_execute($stmt3);
        mysqli_stmt_close($stmt3);
        
        // Commit alle endringer
        mysqli_commit($conn);
        
        // Logg ut og redirect
        session_destroy();
        header("Location: loggIn.php");
        die();
        
    } catch (Exception $e) {
        // Rollback hvis noe feiler
        mysqli_rollback($conn);
        error_log("Feil ved sletting av bruker: " . $e->getMessage());
        $feilmelding = "Det oppstod en feil ved sletting av brukeren.";
    }
}

require_once 'header.php';

// Bruker Session fordi vi skal ha dataen tilgjengelig
$brukerId = $_SESSION['brukerId'];
$brukernavn = $_SESSION['brukernavn'];
$epost = 'Laster...';

$sql = "SELECT Epost FROM BRUKER1 WHERE BrukerId = ?";
$stmt = mysqli_prepare($conn, $sql);

if($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $brukerId);
    
    if(mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        $user_data = mysqli_fetch_assoc($result);
        
        if ($user_data) {
            $epost = $user_data['Epost'];
        } else {
            $epost = 'Bruker ikke funnet';
        }
    } else {
        error_log("Databasefeil ved forberedelse av Epost-spørring: " . mysqli_error($conn));
        $epost = 'Feil ved henting av e-post';
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Min Profil - Bakedagbok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f7f3f0; 
            font-family: 'Quicksand', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .profile-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .profile-header {
            background: linear-gradient(135deg, #c7926b, #b38360);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 2rem;
            text-align: center;
        }
        .profile-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 4px solid #c7926b;
        }
        .btn-danger {
            background-color: #e74c3c;
            border-color: #e74c3c;
            border-radius: 25px;
            padding: 10px 25px;
        }
        .btn-danger:hover {
            background-color: #c0392b;
            border-color: #c0392b;
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }
        .info-item {
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }
        .info-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
<section class="container mt-5 flex-grow-1">

<section class="container mt-5 flex-grow-1">
    <?php if(!empty($feilmelding)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo htmlspecialchars($feilmelding); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Lukk"></button>
    </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card profile-card mb-4">
                <div class="profile-header">
                    <div class="profile-icon">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h2 class="mb-0">Min Profil</h2>
                    <p class="mb-0">Velkommen tilbake, <?php echo htmlspecialchars($brukernavn); ?>!</p>
                </div>
                
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h4 class="mb-3" style="color: #c7926b;"><i class="fas fa-info-circle me-2"></i>Brukerinformasjon</h4>
                        <div class="info-item">
                            <div class="row">
                                <div class="col-sm-4">
                                    <strong>Brukernavn</strong>
                                </div>
                                <div class="col-sm-8">
                                    <span class="text-muted"><?php echo htmlspecialchars($brukernavn); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="row">
                                <div class="col-sm-4">
                                    <strong>E-post</strong>
                                </div>
                                <div class="col-sm-8">
                                    <span class="text-muted"><?php echo htmlspecialchars($epost); ?></span>
                                </div>
                            </div>
                        </div>
    </div>
                    <div class="d-flex gap-2 flex-wrap"> 
                        <a href="bakedagbok.php" class="btn btn-outline-secondary" style="border-radius: 25px;">
                            <i class="fas fa-home me-2"></i>Hjem</a>
                        <button type="button" class="btn btn-danger ms-auto" data-bs-toggle="modal" data-bs-target="#slettBrukerModal">
                            <i class="fas fa-trash-alt me-2"></i>Slett bruker
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="slettBrukerModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Advarsel!</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Lukk"></button>
            </div>
            <div class="modal-body">
                <p>Du er i ferd med å slette brukeren din. Dette vil føre til:</p>
                <ul>
                    <li>Tap av alle dine favoritter</li>
                    <li>Tap av din konto</li>
                    <li>Denne handlingen ikke kan angres!</li>
                </ul>
                <p class="fw-bold mb-0">Er du helt sikker?</p>
            </div>
          
            <div class="modal-footer">
                <form action="" method="POST">
                <input type="hidden" name="slettBruker" value="">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Avbryt</button>
                <button type="submit" class="btn btn-danger">Ja, slett brukeren min</button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer class="bg-white mt-auto py-3">
    <div class="container text-center">
        <p>&copy; 2025 Bakedagbok. Alle rettigheter reservert.</p>
    </div>
</footer>

</body>
</html>