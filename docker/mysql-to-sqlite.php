<?php

/**
 * Salin data aplikasi dari database MySQL/MariaDB ke database SQLite yang sudah di-migrate.
 * Struktur tabel SQLite berasal dari migration Laravel; skrip ini hanya memindahkan isi datanya.
 *
 * Pemakaian:
 *   php mysql-to-sqlite.php "mysql:host=HOST;dbname=DB" USER PASSWORD /path/database.sqlite
 */
if ($argc < 5) {
    fwrite(STDERR, "Pemakaian: php mysql-to-sqlite.php <mysql-dsn> <user> <password> <sqlite-path>\n");
    exit(1);
}

[, $dsn, $user, $password, $sqlitePath] = $argv;

// Urutan mengikuti relasi foreign key (induk lebih dulu)
$tables = ['users', 'categories', 'products', 'product_media', 'product_reviews', 'orders', 'order_items', 'site_settings'];

$mysql = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$mysql->exec('SET NAMES utf8mb4');

$sqlite = new PDO('sqlite:'.$sqlitePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$sqlite->exec('PRAGMA foreign_keys = OFF');
$sqlite->beginTransaction();

foreach (array_reverse($tables) as $table) {
    $sqlite->exec("DELETE FROM \"$table\"");
}

foreach ($tables as $table) {
    $columns = array_column($sqlite->query("PRAGMA table_info(\"$table\")")->fetchAll(PDO::FETCH_ASSOC), 'name');
    $rows = $mysql->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);

    if ($rows && $extra = array_diff(array_keys($rows[0]), $columns)) {
        echo "  ! $table: kolom tidak ada di SQLite, dilewati: ".implode(', ', $extra)."\n";
    }

    foreach ($rows as $row) {
        $data = array_intersect_key($row, array_flip($columns));
        $names = '"'.implode('", "', array_keys($data)).'"';
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sqlite->prepare("INSERT INTO \"$table\" ($names) VALUES ($placeholders)")->execute(array_values($data));
    }

    // Samakan penghitung AUTOINCREMENT dengan id terbesar
    $sqlite->exec("UPDATE sqlite_sequence SET seq = COALESCE((SELECT MAX(id) FROM \"$table\"), 0) WHERE name = '$table'");

    printf("  %-16s %d baris\n", $table, count($rows));
}

$sqlite->commit();

$violations = $sqlite->query('PRAGMA foreign_key_check')->fetchAll(PDO::FETCH_ASSOC);
echo $violations ? '  ! Pelanggaran foreign key: '.json_encode($violations)."\n" : "  Foreign key OK\n";
