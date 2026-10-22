<?php
// ═══════════════════════════════════════════════════════════
//  🔍 Laravel InfinityFree Diagnostic Tool
//  ارفع هذا الملف على /htdocs/check.php وافتحه في المتصفح
//  احذفه بعد ما تخلص منه!
// ═══════════════════════════════════════════════════════════

// حماية بسيطة
if (!isset($_GET['go'])) {
    die('<h2>Add ?go=1 to the URL to run diagnostics</h2>');
}

echo '<style>body{font-family:monospace;background:#111;color:#eee;padding:20px;}
.ok{color:#4ade80;}.err{color:#f87171;}.warn{color:#fbbf24;}.info{color:#60a5fa;}
h2{color:#818cf8;}hr{border-color:#333;}
</style>';
echo '<h1>🔍 Diagnostic Results</h1><hr>';

$root = __DIR__;
$laravelRoot = $root . '/mahmoud';

// 1. PHP Version
echo '<h2>1. PHP Version</h2>';
$phpVersion = phpversion();
echo version_compare($phpVersion, '8.1', '>=')
    ? "<span class='ok'>✅ PHP $phpVersion</span>"
    : "<span class='err'>❌ PHP $phpVersion — Need 8.1+</span>";
echo '<br>';

// 2. mahmoud/ folder exists
echo '<h2>2. Laravel Root Folder</h2>';
echo is_dir($laravelRoot)
    ? "<span class='ok'>✅ /htdocs/mahmoud/ EXISTS</span>"
    : "<span class='err'>❌ /htdocs/mahmoud/ NOT FOUND — Check folder name!</span>";
echo '<br>';

// 3. vendor/autoload.php
echo '<h2>3. Composer Autoloader</h2>';
$autoload = $laravelRoot . '/vendor/autoload.php';
echo file_exists($autoload)
    ? "<span class='ok'>✅ vendor/autoload.php exists</span>"
    : "<span class='err'>❌ vendor/autoload.php MISSING — Run: composer install</span>";
echo '<br>';

// 4. bootstrap/app.php
echo '<h2>4. Bootstrap File</h2>';
$bootstrap = $laravelRoot . '/bootstrap/app.php';
echo file_exists($bootstrap)
    ? "<span class='ok'>✅ bootstrap/app.php exists</span>"
    : "<span class='err'>❌ bootstrap/app.php MISSING</span>";
echo '<br>';

// 5. .env file
echo '<h2>5. .env File</h2>';
$env = $laravelRoot . '/.env';
if (file_exists($env)) {
    echo "<span class='ok'>✅ .env exists</span><br>";
    $envContent = file_get_contents($env);
    preg_match('/APP_ENV=(.+)/', $envContent, $m);
    echo "APP_ENV: <span class='info'>" . ($m[1] ?? 'not found') . "</span><br>";
    preg_match('/DB_HOST=(.+)/', $envContent, $m);
    echo "DB_HOST: <span class='info'>" . ($m[1] ?? 'not found') . "</span><br>";
} else {
    echo "<span class='err'>❌ .env MISSING — Upload .env to /htdocs/mahmoud/</span>";
}
echo '<br>';

// 6. Storage directories
echo '<h2>6. Storage Directories (writable?)</h2>';
$storageDirs = [
    '/storage/framework/sessions',
    '/storage/framework/views',
    '/storage/framework/cache/data',
    '/storage/logs',
];
foreach ($storageDirs as $dir) {
    $full = $laravelRoot . $dir;
    if (!is_dir($full)) {
        echo "<span class='err'>❌ MISSING: mahmoud$dir</span><br>";
    } elseif (!is_writable($full)) {
        echo "<span class='warn'>⚠️ NOT WRITABLE: mahmoud$dir — chmod 755</span><br>";
    } else {
        echo "<span class='ok'>✅ OK: mahmoud$dir</span><br>";
    }
}
echo '<br>';

// 7. PHP Extensions
echo '<h2>7. Required PHP Extensions</h2>';
$required = ['pdo', 'pdo_mysql', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'json', 'bcmath', 'fileinfo'];
foreach ($required as $ext) {
    echo extension_loaded($ext)
        ? "<span class='ok'>✅ $ext</span> "
        : "<span class='err'>❌ $ext MISSING</span> ";
}
echo '<br><br>';

// 8. Try to boot Laravel
echo '<h2>8. Laravel Boot Test</h2>';
if (file_exists($autoload) && file_exists($bootstrap)) {
    try {
        require_once $autoload;
        echo "<span class='ok'>✅ Autoloader loaded OK</span><br>";
        // Try loading the app
        $app = require_once $bootstrap;
        echo "<span class='ok'>✅ Laravel bootstrap/app.php loaded OK</span><br>";
    } catch (\Throwable $e) {
        echo "<span class='err'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</span><br>";
        echo "<span class='warn'>File: " . htmlspecialchars($e->getFile()) . " Line: " . $e->getLine() . "</span><br>";
    }
} else {
    echo "<span class='err'>❌ Cannot test — files missing (see above)</span>";
}

echo '<hr><p class="warn">⚠️ DELETE this file after debugging! (check.php)</p>';
