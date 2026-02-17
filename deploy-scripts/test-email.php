<?php
/**
 * TEST-EMAIL.PHP - Pełna diagnostyka email na LH.pl
 * 
 * WGRAJ DO: /public_html/preview/test-email.php
 * URUCHOM: https://preview.acroclinic.pl/test-email.php
 * USUŃ: Natychmiast po sprawdzeniu!
 */

set_time_limit(30);

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'>";
echo "<style>body{font-family:Arial,sans-serif;padding:20px;background:#f5f5f5;}";
echo ".box{background:white;padding:20px;border-radius:8px;max-width:900px;margin:20px auto;box-shadow:0 2px 8px rgba(0,0,0,0.1);}";
echo "h2{color:#333;border-bottom:2px solid #1a1a2e;padding-bottom:10px;}";
echo ".ok{color:green;font-weight:bold;} .err{color:red;font-weight:bold;} .warn{color:orange;font-weight:bold;}";
echo "pre{background:#f8f8f8;padding:15px;border-radius:4px;font-size:12px;overflow-x:auto;}";
echo ".info{background:#e8f4ff;padding:12px;border-radius:6px;border-left:4px solid #2196F3;margin:10px 0;}";
echo "table{width:100%;border-collapse:collapse;margin:10px 0;} td,th{padding:8px 12px;border:1px solid #ddd;text-align:left;}";
echo "th{background:#f0f0f0;}";
echo "</style></head><body>";

echo "<div class='box'>";
echo "<h1>🔍 Pełna diagnostyka email - LH.pl</h1>";

// ===== 1. PHP INFO =====
echo "<h2>1️⃣ Konfiguracja PHP</h2>";
echo "<table>";

// Sprawdź disable_functions
$disabled = ini_get('disable_functions');
$mailDisabled = stripos($disabled, 'mail') !== false;
echo "<tr><td>PHP Version</td><td>" . phpversion() . "</td></tr>";
echo "<tr><td>mail() w disable_functions?</td><td>" . ($mailDisabled ? "<span class='err'>TAK - ZABLOKOWANA!</span>" : "<span class='ok'>NIE - dostępna</span>") . "</td></tr>";
echo "<tr><td>sendmail_path</td><td><code>" . (ini_get('sendmail_path') ?: '<brak>') . "</code></td></tr>";
echo "<tr><td>sendmail_from</td><td><code>" . (ini_get('sendmail_from') ?: '<brak>') . "</code></td></tr>";
echo "<tr><td>SMTP (Windows)</td><td><code>" . (ini_get('SMTP') ?: '<brak>') . "</code></td></tr>";
echo "<tr><td>smtp_port</td><td><code>" . (ini_get('smtp_port') ?: '<brak>') . "</code></td></tr>";

// Sprawdź czy exec/shell_exec dostępne
$execDisabled = stripos($disabled, 'exec') !== false;
echo "<tr><td>exec() dostępne?</td><td>" . ($execDisabled ? "<span class='err'>NIE</span>" : "<span class='ok'>TAK</span>") . "</td></tr>";
echo "</table>";

if ($disabled) {
    echo "<details><summary>📋 Pełna lista disable_functions (kliknij)</summary>";
    echo "<pre>" . wordwrap($disabled, 80, "\n", true) . "</pre>";
    echo "</details>";
}

// ===== 2. Test połączeń sieciowych =====
echo "<h2>2️⃣ Test połączeń SMTP</h2>";
echo "<table>";
echo "<tr><th>Host</th><th>Port</th><th>Status</th><th>Czas</th></tr>";

$hosts = [
    ['localhost', 25],
    ['localhost', 587],
    ['127.0.0.1', 25],
    ['smtp.lh.pl', 25],
    ['smtp.lh.pl', 587],
    ['smtp.lh.pl', 465],
    ['mail-server383307.lh.pl', 25],
    ['mail-server383307.lh.pl', 587],
    ['mail-server383307.lh.pl', 465],
];

foreach ($hosts as [$host, $port]) {
    $start = microtime(true);
    $fp = @fsockopen($host, $port, $errno, $errstr, 3);
    $time = round((microtime(true) - $start) * 1000);
    
    if ($fp) {
        $banner = @fgets($fp, 512);
        fclose($fp);
        echo "<tr><td>$host</td><td>$port</td><td><span class='ok'>✅ POŁĄCZONO</span><br><small>" . htmlspecialchars(trim($banner)) . "</small></td><td>{$time}ms</td></tr>";
    } else {
        echo "<tr><td>$host</td><td>$port</td><td><span class='err'>❌ $errstr</span></td><td>{$time}ms</td></tr>";
    }
}
echo "</table>";

