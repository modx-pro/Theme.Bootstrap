<?php
/** @var array $scriptProperties */
/** @var \MODX\Revolution\modX $modx */

$title = '';
if ($modx->getObject('modSnippet', ['name' => 'pdoTitle'])) {
    $title = $modx->runSnippet('pdoTitle', $scriptProperties);
}
if (!is_string($title)) {
    $title = '';
}
$title = trim(strip_tags($title));
if ($title === '' && $modx->resource) {
    $title = trim((string)$modx->resource->get('longtitle'));
    if ($title === '') {
        $title = trim((string)$modx->resource->get('pagetitle'));
    }
}

$siteName = trim((string)$modx->getOption('site_name'));
if ($siteName !== '' && $title !== '' && stripos($title, $siteName) === false) {
    $title .= ' / ' . $siteName;
}

return htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
