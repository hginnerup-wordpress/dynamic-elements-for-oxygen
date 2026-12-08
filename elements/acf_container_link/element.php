<?php

namespace DynamicElementsForOxygen;

defined('ABSPATH') || exit;

require_once \__BREAKDANCE_DIR__ . '/subplugins/oxygen-elements/elements/Container_Link/element.php';

\Breakdance\ElementStudio\registerElementForEditing(
    'DynamicElementsForOxygen\\AcfContainerLink',
    plugin_relative_path(__DIR__)
);

class AcfContainerLink extends \OxygenElements\ContainerLink
{
    static function name()
    {
        return 'ACF Container Link';
    }

    static function slug()
    {
        return __CLASS__;
    }

    static function defaultProperties()
    {
        return ['content' => ['content' => ['link' => '']]];
    }

    static function contentControls()
    {
        return acfLinkContentControls();
    }

    static function attributes()
    {
        return [
            ['name' => 'href', 'template' => '{{ dyneo_acf_link_attribute(content.content.link, content.content.link_dynamic_meta, "href") }}'],
            ['name' => 'target', 'template' => '{{ dyneo_acf_link_attribute(content.content.link, content.content.link_dynamic_meta, "target") }}'],
            ['name' => 'rel', 'template' => '{{ dyneo_acf_link_attribute(content.content.link, content.content.link_dynamic_meta, "rel") }}'],
        ];
    }
}