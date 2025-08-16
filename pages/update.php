<?php
require("../process/connect.php");

$user = $db->query("SELECT * FROM `users` WHERE `id` = {$_GET['id']}")->fetch();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah pengguna</title>
    <!-- tailwind -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
</head>

<body class="bg-gradient-to-t from-indigo-300 to-indigo-800 shadow-2xl">
    <div class="container mx-auto px-4">
        <div class="h-lvh w-full flex justify-center items-center">
            <div class="flex flex-col bg-white p-5 w-2/5 rounded-lg">
                <div class="w-full flex items-start justify-between my-5">
                    <div class="w-4/5">
                        <h1 class="font-semibold text-4xl">Ubah Data Pengguna</h1>
                        <p class="ms-1 mt-3 font-light">Silahkan masukan nama, email, password dan jenis kelamin dengan benar dan sesuai dengan ketentuan yang berlaku.</p>
                    </div>
                    <a href="index.php" class="bg-red-600 text-white py-2 px-3 rounded-full"><i class="fa-solid fa-x"></i></a>
                </div>
                <form action="../process/process-update.php" method="POST" class="mt-5">
                    <input type="hidden" name="id" value="<?= $_GET['id'] ?>">
                    <div class="flex flex-col gap-1 my-4">
                        <label for="name" class="text-lg font-semibold">Masukan nama</label>
                        <input type="text" name="name" id="name" class="w-full py-2 px-3 text-lg border border-gray-500 rounded-lg" placeholder="Masukan nama lengkap anda" value="<?= $user["name"] ?>">
                    </div>
                    <div class="flex flex-col gap-1 my-4">
                        <label for="email" class="text-lg font-semibold">Masukan email</label>
                        <input type="email" name="email" id="nemailame" class="w-full py-2 px-3 text-lg border border-gray-500 rounded-lg" placeholder="Masukan email anda" value="<?= $user["email"] ?>">
                    </div>
                    <div class="flex flex-col gap-1 my-4">
                        <label for="password" class="text-lg font-semibold">Masukan password</label>
                        <input type="password" name="password" id="password" class="w-full py-2 px-3 text-lg border border-gray-500 rounded-lg" placeholder="Masukan password anda">
                    </div>
                    <div class="flex flex-col gap-1 my-4">
                        <label class="text-lg font-semibold">Pilih jenis kelamin</label>
                        <div class="flex w-full gap-6 justify-center">
                            <div class="flex gap-3 items-center">
                                <input type="radio" name="gender" id="Laki-laki" value="Laki-laki" <?= ($user["gender"] == "Laki-laki") ? "checked" : "" ?>>
                                <label for="Laki-laki" class="text-lg">Laki-laki</label>
                            </div>
                            <div class="flex gap-3 items-center">
                                <input type="radio" name="gender" id="Perempuan" value="Perempuan" <?= ($user["gender"] == "Perempuan") ? "checked" : "" ?>>
                                <label for="Perempuan" class="text-lg">Perempuan</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="bg-blue-600 text-white w-full py-1 text-xl rounded-full mt-5">Ubah</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>