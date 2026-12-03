<?php
declare(strict_types=1);

/**
 * Global JavaScript Scripts Include
 * 
 * Supports optional extra page scripts via $extraScripts array.
 */

require_once __DIR__ . '/../config/app.php';
?>
    <!-- Core Application Script -->
    <script src="<?= JS_PATH ?>/main.js" defer></script>
    
    <?php if (!empty($extraScripts) && is_array($extraScripts)): ?>
        <?php foreach ($extraScripts as $script): ?>
            <script src="<?= JS_PATH ?>/<?= e($script) ?>" defer></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>

