<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

header('Content-Type: application/json; charset=utf-8');

function royal_suit_local_ai_answer(string $message): string
{
    $text = mb_strtolower($message, 'UTF-8');

    if (preg_match('/свад|жених|торжеств|вечер/iu', $text)) {
        return 'Для свадьбы или торжественного вечера рекомендую чёрный смокинг или тёмно-синий деловой костюм. Они выглядят статусно, хорошо сочетаются с белой рубашкой и подходят для фото, банкета и официальной части. Для более яркого образа можно добавить золотистые аксессуары.';
    }

    if (preg_match('/женск|девуш|конференц|офис|делов/iu', $text)) {
        return 'Для женского делового образа подойдёт чёрный строгий костюм, бежевый брючный костюм или тёмный костюм в полоску. Если нужен мягкий и светлый образ — выбирайте бежевый, если более строгий и статусный — чёрный или полоску.';
    }

    if (preg_match('/карнавал|маскарад|праздник|вечерин|костюмирован/iu', $text)) {
        return 'Для карнавала лучше выбрать красно-чёрный карнавальный костюм, чёрно-золотой маскарадный образ или королевский камзол. Они выглядят заметно, подходят для фотосессий, шоу и тематических вечеринок.';
    }

    if (preg_match('/размер|рост|посад|подойд/iu', $text)) {
        return 'Чтобы точнее подобрать размер, ориентируйтесь на рост, обхват груди, талию и желаемую посадку. Для классического образа костюм должен сидеть по плечам, рукав открывать край манжеты рубашки, а брюки не должны собираться складками.';
    }

    return 'Я помогу подобрать образ Royal Suit. Напишите повод, желаемый стиль, размер или рост, бюджет и дату аренды. Например: «нужен мужской костюм на свадьбу, рост 182» или «женский строгий костюм для конференции». В каталоге есть мужские, женские и карнавальные костюмы.';
}

if (!is_post()) {
    http_response_code(405);
    echo json_encode(['answer' => 'Метод не поддерживается.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$message = post_string('message');
if ($message === '') {
    echo json_encode(['answer' => 'Напишите вопрос о костюме или мероприятии.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$config = require __DIR__ . '/config/config.php';
$apiKey = trim((string) ($config['openrouter_api_key'] ?? ''));
$model = (string) ($config['openrouter_model'] ?? 'deepseek/deepseek-r1:free');
$endpoint = (string) ($config['openrouter_endpoint'] ?? 'https://openrouter.ai/api/v1/chat/completions');

// Если ключ не задан или OpenRouter временно недоступен, чат всё равно отвечает локально,
// чтобы пользователь не видел ошибку на сайте.
if ($apiKey === '' || str_contains($apiKey, 'PASTE_')) {
    echo json_encode(['answer' => royal_suit_local_ai_answer($message)], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!function_exists('curl_init')) {
    echo json_encode(['answer' => royal_suit_local_ai_answer($message)], JSON_UNESCAPED_UNICODE);
    exit;
}

$payload = [
    'model' => $model,
    'messages' => [
        [
            'role' => 'system',
            'content' => 'Ты ИИ-консультант премиального сервиса аренды костюмов Royal Suit. Отвечай только на русском языке. Помогай подобрать мужской, женский или карнавальный костюм. Учитывай повод, стиль, размер, бюджет и срок аренды. Предлагай варианты из каталога: чёрный смокинг, тёмно-синий деловой костюм, серый костюм-тройка, женский чёрный строгий костюм, бежевый брючный костюм, костюм в полоску, красно-чёрный карнавальный костюм, чёрно-золотой маскарадный костюм, королевский камзол.',
        ],
        ['role' => 'user', 'content' => $message],
    ],
    'temperature' => 0.5,
    'max_tokens' => 500,
];

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
$referer = $scheme . '://' . $host . base_url('index.php');

$ch = curl_init($endpoint);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey,
        'HTTP-Referer: ' . $referer,
        'X-Title: Royal Suit',
        'X-OpenRouter-Title: Royal Suit',
    ],
    CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
    CURLOPT_TIMEOUT => 25,
    CURLOPT_CONNECTTIMEOUT => 10,
]);

$response = curl_exec($ch);
$error = curl_error($ch);
$status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false || $status < 200 || $status >= 300) {
    error_log('OpenRouter error. HTTP ' . $status . ' ' . $error . ' ' . (string) $response);
    echo json_encode(['answer' => royal_suit_local_ai_answer($message)], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode((string) $response, true);
$answer = trim((string) ($data['choices'][0]['message']['content'] ?? ''));

if ($answer === '') {
    $answer = royal_suit_local_ai_answer($message);
}

echo json_encode(['answer' => $answer], JSON_UNESCAPED_UNICODE);
