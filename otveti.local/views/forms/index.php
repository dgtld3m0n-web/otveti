<!DOCTYPE html>
<html lang="ru"><head><meta charset="utf-8"><title>Мои формы</title>
<link rel="stylesheet" href="/css/style.css"></head><body>
<h1>Мои формы</h1>
<a href="/forms/create" class="btn">+ Новая форма</a>
<ul>
<?php foreach ($forms as $f): ?>
    <li>
        <a href="/forms/<?= (int) $f['id'] ?>"><?= htmlspecialchars($f['title']) ?></a>
        — <a href="/forms/<?= (int) $f['id'] ?>/responses">ответы</a>
    </li>
<?php endforeach; ?>
</ul>
</body></html>