<?php

$settings = [];
$tmp = [
    'themebootstrap_use_jquery' => [
        'value' => false,
        'xtype' => 'combo-boolean',
        'area' => 'themebootstrap',
    ],
    'themebootstrap_jquery' => [
        'value' => 'none',
        'xtype' => 'textfield',
        'area' => 'themebootstrap',
    ],
    'themebootstrap_og_image' => [
        'value' => '',
        'xtype' => 'textfield',
        'area' => 'themebootstrap',
    ],
    'themebootstrap_twitter_site' => [
        'value' => '',
        'xtype' => 'textfield',
        'area' => 'themebootstrap',
    ],
    'themebootstrap_menu_level' => [
        'value' => '2',
        'xtype' => 'numberfield',
        'area' => 'themebootstrap',
    ],
    'themebootstrap_page_limit' => [
        'value' => '9',
        'xtype' => 'numberfield',
        'area' => 'themebootstrap',
    ],
    'themebootstrap_container' => [
        'value' => 'container',
        'xtype' => 'textfield',
        'area' => 'themebootstrap',
    ],
    'themebootstrap_color_mode' => [
        'value' => 'light',
        'xtype' => 'textfield',
        'area' => 'themebootstrap',
    ],
];

/** @var modX $modx */
foreach ($tmp as $k => $v) {
    /** @var modSystemSetting $setting */
    $setting = $modx->newObject('modSystemSetting');
    $setting->fromArray(
        array_merge(
            [
                'key' => $k,
                'namespace' => 'themebootstrap',
                'editedon' => date('Y-m-d H:i:s'),
            ],
            $v
        ),
        '',
        true,
        true
    );
    $settings[] = $setting;
}

return $settings;
