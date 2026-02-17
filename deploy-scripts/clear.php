<?php
/**
 * CLEAR.PHP - Czyszczenie cache (użyj gdy zmienisz .env lub routing)
 * 
 * WGRAJ DO: /public_html/preview/clear.php
 * URUCHOM: https://preview.acroclinic.pl/clear.php
 * USUŃ: Po wykonaniu
 */

set_time_limit(120);

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'>";
echo "<style>body{font-family:Arial,sans-serif;padding:20px;background:#f5f5f5;}";
echo ".box{background:white;padding:20px;border-radius:8px;max-width:800px;margin:20px auto;box-shadow:0 2px 8px rgba(0,0,0,0.1);}";
echo "h2{color:#333;border-bottom:2px solid #1a1a2e;padding-bottom:10px;}";
echo ".check{color:green;font-size:20px;}";
echo "</style></head><body>";

echo "<div class='box'>";
echo "<h1>🧹 Czyszczenie Cache</h1>";
echo "<p>Użyj tego gdy zmieniłeś .env, routing lub konfigurację.</p>";

try {
    require __DIR__ . '/vendor/autoload.php';
    $app = require_once __DIR__ . '/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

    echo "<h2>🗑️ Czyszczenie...</h2>";

    $kernel->call('config:clear');
    echo "<p class='check'>✅ Config cache wyczyszczony</p>";

    $kernel->call('route:clear');
    echo "<p class='check'>✅ Route cache wyczyszczony</p>";

    $kernel->call('view:clear');
    echo "<p class='check'>✅ View cache wyczyszczony</p>";

    $kernel->call('cache:clear');
    echo "<p class='check'>✅ Application cache wyczyszczony</p>";

    echo "<hr>";
    echo "<h2 style='color:green;'>✅ CACHE WYCZYSZCZONY!</h2>";
    echo "<p>Teraz możesz ponownie uruchomić <a href='optimize.php'>optimize.php</a></p>";

} catch (Exception $e) {
    echo "<h2 style='color:red;'>❌ BŁĄD!</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}

echo "<hr>";
echo "<p><strong>⚠️ USUŃ TEN PLIK (clear.php) PO WYKONANIU!</strong></p>";
echo "</div></body></html>";
?>
