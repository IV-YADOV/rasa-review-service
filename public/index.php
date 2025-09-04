<?php
declare(strict_types=1);


require_once __DIR__ . '/src/Config.php';
require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/Entities/Client.php';
require_once __DIR__ . '/src/Repositories/ClientRepository.php';
require_once __DIR__ . '/src/Repositories/ReviewRepository.php';
require_once __DIR__ . '/src/Validation/Validator.php';
require_once __DIR__ . '/src/Security/Csrf.php';
require_once __DIR__ . '/src/Services/ReviewService.php';

use App\Config;
use App\Database;
use App\Repositories\ClientRepository;
use App\Repositories\ReviewRepository;
use App\Validation\Validator;
use App\Security\Csrf;
use App\Services\ReviewService;


function render(string $template, array $data): string {
    extract($data, EXTR_SKIP);
    ob_start();
    require __DIR__ . '/templates/' . $template;
    return ob_get_clean();
}


$config = new Config(require __DIR__ . '/config/config.php');

$db = new Database($config);
$clients = new ClientRepository($db);
$reviews = new ReviewRepository($db);
$validator = new Validator();
$csrf = new Csrf();
$service = new ReviewService($clients, $reviews, $validator);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$clientIdParam = $_GET['id'] ?? null;

try {
    $clientId = $validator->validateClientId($clientIdParam);
} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo render('error.php', ['message' => 'Некорректный идентификатор клиента']);
    exit;
}

if (!$service->ensureClientExists($clientId)) {
    echo render('unavailable.php', []);
    exit;
}

if ($method === 'POST') {
    $token = $_POST['_csrf'] ?? '';
    if (!(new Csrf())->check($token)) {
        http_response_code(400);
        echo render('error.php', ['message' => 'Неверный CSRF токен']);
        exit;
    }
    try {
        $rating  = $validator->validateRating($_POST['rating'] ?? null);
        $comment = $validator->sanitizeComment($_POST['comment'] ?? null);
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;

        $service->submit($clientId, $rating, $comment, $ip, $ua);
        echo render('success.php', ['clientId' => $clientId]);
        exit;
    } catch (InvalidArgumentException $e) {
        echo render('form.php', [
            'clientId' => $clientId,
            'csrf' => $csrf->token(),
            'error' => $e->getMessage(),
            'old' => [
                'rating' => $_POST['rating'] ?? null,
                'comment' => $_POST['comment'] ?? '',
            ],
        ]);
        exit;
    } catch (Throwable $t) {
        http_response_code(500);
        echo render('error.php', ['message' => 'Ошибка сервера']);
        exit;
    }
}

// GET
echo render('form.php', [
    'clientId' => $clientId,
    'csrf' => $csrf->token(),
    'error' => null,
    'old' => ['rating' => null, 'comment' => ''],
]);
