// public/js/booking.js
// Выбор мест: подсветка, счётчик, сумма и скрытые input для отправки на сервер.

(function () {
    'use strict';

    var seatsBlock = document.getElementById('seats');
    if (!seatsBlock) {
        return;
    }

    var pricePerTicket = parseInt(seatsBlock.dataset.price, 10) || 0;
    var maxTickets = parseInt(seatsBlock.dataset.max, 10) || 6;

    var chosenBlock = document.getElementById('chosen');
    var inputsBlock = document.getElementById('seatInputs');
    var countLabel = document.getElementById('ticketsCount');
    var totalLabel = document.getElementById('totalPrice');
    var buyButton = document.getElementById('buyButton');

    // ключ "ряд-место" -> кнопка. Порядок выбора сохраняем.
    var selected = new Map();

    function render() {
        chosenBlock.innerHTML = '';
        inputsBlock.innerHTML = '';

        if (selected.size === 0) {
            chosenBlock.innerHTML = '<span class="chosen-empty">Места не выбраны</span>';
        }

        selected.forEach(function (button, key) {
            var chip = document.createElement('span');
            chip.className = 'chosen-chip';
            chip.textContent = 'ряд ' + button.dataset.row + ' · место ' + button.dataset.col;
            chosenBlock.appendChild(chip);

            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'seats[]';
            input.value = key;
            inputsBlock.appendChild(input);
        });

        countLabel.textContent = selected.size;
        totalLabel.textContent = (selected.size * pricePerTicket).toLocaleString('ru-RU') + ' ₽';
        buyButton.disabled = selected.size === 0;
    }

    seatsBlock.addEventListener('click', function (event) {
        var button = event.target.closest('.seat');
        if (!button || button.disabled) {
            return;
        }

        var key = button.dataset.seat;

        if (selected.has(key)) {
            selected.delete(key);
            button.classList.remove('is-selected');
        } else {
            if (selected.size >= maxTickets) {
                alert('За один раз можно купить не больше ' + maxTickets + ' билетов.');
                return;
            }
            selected.set(key, button);
            button.classList.add('is-selected');
        }

        render();
    });

    render();
})();