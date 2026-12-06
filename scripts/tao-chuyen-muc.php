<?php

/**
 * Tạo các chuyên mục (tags) cho diễn đàn qua REST API của Flarum.
 *
 * Cách dùng:
 *   php scripts/tao-chuyen-muc.php https://ten-mien-cua-ban quantri 'mat-khau'
 *
 * Script đăng nhập bằng tài khoản quản trị (POST /api/token), tạo những
 * chuyên mục chưa có trong scripts/chuyen-muc.json (POST /api/tags), rồi sắp
 * thứ tự và gắn chuyên mục con (POST /api/tags/order). Chạy lại nhiều lần
 * vẫn an toàn: chuyên mục đã có (cùng slug) sẽ được giữ nguyên.
 */

if ($argc < 4) {
    fwrite(STDERR, "Cách dùng: php {$argv[0]} <url-dien-dan> <ten-dang-nhap> <mat-khau>\n");
    exit(1);
}

[, $baseUrl, $username, $password] = $argv;
$baseUrl = rtrim($baseUrl, '/');
$data = json_decode(file_get_contents(__DIR__.'/chuyen-muc.json'), true, flags: JSON_THROW_ON_ERROR);

function api(string $method, string $url, ?array $body = null, ?string $token = null): array
{
    $headers = ['Content-Type: application/vnd.api+json', 'Accept: application/vnd.api+json'];
    if ($token) {
        $headers[] = "Authorization: Token $token";
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_POSTFIELDS => $body === null ? null : json_encode($body),
    ]);
    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $status >= 400) {
        throw new RuntimeException("$method $url thất bại (HTTP $status): $response");
    }

    return $response === '' ? [] : (json_decode($response, true) ?? []);
}

$token = api('POST', "$baseUrl/api/token", ['identification' => $username, 'password' => $password])['token'];

// Chuyên mục đang có, theo slug.
$existing = [];
foreach (api('GET', "$baseUrl/api/tags", token: $token)['data'] ?? [] as $tag) {
    $existing[$tag['attributes']['slug']] = $tag;
}

$ensure = function (array $item) use (&$existing, $baseUrl, $token): string {
    if (isset($existing[$item['slug']])) {
        echo "  = {$item['name']} (đã có)\n";

        return $existing[$item['slug']]['id'];
    }

    $attributes = array_filter([
        'name' => $item['name'],
        'slug' => $item['slug'],
        'description' => $item['description'] ?? '',
        'color' => $item['color'] ?? '',
        'icon' => $item['icon'] ?? '',
    ], fn ($v) => $v !== '');

    $tag = api('POST', "$baseUrl/api/tags", ['data' => ['type' => 'tags', 'attributes' => $attributes]], $token)['data'];
    $existing[$item['slug']] = $tag;
    echo "  + {$item['name']}\n";

    return $tag['id'];
};

$order = [];
foreach ($data as $parent) {
    $parentId = $ensure($parent);
    $children = [];
    foreach ($parent['children'] ?? [] as $child) {
        $children[] = $ensure($child + ['color' => $parent['color'] ?? '']);
    }
    $order[] = ['id' => $parentId, 'children' => $children];
}

// API sắp xếp đặt lại toàn bộ cây, nên giữ các chuyên mục chính khác (vd. "General") ở cuối.
$listed = array_merge(...array_map(fn ($o) => [$o['id'], ...$o['children']], $order));
foreach ($existing as $tag) {
    if (($tag['attributes']['isPrimary'] ?? false) && ! ($tag['attributes']['isChild'] ?? false) && ! in_array($tag['id'], $listed, true)) {
        $order[] = ['id' => $tag['id'], 'children' => []];
    }
}

api('POST', "$baseUrl/api/tags/order", ['order' => $order], $token);
echo 'Xong: '.count($order)." chuyên mục chính.\n";
