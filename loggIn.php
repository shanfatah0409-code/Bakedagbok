<?php
if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}

if(isset($_SESSION["loggedIn"]) && $_SESSION["loggedIn"] === true)
{
    header("Location: bakedagbok.php");
    die();
}

require_once 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Bakedagbok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-color: #f7f3f0; 
            font-family: 'Quicksand', sans-serif;
        }
    </style>
</head>

<body>
<section class="vh-100">
    <div class="container-fluid h-custom">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-md-9 col-lg-6 col-xl-5">
                <img src="loggInn.jpg" class="img-fluid" alt="Kake">

            </div>

            <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
            <?php
            if(isset($_POST["loggInn"]))
            {
                //Bruker Post fordi vi skal få inn data
                $loggInn_input = $_POST["epost"];
                $passord = $_POST["passord"];
                require_once 'database.php';
                // VIKTIG: Sikre at 'admin' kolonnen hentes her!
                $sql = "SELECT *, admin FROM BRUKER1 WHERE Epost = '$loggInn_input' OR BrukerNavn = '$loggInn_input'";
                $result = mysqli_query($conn, $sql);
                $user = mysqli_fetch_array($result, MYSQLI_ASSOC);
                if($user)
                {
                    // Passord-kolonnen din heter "Passord", ikke "PassordHash"
                    if(password_verify($passord, $user["Passord"]))
                    {
                        
                        $_SESSION["loggedIn"] = "yes";
                        $_SESSION["brukernavn"] = $user["BrukerNavn"];
                        $_SESSION["brukerId"] = $user["BrukerId"];
                        
                        // NYTT: Lagrer administratorstatus i sesjonen
                        // Antar at 'admin' er 1 for admin og 0 for vanlig bruker
                        $_SESSION["IsAdmin"] = $user["admin"]; 
                        
                        header("Location: bakedagbok.php");
                        die();;
                    }else
                    {
                        echo "<div class='alert alert-danger'>Passord er feil!</div>";
                    }
                }else
                {
                    echo "<div class='alert alert-danger'>Ugyldig epost eller brukernavn</div>";
                }
            }
            ?>
                <form action="loggIn.php" method="post">

                    <p class="fw-normal mb-4 text-center text-lg-start" style="font-size: 1.15rem;">
                        Logg inn med e-postadresse og passord</p>

                    <div class="form-floating mb-4">
                        <input type="text" placeholder="Skriv gyldig e-postadresse" name="epost" class="form-control form-control-lg"/>
                        <label>E-postadresse eller brukernavn</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="password"  placeholder="Skriv inn passord"  name="passord" class="form-control form-control-lg"/>
                        <label>Passord</label>
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" name="loggInn" class="btn btn-warning btn-lg">
                            Logg inn
                        </button>
                    </div>
                
                    <div class="d-flex justify-content-center">
                        <a href="glemtPass.php" class="fw-bold text-body">Glemt passord?</a>
                    </div>
                    
                    <p class="text-center text-muted mt-5 mb-0">
                        Ingen bruker?
                    <a href="registrer.php" class="fw-bold text-body"><u>Registrer deg</u></a>
                    </p>
                
                </form>
            </div>
        </div>
    </div>
</section>

</body>
</html>