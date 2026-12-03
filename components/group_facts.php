<?php
declare(strict_types=1);

/**
 * Group Facts & Figures Section Component
 */

require_once __DIR__ . '/../config/app.php';
$companyData = require __DIR__ . '/../config/company.php';
$groupStatistics = $companyData['groupStatistics'] ?? [];
$groupFactsConfig = $companyData['groupFactsConfig'] ?? [];

$leftStats = array_filter($groupStatistics, fn($s) => ($s['column'] ?? '') === 'left');
$rightStats = array_filter($groupStatistics, fn($s) => ($s['column'] ?? '') === 'right');

function formatIndianNumberPhp(float|int $num): string {
    $numStr = (string)floor((float)$num);
    $len = strlen($numStr);
    if ($len <= 3) {
        return $numStr;
    }
    $lastThree = substr($numStr, -3);
    $other = substr($numStr, 0, -3);
    $reversed = strrev($other);
    $chunks = str_split($reversed, 2);
    $rest = strrev(implode(',', $chunks));
    return $rest . ',' . $lastThree;
}
?>
<section class="group-facts-track" id="group-facts" aria-label="Group Facts and Figures">
    <!-- Sticky Viewport Stage -->
    <div class="facts-sticky-stage">
        
        <!-- Layer 1: Background Animated India Map Layer -->
        <div class="facts-map-layer" aria-hidden="true">
            <?php 
                $extraClass = 'facts-india-svg-wrap';
                require __DIR__ . '/india_map_svg.php'; 
            ?>
        </div>

        <!-- Layer 2: Foreground Website Content & Statistics Composition -->
        <div class="wrap facts-content-layer">
            
            <!-- Header -->
            <div class="facts-header-block">
                <div class="eyebrow">NATIONAL FOOTPRINT &amp; SCALE</div>
                <h2 class="facts-title">Group Facts and Figures</h2>
                <p class="facts-desc">
                    Pan-India presence, operational depth and disciplined service deployment.
                </p>
            </div>

            <!-- Desktop/Tablet 2-Column Flanking Layout -->
            <div class="facts-flanking-layout">
                
                <!-- Left Column Stats -->
                <div class="facts-flank-column facts-flank-left">
                    <?php foreach ($leftStats as $stat): 
                        $initVal = !empty($stat['isConfirmed']) || !empty($groupFactsConfig['showDemoFigures'])
                            ? (!empty($stat['formatIndian']) ? formatIndianNumberPhp($stat['targetValue']) : number_format($stat['targetValue']))
                            : ($stat['placeholder'] ?? 'Figures to be confirmed');
                    ?>
                        <div class="stat-group">
                            <span class="stat-label"><?= e($stat['label']) ?></span>
                            <div class="stat-value">
                                <span 
                                    class="scroll-count-number"
                                    data-target="<?= $stat['targetValue'] ?>"
                                    data-prefix="<?= e($stat['prefix'] ?? '') ?>"
                                    data-suffix="<?= e($stat['suffix'] ?? '') ?>"
                                    data-decimals="<?= $stat['decimals'] ?? 0 ?>"
                                    data-format-indian="<?= !empty($stat['formatIndian']) ? 'true' : 'false' ?>"
                                    data-confirmed="<?= !empty($stat['isConfirmed']) ? 'true' : 'false' ?>"
                                    data-show-demo="<?= !empty($groupFactsConfig['showDemoFigures']) ? 'true' : 'false' ?>"
                                    data-placeholder="<?= e($stat['placeholder'] ?? '') ?>"
                                >
                                    <?= e($stat['prefix'] ?? '') ?><span class="count-value"><?= $initVal ?></span><?= e($stat['suffix'] ?? '') ?>
                                </span>
                            </div>
                            <p class="stat-note"><?= e($stat['description']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Center Area Reserved for Dominant India Map -->
                <div class="facts-center-spacer" aria-hidden="true"></div>

                <!-- Right Column Stats -->
                <div class="facts-flank-column facts-flank-right">
                    <?php foreach ($rightStats as $stat): 
                        $initVal = !empty($stat['isConfirmed']) || !empty($groupFactsConfig['showDemoFigures'])
                            ? (!empty($stat['formatIndian']) ? formatIndianNumberPhp($stat['targetValue']) : number_format($stat['targetValue']))
                            : ($stat['placeholder'] ?? 'Figures to be confirmed');
                    ?>
                        <div class="stat-group">
                            <span class="stat-label"><?= e($stat['label']) ?></span>
                            <div class="stat-value">
                                <span 
                                    class="scroll-count-number"
                                    data-target="<?= $stat['targetValue'] ?>"
                                    data-prefix="<?= e($stat['prefix'] ?? '') ?>"
                                    data-suffix="<?= e($stat['suffix'] ?? '') ?>"
                                    data-decimals="<?= $stat['decimals'] ?? 0 ?>"
                                    data-format-indian="<?= !empty($stat['formatIndian']) ? 'true' : 'false' ?>"
                                    data-confirmed="<?= !empty($stat['isConfirmed']) ? 'true' : 'false' ?>"
                                    data-show-demo="<?= !empty($groupFactsConfig['showDemoFigures']) ? 'true' : 'false' ?>"
                                    data-placeholder="<?= e($stat['placeholder'] ?? '') ?>"
                                >
                                    <?= e($stat['prefix'] ?? '') ?><span class="count-value"><?= $initVal ?></span><?= e($stat['suffix'] ?? '') ?>
                                </span>
                            </div>
                            <p class="stat-note"><?= e($stat['description']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>

            <!-- Footer Notice & Progress Indicator -->
            <div class="facts-footer-row">
                <div class="facts-notice">
                    <span class="notice-badge">
                        <?= !empty($groupFactsConfig['showDemoFigures']) ? 'ILLUSTRATIVE DEMO DATA — NOT VERIFIED COMPANY FIGURES' : 'DATA DISCLOSURE' ?>
                    </span>
                    <p><?= e($groupFactsConfig['disclaimerText'] ?? '') ?></p>
                </div>
                <div class="facts-scroll-indicator" aria-hidden="true">
                    <div class="facts-scroll-bar" id="facts-scroll-bar" style="width: 0%;"></div>
                </div>
            </div>

        </div>

    </div>
</section>

