<?php
/**
 * Dynamic data "ACF Flexible Content row" for Oxygen 4: the fields of the layout row that the ACF Flexible Content
 * element is rendering. Oxygen's own ACF integration lists only top-level and group fields and reads them from the
 * post, so a layout's fields cannot be picked there at all.
 *
 * The picker and the output reuse Oxygen's ACF integration, so every field type offers the same options as in
 * Oxygen's own "Advanced Custom Field" source (image size, link text, date format …). The handler only turns the
 * picked field name into the row's meta name ("title" → "sections_2_title"), which ACF resolves to the layout's
 * field, with the row's value and a cache entry of its own.
 */
namespace DynamicElementsForOxygen\Classic;

defined('ABSPATH') || exit;

/** The rows being rendered, innermost last: [meta name of the flexible field, row index]. */
final class Rows
{
    /** @var array<int, array{0:string, 1:int}> */
    private static array $stack = [];

    public static function enter(string $name, int $index): void
    {
        self::$stack[] = [$name, $index];
    }

    public static function leave(): void
    {
        array_pop(self::$stack);
    }

    /** Meta name of a layout field in the current row: "title" → "sections_2_title", "group/sub" → "sections_2_group_sub". */
    public static function metaName(string $path): ?string
    {
        $row = end(self::$stack);
        if (!$row || $path === '') {
            return null;
        }
        return $row[0] . '_' . $row[1] . '_' . str_replace('/', '_', trim($path, '/'));
    }
}

/** Oxygen's ACF integration instance; it registers itself on this filter and is kept nowhere else. */
function oxygen_acf(): ?object
{
    global $wp_filter;
    foreach (($wp_filter['oxygen_custom_dynamic_data'] ?? null)?->callbacks ?? [] as $callbacks) {
        foreach ($callbacks as $callback) {
            $function = $callback['function'];
            if (is_array($function) && is_object($function[0]) && get_class($function[0]) === 'oxygen_acf_integration') {
                return $function[0];
            }
        }
    }
    return null;
}

/** The fields of every Flexible Content layout on the site, once per name. */
function layout_fields(): array
{
    $fields = [];
    $collect = function (array $field) use (&$collect, &$fields) {
        if ($field['type'] === 'flexible_content') {
            foreach ($field['layouts'] ?? [] as $layout) {
                foreach ($layout['sub_fields'] ?? [] as $sub) {
                    $fields[$sub['name']] ??= $sub;
                    $collect($sub);
                }
            }
        }
        foreach ($field['sub_fields'] ?? [] as $sub) {
            $collect($sub);
        }
    };
    foreach (acf_get_field_groups() as $group) {
        foreach (acf_get_fields($group) ?: [] as $field) {
            $collect($field);
        }
    }
    ksort($fields);
    return array_values($fields);
}

/** Runs one of Oxygen's ACF handlers on the current row's field. Empty outside a row (e.g. the part on its own). */
function row_value(string $handler, $atts): string
{
    $acf = oxygen_acf();
    $name = Rows::metaName((string) ($atts['settings_path'] ?? ''));
    if (!$acf || $name === null) {
        return '';
    }
    $atts['settings_path'] = $name;
    $atts['settings_page'] = 'false';
    return (string) $acf->$handler($atts);
}

add_filter('oxygen_custom_dynamic_data', function ($data) {
    $acf = oxygen_acf();
    if (!$acf) {
        return $data;
    }
    $fields = layout_fields();
    if (!$fields) {
        return $data;
    }

    $name = __('ACF Flexible Content row', 'dynamic-elements-for-oxygen');
    $heading = ['name' => __('Field of the layout row being rendered', 'dynamic-elements-for-oxygen'), 'type' => 'heading'];
    $sources = [
        ['content', 'dyneo_row_content', 'acf_content_handler', 'add_button'],
        ['image', 'dyneo_row_image', 'acf_url_handler', 'add_url_button'],
        ['link', 'dyneo_row_link', 'acf_url_handler', 'add_url_button'],
        ['custom-field', 'dyneo_row_custom_field', 'acf_url_handler', 'add_url_button'],
        ['image-id', 'dyneo_row_image_id', 'acf_image_id_handler', 'add_image_id_button'],
    ];
    foreach ($sources as [$mode, $key, $handler, $buttons]) {
        if (!method_exists($acf, $handler) || !method_exists($acf, $buttons)) {
            continue;
        }
        $properties = array_reduce($fields, [$acf, $buttons], []);
        if (!$properties) {
            continue;
        }
        $data[] = [
            'name' => $name,
            'mode' => $mode,
            'position' => 'Post',
            'data' => $key,
            'handler' => fn($atts) => row_value($handler, $atts),
            'properties' => array_merge([$heading], $properties),
        ];
    }
    return $data;
}, 20);
