<?php

/**
 * Plugin Name: Oxygen 6 ACF Integrations
 * Description: Adds Oxygen 6 support for ACF links and Flexible Content.
 * Author: Henrik Nørgaard Ginnerup
 * License: GPLv2
 * Version: 1.0.3
 */

namespace MyOxygenElements;

/**
 * A directory of this plugin, relative to WP_PLUGIN_DIR.
 *
 * Oxygen's getDirectoryPathRelativeToPluginFolder() only recovers symlinked plugins (is_link()), and a Windows
 * directory junction is not a link to PHP, so it returned the absolute repository path and no element loaded.
 * plugin_basename() maps the real path back through WordPress's registered plugin paths for both.
 */
function plugin_relative_path(string $dir): string
{
    $base = str_replace('\\', '/', (string) realpath(__DIR__));
    $sub = substr(str_replace('\\', '/', (string) realpath($dir)), strlen($base));
    return dirname(plugin_basename(__FILE__)) . $sub;
}

require_once __DIR__ . '/includes/acf-fields.php';
require_once __DIR__ . '/includes/acf-icons.php';

add_action('breakdance_loaded', function () {
    \Breakdance\AJAX\register_handler(
        'myoxygen_fetch_acf_link_fields',
        __NAMESPACE__ . '\\getAcfLinkFieldOptions',
        'edit',
        true,
        []
    );

    \Breakdance\PluginsAPI\PluginsController::getInstance()->registerTwigFunction(
        'myoxygen_acf_link_attribute',
        __NAMESPACE__ . '\\acfLinkAttribute',
        '() => ""'
    );

    \Breakdance\ElementStudio\registerSaveLocation(
        plugin_relative_path(__DIR__) . '/elements',
        'MyOxygenElements',
        'element',
        'My Elements',
        false
    );

    \Breakdance\ElementStudio\registerSaveLocation(
        plugin_relative_path(__DIR__) . '/macros',
        'MyOxygenElements',
        'macro',
        'My Macros',
        false
    );

    \Breakdance\ElementStudio\registerSaveLocation(
        plugin_relative_path(__DIR__) . '/presets',
        'MyOxygenElements',
        'preset',
        'My Presets',
        false
    );
}, 8);