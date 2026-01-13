<?php
// PHP-logikk (Holdt intakt, uten databasekode)
require_once 'header.php';
require_once  'database.php';

// Variabel for å vise tilbakemelding (kan fylles med feilmelding/suksessmelding)
$tilbakemelding = ''; 

// Eksempel på PHP-logikk for POST (uten databasekall, kun for struktur)
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["sendLenke"]))
{
    // Her ville du normalt sjekket e-posten i databasen og sendt e-post med lenke.
    // Vi setter kun en melding for demonstrasjon av UI.
    // $tilbakemelding = "<div class='alert alert-success'>Hvis e-posten finnes, er en lenke sendt. Sjekk innboksen din.</div>";
    // ELLER:
    // $tilbakemelding = "<div class='alert alert-danger'>Vi fant ingen bruker med den e-postadressen.</div>";
}
?>

<!DOCTYPE hmtl>
<html lang="en">
<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Bakedagbok - Glemt Passord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 
    <style>
    body {
        background-color: #f7f3f0; 
        font-family: 'Quicksand', sans-serif;
    }
    .form-header { 
        text-align: center;
    }
    </style>
    </head>
<body>
<section class="vh-100">
    <div class="container-fluid h-custom">
        <div class="row d-flex justify-content-center align-items-center h-100">
            
            <div class="col-md-9 col-lg-6 col-xl-5">
                <img src="loggInn.jpg" class="img-fluid rounded shadow-lg" alt="Kake">
            </div>

            <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                <form action="glemtPass.php" method="post">
                
                    <?php echo $tilbakemelding; // Viser eventuell feil/suksessmelding her ?>

                    <h4 class="fw-bold mb-4 form-header">
                        Glemt passord?
                    </h4>
                    
                    <p class="mb-4 text-muted">
                        Skriv inn e-postadressen din og få en lenke, slik at du kan endre passordet ditt.
                    </p>

                    <div class="form-floating mb-4">
                        <input type="email" placeholder="Skriv gyldig e-postadresse" name="epost" class="form-control form-control-lg" required/>
                        <label>E-postadresse</label>
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" name="sendLenke" class="btn btn-warning btn-lg">
                            Send lenke
                        </button>
                    </div>
                    
                    <div class="text-center">
                        <a href="loggIn.php" class="fw-bold text-body">
                            <i class="fas fa-arrow-left me-1"></i> Tilbake
                        </a>
                    </div>
                        
                </form>
            </div>
            
        </div>
    </div>
</section>
</body>
</html>