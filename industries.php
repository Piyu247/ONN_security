<?php
declare(strict_types=1);

/**
 * Industries Page - 301 Permanent Redirect to Services Environments Section
 * (Matches React routing: /industries.html -> /services.html#environments)
 */

header('Location: services.html#environments', true, 301);
exit;

