<?php
/**
 * MIGRATE.PHP - Wykonanie migracji i seedingu bazy danych
 * 
 * WGRAJ DO: /public_html/preview/migrate.php
 * URUCHOM: https://preview.acroclinic.pl/migrate.php
 * USUŃ: Natychmiast po wykonaniu!
 */

set_time_limit(300); // 5 minut na wykonanie

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'>";
echo "<style>body{font-family:Arial,sans-serif;padding:20px;background:#f5f5f5;}";
echo ".box{background:white;padding:20px;border-radius:8px;max-width:800px;margin:20px auto;box-shadow:0 2px 8px rgba(0,0,0,0.1);}";
echo "h2{color:#333;border-bottom:2px solid #1a1a2e;padding-bottom:10px;}";
echo "pre{background:#f8f8f8;padding:15px;border-radius:4px;overflow-x:auto;font-size:13px;}";
echo ".success{color:green;font-weight:bold;} .error{color:red;font-weight:bold;}";
echo "</style></head><body>";

echo "<div class='box'>";
echo "<h1>🚀 Migracje i Seeding</h1>";

try {
    require __DIR__ . '/vendor/autoload.php';
    $app = require_once __DIR__ . '/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

    // Sprawdź połączenie z bazą
    echo "<h2>🔌 Test połączenia z bazą danych...</h2>";
    try {
        $pdo = DB::connection()->getPdo();
        echo "<p class='success'>✅ Połączenie z bazą OK!</p>";
        echo "<p>Driver: " . $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) . "</p>";
    } catch (Exception $e) {
        echo "<p class='error'>❌ Błąd połączenia: " . $e->getMessage() . "</p>";
        echo "</div></body></html>";
        exit;
    }

    // Migracje
    echo "<h2>📋 Wykonywanie migracji...</h2>";
    $kernel->call('migrate', ['--force' => true]);
    echo "<pre>" . $kernel->output() . "</pre>";

    // Seeding
    echo "<h2>🌱 Wykonywanie seedingu...</h2>";
    $kernel->call('db:seed', ['--force' => true]);
    echo "<pre>" . $kernel->output() . "</pre>";

    echo "<h2 class='success'>✅ ZAKOŃCZONO POMYŚLNIE!</h2>";
    echo "<p>Przejdź na stronę główną: <a href='/'>https://preview.acroclinic.pl</a></p>";

} catch (Exception $e) {
    echo "<h2 class='error'>❌ BŁĄD!</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<hr>";
echo "<p><strong>⚠️ USUŃ TEN PLIK (migrate.php) NATYCHMIAST!</strong></p>";
echo "</div></body></html>";
?>
