<?php

require("connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST["password"])) {
        $query = $db->prepare("UPDATE `users` SET 
        `name` = :name,
        `email` = :email,
        `gender` = :gender
        WHERE `id` = :id
        ");
        $query->execute([
            "id" => $_POST["id"],
            "name" => $_POST["name"],
            "email" => $_POST["email"],
            "gender" => $_POST["gender"],
        ]);
    } else {
        $query = $db->prepare("UPDATE `users` SET 
        `name` = :name,
        `email` = :email,
        `password` = :password,
        `gender` = :gender
        WHERE `id` = :id
        ");
        $query->execute([
            "id" => $_POST["id"],
            "name" => $_POST["name"],
            "email" => $_POST["email"],
            "password" => hash('SHA256', $_POST["password"]),
            "gender" => $_POST["gender"],
        ]);
    }

    header("location:../pages/index.php");
};
