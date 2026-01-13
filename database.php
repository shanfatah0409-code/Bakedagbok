<?php
$servername = "localhost";
$username = "274693";
$password = "FeG9JTMZ";
$dbname = "274693";

$conn = mysqli_connect($servername, $username, $password, $dbname); //Kobler til databasen 

//Dersom denne feilmld ikke kommer opp, er tilkoblingen suksessfull
if(!$conn)
{
    die("Connection failed: " . mysqli_connect_error());
}
?>