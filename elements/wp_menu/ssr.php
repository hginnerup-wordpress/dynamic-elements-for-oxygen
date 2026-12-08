<?php

/** @var array $propertiesData */

$menu = $propertiesData['content']['menu'] ?? [];
$html = \MyOxygenElements\renderNavMenu((string) ($menu['source'] ?? ''), (int) ($menu['depth'] ?? 0));

if ($html !== '') {
    echo $html; // wp_nav_menu() output, escaped by WordPress's walker
} elseif (\Breakdance\isRequestFromBuilderSsr()) {
    echo \MyOxygenElements\navMenuBuilderHint((string) ($menu['source'] ?? ''));
}

return true;
