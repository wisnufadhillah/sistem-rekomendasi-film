<?php
include "../config/config.php";

// stopwords
$stopwords = [
    "yang",
    "dan",
    "di",
    "ke",
    "dari",
    "pada",
    "dengan",
    "untuk",
    "adalah",
    "itu",
    "ini",
    "atau",
    "sebagai",
    "oleh",
    "juga",
    "karena",
    "maka",
    "dalam",
    "tidak",
    "akan",
    "bagi",
    "agar",
    "selain",
    "saat",
    "telah",
    "lebih",
    "namun",
    "masih",
    "sudah",
    "hanya",
    "saja",
    "bukan",
    "semua",
    "bisa",
    "apa",
    "kita",
    "mereka",
    "saya",
    "kami",
    "anda",
    "ia",
    "dia",
    "bahwa"
];

// ambil artikel utama
$id_artikel = $_GET['id'];
$ambil = $config->query("SELECT * FROM artikel WHERE id_artikel='$id_artikel'");
$detail = $ambil->fetch_assoc();

// ambil semua artikel lain
$ambil = $config->query("SELECT * FROM artikel");
$documents = [];
while ($tiap = $ambil->fetch_assoc()) {
    $text = strtolower($tiap['judul_artikel'] . " " . $tiap['abstraksi_artikel']);
    $text = preg_replace('/[^\p{L}\p{N}\s]/u', '', $text);
    $text = preg_replace('/\s+/', ' ', trim($text));
    $tokens = explode(" ", $text);
    $tokens = array_filter($tokens, fn($w) => !in_array($w, $stopwords) && $w !== '');
    $tiap['tokens'] = array_values($tokens);
    $documents[] = $tiap;
}

// buat daftar semua kata unik
$vocabulary = [];
foreach ($documents as $doc) {
    $vocabulary = array_merge($vocabulary, $doc['tokens']);
}
$vocabulary = array_values(array_unique($vocabulary));

// hitung IDF
$N = count($documents);
$idf = [];
foreach ($vocabulary as $term) {
    $doc_count = 0;
    foreach ($documents as $doc) {
        if (in_array($term, $doc['tokens'])) $doc_count++;
    }
    $idf[$term] = log10($N / ($doc_count ?: 1)); // hindari div/0
}

// hitung TF-IDF
foreach ($documents as &$doc) {
    $tfidf = [];
    $total_terms = count($doc['tokens']);
    foreach ($vocabulary as $term) {
        $count = array_count_values($doc['tokens'])[$term] ?? 0;
        $tf = $total_terms > 0 ? $count / $total_terms : 0;
        $tfidf[$term] = $tf * $idf[$term];
    }
    $doc['tfidf'] = $tfidf;
}
unset($doc);

// ambil vektor TF-IDF dokumen target
$target = null;
foreach ($documents as $doc) {
    if ($doc['id_artikel'] == $id_artikel) {
        $target = $doc;
        break;
    }
}

// hitung cosine similarity
$artikellain = [];
foreach ($documents as $doc) {
    if ($doc['id_artikel'] == $id_artikel) continue;

    $dot = 0;
    $magA = 0;
    $magB = 0;
    foreach ($vocabulary as $term) {
        $a = $target['tfidf'][$term];
        $b = $doc['tfidf'][$term];
        $dot += $a * $b;
        $magA += $a * $a;
        $magB += $b * $b;
    }

    $similarity = ($magA && $magB) ? $dot / (sqrt($magA) * sqrt($magB)) : 0;
    $doc['similarity'] = $similarity;
    $artikellain[] = $doc;
}

// urutkan & ambil top 3
usort($artikellain, fn($a, $b) => $b['similarity'] <=> $a['similarity']);
$artikellain = array_slice($artikellain, 0, 3);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $detail['judul_artikel']; ?></title>
    <link rel="stylesheet" href="../css/style.css" />
    <link rel="icon" href="../images/ea-logo.png" />
    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
</head>

<body class="bg-gray-100 font-sans leading-relaxed">
    <!-- HEADER -->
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

    <!-- Spacer agar konten tidak tertutup header -->
    <div class="h-20"></div>

    <!-- MAIN CONTENT -->
    <div class="container mx-auto px-4 py-10 flex flex-col items-center">
        <!-- Detail Drama -->
        <div class="bg-white rounded-2xl shadow-md p-6 mb-12 flex flex-col items-center text-center max-w-lg">
            <h5 class="text-3xl font-bold text-pink-600 mb-4 border-b-2 border-pink-200 pb-2">
                <?php echo $detail['judul_artikel'] ?>
            </h5>

            <?php if (!empty($detail['thumbnail'])): ?>
                <div class="w-48 sm:w-56 md:w-64 mb-6 overflow-hidden rounded-xl">
                    <img src="../images/<?php echo $detail['thumbnail']; ?>" alt="<?php echo $detail['judul_artikel']; ?>"
                        class="w-full h-auto object-cover rounded-xl shadow-md hover:scale-105 transition-transform duration-300">
                </div>
            <?php endif; ?>

            <p class="text-gray-700 text-justify leading-relaxed">
                <?php echo nl2br($detail['abstraksi_artikel']) ?>
            </p>
        </div>

        <!-- Drama Terkait -->
        <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">🎬 Drama Terkait:</h2>

        <div class="flex flex-wrap justify-center gap-6">
            <?php foreach ($artikellain as $key => $value): ?>
                <div
                    class="bg-white rounded-xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden group relative w-36 sm:w-40">
                    <a href="detail.php?id=<?php echo $value['id_artikel'] ?>">
                        <!-- Poster -->
                        <?php if (!empty($value['thumbnail'])): ?>
                            <div class="aspect-[2/3] overflow-hidden bg-gray-200">
                                <img src="../images/<?php echo $value['thumbnail']; ?>"
                                    alt="<?php echo $value['judul_artikel']; ?>"
                                    class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500 ease-out">
                            </div>
                        <?php else: ?>
                            <div class="aspect-[2/3] bg-gray-100 flex items-center justify-center text-gray-400 italic text-sm">
                                No Image
                            </div>
                        <?php endif; ?>

                        <!-- Overlay Judul -->
                        <div
                            class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 flex flex-col justify-end p-3 transition-all duration-300">
                            <h3 class="text-white text-sm font-semibold line-clamp-2 text-center">
                                <?php echo $value['judul_artikel'] ?>
                            </h3>
                        </div>
                    </a>
                </div>
            <?php endforeach ?>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="mt-16 py-6 text-center text-gray-500 text-sm">
        © <?php echo date("Y"); ?> <span class="font-semibold text-pink-500">K-Rec</span>. All rights reserved.
    </footer>
</body>

</html>