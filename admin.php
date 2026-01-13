<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'header.php';

// Kritiske sjekker for admin-tilgang: Brukeren må være logget inn OG IsAdmin må være 1
$isAdmin = (isset($_SESSION["loggedIn"]) && $_SESSION["loggedIn"] == "yes" && isset($_SESSION["IsAdmin"]) && $_SESSION["IsAdmin"] == 1);

if (!$isAdmin) {
    // Hvis ikke administrator, send til hjemmesiden og avslutt
    header("Location: bakedagbok.php");
    die("Tilgang nektet.");
}

require_once 'database.php';

// Hent alle brukere for administrasjon
$brukere = [];
$sql = "SELECT BrukerId, Brukernavn, Epost, admin FROM BRUKER1 ORDER BY BrukerId ASC";
$result = mysqli_query($conn, $sql);
if ($result) {
    $brukere = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="utf-8"/>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .admin-section { border-left: 5px solid #c7926b; }
        body { background-color: #f7f3f0; font-family: 'Quicksand', sans-serif; }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <h1 class="text-center mb-5" style="color: #c7926b;"><i class="fas fa-user-shield me-2"></i> Administrator Panel</h1>
        
        <div class="alert alert-info">
            Velkommen, <?php echo htmlspecialchars($_SESSION["brukernavn"]); ?>. Du har administratorrettigheter.
        </div>

        <section class="mb-5 p-4 bg-white rounded shadow-sm admin-section">
            <h2 class="mb-4">Brukeradministrasjon</h2>
            
            <p class="text-muted">Her kan du administrere brukere.</p>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Brukernavn</th>
                        <th>E-post</th>
                        <th>Admin Status</th>
                        <th>Handling</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($brukere as $bruker): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($bruker['BrukerId']); ?></td>
                            <td><?php echo htmlspecialchars($bruker['Brukernavn']); ?></td>
                            <td><?php echo htmlspecialchars($bruker['Epost']); ?></td>
                            <td>
                                <?php if ($bruker['admin'] == 1): ?>
                                    <span class="badge bg-danger">Administrator</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Vanlig bruker</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger">Slett</button>
                                <button class="btn btn-sm btn-outline-secondary">Endre Admin</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
        
        </div>

    <footer class="bg-white py-3 mt-auto">
        <div class="container text-center">
            <p>&copy; 2025 Bakedagbok. Alle rettigheter reservert.</p>
        </div>
    </footer>
</body>
</html>