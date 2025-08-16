<?php

require("connect.php");

if($_SERVER["REQUEST_METHOD"] == "GET") {
    $query = $db->prepare("DELETE FROM `users` WHERE `id` = :id");  
    $query->execute([
        "id" => $_GET["id"]
    ]);

    header("location:../pages/index.php");
}
