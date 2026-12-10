<?php

test('the design preview page renders every documented surface', function () {
    $this->get(route('design-preview'))
        ->assertSuccessful()
        ->assertSee('Оборотно-сальдовая ведомость')
        ->assertSee('Объём, м3');
});

test('the meter reading sheet preview shows the previous and current reading columns', function () {
    $this->get(route('design-preview'))
        ->assertSuccessful()
        ->assertSeeInOrder([
            'Ведомость снятия показаний',
            'Предыдущее и текущее показание за расчётный месяц',
            'Предыдущее показание',
            'Текущее показание',
        ]);
});

test('the payment desk preview shows every required state', function () {
    $response = $this->get(route('design-preview'))->assertSuccessful();

    foreach ([
        'Приём оплат',
        'Поиск абонента',
        'Оплатить',
        'Введите минимум 2 символа',
        'Модалка приёма оплаты',
        'Карточка абонента',
        'Последняя оплата',
        'Корректировки',
        'Вся сумма',
        'Принять оплату',
        'Лента за сегодня',
        'Оплата из Kaspi, правка недоступна',
        'внесена вручную',
        'Оплаты не удалены',
        'Способа оплаты в форме нет',
        'Сегодня оплат ещё не было',
        'Оплата не принята',
    ] as $marker) {
        $response->assertSee($marker);
    }
});

test('the payment desk preview shows the keyboard states', function () {
    $response = $this->get(route('design-preview'))->assertSuccessful();

    $response
        ->assertSeeInOrder([
            'Горячие клавиши',
            'В поиске',
            'следующий, предыдущий абонент',
            'В окне приёма',
            'пустая сумма — подставить весь долг, иначе принять оплату',
        ])
        ->assertSeeInOrder(['выбрать', 'оплатить', 'стереть выделенный счёт', 'очистить', 'все клавиши'])
        ->assertSeeInOrder(['100001 — Иванов Иван', 'Оплатить', 'Enter'])
        ->assertSee('Enter</kbd> не принимает оплату: расчётный месяц не открыт', false)
        ->assertSee('100042 — долга нет, приём оплаты не требуется.')
        ->assertSee('выделен целиком:')
        ->assertSee('стирает всё одним нажатием, или просто набирайте следующий счёт поверх.')
        ->assertSee('Вся сумма <kbd', false)
        ->assertSee('принять из примечания')
        ->assertSee('Принять оплату <kbd', false);
});

test('the readings entry preview shows every required state', function () {
    $response = $this->get(route('design-preview'))->assertSuccessful();

    foreach ([
        'Ввод показаний',
        'Плотная таблица',
        'Карточка на телефоне',
        'Ким Ольга — второй счётчик',
        'Только не снятые',
        'Только проблемные',
        'Расход отрицательный',
        'Фото и примечание',
        'Сделать фото',
        'Из галереи',
        'Визит без показания',
        'Не снято',
        'Нет счётчиков по выбранному адресу',
        'Загрузка списка счётчиков',
        'Не удалось сохранить показание',
        'Расчётный месяц не открыт',
        'Показание не может быть больше 99999.',
        'Подтверждение большого расхода',
        'Подтвердите большой расход',
        'Вернуться к вводу',
        'Не сохранено:',
    ] as $marker) {
        $response->assertSee($marker);
    }
});

test('the client form preview shows the read only client controllers next to the address', function () {
    $this->get(route('design-preview'))
        ->assertSuccessful()
        ->assertSeeInOrder([
            'Данные абонента',
            'Улица *',
            'Контроллеры',
            'Айгуль Сейтова, Ержан Касымов',
            'Дом',
        ]);
});

