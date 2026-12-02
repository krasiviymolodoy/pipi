// public/js/movies.js
// Фильтр «Пушкинская карта» и поиск по афише.
// Работает поверх уже отрисованных карточек — сервер не дёргаем.

(function () {
    'use strict';

    var STORAGE_KEY = 'kadr_pushkin_filter';

    var grid = document.getElementById('moviesGrid');
    if (!grid) {
        return;
    }

    var cards = Array.prototype.slice.call(grid.querySelectorAll('.movie-card'));
    var searchInput = document.getElementById('movieSearch');
    var emptyBlock = document.getElementById('filterEmpty');
    var pushkinButton = document.querySelector('[data-filter="pushkin"]');

    var state = {
        pushkinOnly: sessionStorage.getItem(STORAGE_KEY) === '1',
        query: ''
    };

    function applyFilters() {
        var visible = 0;

        cards.forEach(function (card) {
            var title = card.dataset.title || '';
            var hasPushkin = card.dataset.pushkin === '1';

            var matchesSearch = state.query === '' || title.indexOf(state.query) !== -1;
            var matchesPushkin = !state.pushkinOnly || hasPushkin;
            var show = matchesSearch && matchesPushkin;

            card.style.display = show ? '' : 'none';

            if (show) {
                visible++;
            }
        });

        if (pushkinButton) {
            pushkinButton.classList.toggle('active', state.pushkinOnly);
        }

        if (emptyBlock) {
            emptyBlock.hidden = !(cards.length > 0 && visible === 0);
        }
    }

    if (pushkinButton) {
        pushkinButton.addEventListener('click', function () {
            state.pushkinOnly = !state.pushkinOnly;
            sessionStorage.setItem(STORAGE_KEY, state.pushkinOnly ? '1' : '0');
            applyFilters();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            state.query = this.value.trim().toLowerCase();
            applyFilters();
        });

        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                this.value = '';
                state.query = '';
                applyFilters();
            }
        });
    }

    applyFilters();
})();