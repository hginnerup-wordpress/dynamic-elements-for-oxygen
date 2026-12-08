<?php

namespace DynamicElementsForOxygen;

defined('ABSPATH') || exit;

/*
 * ACF select fields flagged with 'dyneo_icons' => 1 offer the FontAwesome
 * icons already installed in Oxygen's icon library. Values are stored as
 * "<icon set slug>|<icon slug>" so the SVG can be looked up when rendering.
 */

const ICON_VALUE_SEPARATOR = '|';

add_filter('acf/load_field/type=select', __NAMESPACE__ . '\\populateIconChoices');

function populateIconChoices($field)
{
    if (empty($field['dyneo_icons'])) {
        return $field;
    }

    // Choices are only needed for editing; rendering looks up the stored value directly.
    if (is_admin() || wp_doing_ajax()) {
        $field['choices'] = iconChoices();
    }

    return $field;
}

function iconsTableName()
{
    return function_exists('Breakdance\\Icons\\get_icons_table_full_name')
        ? \Breakdance\Icons\get_icons_table_full_name()
        : '';
}

function iconChoices()
{
    static $choices = null;
    if ($choices !== null) {
        return $choices;
    }

    $choices = [];
    $table = iconsTableName();
    if ($table === '') {
        return $choices;
    }

    global $wpdb;
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Oxygen's own icons table (name from Oxygen); values are prepared.
    $rows = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT `name`, `slug`, `icon_set_slug` FROM `$table` WHERE `icon_set_slug` LIKE %s ORDER BY `name`, `icon_set_slug`",
            $wpdb->esc_like('FontAwesome') . '%'
        ),
        ARRAY_A
    );

    foreach ((array) $rows as $row) {
        $style = trim((string) preg_replace('/^.*-\s*/', '', $row['icon_set_slug']));
        $choices[$row['icon_set_slug'] . ICON_VALUE_SEPARATOR . $row['slug']] = $row['name'] . ($style !== '' ? ' (' . $style . ')' : '');
    }

    return $choices;
}

function iconSvg($value)
{
    static $cache = [];

    if (!is_string($value) || !str_contains($value, ICON_VALUE_SEPARATOR)) {
        return '';
    }
    if (array_key_exists($value, $cache)) {
        return $cache[$value];
    }

    $cache[$value] = '';
    $table = iconsTableName();
    if ($table === '') {
        return '';
    }

    [$setSlug, $iconSlug] = explode(ICON_VALUE_SEPARATOR, $value, 2);

    global $wpdb;
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Oxygen's own icons table (name from Oxygen); values are prepared.
    $svg = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT `svg_code` FROM `$table` WHERE `icon_set_slug` = %s AND `slug` = %s LIMIT 1",
            $setSlug,
            $iconSlug
        )
    );

    if (is_string($svg) && $svg !== '') {
        $svg = preg_replace('/<!--.*?-->/s', '', $svg);
        // Decorative: the button text carries the accessible name.
        $svg = preg_replace('/<svg\b/i', '<svg aria-hidden="true" focusable="false"', $svg, 1);
        // wp_kses lowercases attribute names; SVG needs the camel-cased viewBox.
        $cache[$value] = str_replace(' viewbox=', ' viewBox=', wp_kses($svg, iconAllowedHtml()));
    }

    return $cache[$value];
}

function iconAllowedHtml()
{
    $shape = ['d' => true, 'fill' => true, 'opacity' => true, 'fill-rule' => true, 'clip-rule' => true, 'transform' => true];

    return [
        'svg' => ['xmlns' => true, 'viewbox' => true, 'width' => true, 'height' => true, 'fill' => true, 'aria-hidden' => true, 'focusable' => true, 'class' => true],
        'g' => $shape,
        'path' => $shape,
        'circle' => $shape + ['cx' => true, 'cy' => true, 'r' => true],
        'rect' => $shape + ['x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true],
        'polygon' => $shape + ['points' => true],
    ];
}
