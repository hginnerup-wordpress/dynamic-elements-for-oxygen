<?php

namespace MyOxygenElements;

require_once WP_PLUGIN_DIR . '/oxygen/subplugins/oxygen-elements/elements/Container/element.php';

use function Breakdance\Elements\c;

\Breakdance\ElementStudio\registerElementForEditing(
    'MyOxygenElements\\AcfFlexibleContent',
    \Breakdance\Util\getdirectoryPathRelativeToPluginFolder(__DIR__)
);

class AcfFlexibleContent extends \OxygenElements\Container
{
    static function uiIcon()
    {
        return 'DatabaseIcon';
    }

    static function name()
    {
        return 'ACF Flexible Content';
    }

    static function slug()
    {
        return __CLASS__;
    }

    static function className()
    {
        return 'oxy-acf-flexible-content';
    }
    
    static function category()
    {
        return 'dynamic';
    }

    static function description()
    {
        return "Renders each item of an ACF Flexible Content field - Each field row is mapped to a component based on the layout name, e.g. layout name `gallery` to component name `[prefix]Gallery`";
    }

    static function template()
    {
        return '%%SSR%%';
    }

    static function defaultProperties()
    {
        return ['content' => ['field' => ['flexible_content_field' => '', 'component_prefix' => '', 'post_id' => '']]];
    }

    static function contentControls()
    {
        return [c(
            'field',
            'Field',
            [c(
                'flexible_content_field',
                'Flexible Content Field',
                [],
                ['type' => 'dropdown', 'layout' => 'vertical', 'dropdownOptions' => ['populate' => ['path' => '', 'text' => 'text', 'value' => 'value', 'fetchDataAction' => 'breakdance_fetch_flexible_content_fields', 'fetchContextPath' => '', 'refetchPaths' => []]]],
                false,
                false,
                [],
            ), c(
                'component_prefix',
                'Component Prefix',
                [],
                ['type' => 'text', 'layout' => 'vertical'],
                false,
                false,
                [],
                ['accepts' => 'string', 'proOnly' => false]
            ), c(
                'post_id',
                'Post ID',
                [],
                ['type' => 'text', 'layout' => 'vertical'],
                false,
                false,
                [],
                ['accepts' => 'string', 'proOnly' => false]
            )],
            ['type' => 'section', 'layout' => 'vertical'],
            false,
            false,
            [],
        )];
    }

    static function nestingRule()
    {
        return ['type' => 'final'];
    }
}