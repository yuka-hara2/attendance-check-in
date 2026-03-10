<?php

require_once 'phpqrcode/phpqrcode.php';
require_once 'config.php';

$form_url = Constants::FORM_URL;
$form_entry = Constants::TOKEN_FIELD;
$token = Constants::createToken();

// ===== Google Form URL =====
$url = $form_url . "&" . $form_entry . "=" . urlencode($token);
$filepath = 'qr.png';

QRcode::png($url, $filepath);

header('Content-Type: image/png');
readfile('qr.png');
