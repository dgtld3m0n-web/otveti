(() => {
    'use strict';

    let questions = [
        {
            id: 'q1', type: 'open', label: 'вопрос с открытым ответом',
            required: true, checkable: false, field_subtype: 'text',
            correct_answer: '', media: null
        },
        {
            id: 'q2', type: 'multiple', label: 'вопрос с несколькими вариантами ответа',
            required: false, checkable: true,
            options: [
                { text: 'вариант 1', checked: false },
                { text: 'вариант 2', checked: true },
                { text: 'вариант 3', checked: false },
                { text: 'вариант 4', checked: true },
                { text: 'вариант 5', checked: true },
                { text: 'вариант 6', checked: false }
            ], media: null
        },
        {
            id: 'q3', type: 'single', label: 'тест', required: false, checkable: true,
            options: [
                { text: 'вариант 1', checked: false },
                { text: 'вариант 2', checked: true },
                { text: 'вариант 3', checked: false },
                { text: 'вариант 4', checked: false },
                { text: 'вариант 5', checked: false },
                { text: 'вариант 6', checked: false }
            ], media: null
        },
        {
            id: 'q4', type: 'date', label: 'вопрос с полем ввода даты',
            required: false, checkable: false, correct_answer: '', media: null
        },
        {
            id: 'q5', type: 'multiple_text',
            label: 'вопрос с несколькими вариантами ответа и возможностью дать развёрнутый ответ',
            required: false, checkable: true,
            options: [
                { text: 'вариант 1', checked: true },
                { text: 'вариант 2', checked: false },
                { text: 'вариант 3', checked: false }
            ], media: null
        },
        {
            id: 'q6', type: 'image_choice', label: 'вопрос с выбором изображения',
            required: false, checkable: true,
            options: [
                { image: '', selected: false },
                { image: '', selected: false },
                { image: '', selected: false },
                { image: '', selected: true }
            ], media: null
        }
    ];

    let activeQuestionIndex = 0;
    let pendingMediaType = null;
    let pendingImageCell = null;

    const container = document.getElementById('questions-container');
    const titleInput = document.getElementById('form-title');
    const mediaMenu = document.getElementById('media-menu');
    const toggleMediaBtn = document.getElementById('toggle-media-menu');
    const sidebarInput = document.getElementById('sidebar-question-input');
    const statusEl = document.getElementById('save-status');

    const ICON_PENCIL = `<svg class="pencil-ico" viewBox="0 0 32 32" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 26 L8 18 L22 4 L28 10 L14 24 Z"/><line x1="19" y1="7" x2="25" y2="13"/></svg>`;
    const ICON_CALENDAR = `<svg class="calendar-ico" viewBox="0 0 36 36" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="4" y="7" width="28" height="25" rx="4"/><line x1="4" y1="14" x2="32" y2="14"/><line x1="11" y1="4" x2="11" y2="10"/><line x1="25" y1="4" x2="25" y2="10"/><circle cx="11" cy="20" r="1.5" fill="currentColor"/><circle cx="18" cy="20" r="1.5" fill="currentColor"/><circle cx="25" cy="20" r="1.5" fill="currentColor"/><circle cx="11" cy="26" r="1.5" fill="currentColor"/><circle cx="18" cy="26" r="1.5" fill="currentColor"/><circle cx="25" cy="26" r="1.5" fill="currentColor"/></svg>`;
    const ICON_IMAGE_PLACEHOLDER = `<svg class="placeholder-img-svg" viewBox="0 0 120 100" width="90" height="75" fill="none" stroke="#b5b5b5" stroke-width="2"><circle cx="40" cy="34" r="12" fill="#c4c4c4" stroke="none"/><path d="M18 82 L48 46 L68 68 L84 52 L102 82 Z" fill="#c4c4c4" stroke="none"/></svg>`;

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function mediaTypeLabel(type) {
        if (type === 'image') return 'Изображение/Видео';
        if (type === 'document') return 'Документ';
        if (type === 'audio') return 'Аудио';
        return 'Медиа';
    }

    function renderAttachedMedia(q, idx) {
        if (!q.media || !q.media.url) return '';
        const url = escapeHtml(q.media.url);
        const name = escapeHtml(q.media.name || q.media.url);
        let preview = '';
        if (q.media.type === 'image') {
            const isVideo = /\.(mp4|webm|ogg)$/i.test(q.media.url) || (q.media.mime || '').startsWith('video/');
            preview = isVideo
                ? `<video src="${url}" controls class="attached-preview"></video>`
                : `<img src="${url}" alt="${name}" class="attached-preview">`;
        } else if (q.media.type === 'audio') {
            preview = `<audio src="${url}" controls class="attached-audio"></audio>`;
        } else if (q.media.type === 'document') {
            preview = `<a href="${url}" target="_blank" rel="noopener" class="attached-doc-link">📄 ${name}</a>`;
        }
        return `<div class="attached-media"><div class="attached-media-main"><span class="media-tag">${mediaTypeLabel(q.media.type)}</span>${preview}</div><button type="button" class="mini-btn" onclick="event.stopPropagation(); window.__clearMedia(${idx})">✕ убрать</button></div>`;
    }

    function renderQuestions() {
        const total = questions.length;
        container.innerHTML = questions.map((q, idx) => {
            const counter = `${idx + 1}/${total}`;
            const isActive = idx === activeQuestionIndex ? 'is-active' : '';
            const checkable = q.checkable !== false; // по умолчанию true, кроме явно отключённых

            let innerHtml = '';

            if (q.type === 'open') {
                const subtype = q.field_subtype || 'text';
                const placeholders = {
                    text: 'поле для ввода ответа',
                    name: 'Имя и фамилия',
                    tel: '+7 (___) ___-__-__',
                    email: 'example@mail.ru',
                    number: 'Число'
                };
                innerHtml = `
                    <div class="open-answer-row">
                        <input type="text" class="wire-input option-input"
                               value="${escapeHtml(placeholders[subtype] || placeholders.text)}" readonly>
                        <span class="input-icon">${ICON_PENCIL}</span>
                    </div>
                    <div class="subtype-row">
                        <span class="subtype-label">Тип поля:</span>
                        <select class="wire-select" onchange="event.stopPropagation(); window.__setSubtype(${idx}, this.value)">
                            <option value="text" ${subtype === 'text' ? 'selected' : ''}>Обычный текст</option>
                            <option value="name" ${subtype === 'name' ? 'selected' : ''}>Имя / Фамилия</option>
                            <option value="tel" ${subtype === 'tel' ? 'selected' : ''}>Телефон</option>
                            <option value="email" ${subtype === 'email' ? 'selected' : ''}>E-mail</option>
                            <option value="number" ${subtype === 'number' ? 'selected' : ''}>Число</option>
                        </select>
                    </div>
                `;
            }

            if (q.type === 'multiple' || q.type === 'single' || q.type === 'multiple_text') {
                const isSingle = q.type === 'single';
                innerHtml = `
                    <div class="options-list">
                        ${q.options.map((opt, oIdx) => `
                            <div class="option-row">
                                <input type="text" class="wire-input option-input" value="${escapeHtml(opt.text)}"
                                       onclick="event.stopPropagation()" oninput="window.__updateOption(${idx}, ${oIdx}, this.value)">
                                <button type="button" class="choice-indicator ${isSingle ? 'is-radio' : 'is-multi'} ${opt.checked ? 'is-checked' : ''}"
                                        onclick="event.stopPropagation(); window.__toggleOption(${idx}, ${oIdx})"
                                        title="${checkable ? 'Отметить правильный/выбранный вариант' : 'Выбранный вариант'}"></button>
                            </div>
                        `).join('')}
                    </div>
                    <div class="option-actions">
                        <button type="button" class="mini-btn" onclick="event.stopPropagation(); window.__addOption(${idx})">+ вариант</button>
                        <button type="button" class="mini-btn" onclick="event.stopPropagation(); window.__removeOption(${idx})">− удалить</button>
                    </div>
                `;
                if (q.type === 'multiple_text') {
                    innerHtml += `<div class="open-answer-row mt-10"><input type="text" class="wire-input option-input" value="поле для ввода ответа" readonly><span class="input-icon">${ICON_PENCIL}</span></div>`;
                }
            }

            if (q.type === 'date') {
                innerHtml = `
                    <div class="date-answer-row">
                        <input type="text" class="wire-input option-input" value="дд.мм.гггг" readonly>
                        <span class="input-icon calendar-box">${ICON_CALENDAR}</span>
                    </div>
                `;
            }

            if (q.type === 'image_choice') {
                innerHtml = `
                    <div class="image-grid">
                        ${q.options.map((opt, oIdx) => `
                            <div class="image-cell-wrap">
                                <div class="image-cell ${opt.selected ? 'is-selected' : ''}"
                                     onclick="event.stopPropagation(); window.__toggleImage(${idx}, ${oIdx})"
                                     title="Клик — отметить правильную/выбранную картинку">
                                    ${opt.image ? `<img src="${escapeHtml(opt.image)}" alt="Вариант ${oIdx + 1}">` : ICON_IMAGE_PLACEHOLDER}
                                </div>
                                <button type="button" class="mini-btn cell-upload-btn"
                                        onclick="event.stopPropagation(); window.__pickImageForCell(${idx}, ${oIdx})">🖼 картинка</button>
                            </div>
                        `).join('')}
                    </div>
                    <div class="option-actions">
                        <button type="button" class="mini-btn" onclick="event.stopPropagation(); window.__addOption(${idx})">+ картинка</button>
                        <button type="button" class="mini-btn" onclick="event.stopPropagation(); window.__removeOption(${idx})">− удалить</button>
                    </div>
                `;
            }

            let correctAnswerHtml = '';
            if ((q.type === 'open' || q.type === 'date') && checkable) {
                correctAnswerHtml = `
                    <div class="correct-answer-row">
                        <span class="correct-answer-label">Правильный ответ (для проверки):</span>
                        <input type="text" class="wire-input correct-answer-input"
                               value="${escapeHtml(q.correct_answer || '')}"
                               placeholder="${q.type === 'date' ? 'например 17.08.2007' : 'эталонный ответ'}"
                               onclick="event.stopPropagation()"
                               oninput="window.__updateCorrectAnswer(${idx}, this.value)">
                    </div>
                `;
            }

            return `
                <section class="question-card ${isActive}" onclick="window.__setActive(${idx})">
                    <div class="question-header-row">
                        <input type="text" class="wire-input question-title-input"
                               value="${escapeHtml(q.label)}"
                               onclick="event.stopPropagation()"
                               oninput="window.__updateLabel(${idx}, this.value)"
                               placeholder="текст вопроса">
                        <button type="button" class="checkable-toggle ${checkable ? 'is-checkable' : ''}"
                                onclick="event.stopPropagation(); window.__toggleCheckable(${idx})"
                                title="Включить/выключить проверку правильности">
                            ${checkable ? '☑ проверка' : '☐ без проверки'}
                        </button>
                        <button type="button" class="required-toggle ${q.required ? 'is-required' : ''}"
                                onclick="event.stopPropagation(); window.__toggleRequired(${idx})"
                                title="Обязательный вопрос">
                            ${q.required ? '★ обяз.' : '☆ необяз.'}
                        </button>
                        <button type="button" class="remove-q-btn" title="Удалить вопрос"
                                onclick="event.stopPropagation(); window.__removeQuestion(${idx})">✕</button>
                    </div>
                    <div class="question-body-row">
                        <div class="counter-badge">${counter}</div>
                        <div class="question-gray-box">
                            ${renderAttachedMedia(q, idx)}
                            ${innerHtml}
                            ${correctAnswerHtml}
                        </div>
                    </div>
                </section>
            `;
        }).join('');
    }

    window.__setActive = (idx) => { activeQuestionIndex = idx; renderQuestions(); };
    window.__updateLabel = (idx, val) => { questions[idx].label = val; };
    window.__updateCorrectAnswer = (idx, val) => { questions[idx].correct_answer = val; };
    window.__toggleRequired = (idx) => { questions[idx].required = !questions[idx].required; renderQuestions(); };
    window.__toggleCheckable = (idx) => {
        questions[idx].checkable = (questions[idx].checkable === false);
        if (questions[idx].checkable === false) {
            questions[idx].correct_answer = '';
            if (questions[idx].options) {
                questions[idx].options.forEach(o => { o.checked = false; o.selected = false; });
            }
        }
        renderQuestions();
    };
    window.__setSubtype = (idx, val) => { questions[idx].field_subtype = val; renderQuestions(); };
    window.__updateOption = (idx, oIdx, val) => { questions[idx].options[oIdx].text = val; };

    window.__toggleOption = (idx, oIdx) => {
        const q = questions[idx];
        if (!q.options) return;
        if (q.type === 'single') {
            q.options.forEach((o, i) => { o.checked = (i === oIdx); });
        } else {
            q.options[oIdx].checked = !q.options[oIdx].checked;
        }
        renderQuestions();
    };

    window.__addOption = (idx) => {
        const q = questions[idx];
        if (!q.options) return;
        if (q.type === 'image_choice') q.options.push({ image: '', selected: false });
        else q.options.push({ text: `вариант ${q.options.length + 1}`, checked: false });
        renderQuestions();
    };

    window.__removeOption = (idx) => {
        const q = questions[idx];
        if (!q.options || q.options.length <= 1) return;
        q.options.pop();
        renderQuestions();
    };

    window.__toggleImage = (idx, oIdx) => {
        const q = questions[idx];
        q.options.forEach((o, i) => { o.selected = (i === oIdx); });
        renderQuestions();
    };

    window.__pickImageForCell = (idx, oIdx) => {
        pendingImageCell = { qIdx: idx, oIdx };
        document.getElementById('file-image').click();
    };

    window.__clearMedia = (idx) => { questions[idx].media = null; renderQuestions(); };

    window.__removeQuestion = (idx) => {
        if (questions.length <= 1) { alert('Должен остаться хотя бы один вопрос'); return; }
        questions.splice(idx, 1);
        if (activeQuestionIndex >= questions.length) activeQuestionIndex = questions.length - 1;
        renderQuestions();
    };

    function addQuestionByType(type, customLabel = null) {
        const num = questions.length + 1;
        const q = {
            id: 'q' + num, type, label: customLabel || 'новый вопрос',
            required: false, checkable: true, media: null
        };

        if (type === 'open') {
            q.label = customLabel || 'вопрос с открытым ответом';
            q.checkable = false;
            q.field_subtype = 'text';
            q.correct_answer = '';
        } else if (type === 'multiple') {
            q.label = customLabel || 'вопрос с несколькими вариантами ответа';
            q.options = [{ text: 'вариант 1', checked: false }, { text: 'вариант 2', checked: false }];
        } else if (type === 'single') {
            q.label = customLabel || 'тест';
            q.options = [{ text: 'вариант 1', checked: false }, { text: 'вариант 2', checked: false }];
        } else if (type === 'date') {
            q.label = customLabel || 'вопрос с полем ввода даты';
            q.checkable = false;
            q.correct_answer = '';
        } else if (type === 'multiple_text') {
            q.label = customLabel || 'вопрос с несколькими вариантами ответа и возможностью дать развёрнутый ответ';
            q.options = [{ text: 'вариант 1', checked: false }, { text: 'вариант 2', checked: false }, { text: 'вариант 3', checked: false }];
        } else if (type === 'image_choice') {
            q.label = customLabel || 'вопрос с выбором изображения';
            q.options = [{ image: '', selected: false }, { image: '', selected: false }, { image: '', selected: false }, { image: '', selected: false }];
        }

        questions.push(q);
        activeQuestionIndex = questions.length - 1;
        renderQuestions();
        container.lastElementChild?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    toggleMediaBtn.addEventListener('click', () => {
        const text = sidebarInput.value.trim();
        if (text !== '') {
            addQuestionByType('open', text);
            sidebarInput.value = '';
        }
        mediaMenu.classList.toggle('is-hidden');
    });

    sidebarInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && sidebarInput.value.trim() !== '') {
            e.preventDefault();
            addQuestionByType('open', sidebarInput.value.trim());
            sidebarInput.value = '';
        }
    });

    document.querySelectorAll('.add-q-btn').forEach(btn => {
        btn.addEventListener('click', () => addQuestionByType(btn.dataset.type));
    });

    document.querySelectorAll('.media-item').forEach(item => {
        item.addEventListener('click', () => {
            const type = item.dataset.media;
            pendingMediaType = type;
            pendingImageCell = null;
            const useFile = confirm(`Прикрепить «${mediaTypeLabel(type)}» к вопросу №${activeQuestionIndex + 1}?\n\nОК — выбрать файл\nОтмена — вставить ссылку (URL)`);
            if (useFile) {
                const map = { image: 'file-image', document: 'file-document', audio: 'file-audio' };
                document.getElementById(map[type])?.click();
            } else {
                const url = prompt('Введите ссылку (URL) на файл:');
                if (url && url.trim() !== '') {
                    attachMediaToActive({ type, name: url.trim().split('/').pop() || 'ссылка', url: url.trim() });
                }
            }
        });
    });

    ['file-image', 'file-document', 'file-audio'].forEach(id => {
        const input = document.getElementById(id);
        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = () => {
                const dataUrl = String(reader.result);
                if (pendingImageCell && id === 'file-image') {
                    const { qIdx, oIdx } = pendingImageCell;
                    questions[qIdx].options[oIdx].image = dataUrl;
                    questions[qIdx].options[oIdx].selected = true;
                    pendingImageCell = null;
                    renderQuestions();
                    return;
                }
                const type = pendingMediaType || (id === 'file-audio' ? 'audio' : id === 'file-document' ? 'document' : 'image');
                attachMediaToActive({ type, name: file.name, mime: file.type, url: dataUrl });
            };
            reader.readAsDataURL(file);
            input.value = '';
        });
    });

    function attachMediaToActive(mediaObj) {
        const idx = Math.max(0, Math.min(activeQuestionIndex, questions.length - 1));
        questions[idx].media = mediaObj;
        renderQuestions();
    }

    document.getElementById('submit-form-btn').addEventListener('click', async () => {
        const title = titleInput.value.trim();
        if (title === '' || title.toLowerCase() === 'название формы') {
            statusEl.textContent = '❌ Укажите название формы (нельзя оставить пустым или «название формы»)';
            statusEl.className = 'save-status is-error';
            titleInput.focus();
            return;
        }

        statusEl.textContent = 'Сохранение...';
        statusEl.className = 'save-status';

        try {
            const res = await fetch('/api/forms', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ title, description: '', schema: questions })
            });
            const text = await res.text();
            let data;
            try { data = JSON.parse(text); } catch { throw new Error('Сервер вернул не JSON: ' + text.slice(0, 200)); }
            if (!res.ok) throw new Error(data.error || 'Ошибка сохранения');

            statusEl.innerHTML = `✅ Форма сохранена (ID: ${data.id}). <a href="/forms/${data.id}" target="_blank">Открыть форму →</a>`;
            statusEl.classList.add('is-ok');
        } catch (err) {
            statusEl.textContent = '❌ ' + err.message;
            statusEl.classList.add('is-error');
        }
    });

    renderQuestions();
})();