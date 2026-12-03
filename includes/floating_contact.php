<?php
declare(strict_types=1);

/**
 * Floating WhatsApp Contact Badge Include
 */

require_once __DIR__ . '/../config/app.php';
$companyData = require __DIR__ . '/../config/company.php';
$whatsappUrl = $companyData['company']['whatsappUrl'] ?? 'https://wa.me/917073528438';
?>
    <a
        aria-label="Chat with ONN on WhatsApp"
        class="floating-contact"
        href="<?= e($whatsappUrl) ?>"
        rel="noopener noreferrer"
        target="_blank"
    >
        <svg aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
            <path d="M20 11.5a8 8 0 0 1-11.9 7L4 20l1.4-4.2A8 8 0 1 1 20 11.5Z"></path>
            <path d="M9 8c-2 2 4 8 6 5l-2-1-1 1-2-2 1-1Z"></path>
        </svg>
        <span>Let’s talk</span>
    </a>