test('the report builder preview shows every source, columns, grouping, filters and both modes', function () {
    $response = $this->get(route('design-preview'))->assertSuccessful();

    $response
        ->assertSeeInOrder([
            'Конструктор отчётов',
            'Сбросить',
            'Скачать XLSX',
            '1. Источник данных',
            'Оплаты',
            'Начисления',
            'Показания счётчиков',
            'Строка — показание по счётчику.',
            'Абоненты',
            'Строка — абонент организации.',
            '2. Колонки',
            'выбрано 6 из 10',
            'Собираемость, %',
            'вычисляемое',
            'Прирост долга',
            'вычисляемое',
            '3. Группировка',
            'Без группировки',
            'Показатели в сводке',
            'Фильтры',
            'Расчётный месяц',
            'Тип абонента',
            'Дата начисления с',
            'Применено:',
            'Детально',
            'Сводно',
            'Сводка с «Итого»',
            'Итого',
            '110.00%',
            'Детальная таблица',
        ])
        ->assertSee('Выберите измерение в «Группировка», чтобы собрать сводку.')
        ->assertSee('Ни одной строки по текущим фильтрам.')
        ->assertSee('Начислено 0: собираемость не определена');

    $html = $response->getContent();
    $preview = substr($html, strpos($html, 'id="preview-report-builder"'));
    $preview = substr($preview, 0, strpos($preview, '</section>'));

    preg_match_all('/<input type="checkbox" checked[^>]*>\s*<span class="min-w-0 flex-1">([^<]+)<\/span>/u', $preview, $selectedColumns);

    $detailTable = substr($preview, strpos($preview, 'Детальная таблица'));
    $detailTable = substr($detailTable, 0, strpos($detailTable, '</thead>'));

    preg_match_all('/<th[^>]*>([^<]+)<\/th>/u', $detailTable, $detailHeadings);

    expect($selectedColumns[1])->toBe(['Лицевой счёт', 'Абонент', 'Сальдо на начало', 'Начислено', 'Оплачено', 'Собираемость, %'])
        ->and(array_map(fn (string $heading): string => trim(str_replace(' ↑', '', $heading)), $detailHeadings[1]))
        ->toBe($selectedColumns[1]);
});

test('the billing periods preview shows the automatic opening of the next month', function () {
    $this->get(route('design-preview'))
        ->assertSuccessful()
        ->assertSee('следующий месяц открывается сам')
        ->assertSee('Организация без месяцев')
        ->assertSee('открыт автоматически после закрытия 04.2026')
        ->assertSee('Не удалось открыть следующий расчётный месяц 06.2026');
});

test('the kaspi online preview shows the profile section and the journal in every state', function () {
    $response = $this->get(route('design-preview'))->assertSuccessful();

    foreach ([
        'Kaspi онлайн в профиле',
        'Принимать оплаты Kaspi онлайн',
        'Адрес для Kaspi',
        '^[0-9]{6,10}$',
        'JSON, UTF-8',
        'Последний запрос от Kaspi: сегодня в 10:15. Ошибок за сутки нет.',
        'Запросов от Kaspi ещё не было.',
        'Ошибок за сутки: 3 — откройте журнал «Kaspi онлайн».',
        'Включить приём можно, только когда у организации есть расчётный месяц',
        'Журнал Kaspi',
        'у оплаты — номер Kaspi, у проверки — номер Kaspi и лицевой счёт',
        'ответ: 0 · долг 1 870,50 ₸ · номер Kaspi был и у другого счёта',
        'ответ: 1 · номер Kaspi был и у другого счёта',
        'Оплат сегодня',
        'В обработке',
        'Ошибок за сутки',
        'ответ: 4 · идёт закрытие расчётного месяца',
        'расхождение в повторе: проведено по первому запросу',
        'Операций Kaspi ещё не было',
        'Загрузка журнала',
        'Выгрузить для сверки',
        'Абонент не удалён',
        'Сервер платформы ещё не настроен для Kaspi',
        'расхождение в повторе: проведётся по первому запросу',
        'Раздел «Оплаты»: новая оплата',
        'Выберите абонента — лицевой счёт или ФИО',
        'Расчётный месяц закрывается: оплату можно будет внести после закрытия',
    ] as $marker) {
        $response->assertSee($marker);
    }
});
