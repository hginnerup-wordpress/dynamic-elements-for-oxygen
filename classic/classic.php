<?php
/**
 * Oxygen 4 (Classic). It already renders WordPress menus and ACF Link fields, but it skips ACF Flexible Content:
 * its dynamic data cannot even list a layout's fields. This adds the ACF Flexible Content element and a dynamic
 * data source for the fields of the row being rendered.
 */
namespace DynamicElementsForOxygen\Classic;

defined('ABSPATH') || exit;

/** Oxygen 4 is loaded: its element API exists. Oxygen 6 has neither. */
function is_oxygen4(): bool
{
    return class_exists('OxyEl') && defined('CT_VERSION') && version_compare(CT_VERSION, '6', '<');
}

add_action('plugins_loaded', function () {
    if (!is_oxygen4() || !function_exists('acf_get_field_groups')) {
        return;
    }
    require_once __DIR__ . '/row-fields.php';
    require_once __DIR__ . '/flexible-content-element.php';
}, 20);
