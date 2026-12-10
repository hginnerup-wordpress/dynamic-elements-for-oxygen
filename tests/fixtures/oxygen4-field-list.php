<?php
/**
 * The Oxygen 4 element's field lists include nested Flexible Content fields and their layouts' fields:
 * `wp eval-file tests/fixtures/oxygen4-field-list.php`. Prints each check; exits non-zero on a failure.
 */

defined('ABSPATH') || exit;

use function DynamicElementsForOxygen\Classic\flexible_field_choices;
use function DynamicElementsForOxygen\Classic\layout_fields;

if (!function_exists('DynamicElementsForOxygen\Classic\flexible_field_choices')) {
    WP_CLI::error('The Oxygen 4 element is not loaded.');
}
$choices = array_keys(flexible_field_choices());
$fields = array_column(layout_fields(), 'name');
$failed = false;
$expect = [
    'Flexible Content field list' => [$choices, ['dyneo_sections', 'dyneo_inner', 'box_sections']],
    'Row field list' => [$fields, ['title', 'quote', 'heading', 'closing', 'card_title', 'note_text']],
];
foreach ($expect as $list => [$have, $wanted]) {
    foreach ($wanted as $name) {
        if (in_array($name, $have, true)) {
            WP_CLI::line("  ok: $list has $name");
        } else {
            WP_CLI::line("::error::$list lacks $name");
            $failed = true;
        }
    }
}
exit($failed ? 1 : 0);
