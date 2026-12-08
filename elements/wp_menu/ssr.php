<?php

/** @var array $propertiesData */

$menu = $propertiesData['content']['menu'] ?? [];
$html = \DynamicElementsForOxygen\renderNavMenu((string) ($menu['source'] ?? ''), (int) ($menu['depth'] ?? 0));

if ($html !== '') {
    echo $html; // wp_nav_menu() output, escaped by WordPress's walker
} elseif (\Breakdance\isRequestFromBuilderSsr()) {
    echo \DynamicElementsForOxygen\navMenuBuilderHint((string) ($menu['source'] ?? ''));
}

return true;
