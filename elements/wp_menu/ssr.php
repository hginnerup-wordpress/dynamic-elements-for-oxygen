<?php

defined('ABSPATH') || exit;

// Oxygen includes this file inside its render method: the variables below are local to that call.
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

/** @var array $propertiesData */

$menu = $propertiesData['content']['menu'] ?? [];
$html = \DynamicElementsForOxygen\renderNavMenu((string) ($menu['source'] ?? ''), (int) ($menu['depth'] ?? 0));

if ($html !== '') {
    echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_nav_menu() output, escaped by WordPress's walker.
} elseif (\Breakdance\isRequestFromBuilderSsr()) {
    echo \DynamicElementsForOxygen\navMenuBuilderHint( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the hint escapes its parts.
        (string) ($menu['source'] ?? ''));
}

return true;
