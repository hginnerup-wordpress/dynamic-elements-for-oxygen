<?php

namespace DynamicElementsForOxygen;

defined('ABSPATH') || exit;

use function Breakdance\Elements\c;

function acfLinkFieldControl()
{
    return c(
        'link',
        'ACF Link Field',
        [],
        ['type' => 'dropdown', 'layout' => 'vertical', 'dropdownOptions' => ['populate' => ['path' => '', 'text' => 'text', 'value' => 'value', 'fetchDataAction' => 'dyneo_fetch_acf_link_fields', 'fetchContextPath' => '', 'refetchPaths' => []]]],
        false,
        false,
        [],
        ['accepts' => 'string', 'proOnly' => false]
    );
}

function acfLinkContentControls()
{
    return [c(
        'content',
        'Content',
        [acfLinkFieldControl()],
        ['type' => 'section', 'layout' => 'vertical'],
        false,
        false,
        [],
    )];
}

function getAcfLinkFieldOptions()
{
    if (!class_exists('Breakdance\\DynamicData\\AcfLinkField')) {
        return [];
    }

    $fields = array_filter(
        \Breakdance\DynamicData\DynamicDataController::getInstance()->fields,
        static fn($field) => $field instanceof \Breakdance\DynamicData\AcfLinkField
    );

    return array_map(static function ($field) {
        $acfField = $field->field;
        $group = $acfField['group'] ?? '';

        return [
            'text' => ($acfField['label'] ?? $acfField['name']) . ($group !== '' ? ' (' . $group . ')' : ''),
            'value' => $acfField['key'] ?? $acfField['name'],
        ];
    }, array_values($fields));
}

function resolveAcfLinkValue($value, $dynamicMeta = null)
{
    if (is_array($value)) {
        return $value;
    }

    // Resolve the selected field in the active ACF row before global discovery.
    // Cloned option fields can otherwise select metadata from another context.
    if (is_string($value) && function_exists('acf_get_loop') && acf_get_loop('active')) {
        $selected = acf_get_field($value);
        if (is_array($selected) && ($selected['type'] ?? '') === 'link') {
            $current = get_sub_field($selected['name']);
            return is_array($current) ? $current : false;
        }
    }

    $dynamicFieldSlug = is_array($dynamicMeta) ? ($dynamicMeta['field'] ?? '') : '';
    if ($dynamicFieldSlug === '' && is_string($value) && str_starts_with($value, '[breakdance_dynamic')) {
        $attributes = \Breakdance\DynamicData\getAttributesFromShortcode($value);
        $dynamicFieldSlug = $attributes['field'] ?? '';
    }

    $field = false;
    if ($dynamicFieldSlug !== '') {
        $field = \Breakdance\DynamicData\DynamicDataController::getInstance()->getField($dynamicFieldSlug);
        $field = $field instanceof \Breakdance\DynamicData\AcfField ? $field->field : false;

        if (!is_array($field)) {
            $fieldKey = str_starts_with($dynamicFieldSlug, 'acf_field_')
                ? substr($dynamicFieldSlug, strlen('acf_field_'))
                : '';
            $field = findAcfField($fieldKey);
        }
    } elseif (is_string($value) && !str_starts_with($value, '[breakdance_dynamic')) {
        $field = findAcfField(trim($value));
    }

    if (is_array($field)) {
        $link = \Breakdance\DynamicData\AcfField::getValue($field, false);
        if (is_array($link)) {
            return $link;
        }
    }

    if (is_string($value) && !str_starts_with($value, '[breakdance_dynamic')) {
        $fieldName = trim($value);
        $link = function_exists('get_sub_field') ? get_sub_field($fieldName) : false;
        if (!is_array($link) && function_exists('get_field')) {
            $link = get_field($fieldName);
        }
        if (is_array($link)) {
            return $link;
        }
    }

    return false;
}

function findAcfField($fieldIdentifier)
{
    if ($fieldIdentifier === '' || !function_exists('Breakdance\\DynamicData\\get_acf_fields')) {
        return false;
    }

    foreach (\Breakdance\DynamicData\get_acf_fields() as $field) {
        if (($field['key'] ?? null) === $fieldIdentifier || ($field['name'] ?? null) === $fieldIdentifier) {
            return $field;
        }
    }

    return false;
}

function acfLinkAttribute($value, $dynamicMeta = null, $attribute = 'href')
{
    $link = resolveAcfLinkValue($value, $dynamicMeta);
    if (!is_array($link)) {
        return '';
    }

    if ($attribute === 'href') {
        // Oxygen escapes the attribute after Twig evaluates this value.
        return esc_url_raw($link['url'] ?? '');
    }

    $target = ($link['target'] ?? '') === '_blank' ? '_blank' : '_self';
    if ($attribute === 'target') {
        return esc_attr($target);
    }

    return $attribute === 'rel' && $target === '_blank' ? 'noopener noreferrer' : '';
}

function acfLinkText($link)
{
    return is_array($link) ? (string) ($link['text'] ?? $link['title'] ?? '') : '';
}

/**
 * The text to show in the builder when a link element has nothing to render, e.g. inside a Flexible Content
 * component, which has no row while it is edited: the selected field's label, so the element stays visible and
 * can be styled. Empty outside the builder, where an empty link renders nothing.
 */
function acfLinkBuilderPlaceholder($value): string
{
    if (!function_exists('Breakdance\\isRequestFromBuilderSsr') || !\Breakdance\isRequestFromBuilderSsr()) {
        return '';
    }
    $field = is_string($value) && $value !== '' && !str_starts_with($value, '[') && function_exists('acf_get_field')
        ? acf_get_field($value)
        : false;
    $label = is_array($field) ? trim((string) ($field['label'] ?? '')) : '';
    return $label !== '' ? $label : __('Link text', 'dynamic-elements-for-oxygen');
}
