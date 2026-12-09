<?php
/**
 * @var array $options
 */

if ($object->xpdo) {
    /** @var modX $modx */
    $modx =& $object->xpdo;

    $setOption = function ($key, $value) use ($modx) {
        $setting = $modx->getObject('modSystemSetting', $key);
        if (!$setting) {
            $modx->log(modX::LOG_LEVEL_WARN, 'System setting "' . $key . '" not found.');
            return;
        }
        $setting->set('value', $value);
        if ($setting->save()) {
            $modx->cacheManager->refresh(['system_settings' => []]);
        } else {
            $modx->log(modX::LOG_LEVEL_ERROR, 'Could not save system setting "' . $key . '".');
        }
    };

    $findTemplateId = function () use ($modx, $options) {
        $names = [];
        if (!empty($options['templates']) && is_array($options['templates'])) {
            $names = $options['templates'];
        } elseif (!empty($options['attributes']['templates']) && is_array($options['attributes']['templates'])) {
            $names = $options['attributes']['templates'];
        }
        foreach ($names as $name) {
            $obj = $modx->getObject('modTemplate', ['templatename' => $name]);
            if ($obj) {
                return (int)$obj->get('id');
            }
        }
        // Fallback: search by static file.
        $templates = $modx->getIterator('modTemplate');
        foreach ($templates as $template) {
            $staticFile = (string)$template->get('static_file');
            if ($staticFile !== '' && strpos($staticFile, 'themebootstrap/elements/templates/bootstrap.tpl') !== false) {
                return (int)$template->get('id');
            }
        }
        // Last resort: a template named Bootstrap.
        $obj = $modx->getObject('modTemplate', ['templatename' => 'Bootstrap']);
        return $obj ? (int)$obj->get('id') : 0;
    };

    switch ($options[xPDOTransport::PACKAGE_ACTION]) {
        case xPDOTransport::ACTION_INSTALL:
        case xPDOTransport::ACTION_UPGRADE:
            $useJquery = !empty($options['use_jquery']);
            $setOption('themebootstrap_use_jquery', $useJquery ? 1 : 0);
            if ($useJquery) {
                $setOption('themebootstrap_jquery', '3.7.1');
            } else {
                // Do not overwrite an explicit 4.0.0 choice made by the site owner.
                $current = $modx->getObject('modSystemSetting', 'themebootstrap_jquery');
                $currentValue = $current ? (string)$current->get('value') : '';
                if ($currentValue === '' || $currentValue === 'auto' || $currentValue === 'none') {
                    $setOption('themebootstrap_jquery', 'none');
                }
            }

            if (!empty($options['set_default_template'])) {
                $id = $findTemplateId();
                if ($id > 0) {
                    $setOption('default_template', $id);
                } else {
                    $modx->log(modX::LOG_LEVEL_WARN, 'Bootstrap template was not found; default_template was not changed.');
                }
            }
            break;
    }
}

return true;
