<?php /** @var string $message */ ?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Ошибка</title>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; padding: 24px; }
    .container { max-width: 520px; margin: 0 auto; }
    .card { border: 1px solid #ddd; border-radius: 12px; padding: 20px; }
    .error { color: #b00020; }
  </style>
</head>
<body>
  <div class="container">
    <div class="card">
      <h1>Ошибка</h1>
      <p class="error"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    </div>
  </div>
  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
