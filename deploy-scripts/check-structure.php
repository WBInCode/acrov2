<?php
/**
 * CHECK-STRUCTURE.PHP - Diagnoza struktury plików
 * 
 * WGRAJ DO: /public_html/preview/check-structure.php
 * URUCHOM: https://preview.acroclinic.pl/check-structure.php
 * USUŃ: Po sprawdzeniu
 */

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'>";
echo "<style>body{font-family:Arial,sans-serif;padding:20px;background:#f5f5f5;}";
echo ".box{background:white;padding:20px;border-radius:8px;max-width:900px;margin:20px auto;box-shadow:0 2px 8px rgba(0,0,0,0.1);}";
echo "h2{color:#333;border-bottom:2px solid #1a1a2e;padding-bottom:10px;}";
echo "pre{background:#f8f8f8;padding:15px;border-radius:4px;overflow-x:auto;font-size:12px;line-height:1.4;}";
echo ".ok{color:green;} .warn{color:orange;} .error{color:red;}";
echo "</style></head><body>";

echo "<div class='box'>";
echo "<h1>🔍 Diagnostyka struktury plików</h1>";

echo "<h2>📂 Główny folder (preview/):</h2>";
echo "<pre>";
$items = scandir(__DIR__);
foreach ($items as $item) {
    if ($item === '.' || $item === '..') continue;
    
    $path = __DIR__ . '/' . $item;
    $type = is_link($path) ? 'SYMLINK' : (is_dir($path) ? 'FOLDER' : 'FILE');
    $color = is_link($path) ? 'ok' : (is_dir($path) ? '' : 'warn');
    
    echo "<span class='$color'>";
    if (is_link($path)) {
        echo "🔗 $item -> " . readlink($path) . " [$type]\n";
    } else {
        echo ($type === 'FOLDER' ? '📁' : '📄') . " $item [$type]\n";
    }
    echo "</span>";
}
echo "</pre>";

echo "<h2>📂 Zawartość storage/ (jeśli istnieje):</h2>";
if (is_dir(__DIR__ . '/storage')) {
    echo "<pre>";
    if (is_link(__DIR__ . '/storage')) {
        echo "<span class='ok'>✅ storage jest SYMLINKIEM do: " . readlink(__DIR__ . '/storage') . "</span>\n\n";
    } else {
        echo "<span class='warn'>⚠️ storage jest FOLDEREM (powinien być symlinkiem!)</span>\n\n";
    }
    
    $storageItems = scandir(__DIR__ . '/storage');
    echo "Zawartość:\n";
    foreach ($storageItems as $item) {
        if ($item === '.' || $item === '..') continue;
        $path = __DIR__ . '/storage/' . $item;
        $type = is_dir($path) ? 'FOLDER' : 'FILE';
        echo "  " . ($type === 'FOLDER' ? '📁' : '📄') . " $item\n";
    }
    echo "</pre>";
} else {
    echo "<p class='error'>❌ Folder storage/ nie istnieje!</p>";
}

echo "<h2>📂 Struktura storage/app/ (jeśli istnieje):</h2>";
if (is_dir(__DIR__ . '/storage/app')) {
    echo "<pre>";
    $appItems = scandir(__DIR__ . '/storage/app');
    foreach ($appItems as $item) {
        if ($item === '.' || $item === '..') continue;
        $path = __DIR__ . '/storage/app/' . $item;
        $type = is_dir($path) ? 'FOLDER' : 'FILE';
        echo ($type === 'FOLDER' ? '📁' : '📄') . " $item\n";
    }
    echo "</pre>";
    
    if (is_dir(__DIR__ . '/storage/app/public')) {
        echo "<p class='ok'>✅ storage/app/public istnieje (tu powinien wskazywać symlink)</p>";
    } else {
        echo "<p class='error'>❌ storage/app/public NIE istnieje!</p>";
    }
} else {
    echo "<p class='error'>❌ Folder storage/app nie istnieje!</p>";
}

echo "<h2>🎯 Diagnoza i rekomendacje:</h2>";
echo "<div style='background:#fffacd;padding:15px;border-radius:6px;'>";

if (is_link(__DIR__ . '/storage')) {
    echo "<p class='ok'><strong>✅ WSZYSTKO OK!</strong></p>";
    echo "<p>Symlink storage jest prawidłowy.</p>";
} else if (is_dir(__DIR__ . '/storage/app/public')) {
    echo "<p class='warn'><strong>⚠️ PROBLEM ZNALEZIONY</strong></p>";
    echo "<p>Folder storage/ istnieje ale to fizyczny folder, nie symlink.</p>";
    echo "<p><strong>Rozwiązanie:</strong></p>";
    echo "<ol>";
    echo "<li>Folder storage/ zawiera ważne rzeczy (app, framework, logs) - NIE USUWAJ GO!</li>";
    echo "<li>Problem może być gdzie indziej - sprawdź czy gdzieś nie ma duplikatu</li>";
    echo "<li>W standardowej instalacji Laravel storage/ to normalny FOLDER</li>";
    echo "<li>Symlink 'storage' (bez ukośnika) powinien być w public/ i wskazywać na storage/app/public</li>";
    echo "</ol>";
} else {
    echo "<p class='error'><strong>❌ POWAŻNY PROBLEM</strong></p>";
    echo "<p>Brak storage/app/public - struktura projektu jest uszkodzona!</p>";
}

echo "</div>";
echo "<hr>";
echo "<p><strong>⚠️ USUŃ TEN PLIK (check-structure.php) PO SPRAWDZENIU!</strong></p>";
echo "</div></body></html>";
?>
