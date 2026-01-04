<?php
include "db.php";

if(isset($_POST['query'])){
    $q = $_POST['query'];

    $sql = "SELECT user FROM users WHERE user LIKE '%$q%' LIMIT 5";
    $result = $cnx->query($sql);

    while($row = $result->fetch_assoc()){
        echo "<div>" . $row['user'] . "</div>";
    }
}
?>

