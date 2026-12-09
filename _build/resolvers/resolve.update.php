<?php
/** @var xPDOTransport $transport */
if (!$transport->xpdo || !($transport instanceof xPDOTransport)) {
    return false;
}
/** @var modX $modx */
$modx =& $transport->xpdo;
/** @var array $options */

$selected = [];
if (!empty($options['update_chunks']) && is_array($options['update_chunks'])) {
    $selected = array_map('strval', $options['update_chunks']);
}

$available = [];
switch ($options[xPDOTransport::PACKAGE_ACTION]) {
    case xPDOTransport::ACTION_INSTALL:
    case xPDOTransport::ACTION_UPGRADE:
        if (empty($selected)) {
            break;
        }
        foreach ($transport->vehicles as $item) {
            if (!is_array($item) || empty($item['filename'])) {
                continue;
            }
            $vehicle = $transport->get($item['filename']);
            if (!($vehicle instanceof xPDOTransportVehicle) || empty($vehicle->payload['related_objects'])) {
                continue;
            }
            foreach ($vehicle->payload['related_objects'] as $group) {
                if (!is_array($group)) {
                    continue;
                }
                foreach ($group as $related) {
                    if (!is_array($related) || empty($related['object']) || empty($related['class'])) {
                        continue;
                    }
                    $class = strtolower(basename(str_replace('\\', '/', (string)$related['class'])));
                    if ($class !== 'modchunk') {
                        continue;
                    }
                    $data = json_decode($related['object'], true);
                    if (is_array($data) && !empty($data['name'])) {
                        $available[(string)$data['name']] = $data;
                    }
                }
            }
        }

        foreach ($selected as $name) {
            if (empty($available[$name])) {
                $modx->log(modX::LOG_LEVEL_WARN, 'Chunk "<b>' . $name . '</b>" was not found in the transport package.');
                continue;
            }
            $data = $available[$name];
            $chunk = $modx->getObject('modChunk', ['name' => $name]);
            if (!$chunk) {
                $modx->log(modX::LOG_LEVEL_WARN, 'Chunk "<b>' . $name . '</b>" is not installed; skipping.');
                continue;
            }
            $chunk->set('snippet', isset($data['snippet']) ? $data['snippet'] : $chunk->get('snippet'));
            if (isset($data['description'])) {
                $chunk->set('description', $data['description']);
            }
            if ($chunk->save()) {
                $modx->log(modX::LOG_LEVEL_INFO, 'Updated chunk "<b>' . $name . '</b>"');
            } else {
                $modx->log(modX::LOG_LEVEL_ERROR, 'Could not update chunk "<b>' . $name . '</b>"');
            }
        }
        break;
    case xPDOTransport::ACTION_UNINSTALL:
        break;
}

return true;
