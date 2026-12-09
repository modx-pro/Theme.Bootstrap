<?php

$snippets = [];

$tmp = [
    'ThemeSeoTitle' => [
        'file' => 'themeseotitle',
        'description' => 'SEO title with fallback and escaping',
    ],
];

foreach ($tmp as $k => $v) {
    /** @var modSnippet $snippet */
    $snippet = $modx->newObject('modSnippet');
    $snippet->fromArray([
        'id' => 0,
        'name' => $k,
        'description' => @$v['description'],
        'snippet' => (function ($filename) {
            $file = trim(file_get_contents($filename));
            if (preg_match('#<\?php(.*)#is', $file, $data)) {
                return rtrim(rtrim(trim($data[1]), '?>'));
            }
            return $file;
        })($sources['snippets'] . $v['file'] . '.php'),
        'static' => BUILD_TEMPLATE_STATIC,
        'source' => 1,
        'static_file' => 'core/components/' . PKG_NAME_LOWER . '/elements/snippets/' . $v['file'] . '.php',
    ], '', true, true);
    $snippets[] = $snippet;
}
unset($tmp);

return $snippets;
