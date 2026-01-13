<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once "header.php";
$LoggedIn = (isset($_SESSION["loggedIn"]) && $_SESSION["loggedIn"] == true);

require_once "database.php";

?>

<!DOCTYPE hmtl>
<html lang="en">
<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Min Profil - Bakedagbok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .container {
            flex: 1;
        }
        .themed-btn-primary {
            background-color: #c7926b; 
            border-color: #c7926b;
            color: white;
        }
        .themed-btn-primary:hover {
            background-color: #b38360;
            border-color: #b38360;
            color: white;
        }
        .favoritt-kort {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .favoritt-kort:hover {
            transform: translateY(-5px);
        }
        .oppskrift-kort {
            border-left: 4px solid #c7926b;
            cursor: pointer;
        }
        .ingrediens-liste {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
        }
        .ingrediens-item {
            padding: 5px 0;
            border-bottom: 1px solid #dee2e6;
        }
        .ingrediens-item:last-child {
            border-bottom: none;
        }
        footer {
            margin-top: auto;
            width: 100%;
        }
        .ingrediens-rad {
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        .ingrediens-rad:last-child {
            border-bottom: none;
        }
        /* START FIX FOR HEADER DROPDOWN PROBLEM */
        /* Dette setter header/navbar over annet innhold for å tillate klikk på dropdowns */
        header, .navbar, .fixed-top {
            z-index: 1050 !important;
        }
        /* SLUTT FIX FOR HEADER DROPDOWN PROBLEM */
    </style>    
</head>

<body>
    <div class="container mt-5">
    
    <section id="mine-oppskrifter" class="mb-5 p-4 bg-white rounded shadow-sm">
        <h2 class="mb-4 text-center" style="color: #c7926b;"><i class="fas fa-utensils"></i> Mine Oppskrifter</h2>
        
        <?php 
        if ($LoggedIn) {
            $brukerId = $_SESSION["brukerId"];

            // Hent brukerens egne oppskrifter
            $sql = "SELECT OppskriftId, Tittel, Fremgangsmåte, OppskriftBilde, TotalTidMin FROM OPPSKRIFT1 WHERE BrukerId = ? ORDER BY OppskriftId DESC";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "i", $brukerId); // KORRIGERT: BrukerId skal bindes som 'i' (integer) eller 's' (string) avhengig av databasetype, bruker 'i' som er mest vanlig for ID.
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
                
            if (mysqli_num_rows($result) > 0) {
                echo '<div class="row">';
                while ($row = mysqli_fetch_assoc($result)) {
                    // KORRIGERT: Bruk OppskriftBilde som kolonnenavn
                    $bildeUrl = !empty($row['OppskriftBilde']) ? $row['OppskriftBilde'] : 'placeholder-image.jpg';
                    echo '<div class="col-md-6 mb-4">
                        <div class="card h-100 favoritt-kort oppskrift-kort" onclick="visOppskrift(' . $row['OppskriftId'] . ')">
                        <img src="' . htmlspecialchars($bildeUrl) . '" class="card-img-top" 
                        alt="' . htmlspecialchars($row['Tittel']) . '" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                            <h5 class="card-title">' . htmlspecialchars($row['Tittel']) . '</h5>
                            <p class="card-text">' . htmlspecialchars(substr($row['Fremgangsmåte'], 0, 100)) . '...</p>
                            <p class="text-muted"><small>⏱️ ' . ($row['TotalTidMin'] ? htmlspecialchars($row['TotalTidMin']) . ' minutter' : 'Ikke angitt') . '</small></p>
                            </div>
                        </div>
                    </div>';
                }
                echo '</div>';
                mysqli_stmt_close($stmt);
            } else {
                echo '<p class="lead text-center text-muted">Du har ikke laget noen egne oppskrifter enda. Lag din første oppskrift nedenfor!</p>';
            }
        } else {
            echo '<div class="alert alert-warning text-center">
                    Du må <a href="loggInn.php" class="alert-link">logge inn</a> for å se dine oppskrifter.
                  </div>';
        }
        ?>
    </section>

    <hr class="my-5">

    <section id="favoritter" class="mb-5 p-4 bg-white rounded shadow-sm">
    <h2 class="mb-4 text-center" style="color: #c7926b;"><i class="fas fa-heart"></i> Mine Favorittoppskrifter</h2>
        
    <?php 
    if ($LoggedIn) {
        $brukerId = $_SESSION["brukerId"];

        $sql = "SELECT OppskriftTittel, OppskriftBeskrivelse, BildeNavn, TidInfo FROM FAVORITT WHERE BrukerId = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $brukerId); // KORRIGERT: BrukerId skal bindes som 'i'
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
            
        if (mysqli_num_rows($result) > 0) {
            echo '<div class="row">';
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="col-md-6 mb-4">
                    <div class="card h-100 favoritt-kort">
                    <img src="' . htmlspecialchars($row['BildeNavn']) . '" class="card-img-top" 
                    alt="' . htmlspecialchars($row['OppskriftTittel']) . '" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                        <h5 class="card-title">' . htmlspecialchars($row['OppskriftTittel']) . '</h5>
                        <p class="card-text">' . htmlspecialchars($row['OppskriftBeskrivelse']) . '</p>
                        <p class="text-muted"><small>⏱️ ' . htmlspecialchars($row['TidInfo']) . '</small></p>
                        </div>
                    </div>
                </div>';
                }
                echo '</div>';
                mysqli_stmt_close($stmt);
        } else {
            echo '<p class="lead text-center text-muted">Ingen favoritter lagt til ... enda. Start din samling!</p>';
            }
        } else {
            echo '<div class="alert alert-warning text-center">
                    Du må <a href="loggInn.php" class="alert-link">logge inn</a> for å se dine lagrede favoritter.
                  </div>';
        }
        ?>
    </section>

    <hr class="my-5">

    <section id="ny-oppskrift" class="p-4 bg-white rounded shadow-sm">
        <h2 class="mb-4 text-center" style="color: #4a4a4a;"><i class="fas fa-plus-circle"></i> Legg til ny oppskrift</h2>
        
   <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tittel'])) {
        $tittel = $_POST['tittel'];
        $fremgangsmate = $_POST['fremgangsmåte'];
        $totalTid = isset($_POST['totalTidMin']) ? $_POST['totalTidMin'] : NULL;
        $ovnTemp = isset($_POST['totalGraderOvn']) ? $_POST['totalGraderOvn'] : NULL;
        $totalTidOvn = isset($_POST['ovnTidMin']) ? $_POST['ovnTidMin'] : NULL;
        $bildeUrl = isset($_POST['bildeUrl']) ? $_POST['bildeUrl'] : NULL;
        
        // Get the logged-in user's ID
        $brukerId = $_SESSION["brukerId"];
        
        // 1. Insert into OPPSKRIFT1 with correct column names including BrukerId
        $sql1 = "INSERT INTO OPPSKRIFT1 (Tittel, Fremgangsmåte, TotalTidMin, OvnTempCelsius, OvnTidMin, BrukerId, OppskriftBilde) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt1 = mysqli_prepare($conn, $sql1);
        mysqli_stmt_bind_param($stmt1, "ssiiiis", $tittel, $fremgangsmate, $totalTid, $ovnTemp, $totalTidOvn, $brukerId, $bildeUrl);
        mysqli_stmt_execute($stmt1);
        $oppskriftId = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt1);
    
        // 2. Process ingredients with separate fields
        $ingrediensNavn = $_POST['ingrediensNavn'];
        $ingrediensMengde = $_POST['ingrediensMengde'];
        $ingrediensEnhet = $_POST['ingrediensEnhet'];
        
        for($i = 0; $i < count($ingrediensNavn); $i++) {
            $navn = trim($ingrediensNavn[$i]);
            $mengde = trim($ingrediensMengde[$i]);
            $enhet = trim($ingrediensEnhet[$i]);
            
            if(!empty($navn)) {
                // KORRIGERT: Sjekk om ingrediensen allerede finnes for å unngå duplikater
                $sql_check = "SELECT IngrediensId FROM INGREDIENS1 WHERE Navn = ?";
                $stmt_check = mysqli_prepare($conn, $sql_check);
                mysqli_stmt_bind_param($stmt_check, "s", $navn);
                mysqli_stmt_execute($stmt_check);
                $result_check = mysqli_stmt_get_result($stmt_check);
                $row_check = mysqli_fetch_assoc($result_check);
                mysqli_stmt_close($stmt_check);
                
                if ($row_check) {
                    $ingrediensId = $row_check['IngrediensId'];
                } else {
                    // Sett inn ny ingrediens i INGREDIENS1
                    $sql2 = "INSERT INTO INGREDIENS1 (Navn) VALUES (?)";
                    $stmt2 = mysqli_prepare($conn, $sql2);
                    mysqli_stmt_bind_param($stmt2, "s", $navn);
                    mysqli_stmt_execute($stmt2);
                    $ingrediensId = mysqli_insert_id($conn);
                    mysqli_stmt_close($stmt2);
                }
        
                // Insert into OPPSKRIFTINGREDIENS with mengde and enhet
                $sql3 = "INSERT INTO OPPSKRIFTINGREDIENS (OppskriftId, IngrediensId, Mengde, Enhet) VALUES (?, ?, ?, ?)";
                $stmt3 = mysqli_prepare($conn, $sql3);
                mysqli_stmt_bind_param($stmt3, "iiss", $oppskriftId, $ingrediensId, $mengde, $enhet);
                mysqli_stmt_execute($stmt3);
                mysqli_stmt_close($stmt3);
            }
        }
    
        echo "<div class='alert alert-success'>Oppskrift lagret! Den vil nå vises i 'Mine Oppskrifter' seksjonen.</div>";
        
        // Refresh the page to show the new recipe
        echo '<script>setTimeout(function(){ window.location.href = "bruker_bakedagbok.php"; }, 2000);</script>';
    }
    ?>

        <form action="bruker_bakedagbok.php" method="POST">
            
            <fieldset class="mb-4 p-3 border rounded">
                <legend class="float-none w-auto px-2 fs-5">Generell informasjon</legend>
                <div class="mb-3">
                    <label for="tittel" class="form-label">Tittel på oppskriften:</label>
                    <input type="text" name="tittel" id="tittel" class="form-control" placeholder="F.eks. Saftige sjokoladekjeks" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Ingredienser:</label>
                    <div id="ingrediens-container">
                        <div class="ingrediens-rad row g-3 mb-3">
                            <div class="col-md-4">
                                <input type="text" name="ingrediensNavn[]" class="form-control" placeholder="Navn på ingrediens" required>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="ingrediensMengde[]" class="form-control" placeholder="Mengde">
                            </div>
                            <div class="col-md-3">
                                <select name="ingrediensEnhet[]" class="form-select">
                                    <option value="">Velg enhet</option>
                                    <option value="stk">stk</option>
                                    <option value="gram">gram</option>
                                    <option value="kg">kg</option>
                                    <option value="ml">ml</option>
                                    <option value="dl">dl</option>
                                    <option value="l">l</option>
                                    <option value="ts">ts</option>
                                    <option value="ss">ss</option>
                                    <option value="klype">klype</option>
                                    <option value="beger">beger</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="fjernIngrediens(this)"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-sm mt-2" onclick="leggTilIngrediens()">
                        <i class="fas fa-plus"></i> Legg til flere ingredienser
                    </button>
                </div>
                
                <div class="mb-3">
                    <label for="fremgangsmåte" class="form-label">Fremgangsmåte/Instruksjoner:</label>
                    <textarea name="fremgangsmåte" id="fremgangsmåte" class="form-control" rows="5" placeholder="Beskriv steg for steg..." required></textarea>
                </div>
            </fieldset>

            <fieldset class="mb-4 p-3 border rounded">
                <legend class="float-none w-auto px-2 fs-5">Bake- og Tidsparametere</legend>
                
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label for="totalTidMin" class="form-label">Total forberedelsestid:</label>
                        <div class="input-group">
                            <input type="number" name="totalTidMin" id="totalTidMin" class="form-control" min="0" placeholder="0">
                            <span class="input-group-text">minutter</span>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="totalGraderOvn" class="form-label">Ovnstemperatur:</label>
                        <div class="input-group">
                            <input type="number" name="totalGraderOvn" id="totalGraderOvn" class="form-control" min="0" placeholder="180">
                            <span class="input-group-text">&deg;C</span>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="ovnTidMin" class="form-label">Steketid i ovn:</label>
                        <div class="input-group">
                            <input type="number" name="ovnTidMin" id="ovnTidMin" class="form-control" min="0" placeholder="30">
                            <span class="input-group-text">minutter</span>
                        </div>
                    </div>
                </div>
            </fieldset>

            <fieldset class="mb-4 p-3 border rounded">
                <legend class="float-none w-auto px-2 fs-5">Bilde (Valgfritt)</legend>
                <div class="mb-3">
                    <label for="bildeUrl" class="form-label">Lim inn bilde-URL:</label>
                    <input type="url" name="bildeUrl" id="bildeUrl" class="form-control" placeholder="https://eksempel.com/bilde.jpg" oninput="previewImage(this.value)">
                    <div class="form-text">Lim inn en direkte lenke til et bilde fra internett</div>
                </div>
                <div class="mt-3 text-center">
                    <img id="output" width="200" class="img-fluid rounded shadow-sm" alt="Forhåndsvisning av bilde" style="max-height: 200px; display: none;"/>
                </div>
            </fieldset>

            <div class="d-grid gap-2">
                <button type="submit" class="btn themed-btn-primary btn-lg"><i class="fas fa-save me-2"></i> Lagre oppskrift</button>
            </div>
            
        </form>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function previewImage(url) {
    var output = document.getElementById('output');
    if (url) {
        output.style.display = 'block';
        output.src = url;
    } else {
        output.style.display = 'none';
        output.src = '';
    }
}

