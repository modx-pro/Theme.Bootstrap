<?php
/** @var xPDOTransport $transport */
if (!$transport->xpdo || !($transport instanceof xPDOTransport)) {
    return false;
}

/** @var modX $modx */
$modx =& $transport->xpdo;

$packages = [];
$versionData = $modx->getVersionData();
$fullVersion = isset($versionData['full_version']) ? $versionData['full_version'] : '';
if (version_compare($fullVersion, '3.0.0', '>=')) {
    $packages['pdoTools'] = [
        'version' => '3.1.1-pl',
        'service_url' => 'modstore.pro',
    ];
} else {
    $packages['pdoTools'] = [
        'version' => '2.14.1-pl',
        'service_url' => 'modstore.pro',
    ];
}

$downloadPackage = function ($src, $dst) use ($modx) {
    if ($src === '' || $src === false) {
        return false;
    }
    if (ini_get('allow_url_fopen')) {
        $file = @file_get_contents($src);
    } elseif (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $src);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 180);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        $file = curl_exec($ch);
    } else {
        return false;
    }

    if ($file === false || $file === '' || $file === null) {
        return false;
    }
    if (@file_put_contents($dst, $file) === false) {
        return false;
    }

    return file_exists($dst) && filesize($dst) > 0;
};

$installPackage = function ($packageName, $options = []) use ($modx, $downloadPackage) {
    /** @var modTransportProvider $provider */
    $provider = null;
    if (!empty($options['service_url'])) {
        $provider = $modx->getObject('transport.modTransportProvider', [
            'service_url:LIKE' => '%' . $options['service_url'] . '%',
        ]);
    }
    if (empty($provider)) {
        $provider = $modx->getObject('transport.modTransportProvider', 1);
    }
    if (empty($provider)) {
        return [
            'success' => 0,
            'message' => 'No transport provider is available to download <b>' . $packageName . '</b>.',
        ];
    }

    $modx->getVersionData();
    $productVersion = $modx->version['code_name'] . '-' . $modx->version['full_version'];

    $response = $provider->request('package', 'GET', [
        'supports' => $productVersion,
        'query' => $packageName,
    ]);

    if (empty($response) || empty($response->response)) {
        return [
            'success' => 0,
            'message' => 'Empty response from provider while searching for <b>' . $packageName . '</b>.',
        ];
    }

    $foundPackages = @simplexml_load_string($response->response);
    if ($foundPackages === false) {
        return [
            'success' => 0,
            'message' => 'Invalid XML response from provider while searching for <b>' . $packageName . '</b>.',
        ];
    }

    foreach ($foundPackages as $foundPackage) {
        /** @var SimpleXMLElement $foundPackage */
        if (!isset($foundPackage->name) || !preg_match('#^' . $packageName . '\b#i', (string)$foundPackage->name)) {
            continue;
        }
        $sig = explode('-', (string)$foundPackage->signature);
        $versionSignature = explode('.', isset($sig[1]) ? $sig[1] : '');
        $url = isset($foundPackage->location) ? (string)$foundPackage->location : '';
        $dst = $modx->getOption('core_path') . 'packages/' . (string)$foundPackage->signature . '.transport.zip';

        if (!$downloadPackage($url, $dst)) {
            return [
                'success' => 0,
                'message' => 'Could not download package <b>' . $packageName . '</b>.',
            ];
        }

        $packageClass = $modx->loadClass('transport.modTransportPackage', '', false, true);
        if (!$packageClass || !class_exists($packageClass)) {
            return [
                'success' => 0,
                'message' => 'Could not load the transport package class.',
            ];
        }

        /** @var modTransportPackage $package */
        $package = $modx->newObject($packageClass);
        $package->set('signature', (string)$foundPackage->signature);
        $package->fromArray([
            'created' => date('Y-m-d H:i:s'),
            'updated' => null,
            'state' => 1,
            'workspace' => 1,
            'provider' => $provider->get('id'),
            'source' => (string)$foundPackage->signature . '.transport.zip',
            'package_name' => $packageName,
            'version_major' => isset($versionSignature[0]) ? $versionSignature[0] : 0,
            'version_minor' => !empty($versionSignature[1]) ? $versionSignature[1] : 0,
            'version_patch' => !empty($versionSignature[2]) ? $versionSignature[2] : 0,
        ]);

        if (!empty($sig[2])) {
            $r = preg_split('/([0-9]+)/', $sig[2], -1, PREG_SPLIT_DELIM_CAPTURE);
            if (is_array($r) && !empty($r)) {
                $package->set('release', $r[0]);
                $package->set('release_index', (isset($r[1]) ? $r[1] : '0'));
            } else {
                $package->set('release', $sig[2]);
            }
        }

        if ($package->save() && $package->install()) {
            return [
                'success' => 1,
                'message' => '<b>' . $packageName . '</b> was successfully installed',
            ];
        }

        return [
            'success' => 0,
            'message' => 'Could not save or install package <b>' . $packageName . '</b>.',
        ];
    }

    return [
        'success' => 0,
        'message' => 'Could not find <b>' . $packageName . '</b> in MODX repository',
    ];
};

$success = false;
switch ($options[xPDOTransport::PACKAGE_ACTION]) {
    case xPDOTransport::ACTION_INSTALL:
    case xPDOTransport::ACTION_UPGRADE:
        foreach ($packages as $name => $data) {
            if (!is_array($data)) {
                $data = ['version' => $data];
            }
            $installed = $modx->getIterator('transport.modTransportPackage', ['package_name' => $name]);
            /** @var modTransportPackage $package */
            foreach ($installed as $package) {
                if ($package->compareVersion($data['version'], '<=')) {
                    continue(2);
                }
            }
            $modx->log(modX::LOG_LEVEL_INFO, "Trying to install <b>{$name}</b>. Please wait...");
            $response = $installPackage($name, $data);
            $level = !empty($response['success'])
                ? modX::LOG_LEVEL_INFO
                : modX::LOG_LEVEL_ERROR;
            $modx->log($level, $response['message']);
        }
        $success = true;
        break;

    case xPDOTransport::ACTION_UNINSTALL:
        $success = true;
        break;
}

return $success;
