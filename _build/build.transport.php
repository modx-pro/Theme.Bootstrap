<?php
header('Content-Type: text/html; charset=utf-8');

set_time_limit(0);
error_reporting(E_ALL);
ini_set('display_errors', PHP_SAPI === 'cli' ? '1' : '0');

$mtime = microtime();
$mtime = explode(' ', $mtime);
$mtime = $mtime[1] + $mtime[0];
$tstart = $mtime;

$configPath = null;
$envCore = getenv('MODX_CORE_PATH');
if ($envCore && file_exists(rtrim($envCore, '/') . '/config/config.inc.php')) {
    $configPath = rtrim($envCore, '/') . '/config/config.inc.php';
} else {
    for ($i = 2; $i <= 5; $i++) {
        $path = dirname(__FILE__, $i) . '/core/config/config.inc.php';
        if (file_exists($path)) {
            $configPath = $path;
            break;
        }
    }
}
if (!$configPath) {
    die('MODx config.inc.php not found. Place Theme.Bootstrap inside MODx root (e.g. Extras/Theme.Bootstrap).');
}
require_once $configPath;
require_once MODX_CORE_PATH . 'model/modx/modx.class.php';
require_once dirname(__FILE__) . '/build.config.php';

echo '<pre>';
$modx = new modX();
$modx->initialize('mgr');
$modx->setLogLevel(xPDO::LOG_LEVEL_INFO);
$modx->setLogTarget('ECHO');
$modx->getService('error', 'error.modError');


$builderClass = $modx->loadClass('transport.modPackageBuilder', '', false, true);
if (!$builderClass || !class_exists($builderClass)) {
    die('Could not load the transport package builder.');
}
/** @var modPackageBuilder $builder */
$builder = new $builderClass($modx);
$builder->createPackage(PKG_NAME_LOWER, PKG_VERSION, PKG_RELEASE);
$builder->registerNamespace(PKG_NAME_LOWER, false, true, '{core_path}components/' . PKG_NAME_LOWER . '/');
$modx->log(modX::LOG_LEVEL_INFO, 'Created Transport Package and Namespace.');


// Load system settings
/** @var array $sources */
$settings = include $sources['data'] . 'transport.settings.php';
if (!is_array($settings)) {
    $modx->log(modX::LOG_LEVEL_ERROR, 'Could not package in settings.');
} else {
    $attributes = [
        xPDOTransport::UNIQUE_KEY => 'key',
        xPDOTransport::PRESERVE_KEYS => true,
        xPDOTransport::UPDATE_OBJECT => BUILD_SETTING_UPDATE,
    ];
    foreach ($settings as $setting) {
        $vehicle = $builder->createVehicle($setting, $attributes);
        $builder->putVehicle($vehicle);
    }
    $modx->log(modX::LOG_LEVEL_INFO, 'Packaged in ' . count($settings) . ' System Settings.');
}
unset($settings, $setting, $attributes);

// Create category
$modx->log(xPDO::LOG_LEVEL_INFO, 'Created category.');
/** @var modCategory $category */
$category = $modx->newObject('modCategory');
$category->set('id', 1);
$category->set('category', PKG_NAME);

// Add chunks
$package_chunks = [];
$chunks = include $sources['data'] . 'transport.chunks.php';
if (!is_array($chunks)) {
    $modx->log(modX::LOG_LEVEL_ERROR, 'Could not package in chunks.');
} else {
    $category->addMany($chunks);
    foreach ($chunks as $chunk) {
        $package_chunks[] = $chunk->name;
    }
    $modx->log(modX::LOG_LEVEL_INFO, 'Packaged in ' . count($chunks) . ' chunks.');
}

// Add templates
$package_templates = [];
$templates = include $sources['data'] . 'transport.templates.php';
if (!is_array($templates)) {
    $modx->log(modX::LOG_LEVEL_ERROR, 'Could not package in templates.');
} else {
    $category->addMany($templates);
    foreach ($templates as $template) {
        $package_templates[] = $template->get('templatename');
    }
    $modx->log(modX::LOG_LEVEL_INFO, 'Packaged in ' . count($templates) . ' templates.');
}

