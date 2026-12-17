(() => {
    'use strict';

    function digitsOnly(str) {
        return String(str || '').replace(/\D+/g, '');
    }

    /**
     * Умное форматирование даты из цифр:
     *  1782007  -> 17.08.2007
     *  2211988  -> 22.11.988
     *  17082007 -> 17.08.2007
     */
    function formatDateDigits(raw) {
        const d = digitsOnly(raw);
        if (!d) return '';

        if (d.length === 8) {
            return `${d.slice(0, 2)}.${d.slice(2, 4)}.${d.slice(4, 8)}`;
        }

        if (d.length === 7) {
            const day = parseInt(d.slice(0, 2), 10);
            const twoDigitMonth = parseInt(d.slice(2, 4), 10);
            const oneDigitMonth = parseInt(d[2], 10);

            if (day >= 1 && day <= 31) {
                // 22.11.988 (DD MM YYY)
                if (twoDigitMonth >= 10 && twoDigitMonth <= 12) {
                    return `${d.slice(0, 2)}.${d.slice(2, 4)}.${d.slice(4, 7)}`;
                }
                // 17.08.2007 (DD M YYYY)
                if (oneDigitMonth >= 1 && oneDigitMonth <= 9) {
                    return `${d.slice(0, 2)}.0${d[2]}.${d.slice(3, 7)}`;
                }
            }
        }

        if (d.length === 6) {
            return `${d.slice(0, 2)}.${d.slice(2, 4)}.${d.slice(4, 6)}`;
        }

        // Частичный ввод: 1708 -> 17.08
        if (d.length === 5) {
            return `${d.slice(0, 2)}.${d.slice(2, 4)}.${d.slice(4)}`;
        }
        if (d.length === 4) {
            return `${d.slice(0, 2)}.${d.slice(2, 4)}`;
        }
        if (d.length === 3) {
            return `${d.slice(0, 2)}.${d.slice(2)}`;
        }

        return raw;
    }

    function parseToNativeDate(val) {
        const m = String(val || '').trim().match(/^(\d{1,2})\.(\d{1,2})\.(\d{2,4})$/);
        if (!m) return '';
        let [_, dd, mm, yyyy] = m;
        dd = dd.padStart(2, '0');
        mm = mm.padStart(2, '0');
        if (yyyy.length === 3) yyyy = '1' + yyyy; // 988 -> 1988 для календаря
        if (yyyy.length === 2) yyyy = '20' + yyyy;
        return `${yyyy}-${mm}-${dd}`;
    }

    function initDateFields() {
        document.querySelectorAll('.date-field-wrap').forEach(wrap => {
            const textInput = wrap.querySelector('.date-text-input');
            const nativeInput = wrap.querySelector('.date-native-input');
            const calBtn = wrap.querySelector('.calendar-btn');
            if (!textInput || !nativeInput) return;

            // Форматируем при вводе, если нет точек или вводятся только цифры
            textInput.addEventListener('input', () => {
                const raw = textInput.value;
                const hasDots = raw.includes('.');

                // Если пользователь стирает — не мешаем
                if (raw === '') return;

                // Если вводит цифры без точек
                if (!hasDots && /^\d+$/.test(raw.replace(/\s+/g, ''))) {
                    const formatted = formatDateDigits(raw);
                    if (formatted !== raw) {
                        textInput.value = formatted;
                    }
                }

                // Синхронизируем native date для календаря
                const nativeVal = parseToNativeDate(textInput.value);
                if (nativeVal) {
                    nativeInput.value = nativeVal;
                }
            });

            textInput.addEventListener('blur', () => {
                const raw = textInput.value.trim();
                if (!raw) return;
                if (/^\d+$/.test(raw)) {
                    textInput.value = formatDateDigits(raw);
                }
                const nativeVal = parseToNativeDate(textInput.value);
                if (nativeVal) nativeInput.value = nativeVal;
            });

            // Клик по значку календаря
            if (calBtn) {
                calBtn.addEventListener('click', () => {
                    const nativeVal = parseToNativeDate(textInput.value);
                    if (nativeVal) nativeInput.value = nativeVal;

                    if (typeof nativeInput.showPicker === 'function') {
                        try {
                            nativeInput.showPicker();
                        } catch {
                            nativeInput.click();
                        }
                    } else {
                        nativeInput.click();
                    }
                });
            }

            // Выбор даты из системного календаря
            nativeInput.addEventListener('change', () => {
                if (!nativeInput.value) return;
                const [yyyy, mm, dd] = nativeInput.value.split('-');
                if (yyyy && mm && dd) {
                    textInput.value = `${dd}.${mm}.${yyyy}`;
                }
            });
        });
    }

    // Подсветка выбранного варианта image_choice
    function initImageCells() {
        document.querySelectorAll('.image-grid').forEach(grid => {
            const radios = grid.querySelectorAll('input[type="radio"]');
            radios.forEach(radio => {
                radio.addEventListener('change', () => {
                    grid.querySelectorAll('.image-cell').forEach(c => c.classList.remove('is-selected'));
                    radio.closest('.image-cell')?.classList.add('is-selected');
                });
            });
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initDateFields();
        initImageCells();
    });
})();