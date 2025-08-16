<?php

require("connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $query = $db->prepare("INSERT INTO `users` (`name`, `email`, `password` ,`gender`) VALUES (:name, :email, :password, :gender)");
    $query->execute([
        "name" => $_POST["name"],
        "email" => $_POST["email"],
        "password" => hash( 'SHA256',$_POST["password"]),
        "gender" => $_POST["gender"]
    ]);

    header("location:../pages/index.php");
}
