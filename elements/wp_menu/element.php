<?php

namespace DynamicElementsForOxygen;

defined('ABSPATH') || exit;

require_once \__BREAKDANCE_DIR__ . '/subplugins/oxygen-elements/elements/Container/element.php';

use function Breakdance\Elements\c;

\Breakdance\ElementStudio\registerElementForEditing(
    'DynamicElementsForOxygen\\WpMenu',
    plugin_relative_path(__DIR__)
);

/**
 * Renders a menu from Appearance → Menus, chosen by location or by menu, with wp_nav_menu()'s standard
 * markup (current-menu-item, menu-item-has-children, sub-menu, aria-current). "Styled" adds a small
 * default look (a row or a column, dropdown submenus on hover and focus); "Raw" outputs only the plain HTML.
 */
class WpMenu extends \OxygenElements\Container
{
    static function uiIcon()
    {
        return 'BarsIcon';
    }

    static function tag()
    {
        return 'nav';
    }

    static function tagOptions()
    {
        return [];
    }

    static function name()
    {
        return 'WordPress Menu';
    }

    static function slug()
    {
        return __CLASS__;
    }

    static function className()
    {
        return 'dyneo-wp-menu';
    }

    static function category()
    {
        return 'dynamic';
    }

    static function description()
    {
        return 'Renders a menu from Appearance → Menus, by location or by menu.';
    }

    static function template()
    {
        return '%%SSR%%';
    }

    static function defaultCss()
    {
        return file_get_contents(__DIR__ . '/default.css');
    }

    static function defaultProperties()
    {
        return ['content' => ['menu' => [
            'source' => '',
            'depth' => 0,
            'style' => 'styled',
            'direction' => 'horizontal',
            'label' => '',
        ]]];
    }

    static function contentControls()
    {
        return [c(
            'menu',
            'Menu',
            [
                c(
                    'source',
                    'Menu',
                    [],
                    ['type' => 'dropdown', 'layout' => 'vertical', 'dropdownOptions' => ['populate' => [
                        'path' => '',
                        'text' => 'text',
                        'value' => 'value',
                        'fetchDataAction' => 'dyneo_fetch_nav_menus',
                        'fetchContextPath' => '',
                        'refetchPaths' => [],
                    ]]],
                    false,
                    false,
                    [],
                ),
                c(
                    'depth',
                    'Levels (0 = all)',
                    [],
                    ['type' => 'number', 'layout' => 'inline'],
                    false,
                    false,
                    [],
                ),
                c(
                    'style',
                    'Output',
                    [],
                    ['type' => 'dropdown', 'layout' => 'inline', 'items' => [
                        ['value' => 'styled', 'text' => 'Styled'],
                        ['value' => 'raw', 'text' => 'Raw HTML'],
                    ]],
                    false,
                    false,
                    [],
                ),
                c(
                    'direction',
                    'Direction',
                    [],
                    ['type' => 'dropdown', 'layout' => 'inline', 'items' => [
                        ['value' => 'horizontal', 'text' => 'Horizontal'],
                        ['value' => 'vertical', 'text' => 'Vertical'],
                    ], 'condition' => [[['path' => 'content.menu.style', 'operand' => 'not equals', 'value' => 'raw']]]],
                    false,
                    false,
                    [],
                ),
                c(
                    'label',
                    'Accessible label',
                    [],
                    ['type' => 'text', 'layout' => 'vertical', 'placeholder' => 'The menu name'],
                    false,
                    false,
                    [],
                    ['accepts' => 'string', 'proOnly' => false]
                ),
            ],
            ['type' => 'section', 'layout' => 'vertical'],
            false,
            false,
            [],
        )];
    }

    static function attributes()
    {
        return [
            ['name' => 'aria-label', 'template' => '{{ dyneo_nav_menu_label(content.menu.source, content.menu.label) }}'],
        ];
    }

    static function additionalClasses()
    {
        return [
            ['name' => 'dyneo-wp-menu--styled', 'template' => "{% if content.menu.style != 'raw' %}yes{% endif %}"],
            ['name' => 'dyneo-wp-menu--vertical', 'template' => "{% if content.menu.style != 'raw' and content.menu.direction == 'vertical' %}yes{% endif %}"],
        ];
    }

    static function nestingRule()
    {
        return ['type' => 'final'];
    }

    static function propertyPathsToSsrElementWhenValueChanges()
    {
        return ['content'];
    }
}
