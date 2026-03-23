@echo off
echo ================================================
echo  Ski Brew POS - Offline Asset Setup
echo  Run this ONCE while you have internet access
echo ================================================
echo.

:: Step 1: Create folders
echo [1/3] Creating asset folders...
if not exist "public\css" mkdir public\css
if not exist "public\js"  mkdir public\js
echo Done.
echo.

:: Step 2: Download assets
echo [2/3] Downloading CSS and JS files...
curl -L "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"        -o "public\css\bootstrap.min.css"
curl -L "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"   -o "public\js\bootstrap.bundle.min.js"
curl -L "https://unpkg.com/alpinejs@3.14.0/dist/cdn.min.js"                              -o "public\js\alpine.min.js"
curl -L "https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"             -o "public\js\chart.min.js"
echo Done.
echo.

:: Step 3: Patch blade files using PHP
echo [3/3] Patching CDN links in blade files...
php -r "
$dir = 'resources/views';
$replacements = [
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css'        => \"{{ asset('css/bootstrap.min.css') }}\",
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js'   => \"{{ asset('js/bootstrap.bundle.min.js') }}\",
    'https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js'                               => \"{{ asset('js/alpine.min.js') }}\",
    'https://cdn.jsdelivr.net/npm/chart.js'                                           => \"{{ asset('js/chart.min.js') }}\",
];
$blades = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
foreach ($blades as $file) {
    if ($file->getExtension() !== 'php') continue;
    $content = file_get_contents($file);
    $new = str_replace(array_keys($replacements), array_values($replacements), $content);
    if ($new !== $content) {
        file_put_contents($file, $new);
        echo 'Patched: ' . $file->getFilename() . PHP_EOL;
    }
}
echo 'All blade files checked.' . PHP_EOL;
"
echo.

echo ================================================
echo  DONE! Your system is now fully offline-ready.
echo  Run this from your Laravel project root folder.
echo ================================================
pause
