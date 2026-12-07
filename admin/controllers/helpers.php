<?php

if (!defined('EDTEC_ADMIN_CONTROLLER')) {
    http_response_code(403);
    exit('Access Denied');
}

// ==========================================
// SHARED REPEATING CMS FIELD HELPERS
// ==========================================

$collectRepeatingPostItems = function(array $source, string $arrayKey, string $legacyPrefix, int $legacyCount): array {
    $items = [];
    if (isset($source[$arrayKey]) && is_array($source[$arrayKey])) {
        foreach ($source[$arrayKey] as $idx => $val) {
            $text = (string)$val;
            if ($idx === 0 || trim($text) !== '') {
                $items[] = $text;
            }
        }
    } else {
        for ($i = 1; $i <= $legacyCount; $i++) {
            $text = (string)($source[$legacyPrefix . $i] ?? '');
            if ($i === 1 || trim($text) !== '') {
                $items[] = $text;
            }
        }
    }
    return $items;
};

$ensureExtraFieldsTable = function(PDO $conn, string $table): void {
    $allowedTables = ['cms_about_extra_fields', 'cms_course_extra_fields', 'cms_policy_extra_fields'];
    if (!in_array($table, $allowedTables, true)) {
        throw new InvalidArgumentException("Invalid extra fields table.");
    }
    // DDL must run before starting a transaction because MySQL implicitly commits on CREATE TABLE
    $conn->exec("
        CREATE TABLE IF NOT EXISTS {$table} (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            section_key VARCHAR(32) NOT NULL,
            sort_order INT UNSIGNED NOT NULL DEFAULT 0,
            content TEXT NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_section_sort (section_key, sort_order)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
};

$fetchExtraFieldsMap = function(PDO $conn, string $table, array $allowedKeys): array {
    $map = array_fill_keys($allowedKeys, []);
    try {
        $stmt = $conn->query("SELECT section_key, content FROM {$table} ORDER BY sort_order ASC, id ASC");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $secKey = $row['section_key'] ?? '';
            if (isset($map[$secKey]) && trim((string)($row['content'] ?? '')) !== '') {
                $map[$secKey][] = (string)$row['content'];
            }
        }
    } catch (PDOException $ex) {
        // Companion table may not exist yet before first save with extra fields
    }
    return $map;
};

$syncExtraFieldsTable = function(PDO $conn, string $table, array $extraSections): void {
    if (empty($extraSections)) {
        return;
    }
    $keys = array_keys($extraSections);
    $placeholders = implode(', ', array_fill(0, count($keys), '?'));
    $delStmt = $conn->prepare("DELETE FROM {$table} WHERE section_key IN ({$placeholders})");
    $delStmt->execute($keys);

    $insStmt = $conn->prepare("INSERT INTO {$table} (section_key, sort_order, content) VALUES (:section_key, :sort_order, :content)");
    foreach ($extraSections as $sectionKey => $extraList) {
        foreach (array_values($extraList) as $sortOrder => $extraContent) {
            $insStmt->execute([
                ':section_key' => $sectionKey,
                ':sort_order'  => $sortOrder,
                ':content'     => $extraContent
            ]);
        }
    }
};

$buildCmsFieldList = function(array $data, array $extraList, string $prefix, int $baseCount): array {
    $items = [(string)($data[$prefix . '1'] ?? '')];
    for ($i = 2; $i <= $baseCount; $i++) {
        $val = (string)($data[$prefix . $i] ?? '');
        if (trim($val) !== '') {
            $items[] = $val;
        }
    }
    foreach ($extraList as $extraVal) {
        $items[] = $extraVal;
    }
    return $items;
};
