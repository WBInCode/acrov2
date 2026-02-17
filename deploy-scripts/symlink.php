<?php
/**
 * SYMLINK.PHP - Tworzenie symlinku do storage
 * 
 * WGRAJ DO: /public_html/preview/symlink.php
 * URUCHOM: https://preview.acroclinic.pl/symlink.php
 * USUŃ: Natychmiast po wykonaniu!
 */

// Ścieżki
$target_dir = __DIR__ . '/storage/app/public';  // Tu się znajdują publiczne pliki
$link_path = __DIR__ . '/storage';               // Tu powinien być symlink
$backup_path = __DIR__ . '/storage_old_backup';  // Backup starego folderu

echo "<h2>🔗 Tworzenie symlinku storage...</h2>";

// Sprawdź czy główny folder storage/app/public istnieje
if (!is_dir($target_dir)) {
    echo "<p style='color: red;'>❌ Folder storage/app/public nie istnieje!</p>";
    echo "<p>Struktura projektu jest nieprawidłowa. Sprawdź czy wszystkie pliki zostały wgrane.</p>";
    echo "<hr><p><strong>⚠️ USUŃ TEN PLIK (symlink.php)!</strong></p>";
    exit;
}

// Sprawdź co jest w lokalizacji gdzie ma być symlink
if (file_exists($link_path)) {
    if (is_link($link_path)) {
        // Jest już symlink
        echo "<p style='color: green;'>✅ Symlink już istnieje!</p>";
        echo "<p>Target: <code>" . readlink($link_path) . "</code></p>";
    } else {
        // Jest folder lub plik - trzeba go przenieść
        echo "<p style='color: orange;'>⚠️ W lokalizacji symlinku jest folder/plik!</p>";
        echo "<p>Próbuję zmienić nazwę na storage_old_backup...</p>";
        
        if (rename($link_path, $backup_path)) {
            echo "<p style='color: green;'>✅ Stary folder przeniesiony!</p>";
            
            // Teraz utwórz symlink
            if (symlink('storage/app/public', $link_path)) {
                echo "<p style='color: green;'>✅ Symlink utworzony pomyślnie!</p>";
                echo "<p><strong>Możesz usunąć folder 'storage_old_backup' jeśli nie zawiera ważnych plików.</strong></p>";
            } else {
                echo "<p style='color: red;'>❌ Nie udało się utworzyć symlinku!</p>";
                echo "<p>Spróbuj ręcznie: usuń folder 'storage' i uruchom ponownie.</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ Nie udało się zmienić nazwy!</p>";
            echo "<p>Usuń folder/plik 'storage' ręcznie w Menedżerze plików i uruchom ponownie.</p>";
        }
    }
} else {
    // Nie ma nic - utwórz symlink
    if (symlink('storage/app/public', $link_path)) {
        echo "<p style='color: green;'>✅ Symlink utworzony pomyślnie!</p>";
    } else {
        echo "<p style='color: red;'>❌ Nie udało się utworzyć symlinku!</p>";
    }
}

echo "<hr>";
echo "<p><strong>⚠️ USUŃ TEN PLIK (symlink.php) NATYCHMIAST PO WYKONANIU!</strong></p>";
?>
