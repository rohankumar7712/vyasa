<?php
// Compatibility alias: redirects acedemics.php to academics.php
require_once __DIR__ . '/config/constants.php';
header("Location: " . BASE_URL . "/academics.php", true, 301);
exit;

