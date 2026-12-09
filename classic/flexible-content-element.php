<?php
/**
 * ACF Flexible Content element for Oxygen 4: renders each row of a Flexible Content field with the Reusable Part
 * named after its layout ("[prefix]Layout Name"). Inside the part, the dynamic data source "ACF Flexible Content
 * row" reads the row's own fields (row-fields.php).
 */
namespace DynamicElementsForOxygen\Classic;

use function DynamicElementsForOxygen\layoutTemplateTitle;
use function DynamicElementsForOxygen\restoreDisabledLayouts;

defined('ABSPATH') || exit;

/**
 * Flexible Content fields on the site at any depth (inside layouts, groups and repeaters), once per name, as
 * field name => "Group: Label", with the labels of the fields around a nested one ("Group: Sections › Inner").
 */
function flexible_field_choices(): array
{
    $choices = ['' => __('Choose a field', 'dynamic-elements-for-oxygen')];
    $collect = function (array $field, string $prefix) use (&$collect, &$choices) {
        $label = $prefix . $field['label'];
        if ($field['type'] === 'flexible_content') {
            $choices[$field['name']] ??= $label;
            foreach ($field['layouts'] ?? [] as $layout) {
                foreach ($layout['sub_fields'] ?? [] as $sub) {
                    $collect($sub, $label . ' › ');
                }
            }
        }
        foreach ($field['sub_fields'] ?? [] as $sub) {
            $collect($sub, $label . ' › ');
        }
    };
    foreach (acf_get_field_groups() as $group) {
        foreach (acf_get_fields($group) ?: [] as $field) {
            $collect($field, $group['title'] . ': ');
        }
    }
    return $choices;
}

/** The published Reusable Part with this title. */
function find_reusable_part(string $title): ?\WP_Post
{
    // Titles are all but unique, so the template type is checked here rather than with a meta query.
    $templates = get_posts([
        'post_type' => 'ct_template',
        'post_status' => 'publish',
        'title' => $title,
        'posts_per_page' => -1,
        'no_found_rows' => true,
    ]);
    foreach ($templates as $template) {
        if (oxy_get_post_meta($template->ID, 'ct_template_type', true) === 'reusable_part') {
            return $template;
        }
    }
    return null;
}

/** HTML of a Reusable Part, rendered like Oxygen's own Reusable element does. */
function render_reusable_part(int $id): string
{
    global $oxygen_vsb_css_files_to_load, $oxygen_doing_oxygen_elements;
    $oxygen_vsb_css_files_to_load[] = $id;

    $tree = json_decode((string) oxy_get_post_meta($id, 'ct_builder_json', true), true);
    if (!$tree) {
        return ct_do_shortcode((string) oxy_get_post_meta($id, 'ct_builder_shortcodes', true));
    }
    $was = $oxygen_doing_oxygen_elements ?? false;
    $oxygen_doing_oxygen_elements = true;
    try {
        return do_oxygen_elements($tree['children'] ?? []);
    } finally {
        $oxygen_doing_oxygen_elements = $was;
    }
}

function hint(string $message): void
{
    if (current_user_can('edit_posts')) {
        echo '<div class="dyneo-flexible-content-error">' . wp_kses($message, ['code' => []]) . '</div>';
    }
}

class FlexibleContentElement extends \OxyEl
{
    /** Controls load over AJAX, after ACF has registered field groups defined in PHP (acf/init). */
    function init()
    {
        $this->El->useAJAXControls();
    }

    function name()
    {
        return 'ACF Flexible Content';
    }

    function slug()
    {
        return 'dyneo-acf-flexible-content';
    }

    function icon()
    {
        return CT_FW_URI . '/toolbar/UI/oxygen-icons/add-icons/repeater.svg';
    }

    function button_place()
    {
        return 'helpers::dynamic';
    }

    function controls()
    {
        $this->addOptionControl([
            'type' => 'dropdown',
            'name' => __('Flexible Content field', 'dynamic-elements-for-oxygen'),
            'slug' => 'field',
        ])->setValue(flexible_field_choices())->rebuildElementOnChange();

        $this->addOptionControl([
            'type' => 'textfield',
            'name' => __('Reusable Part prefix', 'dynamic-elements-for-oxygen'),
            'slug' => 'prefix',
        ])->rebuildElementOnChange();
    }

    function render($options, $defaults, $content)
    {
        global $oxygen_vsb_css_caching_active;
        if (!empty($oxygen_vsb_css_caching_active)) {
            return; // Oxygen is building the page's CSS file; the parts have CSS files of their own.
        }

        $field = (string) ($options['field'] ?? '');
        if ($field === '') {
            hint(esc_html__('ACF Flexible Content: choose a Flexible Content field.', 'dynamic-elements-for-oxygen'));
            return;
        }
        $prefix = (string) ($options['prefix'] ?? '');

        while (have_rows($field)) {
            restoreDisabledLayouts();
            the_row();

            $layout = get_row_layout();
            if (!is_string($layout) || $layout === '') {
                continue;
            }
            $title = layoutTemplateTitle($prefix, $layout);
            $part = find_reusable_part($title);
            if (!$part) {
                hint(sprintf(
                    /* translators: 1: Reusable Part title, 2: ACF layout name */
                    esc_html__('ACF Flexible Content: no Reusable Part named %1$s was found for the layout %2$s.', 'dynamic-elements-for-oxygen'),
                    '<code>' . esc_html($title) . '</code>',
                    '<code>' . esc_html($layout) . '</code>'
                ));
                continue;
            }

            $loop = acf_get_loop('active');
            Rows::enter((string) $loop['name'], (int) $loop['i']);
            try {
                echo render_reusable_part($part->ID); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Oxygen's own rendering; it escapes per element.
            } finally {
                Rows::leave();
            }
        }
    }
}

// After acf/init (init, priority 5), so field groups registered in PHP are in the field list.
add_action('init', fn() => new FlexibleContentElement(), 20);
