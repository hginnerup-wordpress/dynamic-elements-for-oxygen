<?php

namespace DynamicElementsForOxygen;

defined('ABSPATH') || exit;

require_once \__BREAKDANCE_DIR__ . '/subplugins/oxygen-elements/elements/Text_Link/element.php';

use function Breakdance\Elements\c;

\Breakdance\ElementStudio\registerElementForEditing(
    "DynamicElementsForOxygen\\AcfLink",
    plugin_relative_path(__DIR__)
);

class AcfLink extends \OxygenElements\TextLink
{
    static function name()
    {
        return 'ACF Link';
    }

    static function slug()
    {
        return __CLASS__;
    }

    static function template()
    {
        return '%%SSR%%';
    }

    static function defaultProperties()
    {
      return ['content' => ['content' => ['link' => '']]];
    }

    static function attributes()
    {
      return [
        ['name' => 'href', 'template' => '{{ dyneo_acf_link_attribute(content.content.link, content.content.link_dynamic_meta, "href") }}'],
        ['name' => 'target', 'template' => '{{ dyneo_acf_link_attribute(content.content.link, content.content.link_dynamic_meta, "target") }}'],
        ['name' => 'rel', 'template' => '{{ dyneo_acf_link_attribute(content.content.link, content.content.link_dynamic_meta, "rel") }}'],
      ];
    }

    static function contentControls()
    {
        return acfLinkContentControls();
    }
}
