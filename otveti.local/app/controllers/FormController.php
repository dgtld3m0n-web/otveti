<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Models\Form;

final class FormController
{
    public function index(): void
    {
        Auth::requireLogin();
        $forms = Form::allByUser(Auth::id());
        $user  = Auth::user();
        require __DIR__ . '/../../views/forms/index.php';
    }

    public function create(): void
    {
        Auth::requireLogin();
        require __DIR__ . '/../../views/forms/builder.php';
    }

    public function store(): void
    {
        Auth::requireLogin();
        header('Content-Type: application/json; charset=utf-8');

        try {
            $input = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
            $title = trim((string) ($input['title'] ?? ''));

            if ($title === '' || mb_strtolower($title) === 'название формы') {
                http_response_code(422);
                echo json_encode(['error' => 'Укажите название формы (поле не должно быть пустым)'], JSON_UNESCAPED_UNICODE);
                return;
            }

            $schema = $input['schema'] ?? [];
            if (!is_array($schema) || count($schema) === 0) {
                http_response_code(422);
                echo json_encode(['error' => 'Добавьте хотя бы один вопрос'], JSON_UNESCAPED_UNICODE);
                return;
            }

            $id = Form::create(
                Auth::id(),
                $title,
                trim((string) ($input['description'] ?? '')),
                $schema
            );

            echo json_encode(['id' => $id, 'status' => 'ok']);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
    }

    public function render(string $id): void
    {
        $form = Form::findById((int) $id);
        if (!$form) {
            http_response_code(404);
            exit('Форма не найдена');
        }
        require __DIR__ . '/../../views/forms/render.php';
    }
}