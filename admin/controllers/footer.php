<?php

if (!defined('EDTEC_ADMIN_CONTROLLER')) {
    http_response_code(403);
    exit('Access Denied');
}

// ==========================================
// FOOTER CONTENT CONTROLLER (JSON STORAGE)
// ==========================================

$footerJsonPath = dirname(__DIR__, 2) . '/uploads/footer_content.json';

$footerData = [
    'blog_name'   => 'EDTEC',
    'footer_text' => 'All rights reserved.',
    'socials'     => [
        'facebook'  => '',
        'youtube'   => '',
        'instagram' => '',
        'twitter'   => '',
    ],
];

if (is_file($footerJsonPath)) {
    $decodedFooter = json_decode((string) file_get_contents($footerJsonPath), true);
    if (is_array($decodedFooter)) {
        $footerData = array_replace_recursive($footerData, $decodedFooter);
    }
}

$sanitizeSocialUrl = static function (string $rawUrl): string {
    $url = trim($rawUrl);
    if ($url === '' || $url === '#') {
        return '';
    }
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . ltrim($url, '/');
    }
    return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
};

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_footer_cms') {
    $blogName      = trim((string) ($_POST['blog_name'] ?? ''));
    $footerText    = trim((string) ($_POST['footer_text'] ?? ''));
    $postedSocials = isset($_POST['socials']) && is_array($_POST['socials']) ? $_POST['socials'] : [];

    if ($blogName === '' || $footerText === '') {
        $messageError = 'Footer identity name and copyright text are required.';
    } else {
        $updatedFooterData = [
            'blog_name'   => $blogName,
            'footer_text' => $footerText,
            'socials'     => [
                'facebook'  => $sanitizeSocialUrl((string) ($postedSocials['facebook'] ?? '')),
                'youtube'   => $sanitizeSocialUrl((string) ($postedSocials['youtube'] ?? '')),
                'instagram' => $sanitizeSocialUrl((string) ($postedSocials['instagram'] ?? '')),
                'twitter'   => $sanitizeSocialUrl((string) ($postedSocials['twitter'] ?? '')),
            ],
        ];

        $uploadDir = dirname($footerJsonPath);
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }

        $encoded = json_encode($updatedFooterData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($encoded !== false && @file_put_contents($footerJsonPath, $encoded . PHP_EOL) !== false) {
            $footerData = $updatedFooterData;
            $messageSuccess = 'Footer configuration updated and synchronized successfully!';
        } else {
            $messageError = 'Failed to save footer configuration file. Please check folder permissions.';
        }
    }
}
