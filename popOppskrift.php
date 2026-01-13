<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}


require_once 'database.php';

// SQL query for Top 10 mest favoriserte oppskrifter
$sql = "SELECT OppskriftTittel, OppskriftBeskrivelse, BildeNavn, TidInfo, COUNT(OppskriftTittel) as AntallFavoritter
        FROM FAVORITT
        GROUP BY OppskriftTittel, OppskriftBeskrivelse, BildeNavn, TidInfo
        ORDER BY AntallFavoritter DESC
        LIMIT 10";

$result = mysqli_query($conn, $sql);
$top10 = mysqli_fetch_all($result, MYSQLI_ASSOC);
// Antatt at du legger til HTML for å vise denne listen her.
require_once 'header.php';
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="utf-8"/>
    <title>Topp 10 Populære Oppskrifter</title>
    <link  rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
         body {
            background-color: #f7f3f0; 
            font-family: 'Quicksand', sans-serif;
        }
        .recipe-card { border-left: 5px solid #c7926b; transition: transform 0.2s; }
        .recipe-card:hover { transform: translateY(-3px); box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .rank-badge { position: absolute; top: 10px; left: 10px; background-color: #c7926b; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold; z-index: 10; }
   
   </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <h1 class="text-center mb-5" style="color: #c7926b;"><i class="fas fa-trophy me-2"></i> Topp 10 Populære Oppskrifter</h1>
        
        <div class="row">
            <?php $rank = 1; foreach ($top10 as $oppskrift): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 recipe-card">
                        <span class="rank-badge">#<?php echo $rank++; ?></span>
                        <img src="<?php echo htmlspecialchars($oppskrift['BildeNavn']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($oppskrift['OppskriftTittel']); ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($oppskrift['OppskriftTittel']); ?></h5>
                            <p class="mb-0"><strong><i class="fas fa-heart" style="color: #e74c3c;"></i> Favoritter:</strong> <?php echo $oppskrift['AntallFavoritter']; ?></p>
                            </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>