<?php
/** ACF Flexible Content helpers shared by the Oxygen 6 and Oxygen 4 elements. */
namespace DynamicElementsForOxygen;

defined('ABSPATH') || exit;

/** Title of the component (Oxygen 6) or Reusable Part (Oxygen 4) for a layout: "[prefix]Layout Name". */
function layoutTemplateTitle(string $prefix, string $layout): string
{
    return trim($prefix . ucwords(str_replace(['_', '-'], ' ', $layout)));
}

/**
 * ACF drops disabled layouts on the front end and renumbers the loop, so every later row would build its field
 * names from the wrong index. Call before each the_row(): at the start of the active loop, put a blank row back in
 * each disabled slot (its layout is '', so the caller skips it). Only when ACF actually removed them: not in
 * wp-admin or a builder, nor after ACF fixes this.
 */
function restoreDisabledLayouts(): void
{
    $loop = acf_get_loop('active');
    if (!$loop || (int) $loop['i'] !== -1) {
        return;
    }
    $stored = acf_get_array(acf_get_metadata_by_field($loop['post_id'], ['name' => $loop['name']]));
    $type = acf_get_field_type('flexible_content');
    if (!$type || !method_exists($type, 'get_disabled_layouts')) {
        return;
    }
    $disabled = $type->get_disabled_layouts($loop['post_id'], ['name' => $loop['name']] + $loop['field']);
    if ($disabled && count($loop['value']) + count($disabled) === count($stored)) {
        sort($disabled);
        foreach ($disabled as $index) {
            array_splice($loop['value'], (int) $index, 0, [['acf_fc_layout' => '']]);
        }
        acf_update_loop('active', 'value', $loop['value']);
    }
}
