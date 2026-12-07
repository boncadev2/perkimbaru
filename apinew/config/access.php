<?php

function mobileRoute(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');
    return preg_match('~/(?:apinew|apigo)/((?:psu/|delineasi/)?[a-zA-Z_]+\.php)$~D', $script, $match)
        ? $match[1] : '';
}

function mobileInput(): array
{
    $input = $_POST ?: json_decode(file_get_contents('php://input'), true);
    return is_array($input) ? $input : [];
}

function issueMobileToken(array $user): string
{
    $secret = getenv('PERKIM_API_KEY');
    if (!$secret || strlen($secret) < 32) {
        throw new RuntimeException('PERKIM_API_KEY belum dikonfigurasi');
    }
    $payload = bin2hex(json_encode([(string)$user['user_id'], time() + 3600], JSON_THROW_ON_ERROR));
    return $payload . '.' . hash_hmac('sha256', $payload . ':' . $user['password'], $secret);
}

function mobilePrincipal(PDO $pdo): array
{
    $secret = getenv('PERKIM_API_KEY');
    if (!$secret || strlen($secret) < 32) {
        sendErrorResponse('Autentikasi API belum dikonfigurasi', 503);
    }
    $authorization = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (preg_match('/^Bearer ([0-9a-f]{2,512})\.([0-9a-f]{64})$/Di', $authorization, $match) && strlen($match[1]) % 2 === 0) {
        $payload = json_decode(hex2bin($match[1]), true);
        if (is_array($payload) && isset($payload[0], $payload[1]) && is_string($payload[0])
            && is_int($payload[1]) && $payload[1] > time()) {
            $stmt = $pdo->prepare('SELECT user_id, password FROM user WHERE user_id = ? AND is_active = 1');
            $stmt->execute([$payload[0]]);
            $user = $stmt->fetch();
            if ($user && hash_equals(hash_hmac('sha256', $match[1] . ':' . $user['password'], $secret), $match[2])) {
                $stmt = $pdo->prepare('SELECT ma.menu_id, MAX(ma.is_view = 1) AS is_view,
                    MAX(ma.is_create = 1) AS is_create, MAX(ma.is_update = 1) AS is_update
                    FROM user_roles ur JOIN roles r ON r.id = ur.role_id
                    JOIN menu_access ma ON ma.role_id = r.id JOIN menus m ON m.id = ma.menu_id
                    WHERE ur.user_id = ? AND m.is_active = 1 GROUP BY ma.menu_id');
                $stmt->execute([$user['user_id']]);
                $roles = $pdo->prepare('SELECT r.id FROM user_roles ur JOIN roles r ON r.id = ur.role_id WHERE ur.user_id = ?');
                $roles->execute([$user['user_id']]);
                $roleIds = array_map('intval', $roles->fetchAll(PDO::FETCH_COLUMN));
                return [
                    'id' => (string)$user['user_id'],
                    'admin' => in_array(1, $roleIds, true),
                    'verifier' => in_array(2, $roleIds, true),
                    'menus' => array_column($stmt->fetchAll(), null, 'menu_id'),
                ];
            }
        }
    }
    header('WWW-Authenticate: Bearer');
    sendErrorResponse('Sesi API diperlukan atau sudah berakhir', 401);
}

function mobileHasAccess(array $user, array $menus, string $action): bool
{
    foreach ($menus as $menu) {
        if ((int)($user['menus'][$menu]['is_view'] ?? 0) === 1
            && (int)($user['menus'][$menu]['is_' . $action] ?? 0) === 1) {
            return true;
        }
    }
    return false;
}

function requireMobileAccess(array $user, array $menus, string $action): void
{
    if (!mobileHasAccess($user, $menus, $action)) {
        sendErrorResponse('Akses menu tidak diizinkan', 403);
    }
}

function mobileSaranaMenu($kind): int
{
    $kind = is_string($kind) ? strtoupper(trim($kind)) : '';
    if (!in_array($kind, ['JALAN', 'DRAINASE'], true)) {
        sendErrorResponse('Jenis sarana tidak valid', 422);
    }
    return $kind === 'JALAN' ? 45 : 46;
}

function mobileHousingMenus(): array
{
    return ['umum' => [8], 'tradisional' => [10,11,12,16], 'susun' => [23],
        'khusus' => [24], 'komersil' => [15], 'bencana' => [27,28]];
}

function isMobileHousingRoute(string $route): bool
{
    return (bool) preg_match('/^(?:post(?:Data)?Rumah|editDataRumah|get(?:ProfilInput|ProfilDetail|Rumah|DataRumah|DetailRumah|CariNik|Marker|LitLng|TotalJumlah))/', $route);
}

function authorizeMobileRoute(PDO $pdo): ?array
{
    $route = mobileRoute();
    $method = $_SERVER['REQUEST_METHOD'] ?? '';
    $write = preg_match('/^(?:loginUser|addUser|setPhotoProfil|post|edit|psu\/(?:create|delete|sarana_(?:create|update|delete|validate)|sync|upload_foto)|delineasi\/(?:create|finish|save_points))/', $route);
    if (!in_array($method, $write ? ['POST'] : ['GET', 'POST'], true)) {
        header('Allow: ' . ($write ? 'POST' : 'GET, POST'));
        sendErrorResponse('Metode tidak diizinkan', 405);
    }
    if ($route === 'loginUser.php') {
        return null;
    }
    $user = mobilePrincipal($pdo);
    $groups = mobileHousingMenus();

    if (preg_match('/^(post|edit)(?:Data)?Rumah(Umum(?:Offline)?|Tradisional|Susun|Khusus|Komersil|Bencana)\.php$/D', $route, $parts)) {
        requireMobileAccess($user, $groups[strtolower(str_replace('Offline', '', $parts[2]))], $parts[1] === 'post' ? 'create' : 'update');
    } elseif (in_array($route, ['getDataRumah.php', 'getDetailRumahID.php', 'getDataRumahAll.php', 'getRumah.php', 'getProfilDetail.php'], true)) {
        $key = in_array($route, ['getDataRumah.php', 'getDetailRumahID.php'], true) ? 'kategori' : 'jenis';
        $kind = $_POST[$key] ?? $_GET[$key] ?? 'umum';
        if (!is_string($kind) || !isset($groups[strtolower($kind)])) {
            sendErrorResponse('Jenis rumah tidak valid', 422);
        }
        requireMobileAccess($user, $groups[strtolower($kind)], 'view');
    } elseif (preg_match('/^getTotalJumlah(Umum|RLH|RTLH|Tradisional|Susun|Khusus|Komersil|Bencana)\.php$/D', $route, $parts)) {
        requireMobileAccess($user, $groups[in_array($parts[1], ['RLH', 'RTLH'], true) ? 'umum' : strtolower($parts[1])], 'view');
    } elseif ($route === 'getCariNik.php') {
        if (!mobileHasAccess($user, [27], 'create') && !mobileHasAccess($user, [8,10,11,12,16], 'view')) {
            sendErrorResponse('Akses pencarian NIK tidak diizinkan', 403);
        }
    } elseif (in_array($route, ['getTotalJumlah.php', 'getMarker.php', 'getLitLng.php', 'getProfilInputTotal.php'], true)) {
        // Each query uses only categories with a View grant.
    } elseif (in_array($route, ['getProfilInputValid.php', 'getProfilInputProses.php'], true)) {
        requireMobileAccess($user, [8], 'view');
    } elseif (in_array($route, ['getDataKec.php', 'getDataDesa.php', 'getCountDataKec.php', 'getCountDataDesa.php', 'getPhotoProfil.php', 'setPhotoProfil.php', 'getLokasiId.php'], true)) {
        // Authenticated shared lookups and own account photo.
    } elseif (in_array($route, ['psu/kecamatan.php', 'psu/desa.php'], true)) {
        requireMobileAccess($user, [44,45,46,47,48], 'view');
    } elseif ($route === 'psu/sarana_list.php') {
        requireMobileAccess($user, [45,46], 'view');
    } elseif ($route === 'psu/sarana_create.php') {
        $input = mobileInput();
        requireMobileAccess($user, [mobileSaranaMenu($input['jenis_sarana'] ?? '')], (int)($input['id'] ?? 0) > 0 ? 'update' : 'create');
    } elseif (in_array($route, ['psu/sarana_update.php', 'psu/sarana_delete.php', 'psu/sarana_validate.php', 'psu/sync.php'], true)) {
        // Existing records and batch items are checked by the endpoint.
        requireMobileAccess($user, [45,46], $route === 'psu/sync.php' ? 'view' : 'update');
    } elseif ($route === 'psu/upload_foto.php') {
        $menu = mobileSaranaMenu($_POST['jenis'] ?? $_POST['jenis_sarana'] ?? '');
        if (!mobileHasAccess($user, [$menu], 'create') && !mobileHasAccess($user, [$menu], 'update')) {
            sendErrorResponse('Akses unggah tidak diizinkan', 403);
        }
    } elseif (in_array($route, ['psu/list.php', 'psu/detail.php', 'psu/create.php', 'psu/delete.php'], true)) {
        $action = $route === 'psu/delete.php' ? 'update' : 'view';
        if ($route === 'psu/create.php') {
            $action = (int)(mobileInput()['id'] ?? 0) > 0 ? 'update' : 'create';
        }
        requireMobileAccess($user, [44], $action);
    } elseif (in_array($route, ['delineasi/list.php', 'delineasi/detail.php', 'delineasi/points.php',
        'delineasi/create.php', 'delineasi/finish.php', 'delineasi/save_points.php'], true)) {
        requireMobileAccess($user, [47], $route === 'delineasi/create.php' ? 'create' : ($write ? 'update' : 'view'));
    } elseif ($route === 'addUser.php') {
        requireMobileAccess($user, [4], 'create');
    } else {
        sendErrorResponse('Endpoint API tidak tersedia', 410);
    }
    return $user;
}

function requireMobileSaranaAccess(array $user, array $record, string $action = 'update'): void
{
    requireMobileAccess($user, [mobileSaranaMenu($record['jenis_sarana'])], $action);
    if (!$user['admin'] && ((int)$record['validasi'] === 1 || (string)$record['user_id'] !== $user['id'])) {
        sendErrorResponse('Data sarana tidak dapat diubah oleh akun ini', 403);
    }
}

function mobileSaranaRecord(PDO $pdo, int $id): array
{
    $stmt = $pdo->prepare('SELECT * FROM psu_sarana WHERE id = ? FOR UPDATE');
    $stmt->execute([$id]);
    $record = $stmt->fetch();
    if (!$record) {
        sendErrorResponse('Data sarana tidak ditemukan', 404);
    }
    return $record;
}

function requireMobilePsuVillage(PDO $pdo, int $desaId): void
{
    $stmt = $pdo->prepare('SELECT 1 FROM desa WHERE id_desa = ?');
    $stmt->execute([$desaId]);
    if (!$stmt->fetchColumn()) {
        sendErrorResponse('Desa tidak ditemukan', 422);
    }
}

function mobileKawasanRecord(PDO $pdo, array $user, int $id): array
{
    $stmt = $pdo->prepare('SELECT user_id FROM psu_kawasan WHERE id = ? FOR UPDATE');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        sendErrorResponse('Kawasan tidak ditemukan', 404);
    }
    if (!$user['admin'] && (string)$row['user_id'] !== $user['id']) {
        sendErrorResponse('Kawasan tidak dapat diubah oleh akun ini', 403);
    }
    return $row;
}

