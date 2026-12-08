<?php

namespace DynamicElementsForOxygen;

defined('ABSPATH') || exit;

require_once \__BREAKDANCE_DIR__ . '/subplugins/oxygen-elements/elements/Container/element.php';

use function Breakdance\Elements\c;

\Breakdance\ElementStudio\registerElementForEditing(
    'DynamicElementsForOxygen\\AcfFlexibleContent',
    plugin_relative_path(__DIR__)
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
        return 'dyneo-acf-flexible-content';
    }
    
    static function category()
    {
        return 'dynamic';
    }

    static function description()
    {
        return 'Renders each row of an ACF Flexible Content field with the component named after its layout: layout `gallery` uses the component `[prefix]Gallery`.';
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