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

$text = \DynamicElementsForOxygen\acfLinkText($link);
if ($text === '') {
    $text = \DynamicElementsForOxygen\acfLinkBuilderPlaceholder($contentProperties['link'] ?? null);
}
echo esc_html($text);

return true;