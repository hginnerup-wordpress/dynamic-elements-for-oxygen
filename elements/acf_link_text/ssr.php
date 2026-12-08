<?php

/** @var array $propertiesData */

$contentProperties = $propertiesData['content']['content'] ?? [];
$link = \DynamicElementsForOxygen\resolveAcfLinkValue(
    $contentProperties['link'] ?? null,
    $contentProperties['link_dynamic_meta'] ?? null
);

if (is_array($link)) {
    echo esc_html(\DynamicElementsForOxygen\acfLinkText($link));
}

return true;