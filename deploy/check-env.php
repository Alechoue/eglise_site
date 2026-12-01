<?php

declare(strict_types=1);

$storagePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage';
$bootstrapCachePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'bootstrap' . DIRECTORY_SEPARATOR . 'cache';

function report_extension(string $name): string
{
    return extension_loaded($name) ? 'OK' : 'MANQUANTE';
}

function report_directory(string $label, string $path): void
{
    $exists = is_dir($path);
    $writable = $exists && is_writable($path);

    echo $label . ': ' . ($writable ? 'OK (accessible en écriture)' : 'NON ÉCRITABLE / INEXISTANT') . PHP_EOL;
}

echo '=== Diagnostic PHP de l’hébergeur ===' . PHP_EOL;
echo 'Version PHP: ' . PHP_VERSION . PHP_EOL;

$requiredExtensions = [
    'pdo_mysql',
    'mbstring',
    'openssl',
    'tokenizer',
    'xml',
    'ctype',
    'fileinfo',
    'intl',
    'gd',
];

foreach ($requiredExtensions as $extension) {
    echo 'Extension ' . $extension . ': ' . report_extension($extension) . PHP_EOL;
}

$gdInfo = function_exists('gd_info') ? gd_info() : null;
echo 'GD — support WebP: ' . (! empty($gdInfo['WebP Support']) ? 'OK' : 'ABSENT') . PHP_EOL;
echo 'GD — support JPEG: ' . (! empty($gdInfo['JPG Support']) || ! empty($gdInfo['JPEG Support']) ? 'OK' : 'ABSENT') . PHP_EOL;

report_directory('storage', $storagePath);
report_directory('bootstrap/cache', $bootstrapCachePath);

$intlAvailable = extension_loaded('intl');
echo PHP_EOL . 'Verdict intl: ' . ($intlAvailable ? 'OK — Filament peut fonctionner avec intl.' : 'PROBLÈME — intl est requis par Filament.') . PHP_EOL;

$gdWebpAvailable = ! empty($gdInfo['WebP Support']) && function_exists('imagewebp');
$gdJpegAvailable = (! empty($gdInfo['JPG Support']) || ! empty($gdInfo['JPEG Support'])) && function_exists('imagejpeg');
echo 'Verdict GD: ' . (
    $gdWebpAvailable
        ? 'OK — WebP disponible.'
        : ($gdJpegAvailable ? 'REPLI JPEG — WebP absent, le repli JPEG doit être utilisé.' : 'PROBLÈME — ni WebP ni JPEG exploitable.')
) . PHP_EOL;

echo PHP_EOL;
echo '<strong>SUPPRIMEZ CE FICHIER IMMÉDIATEMENT APRÈS UTILISATION.</strong>' . PHP_EOL;
