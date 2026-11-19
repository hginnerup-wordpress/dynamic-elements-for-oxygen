<?php

namespace MyOxygenElements;

require_once WP_PLUGIN_DIR . '/oxygen/subplugins/oxygen-elements/elements/Text/element.php';

\Breakdance\ElementStudio\registerElementForEditing(
    'MyOxygenElements\\AcfLinkText',
    \Breakdance\Util\getdirectoryPathRelativeToPluginFolder(__DIR__)
);

class AcfLinkText extends \OxygenElements\Text
{
    static function name()
    {
        return 'ACF Link (Just text)';
    }

    static function slug()
    {
        return __CLASS__;
    }

    static function className()
    {
        return 'oxy-acf-link-text';
    }

    static function template()
    {
        return '%%SSR%%';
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
        return false;
    }
}