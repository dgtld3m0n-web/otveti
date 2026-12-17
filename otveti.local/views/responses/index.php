<?php
declare(strict_types=1);
/** @var array $form */
/** @var array $responses */

function evalAnswer(array $q, array $data): array {
    $id = $q['id'];
    $type = $q['type'];
    $label = $q['label'] ?? $id;
    $checkable = !isset($q['checkable']) || $q['checkable'] !== false;

    if ($type === 'open') {
        $val = trim((string) ($data[$id] ?? ''));
        $correct = $checkable ? trim((string) ($q['correct_answer'] ?? '')) : '';
        $hasCheck = $checkable && $correct !== '';
        $ok = !$hasCheck ? true : (mb_strtolower($val) === mb_strtolower($correct));
        return [
            'label' => $label,
            'answer' => $val !== '' ? $val : '— (нет ответа)',
            'ok' => $ok,
            'has_check' => $hasCheck
        ];
    }

    if ($type === 'date') {
        $val = trim((string) ($data[$id] ?? ''));
        $correct = $checkable ? trim((string) ($q['correct_answer'] ?? '')) : '';
        $hasCheck = $checkable && $correct !== '';
        $ok = !$hasCheck
            ? (bool) preg_match('/^\d{2}\.\d{2}\.\d{2,4}$/', $val)
            : ($val === $correct);
        return [
            'label' => $label,
            'answer' => $val !== '' ? $val : '— (нет ответа)',
            'ok' => $ok,
            'has_check' => $hasCheck
        ];
    }

    if ($type === 'single') {
        $val = (string) ($data[$id] ?? '');
        $correct = '';
        foreach ($q['options'] ?? [] as $opt) {
            if (!empty($opt['checked'])) { $correct = $opt['text']; break; }
        }
        $hasCheck = $checkable && $correct !== '';
        $ok = !$hasCheck ? ($val !== '') : ($val === $correct);
        return [
            'label' => $label,
            'answer' => $val !== '' ? $val : '— (нет ответа)',
            'ok' => $ok,
            'has_check' => $hasCheck
        ];
    }

    if ($type === 'multiple') {
        $vals = $data[$id] ?? [];
        if (!is_array($vals)) $vals = [$vals];
        $correct = [];
        foreach ($q['options'] ?? [] as $opt) {
            if (!empty($opt['checked'])) $correct[] = $opt['text'];
        }
        sort($vals);
        sort($correct);
        $hasCheck = $checkable && count($correct) > 0;
        $ok = !$hasCheck ? (count($vals) > 0) : ($vals === $correct);
        return [
            'label' => $label,
            'answer' => count($vals) ? implode(', ', $vals) : '— (нет ответа)',
            'ok' => $ok,
            'has_check' => $hasCheck
        ];
    }

    if ($type === 'multiple_text') {
        $opts = $data[$id . '_opts'] ?? [];
        if (!is_array($opts)) $opts = [$opts];
        $txt = trim((string) ($data[$id . '_text'] ?? ''));
        $correct = [];
        foreach ($q['options'] ?? [] as $opt) {
            if (!empty($opt['checked'])) $correct[] = $opt['text'];
        }
        sort($opts);
        sort($correct);
        $hasCheck = $checkable && count($correct) > 0;
        $ok = !$hasCheck ? (count($opts) > 0 || $txt !== '') : ($opts === $correct);
        $ansParts = [];
        if ($opts) $ansParts[] = implode(', ', $opts);
        if ($txt !== '') $ansParts[] = 'Текст: ' . $txt;
        return [
            'label' => $label,
            'answer' => $ansParts ? implode(' | ', $ansParts) : '— (нет ответа)',
            'ok' => $ok,
            'has_check' => $hasCheck
        ];
    }

    if ($type === 'image_choice') {
        $idx = $data[$id] ?? null;
        $selectedIdx = ($idx !== null && $idx !== '') ? (int) $idx : null;
        $correctIdx = null;
        foreach ($q['options'] ?? [] as $i => $opt) {
            if (!empty($opt['selected'])) $correctIdx = $i;
        }
        $hasCheck = $checkable && $correctIdx !== null;
        $ok = !$hasCheck ? ($selectedIdx !== null) : ($selectedIdx === $correctIdx);
        $answerText = $selectedIdx !== null ? ('Вариант ' . ($selectedIdx + 1)) : '— (нет ответа)';
        $imgUrl = ($selectedIdx !== null && !empty($q['options'][$selectedIdx]['image'])) ? $q['options'][$selectedIdx]['image'] : '';
        return [
            'label' => $label,
            'answer' => $answerText,
            'image' => $imgUrl,
            'ok' => $ok,
            'has_check' => $hasCheck
        ];
    }

    return ['label' => $label, 'answer' => '—', 'ok' => false, 'has_check' => false];
}

