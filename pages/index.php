<?php

require("../process/process-read.php");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <!-- tailwind -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
</head>

<body class="bg-gray-100">
    <div class="container mx-auto px-4  mb-10">
        <div class="mt-10 mb-5">
            <h1 class="font-bold text-4xl">Data Pengguna</h1>
            <h2 class="font-light text-lg">~evannn <i>SMK Muhammadiyah 1 Weleri</i></h2>
        </div>
        <div class="bg-indigo-200 flex gap-3 border-2 border-gray-300 shadow-lg p-3 rounded-3xl">

            <div class="flex-1 flex flex-col gap-3">
                <div class="flex items-center gap-3 bg-white p-3 rounded-2xl">

                    <a href="create.php" class="flex items-center gap-2 bg-blue-600 py-1 px-4 text-white text-lg rounded-xl hover:bg-blue-500 hover:scale-103 ease-out duration-100 active:scale-98">Tambah <i class="fa-solid fa-user-plus text-base"></i></a>

                    <?php
                    if (!empty($_POST["search"])) :
                    ?>
                        <form action="" method="POST">
                            <input type="hidden" name="search" value="">
                            <button class="bg-red-600 text-white py-1 px-2 rounded-xl shadow-lg"><i class="fa-solid fa-x"></i></button>
                        </form>
                    <?php endif; ?>

                    <form action="" method="POST" class="flex-1 flex gap-1">
                        <input type="text" name="search" class="bg-white py-1 px-2 flex-1 rounded-xl shadow-lg border-2 border-gray-300">
                        <button class="bg-white py-1 px-2 rounded-xl shadow-lg border-2 border-gray-300"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </form>

                    <div class="w-1/4 relative">
                        <button class="w-full font-semibold flex items-center justify-between gap-2 bg-indigo-600 py-1 px-4 text-white text-lg rounded-xl" id="sort">
                            <?=
                            ($_GET["sort"]) ?? "Terbaru";
                            ?>
                            <i class="fa-solid fa-sort text-base"></i>
                        </button>
                        <div class="w-full z-1 absolute hidden flex-col bg-white rounded-lg border-2 border-gray-500 mt-2" id="sortMenu">
                            <a href="index.php?sort=Terbaru" class="w-full font-normal border-t border-gray-300 px-2 py-1 rounded-t-lg <?= ($_GET['sort'] == "Terbaru") ? "bg-indigo-200 hover:bg-indigo-300" : "hover:bg-gray-100"; ?>">Terbaru</a>
                            <a href="index.php?sort=Terlama" class="w-full font-normal border-t border-gray-300 px-2 py-1 <?= ($_GET['sort'] == "Terlama") ? "bg-indigo-200 hover:bg-indigo-300" : "hover:bg-gray-100"; ?>">Terlama</a>
                            <a href="index.php?sort=A-Z" class="w-full font-normal border-t border-gray-300 px-2 py-1 <?= ($_GET['sort'] == "A-Z") ? "bg-indigo-200 hover:bg-indigo-300" : "hover:bg-gray-100"; ?>">A-Z</a>
                            <a href="index.php?sort=Z-A" class="w-full font-normal border-t border-gray-300 px-2 py-1 <?= ($_GET['sort'] == "Z-A") ? "bg-indigo-200 hover:bg-indigo-300" : "hover:bg-gray-100"; ?>">Z-A</a>
                            <a href="index.php?sort=Jenis-kelamin" class="w-full font-normal border-t border-gray-300 px-2 py-1 rounded-b-lg <?= ($_GET['sort'] == "Jenis-kelamin") ? "bg-indigo-200 hover:bg-indigo-300" : "hover:bg-gray-100"; ?>">Jenis kelamin</a>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-3 rounded-2xl">
                    <div class="bg-white border-y-3 border-indigo-700 rounded-xl overflow-hidden">

                        <table class="w-full">
                            <thead>
                                <tr class="border-b-2 border-indigo-700 bg-gradient-to-t from-indigo-600 to-indigo-400 text-white">
                                    <th class="p-2 border-e border-gray-300 w-5">No</th>
                                    <th class="p-2">Nama</th>
                                    <th class="p-2">Email</th>
                                    <th class="p-2">Password</th>
                                    <th class="p-2">Jenis Kelamin</th>
                                    <th class="p-2">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                foreach ($users as $user) {
                                ?>
                                    <tr class="border-b border-gray-400 hover:bg-gray-100">
                                        <td class="p-1 text-center border-e border-gray-300"><?= $no++ ?></td>
                                        <td class="p-1"><?= $user["name"] ?></td>
                                        <td class="p-1"><?= $user["email"] ?></td>
                                        <td class="p-1"><?= substr($user["password"], 0, 10) ?>...</td>
                                        <td class="p-1"><?= $user["gender"] ?></td>
                                        <td class="p-1 flex gap-1 justify-center">
                                            <a href="update.php?id=<?= $user["id"] ?>" class="bg-green-600 py-1 px-4 text-white text-base rounded-xl hover:bg-green-500 hover:scale-103 ease-out duration-100 active:scale-98"><i class="fa-solid fa-pen-to-square text-sm"></i></a>
                                            <a href="../process/process-delete.php?id=<?= $user["id"] ?>" class="bg-red-600 py-1 px-4 text-white text-base rounded-xl hover:bg-red-500 hover:scale-103 ease-out duration-100 active:scale-98"><i class="fa-solid fa-trash-can text-sm"></i></a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>

            <div class="w-1/4">

                <div class="bg-white p-3 rounded-2xl flex flex-col gap-3 shadow-lg">
                    <label class="text-8xl p-6 text-center w-full rounded-xl shadow-lg"><i class="fa-solid fa-user text-indigo-600"></i></label>
                    <h1 class="text-2xl font-semibold text-center my-3">Detail Data Pengguna</h1>
                    <div class="p-3 rounded-xl border border-gray-300">
                        <p class="text-lg font-semibold">Jumlah pengguna :</p>
                        <p><?= $total["total"] ?> Pengguna</p>
                        <hr class="my-5">
                        <p class="text-lg font-semibold">Pengguna Laki-laki :</p>
                        <p><?= $totalMale["total"] ?> Pengguna</p>
                        <hr class="my-5">
                        <p class="text-lg font-semibold">Pengguna Perempuan :</p>
                        <p><?= $totalFemale["total"] ?> Pengguna</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <script>
        document.getElementById('sort').addEventListener("click", function() {
            let menu = document.getElementById("sortMenu");
            menu.classList.toggle("flex")
            menu.classList.toggle("hidden")
        })
    </script>
</body>

</html>