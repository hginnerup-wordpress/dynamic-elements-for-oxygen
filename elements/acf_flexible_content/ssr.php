<?php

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
    do_action('myoxygen_flexible_render_begin');
}
try {
while (have_rows($fieldIdentifier, $postId)) {
    
    // ACF drops disabled layouts on the frontend and renumbers the loop, so every later row would build
    // its sub-field names from the wrong index. Put a blank row back in each disabled slot (skipped below).
    $loop = acf_get_loop('active');
    if ((int) $loop['i'] === -1) {
        $stored = acf_get_array(acf_get_metadata_by_field($loop['post_id'], ['name' => $loop['name']]));
        $disabled = acf_get_field_type('flexible_content')->get_disabled_layouts($loop['post_id'], ['name' => $loop['name']] + $loop['field']);
        // Only when ACF actually removed them: not in wp-admin or the builder, nor after ACF fixes this.
        if ($disabled && count($loop['value']) + count($disabled) === count($stored)) {
            sort($disabled);
            foreach ($disabled as $index) {
                array_splice($loop['value'], (int) $index, 0, [['acf_fc_layout' => '']]);
            }
            acf_update_loop('active', 'value', $loop['value']);
        }
    }

    the_row();

    $layoutSlug = get_row_layout();
    if (!is_string($layoutSlug) || $layoutSlug === '') {
        continue;
    }

    $componentName = trim($componentPrefix . ucwords(str_replace(['_', '-'], ' ', $layoutSlug)));
    $component = get_posts([
        'post_type' => 'oxygen_block',
        'post_status' => 'publish',
        'title' => $componentName,
        'posts_per_page' => 1,
        'no_found_rows' => true,
    ])[0] ?? null;

    if (empty($component)) {
        if (current_user_can('manage_options')) {
            echo '<div class="oxygen-flexible-content-error">';
            echo '<strong>Oxygen error:</strong> No component named <code>' . esc_html($componentName) . '</code> was found for ACF layout <code>' . esc_html($layoutSlug) . '</code>.';
            echo '</div>';
        }
        continue;
    }

    echo \Breakdance\Render\renderGlobalBlock((int) $component->ID, $repeaterItemNodeId ?? null);

}
} finally {
    if ($isRootRender) {
        do_action('myoxygen_flexible_render_end');
    }
}

return true;
