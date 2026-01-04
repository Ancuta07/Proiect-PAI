<?php
$cnx = new mysqli("localhost", "root", "", "project");
if ($cnx->connect_error) {
    die("Conexiune esuata: " . $cnx->connect_error);
}
?>
