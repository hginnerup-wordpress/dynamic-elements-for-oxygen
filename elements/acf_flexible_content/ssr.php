<?php

defined('ABSPATH') || exit;

// Oxygen includes this file inside its render method: the variables below are local to that call.
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

/** @var array $propertiesData */
/** @var int|null $repeaterItemNodeId */


$fieldSlug = $propertiesData['content']['field']['flexible_content_field'] ?? '';
$field = $fieldSlug !== ''
    ? \Breakdance\DynamicData\DynamicDataController::getInstance()->getField($fieldSlug)
    : false;

if (!$field instanceof \Breakdance\DynamicData\AcfFlexibleContent) {
    return true;
}

$fieldIdentifier = acf_get_loop('active')
    ? ($field->field['name'] ?? '')
    : ($field->field['key'] ?? $field->field['name'] ?? '');
if ($fieldIdentifier === '' || !function_exists('have_rows') || !function_exists('the_row')) {
    return true;
}

$isRootRender = !acf_get_loop('active');
$postId = $propertiesData['content']['field']['post_id'] ?? '';
// $postId = is_numeric($postId) && (int) $postId > 0 ? (int) $postId : false;
// In preview ACF reads the latest revision; when that revision holds no rows (content saved without
// revisions), read the post itself. "post_<id>" is not numeric, so ACF does not swap it for the revision.
if ($isRootRender && $postId === '' && is_preview() && !have_rows($fieldIdentifier) && get_the_ID()) {
    $postId = 'post_' . get_the_ID();
}
$componentPrefix = (string) ($propertiesData['content']['field']['component_prefix'] ?? '');

if ($isRootRender) {
    do_action('dyneo_flexible_content_render_begin');
}
try {
while (have_rows($fieldIdentifier, $postId)) {
    \DynamicElementsForOxygen\restoreDisabledLayouts();
    the_row();

    $layoutSlug = get_row_layout();
    if (!is_string($layoutSlug) || $layoutSlug === '') {
        continue;
    }

    $componentName = \DynamicElementsForOxygen\layoutTemplateTitle($componentPrefix, $layoutSlug);
    $component = get_posts([
        'post_type' => 'oxygen_block',
        'post_status' => 'publish',
        'title' => $componentName,
        'posts_per_page' => 1,
        'no_found_rows' => true,
    ])[0] ?? null;

    if (empty($component)) {
        if (current_user_can('manage_options')) {
            echo '<div class="dyneo-flexible-content-error">';
            printf(
                /* translators: 1: component name, 2: ACF layout name */
                esc_html__('ACF Flexible Content: no component named %1$s was found for the layout %2$s.', 'dynamic-elements-for-oxygen'),
                '<code>' . esc_html($componentName) . '</code>',
                '<code>' . esc_html($layoutSlug) . '</code>'
            );
            echo '</div>';
        }
        continue;
    }

    // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Oxygen's own rendering of a published component; it escapes per element.
    echo \Breakdance\Render\renderGlobalBlock((int) $component->ID, $repeaterItemNodeId ?? null);

}
} finally {
    if ($isRootRender) {
        do_action('dyneo_flexible_content_render_end');
    }
}

return true;
