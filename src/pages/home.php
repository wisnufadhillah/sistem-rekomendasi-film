<?php
include "../config/config.php";

$artikel = array();
$ambil = $config->query("SELECT * FROM artikel");
while ($tiap = $ambil->fetch_assoc()) {
    $artikel[] = $tiap;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>K-REC | Rekomendasi Drama Korea</title>
    <!-- Link CSS Tailwind -->
    <link rel="stylesheet" href="../css/style.css" />
    <link rel="icon" href="../images/ea-logo.png" />
</head>

<body class="bg-gray-100 font-sans">
    <header
        class="fixed top-0 left-0 w-full z-50 transition-all duration-500 ease-in-out bg-gradient-to-r from-pink-500 via-red-400 to-purple-500 shadow-lg">
        <nav class="container mx-auto flex justify-between items-center px-6 py-3 text-white">
            <!-- Logo + Nama -->
            <a href="home.php" class="flex items-center space-x-2">
                <h1
                    class="text-xl sm:text-2xl font-bold tracking-wide hover:text-yellow-200 transition-colors duration-300">
                    🎬 K-Rec
                </h1>
            </a>

            <!-- Menu Navigasi -->
            <div class="flex items-center space-x-6">
                <a href="home.php"
                    class="text-white font-medium hover:text-yellow-200 transition-colors duration-300">Home</a>
            </div>
        </nav>
    </header>


    <main class="container mx-auto px-4 pt-24 pb-10 space-y-10">

        <?php
        $total = count($artikel);
        $perBaris = 6; // jumlah card per baris
        $jumlahBaris = ceil($total / $perBaris);
        ?>

        <?php for ($baris = 0; $baris < $jumlahBaris; $baris++): ?>
            <div class="flex space-x-4 overflow-x-auto scrollbar-hide pb-4">
                <?php
                $mulai = $baris * $perBaris;
                $potongan = array_slice($artikel, $mulai, $perBaris);
                ?>

                <?php foreach ($potongan as $value): ?>
                    <div
                        class="flex-none w-40 sm:w-48 md:w-52 bg-white rounded-xl shadow-md hover:shadow-pink-200 transition-all duration-300 overflow-hidden group">

                        <!-- Poster -->
                        <?php if (!empty($value['thumbnail'])): ?>
                            <div class="relative aspect-[2/3] overflow-hidden">
                                <img src="../images/<?php echo $value['thumbnail']; ?>" alt="<?php echo $value['judul_artikel']; ?>"
                                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
                            </div>
                        <?php else: ?>
                            <div
                                class="w-full aspect-[2/3] bg-gray-200 flex items-center justify-center text-gray-400 text-sm italic">
                                No Image
                            </div>
                        <?php endif; ?>

                        <!-- Info -->
                        <div class="p-3">
                            <a href="detail.php?id=<?php echo $value['id_artikel']; ?>">
                                <h5 class="text-sm font-semibold text-gray-800 hover:text-pink-500 transition-colors truncate">
                                    <?php echo $value['judul_artikel'] ?>
                                </h5>
                            </a>
                            <p class="text-gray-500 text-xs mt-1 line-clamp-2">
                                <?php echo substr($value['abstraksi_artikel'], 0, 60) ?>...
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endfor; ?>
    </main>
    <script src="../js/script.js"></script>
    <footer class="mt-16 py-6 text-center text-gray-500 text-sm">
        © <?php echo date("Y"); ?> <span class="font-semibold text-pink-500">K-Rec</span>. All rights reserved.
    </footer>
</body>

</html>