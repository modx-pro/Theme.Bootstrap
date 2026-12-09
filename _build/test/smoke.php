<?php
$root = dirname(__FILE__, 3) . '/';
$errors = [];

$requiredFiles = [
    'core/components/themebootstrap/elements/chunks/head.tpl',
    'core/components/themebootstrap/elements/chunks/footer.tpl',
    'core/components/themebootstrap/elements/chunks/scripts.tpl',
    'assets/components/themebootstrap/js/jquery-3.7.1.min.js',
    'assets/components/themebootstrap/js/jquery-4.0.0.min.js',
];
foreach ($requiredFiles as $file) {
    if (!file_exists($root . $file)) {
        $errors[] = 'Missing file: ' . $file;
    }
}

$chunksDir = $root . 'core/components/themebootstrap/elements/chunks/';
foreach (glob($chunksDir . '*.tpl') as $file) {
    if (preg_match('/\[\[\+\s*classes\s*\]\]/', file_get_contents($file))) {
        $errors[] = 'Dead placeholder [[+classes]] in ' . basename($file);
    }
}

if ($errors) {
    foreach ($errors as $error) {
        fwrite(STDERR, $error . PHP_EOL);
    }
    exit(1);
}

echo "Smoke checks passed.\n";