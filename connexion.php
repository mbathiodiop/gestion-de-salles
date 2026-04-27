<?php
$serveur='localhost';
$username='mbathiodiop';
$password='mannlambathio';
$db='projetstage';


$conx = new MYSQLI($serveur,$username,$password,$db);

if($conx->connect_error)
    {
        die("Echec de connexion:".$conx->connect_error);
    }
?>