<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Form;
use App\Models\Response;

final class ResponseController
{
    public function store(string $formId): void
    {
        $form = Form::findById((int) $formId);
        if (!$form) {
            http_response_code(404);
            exit('Форма не найдена');
        }

        $errors = [];
        foreach ($form['schema'] as $q) {
            if (empty($q['required'])) {
                continue;
            }
            $qid = $q['id'];
            $val = $_POST[$qid] ?? ($q['type'] === 'multiple_text' ? ($_POST[$qid . '_text'] ?? '') : null);

            if ($q['type'] === 'multiple_text') {
                $opts = $_POST[$qid . '_opts'] ?? [];
                $txt  = trim((string) ($_POST[$qid . '_text'] ?? ''));
                if (empty($opts) && $txt === '') {
                    $errors[] = 'Вопрос «' . ($q['label'] ?? $qid) . '» обязателен';
                }
            } elseif (is_array($val)) {
                if (count($val) === 0) {
                    $errors[] = 'Вопрос «' . ($q['label'] ?? $qid) . '» обязателен';
                }
            } elseif ($val === null || trim((string) $val) === '') {
                $errors[] = 'Вопрос «' . ($q['label'] ?? $qid) . '» обязателен';
            }
        }

        if ($errors) {
            $_SESSION['form_error'] = implode('<br>', $errors);
            header('Location: /forms/' . (int) $formId);
            exit;
        }

        Response::save((int) $formId, $_POST);

        $formTitle = htmlspecialchars($form['title'], ENT_QUOTES, 'UTF-8');
        echo '<!DOCTYPE html><html lang="ru"><head><meta charset="utf-8"><title>Ответ отправлен</title><link rel="stylesheet" href="/css/style.css?v=4"></head><body class="center-page"><div class="wire-card center-card"><h1 class="pixel-heading">Спасибо!</h1><p>Ответы на форму «' . $formTitle . '» сохранены.</p><p><a class="wire-btn" href="/forms/' . (int) $formId . '">Пройти ещё раз</a></p></div></body></html>';
    }

    public function index(string $formId): void
    {
        Auth::requireLogin();
        $form = Form::findById((int) $formId);
        if (!$form || !Form::isOwner((int) $formId, Auth::id())) {
            http_response_code(403);
            exit('Доступ запрещён: это не ваша форма');
        }

        $responses = Response::allByForm((int) $formId);
        require __DIR__ . '/../../views/responses/index.php';
    }
}