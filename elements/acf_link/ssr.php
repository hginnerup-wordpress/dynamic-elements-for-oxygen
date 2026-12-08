<?php

defined('ABSPATH') || exit;

// Oxygen includes this file inside its render method: the variables below are local to that call.
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

/** @var array $propertiesData */

$contentProperties = $propertiesData['content']['content'] ?? [];
$link = $contentProperties['link'] ?? null;
$link = \DynamicElementsForOxygen\resolveAcfLinkValue(
    $link,
    $contentProperties['link_dynamic_meta'] ?? null
);

if (is_array($link)) {
    echo esc_html(\DynamicElementsForOxygen\acfLinkText($link));
}

return true;