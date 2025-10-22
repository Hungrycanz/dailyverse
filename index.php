<?php
include('server.php');
include('functions.php');
$aya=$row['verse'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        
        <div class="search">
            <h2>Search The Quran</h2>
            <form action="index.php" method="POST">
                <label for="sura">Surah:</label><input title="Enter Surah" name="chapter_number" type="number" required>
                <label for="aya">Ayah:</label><input title="Enter Ayah" name="verse_number" type="number" required>
                <button type="submit" onclick="functions.php">Search</button>
            </form>
            
            <span class="search"><?php echo $aya; ?></span>
        </div>
        <div class="reminder">
            <h2>Aya Of The Day</h2>
            <span class="reminder"><?= $reminder; ?></span>
        </div>
    </div>
</body>
</html>