// Add snippets
$package_snippets = [];
$snippets = include $sources['data'] . 'transport.snippets.php';
if (!is_array($snippets)) {
    $modx->log(modX::LOG_LEVEL_ERROR, 'Could not package in snippets.');
} else {
    $category->addMany($snippets);
    foreach ($snippets as $snippet) {
        $package_snippets[] = $snippet->get('name');
    }
    $modx->log(modX::LOG_LEVEL_INFO, 'Packaged in ' . count($snippets) . ' snippets.');
}

// Create a filtered copy of the assets for the transport package.
// Source maps and the standalone Bootstrap build are development files and
// must not be shipped to production sites.
$distAssets = $sources['build'] . 'dist/assets/components/' . PKG_NAME_LOWER;
$removeTree = function ($path) use (&$removeTree) {
    if (is_dir($path)) {
        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($items as $item) {
            $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }
        rmdir($path);
    }
};
$copyTree = function ($source, $target, array $excludeFiles, array $excludeExtensions) use (&$copyTree) {
    if (!is_dir($source)) {
        return false;
    }
    if (!is_dir($target) && !mkdir($target, 0777, true) && !is_dir($target)) {
        return false;
    }
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($items as $item) {
        $relative = substr($item->getPathname(), strlen($source));
        if ($item->isDir()) {
            if (!is_dir($target . $relative)) {
                mkdir($target . $relative, 0777, true);
            }
            continue;
        }
        if (in_array($item->getBasename(), $excludeFiles, true)) {
            continue;
        }
        if (in_array(strtolower($item->getExtension()), $excludeExtensions, true)) {
            continue;
        }
        if (!is_dir(dirname($target . $relative))) {
            mkdir(dirname($target . $relative), 0777, true);
        }
        copy($item->getPathname(), $target . $relative);
    }
    return true;
};
$removeTree($sources['build'] . 'dist');
if (!$copyTree($sources['source_assets'], $distAssets, ['bootstrap.min.js'], ['map'])) {
    $modx->log(modX::LOG_LEVEL_ERROR, 'Could not prepare filtered assets for the package.');
}
unset($removeTree, $copyTree);

// Create category vehicle
$attr = [
    xPDOTransport::UNIQUE_KEY => 'category',
    xPDOTransport::PRESERVE_KEYS => false,
    xPDOTransport::UPDATE_OBJECT => true,
    xPDOTransport::ABORT_INSTALL_ON_VEHICLE_FAIL => true,
    xPDOTransport::RELATED_OBJECTS => true,
    xPDOTransport::RELATED_OBJECT_ATTRIBUTES => [
        'Chunks' => [
            xPDOTransport::PRESERVE_KEYS => false,
            xPDOTransport::UPDATE_OBJECT => BUILD_CHUNK_UPDATE,
            xPDOTransport::UNIQUE_KEY => 'name',
        ],
        'Templates' => [
            xPDOTransport::PRESERVE_KEYS => false,
            xPDOTransport::UPDATE_OBJECT => BUILD_TEMPLATE_UPDATE,
            xPDOTransport::UNIQUE_KEY => 'templatename',
        ],
        'Snippets' => [
            xPDOTransport::PRESERVE_KEYS => false,
            xPDOTransport::UPDATE_OBJECT => BUILD_TEMPLATE_UPDATE,
            xPDOTransport::UNIQUE_KEY => 'name',
        ],


    ],
];
$vehicle = $builder->createVehicle($category, $attr);

// Now pack in resolvers
$vehicle->resolve('file', [
    'source' => $distAssets,
    'target' => "return MODX_ASSETS_PATH . 'components/';",
]);
$vehicle->resolve('file', [
    'source' => $sources['source_core'],
    'target' => "return MODX_CORE_PATH . 'components/';",
]);

