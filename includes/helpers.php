<?php
declare(strict_types=1);

/**
 * Common helper functions shared across the project.
 */

/**
 * Ensure the PHP session is started.
 */
function ensureSessionStarted(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => isSecureRequest(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    enforceSessionLifetime();
}

function isSecureRequest(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');
}

function enforceSessionLifetime(): void
{
    if (!isset($_SESSION['user_id'])) {
        return;
    }

    $now = time();
    $idleTimeout = 3600;
    $absoluteTimeout = 28800;
    $lastActivity = (int) ($_SESSION['last_activity'] ?? $now);
    $authStartedAt = (int) ($_SESSION['auth_started_at'] ?? $now);

    if (($now - $lastActivity) > $idleTimeout || ($now - $authStartedAt) > $absoluteTimeout) {
        destroyCurrentSession();
        return;
    }

    $_SESSION['last_activity'] = $now;
}

function startAuthenticatedSession(int $userId, string $username, string $role, ?string $profilePic = null): void
{
    ensureSessionStarted();
    session_regenerate_id(true);

    $_SESSION['user_id'] = $userId;
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $role;
    $_SESSION['auth_started_at'] = time();
    $_SESSION['last_activity'] = time();

    if ($profilePic !== null) {
        $_SESSION['profile_pic'] = $profilePic;
    } else {
        unset($_SESSION['profile_pic']);
    }
}

function destroyCurrentSession(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'] ?? '/',
            'domain' => $params['domain'] ?? '',
            'secure' => (bool) ($params['secure'] ?? false),
            'httponly' => (bool) ($params['httponly'] ?? true),
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }

    session_destroy();
}

/**
 * Determine whether a user is currently authenticated.
 */
function isLoggedIn(): bool
{
    ensureSessionStarted();

    return isset($_SESSION['user_id']);
}

/**
 * Determine whether the current user is an administrator.
 */
function isAdmin(): bool
{
    ensureSessionStarted();

    return isLoggedIn() && ($_SESSION['role'] ?? 'customer') === 'admin';
}

/**
 * Redirect helper that terminates script execution.
 */
function redirect(string $target): void
{
    header("Location: {$target}");
    exit;
}

/**
 * Require the user to be authenticated or redirect to login.
 */
function requireLogin(string $redirectTo = 'login.php'): void
{
    if (!isLoggedIn()) {
        $target = $redirectTo;
        if ($redirectTo === 'login.php') {
            $current = $_SERVER['REQUEST_URI'] ?? 'products.php';
            $target = 'login.php?redirect=' . urlencode($current);
        }
        redirect($target);
    }
}

/**
 * Require the user to have admin privileges.
 */
function requireAdmin(string $redirectTo = 'login.php'): void
{
    if (!isAdmin()) {
        redirect($redirectTo);
    }
}

/**
 * Fetch the current user's cart item count.
 */
function getCartItemCount(PDO $pdo): int
{
    if (!isLoggedIn()) {
        return 0;
    }

    $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = :user_id');
    $stmt->execute([':user_id' => $_SESSION['user_id']]);

    return (int) $stmt->fetchColumn();
}

/**
 * Format a price consistently.
 */
function formatPrice(float $amount, string $currency = '₹'): string
{
    return $currency . number_format($amount, 2);
}

/** @return array<int, string> */
function productSizes(?string $sizes): array
{
    $decoded = json_decode((string) $sizes, true);
    if (!is_array($decoded)) {
        return [];
    }

    return array_values(array_unique(array_filter(array_map(
        static fn ($size): string => trim((string) $size), $decoded
    ), static fn (string $size): bool => $size !== '')));
}

function imageSrc(?string $path, string $fallback, string $basePath = ''): string
{
    $path = trim((string) $path);

    if ($path === '') {
        return $fallback;
    }

    if (
        preg_match('/^(https?:)?\/\//i', $path) === 1
        || str_starts_with($path, '/')
        || str_starts_with($path, 'data:')
    ) {
        return $path;
    }

    return ($basePath !== '' ? rtrim($basePath, '/') . '/' : '') . ltrim($path, '/');
}

/**
 * Build a nested category tree from a flat list.
 *
 * @param array<int, array<string, mixed>> $categories
 * @return array<int, array<string, mixed>>
 */
function buildCategoryTree(array $categories): array
{
    $childrenByParent = [];

    foreach ($categories as $category) {
        $parentId = (int) ($category['parent_id'] ?? 0);
        $childrenByParent[$parentId][] = $category;
    }

    $build = static function (int $parentId) use (&$build, $childrenByParent): array {
        $nodes = [];

        foreach ($childrenByParent[$parentId] ?? [] as $category) {
            $category['children'] = $build((int) $category['id']);
            $nodes[] = $category;
        }

        return $nodes;
    };

    return $build(0);
}

/**
 * Build flat select options with indentation for parent/child categories.
 *
 * @param array<int, array<string, mixed>> $categories
 * @return array<int, array{id: int, label: string}>
 */
function buildCategoryOptions(array $categories): array
{
    $childrenByParent = [];

    foreach ($categories as $category) {
        $childrenByParent[(int) ($category['parent_id'] ?? 0)][] = $category;
    }

    $options = [];
    $walk = static function (int $parentId, int $depth) use (&$walk, &$options, $childrenByParent): void {
        foreach ($childrenByParent[$parentId] ?? [] as $category) {
            $options[] = [
                'id' => (int) $category['id'],
                'label' => str_repeat('-- ', $depth) . $category['name'],
            ];
            $walk((int) $category['id'], $depth + 1);
        }
    };
    $walk(0, 0);

    return $options;
}

/**
 * Collect a category id and all of its descendant category ids.
 *
 * @return array<int, int>
 */
function getCategoryFilterIds(PDO $pdo, int $categoryId): array
{
    $rows = $pdo->query('SELECT id, parent_id FROM categories')->fetchAll();
    $childrenByParent = [];

    foreach ($rows as $row) {
        $childrenByParent[(int) ($row['parent_id'] ?? 0)][] = (int) $row['id'];
    }

    $ids = [$categoryId];
    $queue = [$categoryId];

    while ($queue !== []) {
        $currentId = array_shift($queue);

        foreach ($childrenByParent[$currentId] ?? [] as $childId) {
            if (!in_array($childId, $ids, true)) {
                $ids[] = $childId;
                $queue[] = $childId;
            }
        }
    }

    return $ids;
}

/**
 * Fetch all categories and return them as a nested tree.
 *
 * @return array<int, array<string, mixed>>
 */
function fetchCategoryTree(PDO $pdo): array
{
    $categories = $pdo->query(
        'SELECT * FROM categories ORDER BY parent_id IS NULL DESC, name ASC'
    )->fetchAll();

    return buildCategoryTree($categories);
}
