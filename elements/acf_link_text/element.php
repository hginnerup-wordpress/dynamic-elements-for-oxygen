<?php

namespace DynamicElementsForOxygen;

defined('ABSPATH') || exit;

require_once \__BREAKDANCE_DIR__ . '/subplugins/oxygen-elements/elements/Text/element.php';

\Breakdance\ElementStudio\registerElementForEditing(
    'DynamicElementsForOxygen\\AcfLinkText',
    plugin_relative_path(__DIR__)
);

class AcfLinkText extends \OxygenElements\Text
{
    static function name()
    {
        return 'ACF Link Text';
    }

    static function slug()
    {
        return __CLASS__;
    }

    static function className()
    {
        return 'dyneo-acf-link-text';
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