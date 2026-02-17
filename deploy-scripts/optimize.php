<?php
/**
 * OPTIMIZE.PHP - Cache konfiguracji, routingu i widoków
 * 
 * WGRAJ DO: /public_html/preview/optimize.php
 * URUCHOM: https://preview.acroclinic.pl/optimize.php
 * USUŃ: Natychmiast po wykonaniu!
 */

set_time_limit(120);

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'>";
echo "<style>body{font-family:Arial,sans-serif;padding:20px;background:#f5f5f5;}";
echo ".box{background:white;padding:20px;border-radius:8px;max-width:800px;margin:20px auto;box-shadow:0 2px 8px rgba(0,0,0,0.1);}";
echo "h2{color:#333;border-bottom:2px solid #1a1a2e;padding-bottom:10px;}";
echo ".check{color:green;font-size:20px;} .error{color:red;font-weight:bold;}";
echo "</style></head><body>";

echo "<div class='box'>";
echo "<h1>⚡ Optymalizacja Laravel</h1>";

try {
    require __DIR__ . '/vendor/autoload.php';
    $app = require_once __DIR__ . '/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

    // Config cache
    echo "<h2>🔧 Cachowanie konfiguracji...</h2>";
    $kernel->call('config:cache');
    echo "<p class='check'>✅ Config cache utworzony</p>";

    // Route cache
    echo "<h2>🛣️ Cachowanie routingu...</h2>";
    $kernel->call('route:cache');
    echo "<p class='check'>✅ Route cache utworzony</p>";

    // View cache
    echo "<h2>👁️ Kompilacja widoków Blade...</h2>";
    $kernel->call('view:cache');
    echo "<p class='check'>✅ View cache utworzony</p>";

    echo "<hr>";
    echo "<h2 style='color:green;'>✅ OPTYMALIZACJA ZAKOŃCZONA!</h2>";
    echo "<p>Strona powinna teraz działać szybciej.</p>";

} catch (Exception $e) {
    echo "<h2 class='error'>❌ BŁĄD!</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}

echo "<hr>";
echo "<p><strong>⚠️ USUŃ TEN PLIK (optimize.php) NATYCHMIAST!</strong></p>";
echo "</div></body></html>";
?>
