<?php
include('server.php'); // contains $conn = new mysqli(...)
include('functions.php'); // optional for reusable code

$aya = ''; // initialize
$message = ''; // for feedback like "not found"
$ayahOfTheDay = ''; // random ayah text
$ayahReference = ''; // to show Surah & Verse number

// process only if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $chapter = $_POST['chapter_number'] ?? '';
    $verse   = $_POST['verse_number'] ?? '';

    if (!empty($chapter) && !empty($verse)) {
        $sql = "SELECT verse FROM text WHERE chapter_number=? AND verse_number=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $chapter, $verse);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $aya = $row['verse'];
        } else {
            $message = "Verse not found.";
        }

        $stmt->close();
    }

}

// --- Get Ayah of the Day (random verse) ---
$sql = "SELECT chapter_number, verse_number, verse FROM text ORDER BY RAND() LIMIT 1";
$result = $conn->query($sql);
if ($row = $result->fetch_assoc()) {
    $ayahOfTheDay = $row['verse'];
    $ayahReference = "Surah " . $row['chapter_number'] . " : Ayah " . $row['verse_number'];
}

$conn->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quran Search</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="search">
        <h2>Search The Quran</h2>
        <form action="" method="POST">
            <label>Surah:</label>
            <input title="Enter Surah" name="chapter_number" type="number" required>

            <label>Ayah:</label>
            <input title="Enter Ayah" name="verse_number" type="number" required>

            <button type="submit">Search</button>
        </form>

        <span class="result"><?php echo $aya ?: $message; ?></span>
    </div>

    <div class="reminder">
        <h2>Aya Of The Day</h2>
        <span class="reminder-text"><?php echo $ayahOfTheDay ?></span>
    </div>
</div>
</body>
</html>