function mobileHousingTables(array $user): array
{
    $tables = ['umum' => 'rumah_umum', 'tradisional' => 'rumah_tradisional', 'susun' => 'rumah_susun',
        'khusus' => 'rumah_khusus', 'komersil' => 'rumah_komersil', 'bencana' => 'mobile_rumah_bencana'];
    return array_intersect_key($tables, array_filter(mobileHousingMenus(), static function (array $menus) use ($user): bool {
        return mobileHasAccess($user, $menus, 'view');
    }));
}

function requireMobilePsuPolyline($value): void
{
    require_once dirname(__DIR__, 2) . '/application/helpers/psu_geometry_helper.php';
    if (!is_string($value) || !psuPolylineType(json_decode($value, true))) {
        sendErrorResponse('Garis sarana harus berisi minimal dua titik berbeda pada setiap segmen', 422);
    }
}

function mobilePsuAmount($value): int
{
    if ($value === null || $value === '' || $value === '-') {
        return 0;
    }
    if (is_string($value) && preg_match('/^\d{1,3}(?:\.\d{3})+$/D', $value)) {
        $value = str_replace('.', '', $value);
    }
    $amount = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    if ($amount === false) {
        sendErrorResponse('Jumlah dana tidak valid', 422);
    }
    return $amount;
}
