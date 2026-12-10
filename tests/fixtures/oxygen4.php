<?php
/**
 * Oxygen 4 test content for the compatibility tests: `wp eval-file tests/fixtures/oxygen4.php`.
 *
 * Creates the Reusable Parts that render the layouts of the test fields (mu-plugins/dyneo-test-fields.php)
 * and two pages built with the ACF Flexible Content element:
 * - "Dyneo flexible test": intro, quote, intro, a layout without a part (admin hint), quote.
 * - "Dyneo nested flexible test": a layout with a nested Flexible Content field, a binding after the inner
 *   element, and disabled layouts on both levels.
 * Dynamic data shortcodes are signed with this site's Oxygen key, as the builder does when it saves.
 */

defined('ABSPATH') || exit;

if (!function_exists('oxy_update_post_meta') || !class_exists('OXYGEN_VSB_Signature')) {
    WP_CLI::error('Oxygen 4 is not active.');
}
// WP-CLI loads plugins inside a function, so Oxygen's global signer is not set here. Same key (an option).
$GLOBALS['oxygen_signature'] ??= new OXYGEN_VSB_Signature();

/** A signed Oxygen dynamic data shortcode for a field of the current Flexible Content row. */
function dyneo_fixture_row(string $data, string $path): string
{
    $atts = ['data' => $data, 'settings_path' => $path, 'settings_page' => 'false'];
    $signature = $GLOBALS['oxygen_signature']->generate_signature_shortcode_string('oxygen', $atts, null);
    return "[oxygen $signature data='$data' settings_path='$path' settings_page='false' ]";
}

function dyneo_fixture_tree(array $children): string
{
    $nodes = [];
    foreach ($children as $i => [$name, $options]) {
        $id = $i + 2;
        $nodes[] = ['id' => $id, 'name' => $name, 'depth' => 1, 'options' => $options + ['ct_id' => $id, 'ct_parent' => 0]];
    }
    return wp_json_encode(['id' => 0, 'name' => 'root', 'depth' => 0, 'children' => $nodes]);
}

function dyneo_fixture_text(string $class, string $path): array
{
    return ['ct_text_block', ['original' => [], 'ct_content' => "<span class=\"$class\">" . dyneo_fixture_row('custom_dyneo_row_content', $path) . '</span>']];
}

function dyneo_fixture_flexible(string $field, string $prefix): array
{
    return ['oxy-dyneo-acf-flexible-content', ['nicename' => 'Flexible', 'original' => [
        'oxy-dyneo-acf-flexible-content_field' => $field,
        'oxy-dyneo-acf-flexible-content_prefix' => $prefix,
    ]]];
}

function dyneo_fixture_post(string $type, string $title, array $meta, array $oxygen_meta): int
{
    $existing = get_posts(['post_type' => $type, 'title' => $title, 'post_status' => 'any', 'fields' => 'ids', 'posts_per_page' => 1]);
    $id = $existing ? (int) $existing[0] : (int) wp_insert_post(['post_type' => $type, 'post_title' => $title, 'post_status' => 'publish'], true);
    foreach ($oxygen_meta as $key => $value) {
        oxy_update_post_meta($id, $key, wp_slash($value));
    }
    foreach ($meta as $key => $value) {
        update_post_meta($id, $key, wp_slash($value));
    }
    return $id;
}

function dyneo_fixture_part(string $title, array $children): int
{
    return dyneo_fixture_post('ct_template', $title, [], ['ct_template_type' => 'reusable_part', 'ct_builder_json' => dyneo_fixture_tree($children)]);
}

dyneo_fixture_part('Intro', [
    ['ct_headline', ['original' => ['tag' => 'h2'], 'ct_content' => '<span class="t-title">' . dyneo_fixture_row('custom_dyneo_row_content', 'title') . '</span>']],
    dyneo_fixture_text('t-body', 'body'),
    ['ct_link_text', ['original' => ['url' => dyneo_fixture_row('custom_dyneo_row_link', 'cta')], 'ct_content' => 'CTA link']],
]);
dyneo_fixture_part('Quote', [dyneo_fixture_text('t-quote', 'quote'), dyneo_fixture_text('t-author', 'author')]);
dyneo_fixture_part('Nested', [dyneo_fixture_text('t-heading', 'heading'), dyneo_fixture_flexible('dyneo_inner', 'Inner '), dyneo_fixture_text('t-closing', 'closing')]);
dyneo_fixture_part('Inner Card', [dyneo_fixture_text('t-card', 'card_title')]);
dyneo_fixture_part('Inner Note', [dyneo_fixture_text('t-note', 'note_text')]);

$page_tree = dyneo_fixture_tree([dyneo_fixture_flexible('dyneo_sections', '')]);
$no_disabled = ['disabled' => [], 'renamed' => []];

