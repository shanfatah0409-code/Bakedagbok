<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

$LoggedIn = (isset($_SESSION["loggedIn"]) && $_SESSION["loggedIn"] === "yes");
$brukerNavn = $LoggedIn ? htmlspecialchars($_SESSION["brukernavn"]) : '';
$brukerId = $LoggedIn ? $_SESSION["brukerId"] : '';

require_once 'header.php';
require_once 'database.php';

// Hent favoritter
$favorittOppskrifter = [];
if ($LoggedIn && !empty($brukerId)) {
    $sql = "SELECT OppskriftTittel FROM FAVORITT WHERE BrukerId = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $brukerId);
    
    if(mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($result)) {
            $favorittOppskrifter[] = $row['OppskriftTittel'];
        }
    }
    mysqli_stmt_close($stmt);
}

// Håndter favoritt-toggling - denne må komme FØR noe HTML output!
if ($LoggedIn && isset($_POST['action']) && $_POST['action'] === 'toggle_favoritt') {
    $oppskriftTittel = mysqli_real_escape_string($conn, $_POST['oppskrift_tittel']);
    
    // Sjekk om allerede favoritt
    $sql = "SELECT * FROM FAVORITT WHERE BrukerId = ? AND OppskriftTittel = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is", $brukerId, $oppskriftTittel);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        // Fjern fra favoritter
        $sql = "DELETE FROM FAVORITT WHERE BrukerId = ? AND OppskriftTittel = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "is", $brukerId, $oppskriftTittel);
        if (mysqli_stmt_execute($stmt)) {
            echo 'removed';
        } else {
            echo 'error';
        }
    } else {
        // Legg til i favoritter
        $oppskriftBeskrivelse = mysqli_real_escape_string($conn, $_POST['oppskrift_beskrivelse']);
        $bildeNavn = mysqli_real_escape_string($conn, $_POST['bilde_navn']);
        $tidInfo = mysqli_real_escape_string($conn, $_POST['tid_info']);
        
        $sql = "INSERT INTO FAVORITT (BrukerId, OppskriftTittel, OppskriftBeskrivelse, BildeNavn, TidInfo) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "issss", $brukerId, $oppskriftTittel, $oppskriftBeskrivelse, $bildeNavn, $tidInfo);
        if (mysqli_stmt_execute($stmt)) {
            echo 'added';
        } else {
            echo 'error';
        }
    }
    mysqli_stmt_close($stmt);
    exit; // Viktig: stopp videre output
}
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="utf-8"/>
    <title>Bakedagbok</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f7f3f0;
            font-family: 'Quicksand', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        #parallax-container {
            height: 100vh;
            width: 100%;
            position: relative;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-color: #f0f0f0;
            transition: background-image 1s ease-in-out;
        }
        
        .parallax-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            text-align: center;
        }
        
        .parallax-content h1 {
            font-size: 3em;
            margin-bottom: 20px;
        }
        
        .scroll-button {
            margin-top: 30px;
            padding: 12px 30px;
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
            border-radius: 30px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
        }
        
        .scroll-button:hover {
            background-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
        
        #content-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
        }
        
        .content-box {
            max-width: 800px;
            text-align: center;
        }

        .seksjon-tittel {
            font-size: 2.5em;
            margin-bottom: 50px;
            color: #333;
        }

        .oppskrifter-container {
            display: flex;
            justify-content: center;
            gap: 50px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .oppskrift-boks {
            text-align: center;
            width: 300px;
        }

        .bilde-container {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
        }

        .oppskrift-bilde {
            width: 200px;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .hjerte-knapp {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.2em;
        }
        
        .hjerte-knapp:hover {
            background: white;
            transform: scale(1.1);
        }
        
        .hjerte-knapp.likt {
            color: #e74c3c;
        }
        
        .hjerte-knapp.ikke-likt {
            color: #666;
        }

        .oppskrift-info {
            padding: 0 10px;
        }
        
        .oppskrift-tittel {
            font-size: 1.4em;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }
        
        .oppskrift-beskrivelse {
            color: #666;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .tid-info {
            font-weight: bold;
            color: #333;
        }

        .tekst-under {
            max-width: 800px;
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .login-melding {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
            color: #856404;
        }

        footer {
            margin-top: auto;
        }
    </style>
</head>
<body>
    <div id="parallax-container">
        <div class="parallax-content">
            <h1>Velkommen til Bakedagbok</h1>
            <button class="scroll-button" onclick="scrollToContent()">
                Finn din neste favoritt ↓
            </button>
        </div>
    </div>

    <div id="content-section">
        <div class="content-box">
            <h2 class="seksjon-tittel">Søte alternativer</h2>

            <?php if (!$LoggedIn): ?>
            <div class="login-melding">
                <p><strong>💡 Tips:</strong> Logg inn for å kunne lagre favoritt-oppskrifter i din bakedagbok!</p>
                <a href="loggIn.php" class="btn btn-warning">Logg inn her</a>
            </div>
            <?php endif; ?>

            <div class="oppskrifter-container">
                <div class="oppskrift-boks">
                    <div class="bilde-container">
                        <img src="forside4.jpg" alt="Flerlags sjokoladekake" class="oppskrift-bilde">
                        <?php
                        $erFavoritt1 = in_array('Sjokoladekake', $favorittOppskrifter);
                        $hjerteKlasse1 = $erFavoritt1 ? 'hjerte-knapp likt' : 'hjerte-knapp ikke-likt';
                        $hjerteIkon1 = $erFavoritt1 ? 'fas fa-heart' : 'far fa-heart';
                        
                        if ($LoggedIn): ?>
                            <button class="<?php echo $hjerteKlasse1; ?>" 
                                onclick="toggleFavoritt(this, 'Sjokoladekake', 'En deilig kremet sjokoladekake Perfekt til en hyggelig kveld med venner og familie', 'forside4.jpg', '1.5 timer')">
                                <i class="<?php echo $hjerteIkon1; ?>"></i>
                            </button>
                        <?php else: ?>
                            <button class="hjerte-knapp ikke-likt" onclick="visLoginMelding()">
                                <i class="far fa-heart"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                    <div class="oppskrift-info">
                        <h3 class="oppskrift-tittel">Sjokoladekake</h3>
                        <p class="oppskrift-beskrivelse">
                            En deilig kremet sjokoladekake
                            Perfekt til en hyggelig kveld med venner og familie
                        </p>
                        <p class="tid-info">⏱️ Tid: 1.5 timer</p>
                    </div>
                </div>

                <div class="oppskrift-boks">
                    <div class="bilde-container">
                        <img src="forside2.jpg" alt="Blåbær muffins" class="oppskrift-bilde">
                        <?php
                        $erFavoritt2 = in_array('Blåbær muffins m/krem', $favorittOppskrifter);
                        $hjerteKlasse2 = $erFavoritt2 ? 'hjerte-knapp likt' : 'hjerte-knapp ikke-likt';
                        $hjerteIkon2 = $erFavoritt2 ? 'fas fa-heart' : 'far fa-heart';
                        
                        if ($LoggedIn): ?>
                            <button class="<?php echo $hjerteKlasse2; ?>" 
                                onclick="toggleFavoritt(this, 'Blåbær muffins m/krem', 'Søt og fyldig muffins med hjemmelaget krem', 'forside2.jpg', '1 time')">
                                <i class="<?php echo $hjerteIkon2; ?>"></i>
                            </button>
                        <?php else: ?>
                            <button class="hjerte-knapp ikke-likt" onclick="visLoginMelding()">
                                <i class="far fa-heart"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                    <div class="oppskrift-info">
                        <h3 class="oppskrift-tittel">Blåbær muffins m/krem</h3>
                        <p class="oppskrift-beskrivelse">
                            Søt og fyldig muffins med hjemmelaget krem 
                        </p>
                        <p class="tid-info">⏱️ Tid: 1 time</p>
                    </div>
                </div>
            </div>

            <div class="oppskrifter-container">
                <div class="oppskrift-boks">
                    <div class="bilde-container">
                        <img src="forside3.png" alt="Tarte" class="oppskrift-bilde">
                        <?php
                        $erFavoritt3 = in_array('Tarte med pistasjfyll', $favorittOppskrifter);
                        $hjerteKlasse3 = $erFavoritt3 ? 'hjerte-knapp likt' : 'hjerte-knapp ikke-likt';
                        $hjerteIkon3 = $erFavoritt3 ? 'fas fa-heart' : 'far fa-heart';
                        
                        if ($LoggedIn): ?>
                            <button class="<?php echo $hjerteKlasse3; ?>" 
                                onclick="toggleFavoritt(this, 'Tarte med pistasjfyll', 'Tarte med hjemmelaget pistasjfyll toppet med friske bringebær', 'forside3.png', '4 timer')">
                                <i class="<?php echo $hjerteIkon3; ?>"></i>
                            </button>
                        <?php else: ?>
                            <button class="hjerte-knapp ikke-likt" onclick="visLoginMelding()">
                                <i class="far fa-heart"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                    <div class="oppskrift-info">
                        <h3 class="oppskrift-tittel">Tarte med pistasjfyll</h3>
                        <p class="oppskrift-beskrivelse">
                            Tarte med hjemmelaget pistasjfyll toppet med friske bringebær
                        </p>
                        <p class="tid-info">⏱️ Tid: 4 timer</p>
                    </div>
                </div>
            </div>

            <div class="tekst-under">
                <h3>Om våre søte bakevarer</h3>
                <p>
                    Alle disse deilige bakeverkene er perfekte til forskjellige anledninger. 
                    Oppskriftene er garantert til å imponere!
                </p>
                <p>
                    <?php if ($LoggedIn): ?>
                        <strong>Trykk på hjerte-ikonet over bildene for å lagre oppskriftene i din personlige bakedagbok.</strong>
                    <?php else: ?>
                        <strong><a href="loggIn.php">Logg inn</a> for å kunne lagre favoritt-oppskrifter!</strong>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>

    <script>
        const images = [
            "forside.jpg",
            "forside2.jpg", 
            "forside3.png",
            "forside4.jpg"
        ];

        let currentIndex = 0;
        const container = document.getElementById("parallax-container");

        function changeBackground() {
            if (images.length === 0) return;
            
            const nextImage = images[currentIndex];
            container.style.backgroundImage = `url("${nextImage}")`;
            currentIndex = (currentIndex + 1) % images.length;
        }

        function scrollToContent() {
            const contentSection = document.getElementById("content-section");
            contentSection.scrollIntoView({ 
                behavior: "smooth",
                block: "start"
            });
        }

        function toggleFavoritt(knapp, tittel, beskrivelse, bilde, tid) {
            if (!confirm("Vil du endre favorittstatus for " + tittel + "?")) {
                return;
            }
        
            const formData = new FormData();
            formData.append("action", "toggle_favoritt");
            formData.append("oppskrift_tittel", tittel);
            formData.append("oppskrift_beskrivelse", beskrivelse);
            formData.append("bilde_navn", bilde);
            formData.append("tid_info", tid);

            fetch("bakedagbok.php", {
                method: "POST",
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.text();
            })
            .then(result => {
                console.log('Server response:', result); // For debugging
                
                const icon = knapp.querySelector('i');
                if (result === 'added') {
                    // Lagt til i favoritter
                    icon.className = 'fas fa-heart';
                    knapp.className = 'hjerte-knapp likt';
                    alert('✓ ' + tittel + ' er lagt til i favoritter!');
                } else if (result === 'removed') {
                    // Fjernet fra favoritter
                    icon.className = 'far fa-heart';
                    knapp.className = 'hjerte-knapp ikke-likt';
                    alert('✗ ' + tittel + ' er fjernet fra favoritter!');
                } else {
                    alert('Noe gikk galt. Vennligst prøv igjen.');
                }
            })
            .catch(error => {
                console.error("Error:", error);
                alert('Noe gikk galt. Vennligst prøv igjen.');
            });
        }

        function visLoginMelding() {
            alert("Logg inn for å lagre dine favoritter!");
            // RETTET: Endret loggIn.php til loggInn.php
            window.location.href = "loggIn.php";
        }

        function startKarusell() {
            if (images.length > 0) {
                changeBackground();
                setInterval(changeBackground, 5000);
            }
        }

        // Start karusell når siden er lastet
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', startKarusell);
        } else {
            startKarusell();
        }
    </script>

    <footer class="bg-white mt-auto py-3">
        <div class="container text-center">
            <p>&copy; 2025 Bakedagbok. Alle rettigheter reservert.</p>
        </div>
    </footer>
</body>
</html>