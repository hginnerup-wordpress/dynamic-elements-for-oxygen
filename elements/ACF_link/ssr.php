<?php

/** @var array $propertiesData */

$contentProperties = $propertiesData['content']['content'] ?? [];
$link = $contentProperties['link'] ?? null;
$link = \MyOxygenElements\resolveAcfLinkValue(
    $link,
    $contentProperties['link_dynamic_meta'] ?? null
);

if (is_array($link)) {
    echo esc_html(\MyOxygenElements\acfLinkText($link));
}

return true;