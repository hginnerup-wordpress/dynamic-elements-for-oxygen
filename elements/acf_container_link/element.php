<?php

namespace MyOxygenElements;

require_once WP_PLUGIN_DIR . '/oxygen/subplugins/oxygen-elements/elements/Container_Link/element.php';

\Breakdance\ElementStudio\registerElementForEditing(
    'MyOxygenElements\\AcfContainerLink',
    \Breakdance\Util\getdirectoryPathRelativeToPluginFolder(__DIR__)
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
            ['name' => 'href', 'template' => '{{ myoxygen_acf_link_attribute(content.content.link, content.content.link_dynamic_meta, "href") }}'],
            ['name' => 'target', 'template' => '{{ myoxygen_acf_link_attribute(content.content.link, content.content.link_dynamic_meta, "target") }}'],
            ['name' => 'rel', 'template' => '{{ myoxygen_acf_link_attribute(content.content.link, content.content.link_dynamic_meta, "rel") }}'],
        ];
    }
}