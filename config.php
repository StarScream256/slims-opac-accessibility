<?php
/**
 * OPAC Accessibility Toolbar — Settings Helper
 * Stored in SLiMS's native `setting` table under `opac_accessibility_config`.
 */

if (!defined('INDEX_AUTH')) {
    die('Direct access not allowed.');
}

function a11y_default_config(): array
{
    return [
        'enabled'  => true,
        'position' => 'bottom-left', // 'bottom-left' | 'bottom-right'
    ];
}

function a11y_get_config($dbs): array
{
    $defaults = a11y_default_config();
    try {
        $q = $dbs->query("SELECT setting_value FROM setting WHERE setting_name = 'opac_accessibility_config' LIMIT 1");
        if ($q && $q->num_rows > 0) {
            $row = $q->fetch_row();
            $decoded = json_decode((string) $row[0], true);
            if (is_array($decoded)) {
                return array_merge($defaults, $decoded);
            }
        }
    } catch (\Throwable $e) {
        // Fallback to defaults
    }
    return $defaults;
}

function a11y_save_config($dbs, array $config): bool
{
    $json = json_encode($config, JSON_UNESCAPED_UNICODE);
    $escaped = $dbs->escape_string($json);
    $q = $dbs->query("SELECT setting_id FROM setting WHERE setting_name = 'opac_accessibility_config' LIMIT 1");
    if ($q && $q->num_rows > 0) {
        return (bool) $dbs->query("UPDATE setting SET setting_value = '{$escaped}' WHERE setting_name = 'opac_accessibility_config'");
    }
    return (bool) $dbs->query("INSERT INTO setting (setting_name, setting_value) VALUES ('opac_accessibility_config', '{$escaped}')");
}
