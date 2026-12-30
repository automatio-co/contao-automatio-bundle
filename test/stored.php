<?php

// Prints the headline and the text of the newest news: php test/stored.php <mysqli host> <port> <database>
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli($argv[1], 'root', '', $argv[3], (int) $argv[2]);
$news = $db->query('SELECT id, headline FROM tl_news ORDER BY id DESC LIMIT 1')->fetch_assoc();
echo $news['headline'], "\n";
echo $db->query("SELECT text FROM tl_content WHERE ptable = 'tl_news' AND pid = " . (int) $news['id'])->fetch_row()[0], "\n";