/** @var array $BUILD_RESOLVERS */
foreach ($BUILD_RESOLVERS as $resolver) {
    if ($vehicle->resolve('php', ['source' => $sources['resolvers'] . 'resolve.' . $resolver . '.php'])) {
        $modx->log(modX::LOG_LEVEL_INFO, 'Added resolver "' . $resolver . '" to category.');
    } else {
        $modx->log(modX::LOG_LEVEL_INFO, 'Could not add resolver "' . $resolver . '" to category.');
    }
}

flush();
$builder->putVehicle($vehicle);

// Now pack in the license file, readme and setup options
$builder->setPackageAttributes([
    'changelog' => file_get_contents($sources['docs'] . 'changelog.txt'),
    'license' => file_get_contents($sources['docs'] . 'license.txt'),
    'readme' => file_get_contents($sources['docs'] . 'readme.txt'),
    'chunks' => $package_chunks,
    'templates' => $package_templates,
    'setup-options' => [
        'source' => $sources['build'] . 'setup.options.php',
    ],
    'requires' => [
        'php' => '>=7.4.0',
        'modx' => '>=2.8.0 <4.0.0',
    ],
]);
$modx->log(modX::LOG_LEVEL_INFO, 'Added package attributes and setup options.');

// Zip up package
$modx->log(modX::LOG_LEVEL_INFO, 'Packing up transport package zip...');
$builder->pack();
$modx->log(modX::LOG_LEVEL_INFO, "\n<br />Package Built.<br />");

$mtime = microtime();
$mtime = explode(" ", $mtime);
$mtime = $mtime[1] + $mtime[0];
$tend = $mtime;
$totalTime = ($tend - $tstart);
$totalTime = sprintf("%2.4f s", $totalTime);

$signature = $builder->getSignature();
if (defined('PKG_AUTO_INSTALL') && PKG_AUTO_INSTALL) {
    $sig = explode('-', $signature);
    $versionSignature = explode('.', $sig[1]);

    $packageClass = $modx->loadClass('transport.modTransportPackage', '', false, true);
if (!$packageClass || !class_exists($packageClass)) {
    $modx->log(xPDO::LOG_LEVEL_ERROR, 'Could not load the transport package class.');
    return;
}
/** @var modTransportPackage $package */
if (!$package = $modx->getObject($packageClass, ['signature' => $signature])) {
    $package = $modx->newObject($packageClass);
    $package->set('signature', $signature);
    $package->fromArray([
        'created' => date('Y-m-d H:i:s'),
        'updated' => null,
        'state' => 1,
        'workspace' => 1,
        'provider' => 0,
        'source' => $signature . '.transport.zip',
        'package_name' => PKG_NAME,
        'version_major' => $versionSignature[0],
        'version_minor' => !empty($versionSignature[1]) ? $versionSignature[1] : 0,
        'version_patch' => !empty($versionSignature[2]) ? $versionSignature[2] : 0,
    ]);
    if (!empty($sig[2])) {
        $r = preg_split('/([0-9]+)/', $sig[2], -1, PREG_SPLIT_DELIM_CAPTURE);
        if (is_array($r) && !empty($r)) {
            $package->set('release', $r[0]);
            $package->set('release_index', ($r[1] ?? '0'));
        } else {
            $package->set('release', $sig[2]);
        }
    }
    $package->save();
}

if ($package instanceof modTransportPackage) {
    $package->xpdo->packages['MODX\\Revolution\\'] = $package->xpdo->packages['Revolution'];
}
if ($package->install()) {
    $modx->runProcessor('System/ClearCache');
}
}
$modx->log(modX::LOG_LEVEL_INFO, "\n<br />Execution time: {$totalTime}\n");
echo '</pre>';

if (!empty($_GET['download'])) {
    echo '<script>document.location.href = "/core/packages/' . $signature . '.transport.zip' . '";</script>';
}