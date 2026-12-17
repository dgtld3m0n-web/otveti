<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Конструктор</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css?v=2">
</head>
<body class="builder-page">

<div class="builder-layout">
    <main class="builder-main">
        <h1 class="pixel-heading">Конструктор</h1>

        <div class="form-title-wrap">
            <input type="text" id="form-title" class="wire-input title-input"
                   value="название формы" placeholder="название формы">
        </div>

        <div id="questions-container" class="questions-list"></div>

        <div class="submit-zone">
            <span class="dots-group"><i></i><i></i></span>
            <button type="button" id="submit-form-btn" class="submit-pill">ОТПРАВИТЬ</button>
            <span class="dots-group"><i></i><i></i></span>
        </div>
        <div id="save-status" class="save-status"></div>
    </main>

    <aside class="builder-sidebar">
        <div class="sidebar-top-box">
            <div class="sidebar-input-row">
                <input type="text" id="sidebar-question-input" class="wire-input sidebar-q-input"
                       placeholder="вопрос">
                <button type="button" id="toggle-media-menu" class="plus-btn" title="Добавить медиа">
                    <span class="plus-sign">+</span><span class="plus-rect"></span>
                </button>
            </div>
        </div>

        <div id="media-menu" class="media-menu">
            <button type="button" class="media-item" data-media="image">
                <span class="media-icon">
                    <svg viewBox="0 0 48 48" width="42" height="42" fill="none" stroke="#555" stroke-width="2.5">
                        <rect x="6" y="8" width="36" height="32" rx="4"/>
                        <circle cx="16" cy="18" r="3" fill="#555"/>
                        <path d="M8 34 L20 22 L29 31 L35 25 L42 32"/>
                    </svg>
                </span>
                <span class="media-label">Добавить изображение (любое изображение,<br>гиф и видео)</span>
            </button>

            <button type="button" class="media-item" data-media="document">
                <span class="media-icon">
                    <svg viewBox="0 0 48 48" width="42" height="42" fill="none" stroke="#555" stroke-width="2.5">
                        <path d="M12 6 H32 L38 12 V42 H12 Z"/>
                        <line x1="17" y1="18" x2="33" y2="18"/>
                        <line x1="17" y1="25" x2="33" y2="25"/>
                        <line x1="17" y1="32" x2="27" y2="32"/>
                    </svg>
                </span>
                <span class="media-label">Добавить документ</span>
            </button>

            <button type="button" class="media-item" data-media="audio">
                <span class="media-icon">
                    <svg viewBox="0 0 48 48" width="42" height="42" fill="none" stroke="#555" stroke-width="2.5">
                        <path d="M18 32 C18 36 14 38 10 36 C7 34 8 29 12 28 C15 27 18 28 18 31 V14 L34 10 V28"/>
                        <circle cx="13" cy="33" r="4"/>
                        <circle cx="29" cy="30" r="4"/>
                    </svg>
                </span>
                <span class="media-label">Добавить аудио</span>
            </button>
        </div>

        <div class="add-question-panel">
            <div class="add-question-title">Добавить вопрос:</div>
            <div class="add-question-grid">
                <button type="button" class="add-q-btn" data-type="open">Открытый ответ</button>
                <button type="button" class="add-q-btn" data-type="multiple">Несколько вар.</button>
                <button type="button" class="add-q-btn" data-type="single">Тест (1 ответ)</button>
                <button type="button" class="add-q-btn" data-type="date">Дата</button>
                <button type="button" class="add-q-btn" data-type="multiple_text">Вар. + развёрнутый</button>
                <button type="button" class="add-q-btn" data-type="image_choice">Выбор изображения</button>
            </div>
        </div>
    </aside>
</div>
<input type="file" id="file-image" accept="image/*,video/*,.gif" hidden>
<input type="file" id="file-document" accept=".pdf,.doc,.docx,.txt,.xls,.xlsx,.csv" hidden>
<input type="file" id="file-audio" accept="audio/*" hidden>
<script src="/js/builder.js?v=2"></script>
</body>
</html>