// ===== 3. Test PHP mail() =====
echo "<h2>3️⃣ Test wysyłki</h2>";

if (!isset($_POST['test_email'])) {
    echo "<form method='POST'>";
    echo "<p><label>Twój adres email:<br>";
    echo "<input type='email' name='test_email' required style='width:100%;padding:10px;font-size:14px;'>";
    echo "</label></p>";
    echo "<p><label>Metoda:<br>";
    echo "<select name='method' style='width:100%;padding:10px;font-size:14px;'>";
    if (!$mailDisabled) {
        echo "<option value='php_mail'>PHP mail() - wbudowana</option>";
    }
    echo "<option value='sendmail'>Laravel sendmail</option>";
    echo "<option value='smtp_local'>Laravel SMTP localhost:25</option>";
    echo "<option value='smtp_lh'>Laravel SMTP smtp.lh.pl (obecny .env)</option>";
    echo "</select>";
    echo "</label></p>";
    echo "<button type='submit' style='background:#1a1a2e;color:white;padding:12px 24px;border:none;border-radius:6px;font-size:16px;cursor:pointer;'>Wyślij test</button>";
    echo "</form>";
} else {
    $testEmail = $_POST['test_email'];
    $method = $_POST['method'] ?? 'php_mail';
    
    echo "<p>Do: <strong>$testEmail</strong> | Metoda: <strong>$method</strong></p>";
    
    if ($method === 'php_mail') {
        $subject = '=?UTF-8?B?' . base64_encode('Test email - Acroclinic') . '?=';
        $body = "Test email z Acroclinic Dziennik.\r\nData: " . date('Y-m-d H:i:s') . "\r\nMetoda: PHP mail()";
        $headers = "From: kontakt@acroclinic.pl\r\nContent-Type: text/plain; charset=UTF-8\r\n";
        
        // Włącz raportowanie błędów
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        
        $result = mail($testEmail, $subject, $body, $headers);
        
        if ($result) {
            echo "<p class='ok'>✅ mail() zwróciło TRUE - email powinien dojść!</p>";
        } else {
            echo "<p class='err'>❌ mail() zwróciło FALSE</p>";
            $err = error_get_last();
            if ($err) echo "<pre>" . print_r($err, true) . "</pre>";
        }
    } else {
        try {
            require __DIR__ . '/vendor/autoload.php';
            $app = require_once __DIR__ . '/bootstrap/app.php';
            $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
            
            if ($method === 'sendmail') {
                config(['mail.default' => 'sendmail']);
                config(['mail.mailers.sendmail' => [
                    'transport' => 'sendmail',
                    'path' => '/usr/sbin/sendmail -t -i',
                ]]);
            } elseif ($method === 'smtp_local') {
                config(['mail.default' => 'smtp']);
                config(['mail.mailers.smtp' => [
                    'transport' => 'smtp',
                    'host' => '127.0.0.1',
                    'port' => 25,
                    'encryption' => null,
                    'username' => null,
                    'password' => null,
                ]]);
            }
            
            \Illuminate\Support\Facades\Mail::raw(
                "Test email z Acroclinic Dziennik.\r\nData: " . date('Y-m-d H:i:s') . "\r\nMetoda: Laravel $method",
                function ($msg) use ($testEmail) {
                    $msg->to($testEmail)->from('kontakt@acroclinic.pl', 'Acroclinic Dziennik')->subject('Test - Acroclinic');
                }
            );
            echo "<p class='ok'>✅ Email wysłany! Sprawdź skrzynkę (też SPAM).</p>";
        } catch (\Exception $e) {
            echo "<p class='err'>❌ Błąd:</p>";
            echo "<pre>" . $e->getMessage() . "</pre>";
        }
    }
    echo "<p><a href='test-email.php'>« Nowy test</a></p>";
}

echo "<hr><p><strong>⚠️ USUŃ TEN PLIK PO SPRAWDZENIU!</strong></p>";
echo "</div></body></html>";
?>
