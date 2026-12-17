<?php
declare(strict_types=1);
/** @var array $form */
$error = $_SESSION['form_error'] ?? null;
unset($_SESSION['form_error']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($form['title'], ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css?v=5">
</head>
<body class="form-render-page">
<div class="form-render-wrap">
    <h1 class="pixel-heading"><?= htmlspecialchars($form['title'], ENT_QUOTES, 'UTF-8') ?></h1>

    <?php if ($error): ?>
        <div class="wire-alert"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" action="/forms/<?= (int) $form['id'] ?>/submit">
        <?php $total = count($form['schema']); ?>
        <?php foreach ($form['schema'] as $idx => $q): ?>
            <?php $qid = htmlspecialchars($q['id'], ENT_QUOTES, 'UTF-8'); ?>
            <section class="question-card">
                <div class="question-header-row">
                    <div class="wire-input question-title-input" style="pointer-events:none;">
                        <?= htmlspecialchars($q['label'] ?? 'Вопрос', ENT_QUOTES, 'UTF-8') ?>
                        <?= !empty($q['required']) ? ' <span class="req-star">*</span>' : '' ?>
                    </div>
                </div>

                <div class="question-body-row">
                    <div class="counter-badge"><?= $idx + 1 ?>/<?= $total ?></div>
                    <div class="question-gray-box">
                        <?php if (!empty($q['media']['url'])): ?>
                            <div class="attached-media">
                                <div class="attached-media-main">
                                    <?php if ($q['media']['type'] === 'image'): ?>
                                        <img src="<?= htmlspecialchars($q['media']['url'], ENT_QUOTES, 'UTF-8') ?>" class="attached-preview" alt="">
                                    <?php elseif ($q['media']['type'] === 'audio'): ?>
                                        <audio controls src="<?= htmlspecialchars($q['media']['url'], ENT_QUOTES, 'UTF-8') ?>"></audio>
                                    <?php else: ?>
                                        <a href="<?= htmlspecialchars($q['media']['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" class="attached-doc-link">📄 Открыть документ</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($q['type'] === 'open'): ?>
                            <?php
                            $subtype = $q['field_subtype'] ?? 'text';
                            $inputType = match ($subtype) {
                                'tel' => 'tel',
                                'email' => 'email',
                                'number' => 'number',
                                default => 'text'
                            };
                            $placeholder = match ($subtype) {
                                'name' => 'Введите имя и фамилию',
                                'tel' => '+7 (___) ___-__-__',
                                'email' => 'example@mail.ru',
                                'number' => 'Введите число',
                                default => 'поле для ввода ответа'
                            };
                            ?>
                            <div class="open-answer-row">
                                <input type="<?= $inputType ?>" class="wire-input option-input" name="<?= $qid ?>"
                                       placeholder="<?= htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8') ?>"
                                       <?= $subtype === 'number' ? 'inputmode="numeric"' : '' ?>
                                       <?= !empty($q['required']) ? 'required' : '' ?>>
                            </div>

                        <?php elseif ($q['type'] === 'multiple' || $q['type'] === 'single'): ?>
                            <div class="options-list">
                                <?php foreach ($q['options'] as $opt): ?>
                                    <label class="option-row">
                                        <input type="text" class="wire-input option-input" value="<?= htmlspecialchars($opt['text']) ?>" readonly>
                                        <input type="<?= $q['type'] === 'single' ? 'radio' : 'checkbox' ?>"
                                               name="<?= $qid ?><?= $q['type'] === 'single' ? '' : '[]' ?>"
                                               value="<?= htmlspecialchars($opt['text']) ?>"
                                               <?= ($q['type'] === 'single' && !empty($q['required'])) ? 'required' : '' ?>>
                                    </label>
                                <?php endforeach; ?>
                            </div>

                        <?php elseif ($q['type'] === 'date'): ?>
                            <div class="date-field-wrap">
                                <div class="date-answer-row">
                                    <input type="text" class="wire-input option-input date-text-input"
                                           name="<?= $qid ?>"
                                           placeholder="дд.мм.гггг (например 1782007)"
                                           autocomplete="off"
                                           <?= !empty($q['required']) ? 'required' : '' ?>>
                                    <button type="button" class="calendar-btn" title="Выбрать дату из календаря">
                                        <svg class="calendar-ico" viewBox="0 0 36 36" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.2">
                                            <rect x="4" y="7" width="28" height="25" rx="4"/>
                                            <line x1="4" y1="14" x2="32" y2="14"/>
                                            <line x1="11" y1="4" x2="11" y2="10"/>
                                            <line x1="25" y1="4" x2="25" y2="10"/>
                                            <circle cx="11" cy="20" r="1.5" fill="currentColor"/>
                                            <circle cx="18" cy="20" r="1.5" fill="currentColor"/>
                                            <circle cx="25" cy="20" r="1.5" fill="currentColor"/>
                                            <circle cx="11" cy="26" r="1.5" fill="currentColor"/>
                                            <circle cx="18" cy="26" r="1.5" fill="currentColor"/>
                                            <circle cx="25" cy="26" r="1.5" fill="currentColor"/>
                                        </svg>
                                    </button>
                                </div>
                                <input type="date" class="date-native-input" tabindex="-1" aria-hidden="true">
                            </div>

                        <?php elseif ($q['type'] === 'multiple_text'): ?>
                            <div class="options-list">
                                <?php foreach ($q['options'] as $opt): ?>
                                    <label class="option-row">
                                        <input type="text" class="wire-input option-input" value="<?= htmlspecialchars($opt['text']) ?>" readonly>
                                        <input type="checkbox" name="<?= $qid ?>_opts[]" value="<?= htmlspecialchars($opt['text']) ?>">
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <div class="open-answer-row mt-10">
                                <input type="text" class="wire-input option-input" name="<?= $qid ?>_text" placeholder="поле для ввода ответа">
                            </div>

                        <?php elseif ($q['type'] === 'image_choice'): ?>
                            <div class="image-grid">
                                <?php foreach ($q['options'] as $oIdx => $opt): ?>
                                    <label class="image-cell <?= !empty($opt['selected']) ? 'is-selected' : '' ?>">
                                        <input type="radio" name="<?= $qid ?>" value="<?= $oIdx ?>"
                                               style="position:absolute;opacity:0;" <?= !empty($q['required']) ? 'required' : '' ?>>
                                        <?php if (!empty($opt['image'])): ?>
                                            <img src="<?= htmlspecialchars($opt['image'], ENT_QUOTES, 'UTF-8') ?>" alt="Вариант <?= $oIdx + 1 ?>">
                                        <?php else: ?>
                                            <svg class="placeholder-img-svg" viewBox="0 0 120 100" width="90" height="75" fill="none" stroke="#b5b5b5" stroke-width="2">
                                                <circle cx="40" cy="34" r="12" fill="#c4c4c4" stroke="none"/>
                                                <path d="M18 82 L48 46 L68 68 L84 52 L102 82 Z" fill="#c4c4c4" stroke="none"/>
                                            </svg>
                                        <?php endif; ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>

        <div class="submit-zone">
            <span class="dots-group"><i></i><i></i></span>
            <button type="submit" class="submit-pill">ОТПРАВИТЬ</button>
            <span class="dots-group"><i></i><i></i></span>
        </div>
    </form>

    <p style="text-align:center;margin-top:20px;"><a class="wire-link" href="/">← К списку форм</a></p>
</div>
<script src="/js/render.js?v=5"></script>
</body>
</html>