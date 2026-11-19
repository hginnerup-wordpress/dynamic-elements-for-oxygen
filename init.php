<?php

/**
 * Plugin Name: Oxygen 6 ACF Integrations
 * Description: Adds Oxygen 6 support for ACF links and Flexible Content.
 * Author: Henrik Nørgaard Ginnerup
 * License: GPLv2
 * Version: 1.0.2
 */

namespace MyOxygenElements;

use function Breakdance\Util\getDirectoryPathRelativeToPluginFolder;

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
        getDirectoryPathRelativeToPluginFolder(__DIR__) . '/elements',
        'MyOxygenElements',
        'element',
        'My Elements',
        false
    );

    \Breakdance\ElementStudio\registerSaveLocation(
        getDirectoryPathRelativeToPluginFolder(__DIR__) . '/macros',
        'MyOxygenElements',
        'macro',
        'My Macros',
        false
    );

    \Breakdance\ElementStudio\registerSaveLocation(
        getDirectoryPathRelativeToPluginFolder(__DIR__) . '/presets',
        'MyOxygenElements',
        'preset',
        'My Presets',
        false
    );
}, 8);