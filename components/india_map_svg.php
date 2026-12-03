<?php
declare(strict_types=1);

/**
 * India Map SVG Component Include
 * 
 * Renders the responsive monochrome India vector map with 33 interactive marker positions.
 */

require_once __DIR__ . '/../config/app.php';
$companyData = require __DIR__ . '/../config/company.php';
$markers = $companyData['illustrativeMarkers'] ?? [];
$extraClass = $extraClass ?? 'facts-india-svg-wrap';
?>
<div class="india-map-container <?= e($extraClass) ?>">
    <svg
        viewBox="0 0 612 696"
        preserveAspectRatio="xMidYMid meet"
        class="india-map-svg"
        aria-label="Vector map of India"
        role="img"
    >
        <defs>
            <filter id="marker-glow" x="-50%" y="-50%" width="200%" height="200%">
                <feDropShadow dx="0" dy="0" stdDeviation="2.5" floodColor="#c82f40" floodOpacity="0.5" />
            </filter>
        </defs>

        <!-- State Boundaries - Monochrome & elegant -->
        <g class="india-states-group">
            <?php readfile(__DIR__ . '/formatted_india_paths.inc'); ?>
        </g>

        <!-- Dynamic Red Location Dots Driven by Scroll Progress -->
        <g class="india-markers-group" aria-hidden="true">
            <?php foreach ($markers as $marker): ?>
                <g
                    id="marker-<?= e($marker['id']) ?>"
                    class="map-marker"
                    data-threshold="<?= $marker['threshold'] ?>"
                    style="transform-origin: <?= $marker['x'] ?>px <?= $marker['y'] ?>px;"
                >
                    <!-- Outer pulsing ring -->
                    <circle
                        cx="<?= $marker['x'] ?>"
                        cy="<?= $marker['y'] ?>"
                        r="8.5"
                        class="marker-pulse"
                    />

                    <!-- Primary red dot -->
                    <circle
                        cx="<?= $marker['x'] ?>"
                        cy="<?= $marker['y'] ?>"
                        r="4"
                        class="marker-dot"
                        filter="url(#marker-glow)"
                    />
                </g>
            <?php endforeach; ?>
        </g>
    </svg>
</div>