function leggTilIngrediens() {
    const container = document.getElementById('ingrediens-container');
    const newRow = document.createElement('div');
    newRow.className = 'ingrediens-rad row g-3 mb-3';
    newRow.innerHTML = `
        <div class="col-md-4">
            <input type="text" name="ingrediensNavn[]" class="form-control" placeholder="Navn på ingrediens" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="ingrediensMengde[]" class="form-control" placeholder="Mengde">
        </div>
        <div class="col-md-3">
            <select name="ingrediensEnhet[]" class="form-select">
                <option value="">Velg enhet</option>
                <option value="stk">stk</option>
                <option value="gram">gram</option>
                <option value="kg">kg</option>
                <option value="ml">ml</option>
                <option value="dl">dl</option>
                <option value="l">l</option>
                <option value="ts">ts</option>
                <option value="ss">ss</option>
                <option value="klype">klype</option>
                <option value="beger">beger</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="fjernIngrediens(this)"><i class="fas fa-trash"></i></button>
        </div>
    `;
    container.appendChild(newRow);
}

function visOppskrift(oppskriftId) {
    // Redirect to a detail page or show modal with the recipe details
    window.location.href = 'vis_oppskrift.php?id=' + oppskriftId;
}

// KORRIGERT: Lagt til manglende funksjon for å fjerne ingrediens-rader
function fjernIngrediens(button) {
    const row = button.closest('.ingrediens-rad');
    // Fjerner kun hvis det er mer enn én rad igjen
    if (document.querySelectorAll('#ingrediens-container .ingrediens-rad').length > 1) {
        row.remove();
    }
}
</script>
        
    <footer class="bg-white py-3 mt-5">
    <div class="container text-center">
        <p>&copy; 2025 Bakedagbok. Alle rettigheter reservert.</p>
    </div>
    </footer>
    </body>
</html>