// === Сбор статистики выборов ===
$totalResponses = count($responses);
$decodedResponses = [];
foreach ($responses as $r) {
    $decodedResponses[] = json_decode($r['data'], true) ?: [];
}

$stats = [];
foreach ($form['schema'] as $q) {
    $type = $q['type'];
    $id = $q['id'];

    if (in_array($type, ['single', 'multiple', 'multiple_text'], true)) {
        $counts = [];
        foreach ($q['options'] ?? [] as $opt) {
            $counts[$opt['text']] = 0;
        }
        foreach ($decodedResponses as $data) {
            if ($type === 'single') {
                $val = (string) ($data[$id] ?? '');
                if ($val !== '' && isset($counts[$val])) $counts[$val]++;
            } elseif ($type === 'multiple') {
                $vals = $data[$id] ?? [];
                if (!is_array($vals)) $vals = [$vals];
                foreach ($vals as $v) {
                    if (isset($counts[$v])) $counts[$v]++;
                }
            } else {
                $vals = $data[$id . '_opts'] ?? [];
                if (!is_array($vals)) $vals = [$vals];
                foreach ($vals as $v) {
                    if (isset($counts[$v])) $counts[$v]++;
                }
            }
        }
        $stats[$id] = ['type' => 'choice', 'label' => $q['label'] ?? $id, 'counts' => $counts];
    } elseif ($type === 'image_choice') {
        $counts = [];
        foreach ($q['options'] ?? [] as $i => $opt) {
            $counts[$i] = 0;
        }
        foreach ($decodedResponses as $data) {
            $v = $data[$id] ?? null;
            if ($v !== null && $v !== '' && isset($counts[(int) $v])) {
                $counts[(int) $v]++;
            }
        }
        $stats[$id] = ['type' => 'image', 'label' => $q['label'] ?? $id, 'options' => $q['options'] ?? [], 'counts' => $counts];
    } elseif ($type === 'open' || $type === 'date') {
        $answered = 0;
        $values = [];
        foreach ($decodedResponses as $data) {
            $val = trim((string) ($data[$id] ?? ''));
            if ($val !== '') {
                $answered++;
                $values[$val] = ($values[$val] ?? 0) + 1;
            }
        }
        arsort($values);
        $stats[$id] = [
            'type' => 'text',
            'label' => $q['label'] ?? $id,
            'answered' => $answered,
            'total' => $totalResponses,
            'top' => array_slice($values, 0, 5, true)
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ответы — <?= htmlspecialchars($form['title'], ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css?v=5">
</head>
<body class="responses-page">
<div class="responses-wrap">
    <h1 class="pixel-heading">Ответы: <?= htmlspecialchars($form['title'], ENT_QUOTES, 'UTF-8') ?></h1>

    <?php if (!$responses): ?>
        <div class="wire-card"><p>Пока нет ни одного ответа на эту форму.</p></div>
    <?php else: ?>

        <!-- Статистика выборов -->
        <section class="wire-card stats-card">
            <div class="stats-header">
                <h2 class="stats-title">Статистика выборов</h2>
                <span class="stats-total">Всего ответов: <b><?= $totalResponses ?></b></span>
            </div>

            <?php foreach ($stats as $qid => $st): ?>
                <div class="stat-question">
                    <div class="stat-q-label"><?= htmlspecialchars($st['label'], ENT_QUOTES, 'UTF-8') ?></div>

                    <?php if ($st['type'] === 'choice'): ?>
                        <div class="stat-bars">
                            <?php foreach ($st['counts'] as $optText => $cnt): ?>
                                <?php
                                $pct = $totalResponses > 0 ? round(($cnt / $totalResponses) * 100) : 0;
                                ?>
                                <div class="stat-bar-row">
                                    <div class="stat-bar-label"><?= htmlspecialchars((string) $optText, ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="stat-bar-track">
                                        <div class="stat-bar-fill" style="width: <?= min(100, $pct) ?>%;"></div>
                                    </div>
                                    <div class="stat-bar-num"><?= (int) $cnt ?> (<?= $pct ?>%)</div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    <?php elseif ($st['type'] === 'image'): ?>
                        <div class="stat-image-grid">
                            <?php foreach ($st['options'] as $oIdx => $opt): ?>
                                <?php
                                $cnt = $st['counts'][$oIdx] ?? 0;
                                $pct = $totalResponses > 0 ? round(($cnt / $totalResponses) * 100) : 0;
                                ?>
                                <div class="stat-image-item">
                                    <div class="stat-thumb-box">
                                        <?php if (!empty($opt['image'])): ?>
                                            <img src="<?= htmlspecialchars($opt['image'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                                        <?php else: ?>
                                            <span class="stat-thumb-empty">#<?= $oIdx + 1 ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="stat-bar-num"><?= (int) $cnt ?> (<?= $pct ?>%)</div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    <?php elseif ($st['type'] === 'text'): ?>
                        <div class="stat-text-summary">
                            <span>Ответили: <b><?= (int) $st['answered'] ?></b> из <?= (int) $st['total'] ?></span>
                            <?php if (!empty($st['top'])): ?>
                                <ul class="stat-top-list">
                                    <?php foreach ($st['top'] as $val => $cnt): ?>
                                        <li>«<?= htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8') ?>» — <?= (int) $cnt ?> раз</li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </section>

        <!-- Индивидуальные ответы -->
        <h2 class="section-subtitle">Все ответы (<?= $totalResponses ?>)</h2>

        <?php foreach ($responses as $r): ?>
            <?php $data = json_decode($r['data'], true) ?: []; ?>
            <section class="wire-card response-card">
                <div class="response-meta">
                    <span><b>Ответ #<?= (int) $r['id'] ?></b></span>
                    <span><?= htmlspecialchars($r['submitted_at'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="qa-list">
                    <?php foreach ($form['schema'] as $q): ?>
                        <?php $res = evalAnswer($q, $data); ?>
                        <div class="qa-item">
                            <div class="qa-question"><?= htmlspecialchars($res['label'], ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="qa-answer-row">
                                <div class="qa-answer">
                                    <?php if (!empty($res['image'])): ?>
                                        <img src="<?= htmlspecialchars($res['image'], ENT_QUOTES, 'UTF-8') ?>" class="qa-thumb" alt="">
                                    <?php endif; ?>
                                    <span><?= htmlspecialchars($res['answer'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                                <?php if ($res['has_check']): ?>
                                    <span class="qa-status <?= $res['ok'] ? 'is-ok' : 'is-bad' ?>">
                                        <?= $res['ok'] ? '✔' : '✘' ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>

    <?php endif; ?>

    <p style="text-align:center;margin-top:24px;"><a class="wire-link" href="/">← Назад к формам</a></p>
</div>
</body>
</html>