<?php

$requiredExtensions = [
    'pdo',
    'pdo_mysql',
    'mbstring',
    'openssl',
    'json',
    'fileinfo',
    'tokenizer',
    'ctype',
    'xml',
    'bcmath',
    'curl',
    'intl',
    'zip',
];

echo "<h2>PHP Extension Check</h2>";
echo "<p><strong>PHP Version:</strong> " . PHP_VERSION . "</p>";
echo "<hr>";

foreach ($requiredExtensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ <strong>$ext</strong> is enabled<br>";
    } else {
        echo "❌ <strong>$ext</strong> is MISSING<br>";
    }
}

echo "<hr>";
echo "<p><strong>Loaded php.ini:</strong> " . php_ini_loaded_file() . "</p>";

?>
