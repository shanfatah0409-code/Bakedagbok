<?php
if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}

require_once "header.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Kontakt - Bakedagbok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f7f3f0; 
            font-family: 'Quicksand', sans-serif;
        }
        .container-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .contact-section {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            max-width: 800px;
            width: 100%;
            margin: 20px;
        }
        footer {
            margin-top: auto;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container-wrapper">
        <div class="contact-section">
            <h2 class="mb-4 text-center" style="color: #c7926b;">
                <i class="fas fa-envelope me-2"></i>Kontakt meg!
            </h2>
            <p class="lead text-center mb-4">
                Har du spørsmål, forslag eller ønsker om samarbeid? Jeg hører gjerne fra deg!
            </p>
            
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="contact-info">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-envelope fa-lg me-3" style="color: #c7926b;"></i>
                            <div>
                                <strong>E-post</strong>
                                <p class="mb-0">Shanfatah.0409@gmail.com</p>
                            </div>
                        </div>
                        
                        <div class="mt-4 p-3 bg-light rounded">
                            <p class="mb-2">
                                <i class="fas fa-lightbulb me-2" style="color: #c7926b;"></i>
                                <strong>Nettsiden er stadig under utvikling</strong>
                            </p>
                            <p class="mb-0">
                                Dersom du har noen ønsker eller tips, send dem gjerne min vei. 
                                Alle tilbakemeldinger settes stor pris på!
                            </p>
                        </div>
                        
                        <div class="text-center mt-4">
                            <p class="mb-0" style="color: #c7926b; font-style: italic;">
                                <i class="fas fa-heart me-1"></i>
                                Ha en smakfull dag videre!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white py-3">
        <div class="container text-center">
            <p>&copy; 2025 Bakedagbok. Alle rettigheter reservert.</p>
        </div>
    </footer>

</body>
</html>