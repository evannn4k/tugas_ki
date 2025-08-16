<?php

require("../process/connect.php");

if (isset($_GET["sort"])) {
    switch ($_GET["sort"]) {
        case "Terbaru":
            $users = $db->query(query: "SELECT * FROM `users` ORDER BY `id` ASC");
            break;
        case "Terlama":
            $users = $db->query(query: "SELECT * FROM `users` ORDER BY `id` DESC");
            break;
        case "A-Z":
            $users = $db->query(query: "SELECT * FROM `users` ORDER BY `name` ASC");
            break;
        case "Z-A":
            $users = $db->query(query: "SELECT * FROM `users` ORDER BY `name` DESC");
            break;
        case "Jenis-kelamin":
            $users = $db->query(query: "SELECT * FROM `users` ORDER BY `gender`");
            break;
    }
} else {
    $users = $db->query(query: "SELECT * FROM `users` ORDER BY `id` ASC");
}

if (isset($_POST["search"])) {
    $search = $_POST["search"];
    $users = $db->query("SELECT * FROM `users` WHERE `name` LIKE '%$search%' ORDER BY `name`");
}


$total = $db->query("SELECT COUNT(id) as total FROM `users`")->fetch();
$totalMale = $db->query("SELECT COUNT(id) as total FROM `users` WHERE `gender` = 'Laki-laki'")->fetch();
$totalFemale = $db->query("SELECT COUNT(id) as total FROM `users` WHERE `gender` = 'Perempuan'")->fetch();