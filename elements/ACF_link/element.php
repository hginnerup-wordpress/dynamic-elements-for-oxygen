<?php

namespace MyOxygenElements;

require_once WP_PLUGIN_DIR . '/oxygen/subplugins/oxygen-elements/elements/Text_Link/element.php';

use function Breakdance\Elements\c;

\Breakdance\ElementStudio\registerElementForEditing(
    "MyOxygenElements\\AcfLink",
    \Breakdance\Util\getdirectoryPathRelativeToPluginFolder(__DIR__)
);

class AcfLink extends \OxygenElements\TextLink
{
    static function name()
    {
        return 'ACF Text Link';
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
        ['name' => 'href', 'template' => '{{ myoxygen_acf_link_attribute(content.content.link, content.content.link_dynamic_meta, "href") }}'],
        ['name' => 'target', 'template' => '{{ myoxygen_acf_link_attribute(content.content.link, content.content.link_dynamic_meta, "target") }}'],
        ['name' => 'rel', 'template' => '{{ myoxygen_acf_link_attribute(content.content.link, content.content.link_dynamic_meta, "rel") }}'],
      ];
    }

    static function contentControls()
    {
        return acfLinkContentControls();
    }
}
