<?php
// Test fields for the compatibility tests (tests/ci/run.sh): an ACF schema in PHP, like a site plugin has.
add_action('acf/init', function () {
    acf_add_local_field_group([
        'key' => 'group_dyneo_test', 'title' => 'Dyneo test sections',
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'page']]],
        'fields' => [[
            'key' => 'field_dyneo_sections', 'name' => 'dyneo_sections', 'label' => 'Sections', 'type' => 'flexible_content',
            'layouts' => [
                'layout_dyneo_intro' => ['key' => 'layout_dyneo_intro', 'name' => 'intro', 'label' => 'Intro', 'display' => 'block', 'sub_fields' => [
                    ['key' => 'field_dyneo_title', 'name' => 'title', 'label' => 'Title', 'type' => 'text'],
                    ['key' => 'field_dyneo_body', 'name' => 'body', 'label' => 'Body', 'type' => 'wysiwyg'],
                    ['key' => 'field_dyneo_cta', 'name' => 'cta', 'label' => 'CTA', 'type' => 'link', 'return_format' => 'array'],
                ]],
                'layout_dyneo_quote' => ['key' => 'layout_dyneo_quote', 'name' => 'quote', 'label' => 'Quote', 'display' => 'block', 'sub_fields' => [
                    ['key' => 'field_dyneo_quote', 'name' => 'quote', 'label' => 'Quote', 'type' => 'textarea'],
                    ['key' => 'field_dyneo_author', 'name' => 'author', 'label' => 'Author', 'type' => 'text'],
                    ['key' => 'field_dyneo_points', 'name' => 'points', 'label' => 'Points', 'type' => 'repeater', 'sub_fields' => [
                        ['key' => 'field_dyneo_point', 'name' => 'point', 'label' => 'Point', 'type' => 'text'],
                    ]],
                ]],
                // Nesting test: a Flexible Content field inside a layout (Reusable Parts "Nested", "Inner Card", "Inner Note").
                'layout_dyneo_nested' => ['key' => 'layout_dyneo_nested', 'name' => 'nested', 'label' => 'Nested', 'display' => 'block', 'sub_fields' => [
                    ['key' => 'field_dyneo_nested_heading', 'name' => 'heading', 'label' => 'Heading', 'type' => 'text'],
                    ['key' => 'field_dyneo_inner', 'name' => 'dyneo_inner', 'label' => 'Inner sections', 'type' => 'flexible_content', 'layouts' => [
                        'layout_dyneo_inner_card' => ['key' => 'layout_dyneo_inner_card', 'name' => 'card', 'label' => 'Card', 'display' => 'block', 'sub_fields' => [
                            ['key' => 'field_dyneo_card_title', 'name' => 'card_title', 'label' => 'Card title', 'type' => 'text'],
                        ]],
                        'layout_dyneo_inner_note' => ['key' => 'layout_dyneo_inner_note', 'name' => 'note', 'label' => 'Note', 'display' => 'block', 'sub_fields' => [
                            ['key' => 'field_dyneo_note_text', 'name' => 'note_text', 'label' => 'Note text', 'type' => 'text'],
                        ]],
                    ]],
                    ['key' => 'field_dyneo_nested_closing', 'name' => 'closing', 'label' => 'Closing', 'type' => 'text'],
                ]],
            ],
        ], [
            // Nesting test for the field list only: a Flexible Content field inside a Group.
            'key' => 'field_dyneo_box', 'name' => 'dyneo_box', 'label' => 'Box', 'type' => 'group', 'sub_fields' => [
                ['key' => 'field_dyneo_box_sections', 'name' => 'box_sections', 'label' => 'Box sections', 'type' => 'flexible_content', 'layouts' => [
                    'layout_dyneo_box_intro' => ['key' => 'layout_dyneo_box_intro', 'name' => 'intro', 'label' => 'Intro', 'display' => 'block', 'sub_fields' => [
                        ['key' => 'field_dyneo_box_title', 'name' => 'title', 'label' => 'Title', 'type' => 'text'],
                    ]],
                ]],
            ],
        ]],
    ]);
});
