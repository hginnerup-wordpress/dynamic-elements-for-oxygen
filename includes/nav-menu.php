<?php

namespace DynamicElementsForOxygen;

defined('ABSPATH') || exit;

/*
 * The WP Menu element: a menu from Appearance → Menus, chosen as "location:<slug>" (follows whatever
 * menu is assigned to the location) or "menu:<slug>" (one fixed menu).
 */

/** Dropdown options for the element: theme locations first, then every menu. */
function navMenuOptions()
{
    $options = [];
    $assigned = get_nav_menu_locations();
    foreach (get_registered_nav_menus() as $location => $description) {
        $menu = !empty($assigned[$location]) ? wp_get_nav_menu_object($assigned[$location]) : false;
        $options[] = [
            'text' => sprintf('Location: %s (%s)', $description, $menu ? $menu->name : 'no menu assigned'),
            'value' => 'location:' . $location,
        ];
    }
    foreach (wp_get_nav_menus() as $menu) {
        $options[] = ['text' => 'Menu: ' . $menu->name, 'value' => 'menu:' . $menu->slug];
    }
    return $options;
}

/** The menu object a source points at, or null. */
function navMenuFromSource(string $source)
{
    [$kind, $slug] = array_pad(explode(':', $source, 2), 2, '');
    if ($kind === 'location') {
        $assigned = get_nav_menu_locations();
        $menu = !empty($assigned[$slug]) ? wp_get_nav_menu_object($assigned[$slug]) : false;
    } elseif ($kind === 'menu') {
        $menu = $slug !== '' ? wp_get_nav_menu_object($slug) : false;
    } else {
        $menu = false;
    }
    return $menu ?: null;
}

/** wp_nav_menu() markup for a source, or '' when the source is empty, unassigned or has no items. */
function renderNavMenu(string $source, int $depth = 0)
{
    $menu = navMenuFromSource($source);
    if (!$menu) {
        return '';
    }
    [$kind, $slug] = explode(':', $source, 2);
    $html = wp_nav_menu([
        // A location keeps WordPress's per-location filters (wp_nav_menu_args, nav_menu_css_class …) working.
        'theme_location' => $kind === 'location' ? $slug : '',
        'menu' => $menu,
        'container' => false,
        'echo' => false,
        'fallback_cb' => false,
        'depth' => max(0, $depth),
    ]);
    return is_string($html) ? $html : '';
}

/** The nav's aria-label: the label set on the element, else the menu's name. */
function navMenuLabel($source = '', $label = '')
{
    $label = trim((string) $label);
    if ($label !== '') {
        return $label;
    }
    $menu = navMenuFromSource((string) $source);
    return $menu ? $menu->name : __('Menu', 'dynamic-elements-for-oxygen');
}

/** Builder-only placeholder: says what is missing and what can be chosen. */
function navMenuBuilderHint(string $source)
{
    if ($source === '') {
        $message = __('Choose a menu location or a menu in the element\'s Menu setting.', 'dynamic-elements-for-oxygen');
    } elseif (str_starts_with($source, 'location:')) {
        /* translators: %s: menu location slug */
        $message = sprintf(__('No menu with items is assigned to the location "%s". Assign one in Appearance → Menus → Manage Locations.', 'dynamic-elements-for-oxygen'), substr($source, 9));
    } else {
        /* translators: %s: menu slug */
        $message = sprintf(__('The menu "%s" does not exist or has no items.', 'dynamic-elements-for-oxygen'), substr($source, 5));
    }

    $available = array_column(navMenuOptions(), 'text');
    $list = $available
        /* translators: %s: comma-separated menu locations and menus */
        ? '<br>' . esc_html(sprintf(__('Available: %s.', 'dynamic-elements-for-oxygen'), implode(', ', $available)))
        : '<br>' . esc_html__('No menus exist yet. Create one in Appearance → Menus.', 'dynamic-elements-for-oxygen');

    return '<div class="dyneo-wp-menu-hint"><strong>' . esc_html__('WordPress Menu:', 'dynamic-elements-for-oxygen') . '</strong> ' . esc_html($message) . $list . '</div>';
}
