<?php

// Makes the accounts and the news archive of the test: php test/setup.php <mysqli host> <port> <database>
// Run it after contao:migrate and contao:user:create for "boss" and "reader".
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli($argv[1], 'root', '', $argv[3], (int) $argv[2]);
$db->query("INSERT INTO tl_page (pid, sorting, tstamp, title, alias, type, language, fallback, published) VALUES (0, 128, 1, 'Test', 'test', 'root', 'en', 1, 1)");
$root = $db->insert_id;
$db->query("INSERT INTO tl_page (pid, sorting, tstamp, title, alias, type, published) VALUES ($root, 128, 1, 'News', 'news', 'regular', 1)");
$db->query("INSERT INTO tl_news_archive (tstamp, title, jumpTo) VALUES (1, 'Company news', {$db->insert_id})");
$db->query("INSERT INTO tl_user_group (tstamp, name, modules) VALUES (1, 'Readers', '" . serialize(['article', 'news']) . "')");
$db->query("UPDATE tl_user SET `groups` = '" . serialize([(string) $db->insert_id]) . "', inherit = 'group' WHERE username = 'reader'");
echo "ready\n";
