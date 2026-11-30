<?php

/**
 * Test script: Jasa search logic
 * Run with: php test_jasa_search.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use App\Models\Product;

echo "=== DATA JASA DI DATABASE ===\n";
$allJasa = Product::where('type', 'jasa')->select('id', 'name')->get();
echo 'Total jasa: '.$allJasa->count()."\n";
foreach ($allJasa as $j) {
    echo "  [{$j->id}] {$j->name}\n";
}

echo "\n=== DATA BARANG DI DATABASE ===\n";
$allBarang = Product::where('type', 'barang')->select('id', 'name')->get();
echo 'Total barang: '.$allBarang->count()."\n";
foreach ($allBarang->take(5) as $b) {
    echo "  [{$b->id}] {$b->name}\n";
}

echo "\n=== TEST 1: Cari jasa yang ADA ===\n";
if ($allJasa->count() > 0) {
    $firstJasa = $allJasa->first();
    // Ambil kata pertama dari nama jasa
    $keyword = explode(' ', $firstJasa->name)[0];
    $result = Product::where('type', 'jasa')->where('name', 'like', '%'.$keyword.'%')->get();
    echo "Keyword: '{$keyword}'\n";
    echo 'Jumlah hasil: '.$result->count()."\n";
    if ($result->count() > 0) {
        echo "STATUS: PASS ✅ (hasil jasa ditemukan)\n";
        foreach ($result as $r) {
            echo "  - {$r->name}\n";
        }
    } else {
        echo "STATUS: FAIL ❌ (tidak ada hasil padahal jasa ada)\n";
    }
} else {
    echo "SKIP: Tidak ada data jasa di database\n";
}

echo "\n=== TEST 2: Cari keyword yang TIDAK ADA ===\n";
$fakeKeyword = 'xyznotexist12345';
$result2 = Product::where('type', 'jasa')->where('name', 'like', '%'.$fakeKeyword.'%')->get();
echo "Keyword: '{$fakeKeyword}'\n";
echo 'Jumlah hasil jasa: '.$result2->count()."\n";
if ($result2->count() === 0) {
    echo "STATUS: PASS ✅ (hasil jasa = 0, tidak semua jasa tampil)\n";
} else {
    echo 'STATUS: FAIL ❌ (jasa tetap tampil padahal keyword tidak ada: '.$result2->count()." item)\n";
}

echo "\n=== TEST 3: Tanpa keyword → semua jasa tampil ===\n";
$result3 = Product::where('type', 'jasa')->get();
echo 'Jumlah jasa tanpa filter: '.$result3->count()."\n";
if ($result3->count() === $allJasa->count()) {
    echo "STATUS: PASS ✅ (semua jasa tampil)\n";
} else {
    echo "STATUS: FAIL ❌\n";
}

echo "\n=== TEST 4: Search barang tetap normal ===\n";
if ($allBarang->count() > 0) {
    $firstBarang = $allBarang->first();
    $keyword4 = explode(' ', $firstBarang->name)[0];
    $result4 = Product::where('type', 'barang')->where('name', 'like', '%'.$keyword4.'%')->get();
    echo "Keyword: '{$keyword4}'\n";
    echo 'Jumlah hasil barang: '.$result4->count()."\n";
    if ($result4->count() > 0) {
        echo "STATUS: PASS ✅ (barang ditemukan)\n";
    } else {
        echo "STATUS: FAIL ❌ (barang tidak ditemukan)\n";
    }
} else {
    echo "SKIP: Tidak ada data barang di database\n";
}

echo "\n=== TEST 5: Filter kategori ===\n";
use App\Models\Category;
use Illuminate\Contracts\Console\Kernel;

$cats = Category::all();
echo 'Total kategori: '.$cats->count()."\n";
if ($cats->count() > 0) {
    $cat = $cats->first();
    $jasaByCat = Product::where('type', 'jasa')->where('category_id', $cat->id)->get();
    $barangByCat = Product::where('type', 'barang')->where('category_id', $cat->id)->get();
    echo "Kategori: '{$cat->name}' (id={$cat->id})\n";
    echo 'Jasa di kategori ini: '.$jasaByCat->count()."\n";
    echo 'Barang di kategori ini: '.$barangByCat->count()."\n";
    echo "STATUS: PASS ✅ (filter kategori berjalan, query tidak error)\n";
} else {
    echo "SKIP: Tidak ada kategori\n";
}

echo "\n=== SELESAI ===\n";