dyneo_fixture_post('page', 'Dyneo flexible test', [
    'dyneo_sections' => ['intro', 'quote', 'intro', 'missing_layout', 'quote'],
    '_dyneo_sections' => 'field_dyneo_sections',
    '_dyneo_sections_layout_meta' => $no_disabled,
    'dyneo_sections_0_title' => 'First intro title',
    '_dyneo_sections_0_title' => 'field_dyneo_title',
    'dyneo_sections_0_body' => '<p>Body of the <strong>first</strong> intro.</p>',
    '_dyneo_sections_0_body' => 'field_dyneo_body',
    'dyneo_sections_0_cta' => ['title' => 'Go first', 'url' => home_url('/first/'), 'target' => ''],
    '_dyneo_sections_0_cta' => 'field_dyneo_cta',
    'dyneo_sections_1_quote' => 'Quote number one.',
    '_dyneo_sections_1_quote' => 'field_dyneo_quote',
    'dyneo_sections_1_author' => 'Author One',
    '_dyneo_sections_1_author' => 'field_dyneo_author',
    'dyneo_sections_1_points' => 2,
    '_dyneo_sections_1_points' => 'field_dyneo_points',
    'dyneo_sections_1_points_0_point' => 'Point 1a',
    '_dyneo_sections_1_points_0_point' => 'field_dyneo_point',
    'dyneo_sections_1_points_1_point' => 'Point 1b',
    '_dyneo_sections_1_points_1_point' => 'field_dyneo_point',
    'dyneo_sections_2_title' => 'Second intro title',
    '_dyneo_sections_2_title' => 'field_dyneo_title',
    'dyneo_sections_2_body' => '<p>Body of the <em>second</em> intro.</p>',
    '_dyneo_sections_2_body' => 'field_dyneo_body',
    'dyneo_sections_2_cta' => ['title' => 'Go second', 'url' => home_url('/second/'), 'target' => '_blank'],
    '_dyneo_sections_2_cta' => 'field_dyneo_cta',
    'dyneo_sections_4_quote' => 'Quote number two.',
    '_dyneo_sections_4_quote' => 'field_dyneo_quote',
    'dyneo_sections_4_author' => 'Author Two',
    '_dyneo_sections_4_author' => 'field_dyneo_author',
    'dyneo_sections_4_points' => '',
    '_dyneo_sections_4_points' => 'field_dyneo_points',
], ['ct_builder_json' => $page_tree, 'ct_other_template' => '-1']);

dyneo_fixture_post('page', 'Dyneo nested flexible test', [
    'dyneo_sections' => ['intro', 'nested', 'intro', 'nested'],
    '_dyneo_sections' => 'field_dyneo_sections',
    // The third row (index 2) is disabled.
    '_dyneo_sections_layout_meta' => ['disabled' => [2], 'renamed' => []],
    'dyneo_sections_0_title' => 'Nested page intro',
    '_dyneo_sections_0_title' => 'field_dyneo_title',
    'dyneo_sections_1_heading' => 'Outer one heading',
    '_dyneo_sections_1_heading' => 'field_dyneo_nested_heading',
    'dyneo_sections_1_closing' => 'Outer one closing',
    '_dyneo_sections_1_closing' => 'field_dyneo_nested_closing',
    'dyneo_sections_1_dyneo_inner' => ['card', 'note', 'card'],
    '_dyneo_sections_1_dyneo_inner' => 'field_dyneo_inner',
    // The inner note (index 1) is disabled.
    '_dyneo_sections_1_dyneo_inner_layout_meta' => ['disabled' => [1], 'renamed' => []],
    'dyneo_sections_1_dyneo_inner_0_card_title' => 'Card 1.0',
    '_dyneo_sections_1_dyneo_inner_0_card_title' => 'field_dyneo_card_title',
    'dyneo_sections_1_dyneo_inner_1_note_text' => 'Disabled note 1.1',
    '_dyneo_sections_1_dyneo_inner_1_note_text' => 'field_dyneo_note_text',
    'dyneo_sections_1_dyneo_inner_2_card_title' => 'Card 1.2',
    '_dyneo_sections_1_dyneo_inner_2_card_title' => 'field_dyneo_card_title',
    'dyneo_sections_2_title' => 'Disabled intro',
    '_dyneo_sections_2_title' => 'field_dyneo_title',
    'dyneo_sections_3_heading' => 'Outer three heading',
    '_dyneo_sections_3_heading' => 'field_dyneo_nested_heading',
    'dyneo_sections_3_closing' => 'Outer three closing',
    '_dyneo_sections_3_closing' => 'field_dyneo_nested_closing',
    'dyneo_sections_3_dyneo_inner' => ['note', 'card'],
    '_dyneo_sections_3_dyneo_inner' => 'field_dyneo_inner',
    'dyneo_sections_3_dyneo_inner_0_note_text' => 'Note 3.0',
    '_dyneo_sections_3_dyneo_inner_0_note_text' => 'field_dyneo_note_text',
    'dyneo_sections_3_dyneo_inner_1_card_title' => 'Card 3.1',
    '_dyneo_sections_3_dyneo_inner_1_card_title' => 'field_dyneo_card_title',
], ['ct_builder_json' => $page_tree, 'ct_other_template' => '-1']);

WP_CLI::success('Oxygen 4 test parts and pages are in place.');
