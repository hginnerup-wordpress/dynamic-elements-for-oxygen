<?php

/**
 * Plugin Name: Oxygen 6 ACF Integrations
 * Description: Adds Oxygen 6 elements for ACF links, ACF Flexible Content and WordPress menus.
 * Author: Henrik Nørgaard Ginnerup
 * License: GPLv2
 * Version: 1.1.0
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
require_once __DIR__ . '/includes/nav-menu.php';

add_action('breakdance_loaded', function () {
    \Breakdance\AJAX\register_handler(
        'myoxygen_fetch_acf_link_fields',
        __NAMESPACE__ . '\\getAcfLinkFieldOptions',
        'edit',
        true,
        []
    );

    \Breakdance\AJAX\register_handler(
        'myoxygen_fetch_nav_menus',
        __NAMESPACE__ . '\\navMenuOptions',
        'edit',
        true,
        []
    );

    \Breakdance\PluginsAPI\PluginsController::getInstance()->registerTwigFunction(
        'myoxygen_nav_menu_label',
        __NAMESPACE__ . '\\navMenuLabel',
        '() => "Menu"'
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

/**
 * Oxygen's Twig runner caches results by template plus element properties (Twig::runTwig). The ACF link elements keep
 * the same property value (a field reference) in every repeater row, so the href rendered for the first row was reused
 * for all later rows and loops. This filter runs on every render, inside the active ACF loop, and recomputes the
 * link attributes from the live row.
 */
add_filter('breakdance_frontend_element_attributes', function ($atts, $node = null, $element = '') {
    if (!is_array($atts) || !is_string($element) || !in_array(ltrim($element, '\\'), [AcfContainerLink::class, AcfLink::class], true)) {
        return $atts;
    }

    $content = $node['data']['properties']['content']['content'] ?? null;
    if (!is_array($content) || ($content['link'] ?? '') === '') {
        return $atts;
    }

    $link = resolveAcfLinkValue($content['link'], $content['link_dynamic_meta'] ?? null);
    foreach (['href', 'target', 'rel'] as $name) {
        $value = $link === false || $link === null ? '' : acfLinkAttribute($link, null, $name);
        if ($value === '') {
            unset($atts[$name]);
        } else {
            $atts[$name] = $value;
        }
    }

    return $atts;
}, 10, 3);
