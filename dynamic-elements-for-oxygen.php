<?php
/**
 * Plugin Name:       Dynamic Elements for Oxygen
 * Plugin URI:        https://github.com/hginnerup-wordpress/dynamic-elements-for-oxygen
 * Description:       Oxygen Builder elements for what it cannot render on its own: ACF Flexible Content (each layout rendered by a matching component), ACF Link fields as links, buttons and link wrappers that work in repeaters, and WordPress menus from Appearance → Menus.
 * Version:           2.0.2
 * Requires at least: 6.2
 * Requires PHP:      8.0
 * Author:            Henrik Nørgaard Ginnerup
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       dynamic-elements-for-oxygen
 */

namespace DynamicElementsForOxygen;

defined('ABSPATH') || exit;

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
require_once __DIR__ . '/includes/flexible-content.php';
require_once __DIR__ . '/classic/classic.php';

/** Oxygen 6 runs on the Breakdance engine in "oxygen" mode; Breakdance itself and Oxygen 4 do not have its elements. */
function is_oxygen6(): bool
{
    return defined('BREAKDANCE_MODE') && BREAKDANCE_MODE === 'oxygen' && defined('__BREAKDANCE_DIR__');
}

add_action('admin_notices', function () {
    if (!current_user_can('activate_plugins') || is_oxygen6() || Classic\is_oxygen4()) {
        return;
    }
    printf(
        '<div class="notice notice-warning"><p>%s</p></div>',
        esc_html__('Dynamic Elements for Oxygen needs Oxygen 6 or Oxygen 4 to be active. Its elements are not loaded.', 'dynamic-elements-for-oxygen')
    );
});

add_action('breakdance_loaded', function () {
    if (!is_oxygen6()) {
        return;
    }

    \Breakdance\AJAX\register_handler(
        'dyneo_fetch_acf_link_fields',
        __NAMESPACE__ . '\\getAcfLinkFieldOptions',
        'edit',
        true,
        []
    );

    \Breakdance\AJAX\register_handler(
        'dyneo_fetch_nav_menus',
        __NAMESPACE__ . '\\navMenuOptions',
        'edit',
        true,
        []
    );

    \Breakdance\PluginsAPI\PluginsController::getInstance()->registerTwigFunction(
        'dyneo_nav_menu_label',
        __NAMESPACE__ . '\\navMenuLabel',
        '() => "Menu"'
    );

    \Breakdance\PluginsAPI\PluginsController::getInstance()->registerTwigFunction(
        'dyneo_acf_link_attribute',
        __NAMESPACE__ . '\\acfLinkAttribute',
        '() => ""'
    );

    \Breakdance\ElementStudio\registerSaveLocation(
        plugin_relative_path(__DIR__) . '/elements',
        'DynamicElementsForOxygen',
        'element',
        'Dynamic Elements for Oxygen',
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

/**
 * Oxygen keeps a custom attribute whose value is empty (some attributes, such as download, are meant to be blank), so
 * an id bound to an empty field rendered as id="", which is invalid HTML. An empty id is dropped; other attributes stay.
 */
add_filter('breakdance_frontend_element_attributes', function ($atts) {
    if (is_array($atts) && isset($atts['id']) && trim((string) $atts['id']) === '') {
        unset($atts['id']);
    }

    return $atts;
}, 20);
