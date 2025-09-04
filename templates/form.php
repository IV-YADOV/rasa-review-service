<?php /** @var int $clientId */ /** @var string $csrf */ /** @var ?string $error */ /** @var array $old */ ?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Оставьте отзыв</title>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; padding: 24px; }
    .container { max-width: 520px; margin: 0 auto; }
    .card { border: 1px solid #ddd; border-radius: 12px; padding: 20px; }
    .row { display: flex; gap: 8px; margin: 8px 0 16px; }
    .btn { padding: 10px 14px; border: 1px solid #ccc; border-radius: 8px; background: #f9f9f9; cursor: pointer; }
    .btn input { display: none; }
    .btn.active { border-color: #333; background: #eee; font-weight: 600; }
    textarea { width: 100%; min-height: 100px; padding: 10px; border-radius: 8px; border: 1px solid #ccc; }
    .submit { margin-top: 12px; padding: 12px 16px; border: none; border-radius: 8px; background: #111; color: white; cursor: pointer; }
    .error { color: #b00020; margin-bottom: 8px; }
    small { color: #555; }
  </style>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const ratingInputs = document.querySelectorAll('input[name="rating"]');
      ratingInputs.forEach(input => {
        input.addEventListener('change', () => {
          document.querySelectorAll('.btn').forEach(b => b.classList.remove('active'));
          const label = document.querySelector('label[for="' + input.id + '"]');
          if (label) label.classList.add('active');
        });
      });
      const pre = document.querySelector('input[name="rating"]:checked');
      if (pre) {
        const label = document.querySelector('label[for="' + pre.id + '"]');
        if (label) label.classList.add('active');
      }
    });
  </script>
</head>
<body>
  <div class="container">
    <div class="card">
      <h1>Оцените качество обслуживания</h1>
      <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
      <?php endif; ?>
      <form method="post" action="?id=<?= urlencode((string)$clientId) ?>">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        <div class="row">
          <?php for ($i = 1; $i <= 5; $i++): 
            $id = 'rating_' . $i;
            $checked = ((string)$old['rating'] === (string)$i) ? 'checked' : '';
          ?>
            <label class="btn <?= $checked ? 'active' : '' ?>" for="<?= $id ?>">
              <input id="<?= $id ?>" type="radio" name="rating" value="<?= $i ?>" <?= $checked ?>>
              <?= $i ?>
            </label>
          <?php endfor; ?>
        </div>
        <label for="comment">При желании оставьте комментарий к отзыву</label>
        <textarea id="comment" name="comment" maxlength="2000" placeholder="Ваш комментарий (необязательно)"><?= htmlspecialchars($old['comment'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></textarea>
        <button class="submit" type="submit">Отправить</button>
        <div><small>Ваш клиент ID: <?= htmlspecialchars((string)$clientId, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></small></div>
      </form>
    </div>
  </div>
  <?php require __DIR__ . '/footer.php'; ?>

</body>
</html>
