<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Design Preview</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            .billing-period-required-callout {
                margin-top: 1rem;
            }
        </style>
    </head>
    <body class="bg-zinc-50 text-zinc-950 antialiased dark:bg-zinc-950 dark:text-zinc-50">
        <main class="mx-auto flex min-h-screen w-full max-w-7xl flex-col gap-8 px-4 py-6 sm:px-6 lg:px-8">
            <header class="flex flex-col gap-4 border-b border-zinc-200 pb-6 dark:border-zinc-800 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm font-medium text-teal-700 dark:text-teal-300">Preview</p>
                    <h1 class="text-2xl font-semibold text-zinc-950 dark:text-white">Design Preview</h1>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button class="rounded-md border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-900">
                        Secondary
                    </button>
                    <button class="rounded-md bg-teal-700 px-3 py-2 text-sm font-medium text-white transition hover:bg-teal-800 dark:bg-teal-500 dark:text-zinc-950 dark:hover:bg-teal-400">
                        Primary
                    </button>
                </div>
            </header>

            <section class="grid grid-cols-1 gap-6 lg:grid-cols-[20rem_1fr]">
                <aside class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400">Tenant</p>
                            <h2 class="text-base font-semibold">Организация</h2>
                        </div>
                        <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-medium text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">Active</span>
                    </div>

                    <div class="mt-4 flex flex-col gap-2">
                        <button class="rounded-md border border-amber-300 bg-amber-50 px-3 py-2 text-left text-sm font-medium text-amber-950 dark:border-amber-700 dark:bg-amber-950/30 dark:text-amber-100">
                            ТОО Водоканал Алматы
                        </button>
                        <button class="rounded-md border border-zinc-200 px-3 py-2 text-left text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-950">
                            ИП Абонент-Сервис
                        </button>
                        <button class="mt-2 rounded-md bg-zinc-950 px-3 py-2 text-sm font-medium text-white hover:bg-zinc-800 dark:bg-zinc-100 dark:text-zinc-950 dark:hover:bg-white">
                            Создать организацию
                        </button>
                    </div>
                </aside>

                <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex flex-col gap-3 border-b border-zinc-200 pb-4 dark:border-zinc-800 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400">Filament tenancy</p>
                            <h2 class="text-base font-semibold">Профиль организации</h2>
                        </div>
                        <button class="rounded-md bg-amber-600 px-3 py-2 text-sm font-medium text-white hover:bg-amber-700 dark:bg-amber-400 dark:text-zinc-950 dark:hover:bg-amber-300">
                            Сохранить
                        </button>
                    </div>

                    <form class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                        <label class="flex flex-col gap-2 text-sm font-medium">
                            Название организации
                            <input class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" value="ТОО Водоканал Алматы">
                        </label>

                        <label class="flex flex-col gap-2 text-sm font-medium">
                            БИН / ИИН
                            <input class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" value="123456789012">
                        </label>

                        <label class="flex flex-col gap-2 text-sm font-medium">
                            Телефон
                            <input class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" value="+7 777 000 00 00">
                        </label>

                        <label class="flex flex-col gap-2 text-sm font-medium">
                            IBAN
                            <input class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" value="KZ86125KZT5004100100">
                        </label>

                        <label class="flex flex-col gap-2 text-sm font-medium md:col-span-2">
                            Адрес
                            <input class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" value="Алматы, Абая 10">
                        </label>
                    </form>
                </div>
            </section>

            <section id="preview-kaspi-profile" class="overflow-hidden rounded-lg border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <p class="text-sm font-medium text-teal-700 dark:text-teal-300">Профиль организации</p>
                    <h2 class="mt-1 text-base font-semibold">Kaspi онлайн в профиле</h2>
                    <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                        Секцию видит только оператор. Адрес постоянный, действия «сменить адрес» нет. Включить приём можно, только когда есть месяц «Открыт» или «Ошибка закрытия». Ниже четыре состояния: включено, выключено, до первого запроса и есть ошибки за сутки.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 p-4 lg:grid-cols-2">
                    <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">
                        <p class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Включено</p>
                        <p class="mt-2 text-sm font-semibold">Kaspi онлайн</p>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Через этот адрес Kaspi проверяет абонента и проводит оплату. При подключении передайте менеджеру Kaspi адрес и формат лицевого счёта.</p>
                        <label class="mt-3 flex items-center gap-3 text-sm font-medium">
                            <span class="inline-flex h-6 w-11 shrink-0 items-center rounded-full bg-amber-500 p-0.5 dark:bg-amber-400"><span class="ml-auto h-5 w-5 rounded-full bg-white shadow"></span></span>
                            Принимать оплаты Kaspi онлайн
                        </label>
                        <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Если выключить, новые оплаты не принимаются (Kaspi получит код 5); уже принятые проведутся.</p>
                        <dl class="mt-3 grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <dt class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Адрес для Kaspi</dt>
                                <dd class="mt-1 flex items-center gap-2 break-all font-mono text-xs">https://[домен платформы]/kaspi/c3d1a6e2-7f45-4b8e-9a21-5e6f70a8b9c0 <span class="shrink-0 rounded border border-zinc-300 px-1.5 py-0.5 font-sans text-[11px] dark:border-zinc-700">Копировать</span></dd>
                                <dd class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Адрес у каждой организации свой и не меняется. Запросы принимаются только с адреса Kaspi 194.187.247.152.</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Формат лицевого счёта (регулярное выражение)</dt>
                                <dd class="mt-1 flex items-center gap-2 font-mono text-xs">^[0-9]{6,10}$ <span class="rounded border border-zinc-300 px-1.5 py-0.5 font-sans text-[11px] dark:border-zinc-700">Копировать</span></dd>
                                <dd class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Kaspi проверяет номер по этому выражению ещё до запроса к нам.</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Формат ответа</dt>
                                <dd class="mt-1">JSON, UTF-8</dd>
                            </div>
                        </dl>
                        <p class="mt-3 rounded-md bg-emerald-50 px-3 py-2 text-sm text-emerald-800 dark:bg-emerald-950/30 dark:text-emerald-200">✓ Последний запрос от Kaspi: сегодня в 10:15. Ошибок за сутки нет.</p>
                    </div>

                    <div class="flex flex-col gap-4">
                        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">
                            <p class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Выключено</p>
                            <label class="mt-2 flex items-center gap-3 text-sm font-medium">
                                <span class="inline-flex h-6 w-11 shrink-0 items-center rounded-full bg-zinc-200 p-0.5 dark:bg-zinc-700"><span class="h-5 w-5 rounded-full bg-white shadow"></span></span>
                                Принимать оплаты Kaspi онлайн
                            </label>
                            <p class="mt-2 text-sm text-red-700 dark:text-red-300">Включить приём можно, только когда у организации есть расчётный месяц «Открыт» или «Ошибка закрытия».</p>
                        </div>
                        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">
                            <p class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Сервер не настроен</p>
                            <p class="mt-2 rounded-md bg-red-50 px-3 py-2 text-sm text-red-700 dark:bg-red-950/30 dark:text-red-300">⛨ Сервер платформы ещё не настроен для Kaspi: пока не задан точный адрес веб-сервера, Kaspi на любой запрос получает код 5. Настройку делает администратор платформы по чек-листу включения.</p>
                        </div>
                        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">
                            <p class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">До первого запроса</p>
                            <p class="mt-2 rounded-md bg-zinc-100 px-3 py-2 text-sm text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">◷ Запросов от Kaspi ещё не было.</p>
                        </div>
                        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">
                            <p class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Есть ошибки за сутки</p>
                            <p class="mt-2 rounded-md bg-amber-50 px-3 py-2 text-sm text-amber-800 underline decoration-dotted dark:bg-amber-950/30 dark:text-amber-200">⚠ Последний запрос от Kaspi: сегодня в 10:40. Ошибок за сутки: 3 — откройте журнал «Kaspi онлайн».</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="preview-kaspi-journal" class="overflow-hidden rounded-lg border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-col gap-3 border-b border-zinc-200 p-4 dark:border-zinc-800 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-medium text-teal-700 dark:text-teal-300">Учёт / Kaspi онлайн</p>
                        <h2 class="mt-1 text-base font-semibold">Журнал Kaspi</h2>
                        <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                            Одна строка на операцию Kaspi: у оплаты — номер Kaspi, у проверки — номер Kaspi и лицевой счёт; повторы считаются в ней же. Если Kaspi прислал один номер проверки для разных счетов, у каждой такой строки пометка «номер Kaspi был и у другого счёта». Состояние проводки и последний отправленный Kaspi код показаны отдельно. «Ошибок за сутки» — ответы с кодом 5 за последние 24 часа, отклонённые запросы тоже; «последний запрос» учитывает и повторы. Только оператор своей организации.
                        </p>
                    </div>
                    <button class="w-fit rounded-md bg-amber-600 px-3 py-2 text-sm font-medium text-white hover:bg-amber-700 dark:bg-amber-400 dark:text-zinc-950 dark:hover:bg-amber-300">⤓ Выгрузить для сверки</button>
                </div>

                <div class="grid grid-cols-1 gap-3 p-4 sm:grid-cols-3">
                    <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">
                        <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Оплат сегодня</p>
                        <p class="mt-1 text-2xl font-semibold">21</p>
                        <p class="mt-1 text-xs text-emerald-700 dark:text-emerald-300">на 97 350,00 ₸ · по дате Kaspi</p>
                    </div>
                    <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 dark:border-amber-900/60 dark:bg-amber-950/20">
                        <p class="text-xs font-medium text-amber-800 dark:text-amber-200">В обработке</p>
                        <p class="mt-1 text-2xl font-semibold text-amber-900 dark:text-amber-100">1</p>
                        <p class="mt-1 text-xs text-amber-800 dark:text-amber-200">проведётся само после закрытия месяца</p>
                    </div>
                    <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">
                        <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Ошибок за сутки</p>
                        <p class="mt-1 text-2xl font-semibold">0</p>
                        <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">последний запрос сегодня в 10:15</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 border-y border-zinc-200 px-4 py-3 text-xs dark:border-zinc-800">
                    <span class="rounded-md border border-zinc-300 px-2 py-1 dark:border-zinc-700">Команда: все</span>
                    <span class="rounded-md border border-zinc-300 px-2 py-1 dark:border-zinc-700">Дата получения: 24.11.2026</span>
                    <span class="rounded-md border border-zinc-300 px-2 py-1 dark:border-zinc-700">Дата Kaspi: —</span>
                    <span class="rounded-md border border-zinc-300 px-2 py-1 dark:border-zinc-700">Состояние: все</span>
                    <span class="rounded-md border border-zinc-300 px-2 py-1 dark:border-zinc-700">Расхождение в повторе: все</span>
                    <span class="min-w-48 flex-1 rounded-md border border-zinc-300 px-2 py-1 text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">Лицевой счёт или номер Kaspi</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[64rem] text-left text-sm">
                        <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                            <tr>
                                <th class="px-4 py-2 font-medium">Получен</th>
                                <th class="px-4 py-2 font-medium">Команда</th>
                                <th class="px-4 py-2 font-medium">Номер Kaspi</th>
                                <th class="px-4 py-2 font-medium">Абонент</th>
                                <th class="px-4 py-2 font-medium">Сумма</th>
                                <th class="px-4 py-2 font-medium">Дата Kaspi</th>
                                <th class="px-4 py-2 font-medium">Состояние · ответ Kaspi</th>
                                <th class="px-4 py-2 font-medium">Оплата</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                            <tr>
                                <td class="px-4 py-3">10:15:28</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-950/60 dark:text-amber-200">pay</span></td>
                                <td class="px-4 py-3 font-mono text-xs">48213377190</td>
                                <td class="px-4 py-3">Иванов Илья Игоревич<p class="text-xs text-zinc-500 dark:text-zinc-400">л/с 100417</p></td>
                                <td class="px-4 py-3">4 250,00 ₸</td>
                                <td class="px-4 py-3">24.11 10:15:21</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">Проведена</span><p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">ответ: 0</p></td>
                                <td class="px-4 py-3">№ 2016</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">10:15:24</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">check</span></td>
                                <td class="px-4 py-3 font-mono text-xs">48213377188</td>
                                <td class="px-4 py-3">—<p class="text-xs text-zinc-500 dark:text-zinc-400">л/с 100999</p></td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">Не найден</span><p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">ответ: 1 · номер Kaspi был и у другого счёта</p></td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">10:15:22</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">check</span></td>
                                <td class="px-4 py-3 font-mono text-xs">48213377188</td>
                                <td class="px-4 py-3">Петров Пётр Павлович<p class="text-xs text-zinc-500 dark:text-zinc-400">л/с 100418</p></td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">Найден</span><p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">ответ: 0 · долг 1 870,50 ₸ · номер Kaspi был и у другого счёта</p></td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">10:15:20</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">check</span></td>
                                <td class="px-4 py-3 font-mono text-xs">48213377188</td>
                                <td class="px-4 py-3">Иванов Илья Игоревич<p class="text-xs text-zinc-500 dark:text-zinc-400">л/с 100417</p></td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">Найден</span><p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">ответ: 0 · долг 4 250,00 ₸ · номер Kaspi был и у другого счёта</p></td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                            </tr>
                            <tr class="bg-amber-50/60 dark:bg-amber-950/10">
                                <td class="px-4 py-3">09:58:40</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-950/60 dark:text-amber-200">pay</span></td>
                                <td class="px-4 py-3 font-mono text-xs">48213350311</td>
                                <td class="px-4 py-3">Ахметова Дана<p class="text-xs text-zinc-500 dark:text-zinc-400">л/с 100523</p></td>
                                <td class="px-4 py-3">2 750,00 ₸</td>
                                <td class="px-4 py-3">24.11 09:58:33</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-950/60 dark:text-amber-200">В обработке</span><p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">ответ: 4 · идёт закрытие расчётного месяца · расхождение в повторе: проведётся по первому запросу</p></td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">09:41:12</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">check</span></td>
                                <td class="px-4 py-3 font-mono text-xs">48213301922</td>
                                <td class="px-4 py-3">—<p class="text-xs text-zinc-500 dark:text-zinc-400">л/с 999990</p></td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">Не найден</span><p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">ответ: 1</p></td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">09:20:40</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-950/60 dark:text-amber-200">pay</span></td>
                                <td class="px-4 py-3 font-mono text-xs">48213260417</td>
                                <td class="px-4 py-3">Нурланов Ерлан<p class="text-xs text-zinc-500 dark:text-zinc-400">л/с 100388</p></td>
                                <td class="px-4 py-3">12 000,00 ₸</td>
                                <td class="px-4 py-3">24.11 09:20:31</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">Проведена</span><p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">ответ: 0 · расхождение в повторе: проведено по первому запросу</p></td>
                                <td class="px-4 py-3">№ 2009</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">13:40:02</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">check</span></td>
                                <td class="px-4 py-3 font-mono text-xs">48213270011</td>
                                <td class="px-4 py-3">—<p class="text-xs text-zinc-500 dark:text-zinc-400">л/с 100102</p></td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800 dark:bg-red-950/60 dark:text-red-200">Ошибка</span><p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">ответ: 5 · приём оплат выключен</p></td>
                                <td class="px-4 py-3 text-zinc-400">—</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="grid grid-cols-1 gap-4 border-t border-zinc-200 p-4 md:grid-cols-3 dark:border-zinc-800">
                    <div class="rounded-lg border border-dashed border-zinc-300 p-6 text-center dark:border-zinc-700">
                        <p class="text-sm font-semibold text-zinc-700 dark:text-zinc-200">Операций Kaspi ещё не было</p>
                        <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">Запросы Kaspi появятся здесь, как только Kaspi начнёт присылать их на адрес из профиля организации.</p>
                    </div>
                    <div class="rounded-lg border border-zinc-200 p-6 dark:border-zinc-800" aria-busy="true">
                        <p class="text-sm font-semibold text-zinc-700 dark:text-zinc-200">Загрузка журнала</p>
                        <div class="mt-3 space-y-2">
                            <div class="h-3 w-full animate-pulse rounded bg-zinc-200 dark:bg-zinc-800"></div>
                            <div class="h-3 w-5/6 animate-pulse rounded bg-zinc-200 dark:bg-zinc-800"></div>
                            <div class="h-3 w-2/3 animate-pulse rounded bg-zinc-200 dark:bg-zinc-800"></div>
                        </div>
                    </div>
                    <div class="rounded-lg border border-zinc-200 p-6 dark:border-zinc-800">
                        <p class="text-sm font-semibold">Выгрузить для сверки</p>
                        <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Оплаты Kaspi за день по дате Kaspi, как в их реестре: проведённые и «в обработке», одна строка на номер Kaspi.</p>
                        <label class="mt-3 block text-xs font-medium">Дата Kaspi</label>
                        <div class="mt-1 rounded-md border border-zinc-300 px-3 py-2 text-sm dark:border-zinc-700">23.11.2026</div>
                        <p class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">Столбцы XLSX: Номер Kaspi, Дата Kaspi, Лицевой счёт, Абонент, Сумма, Наш номер оплаты, Состояние.</p>
                        <span class="mt-3 inline-block rounded-md bg-amber-600 px-3 py-1.5 text-xs font-medium text-white dark:bg-amber-400 dark:text-zinc-950">Скачать XLSX</span>
                    </div>
                </div>

                <div class="border-t border-zinc-200 p-4 dark:border-zinc-800">
                    <div class="rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-900/60 dark:bg-red-950/30">
                        <p class="text-sm font-semibold text-red-800 dark:text-red-200">Абонент не удалён</p>
                        <p class="mt-1 text-sm text-red-700 dark:text-red-300">Абонента нельзя удалить: по нему есть операции Kaspi онлайн, они хранятся бессрочно. Сделайте абонента неактивным.</p>
                    </div>
                </div>
            </section>

            <section class="overflow-hidden rounded-lg border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-col gap-4 border-b border-zinc-200 p-4 dark:border-zinc-800 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Organization users</p>
                        <h2 class="text-base font-semibold">Пользователи организации</h2>
                        <p class="mt-2 max-w-2xl text-sm text-zinc-500 dark:text-zinc-400">
                            Роль хранится в привязке к организации. Назначение регионов и улиц доступно только для контроллера.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button class="rounded-md border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-950">
                            Добавить пользователя
                        </button>
                        <button class="rounded-md bg-amber-600 px-3 py-2 text-sm font-medium text-white transition hover:bg-amber-700 dark:bg-amber-400 dark:text-zinc-950 dark:hover:bg-amber-300">
                            Создать пользователя
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 p-4 xl:grid-cols-[1fr_22rem]">
                    <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-800">
                        <table class="w-full min-w-200 text-left text-sm">
                            <thead class="bg-zinc-100 text-xs font-semibold uppercase text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                                <tr>
                                    <th class="px-4 py-3">Имя</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3">Роль</th>
                                    <th class="px-4 py-3">Регионы</th>
                                    <th class="px-4 py-3">Улицы</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                <tr>
                                    <td class="px-4 py-3 font-medium">Алия Оператор</td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">operator@example.com</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full bg-sky-100 px-2 py-1 text-xs font-medium text-sky-800 dark:bg-sky-900/40 dark:text-sky-200">Оператор</span>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-400 dark:text-zinc-600">-</td>
                                    <td class="px-4 py-3 text-zinc-400 dark:text-zinc-600">-</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 font-medium">Ержан Контроллер</td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">controller@example.com</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-medium text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">Контроллер</span>
                                    </td>
                                    <td class="px-4 py-3">Алмалинский</td>
                                    <td class="px-4 py-3">Бостандыкский / Сатпаева</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/20">
                        <p class="text-sm font-medium text-emerald-900 dark:text-emerald-100">Форма доступа контроллера</p>
                        <div class="mt-4 flex flex-col gap-3">
                            <label class="flex flex-col gap-2 text-sm font-medium">
                                Роль
                                <select class="h-10 rounded-md border border-emerald-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-emerald-800 dark:bg-zinc-950 dark:text-zinc-50">
                                    <option>Контроллер</option>
                                </select>
                            </label>
                            <label class="flex flex-col gap-2 text-sm font-medium">
                                Регионы контроллера
                                <select multiple class="min-h-24 rounded-md border border-emerald-300 bg-white px-3 py-2 text-sm font-normal text-zinc-950 dark:border-emerald-800 dark:bg-zinc-950 dark:text-zinc-50">
                                    <option selected>Алмалинский</option>
                                    <option>Медеуский</option>
                                </select>
                            </label>
                            <label class="flex flex-col gap-2 text-sm font-medium">
                                Отдельные улицы контроллера
                                <select multiple class="min-h-24 rounded-md border border-emerald-300 bg-white px-3 py-2 text-sm font-normal text-zinc-950 dark:border-emerald-800 dark:bg-zinc-950 dark:text-zinc-50">
                                    <option selected>Бостандыкский / Сатпаева</option>
                                    <option>Наурызбайский / Жандосова</option>
                                </select>
                            </label>
                        </div>

                        <div class="mt-5 rounded-lg border border-emerald-200 bg-white p-3 dark:border-emerald-900/70 dark:bg-zinc-950">
                            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700 dark:text-emerald-300">Режим контроллера</p>
                            <div class="mt-3 grid grid-cols-1 gap-2 text-sm">
                                <div class="flex items-center justify-between gap-3 rounded-md bg-zinc-50 px-3 py-2 dark:bg-zinc-900">
                                    <span>Абоненты и счётчики</span>
                                    <span class="rounded-full bg-zinc-200 px-2 py-1 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">только просмотр</span>
                                </div>
                                <div class="flex items-center justify-between gap-3 rounded-md bg-emerald-100 px-3 py-2 dark:bg-emerald-950/40">
                                    <span>Показания</span>
                                    <span class="rounded-full bg-emerald-600 px-2 py-1 text-xs font-medium text-white dark:bg-emerald-400 dark:text-zinc-950">ввод и изменение</span>
                                </div>
                                <div class="flex items-center justify-between gap-3 rounded-md bg-rose-50 px-3 py-2 dark:bg-rose-950/30">
                                    <span>Оплаты, тарифы, профиль</span>
                                    <span class="rounded-full bg-rose-100 px-2 py-1 text-xs font-medium text-rose-700 dark:bg-rose-900/60 dark:text-rose-200">скрыто</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-col gap-3 border-b border-zinc-200 pb-4 dark:border-zinc-800 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">ClientResource</p>
                        <h2 class="text-base font-semibold">Данные абонента</h2>
                    </div>
                    <span class="rounded-full bg-teal-100 px-2 py-1 text-xs font-medium text-teal-800 dark:bg-teal-900/40 dark:text-teal-200">
                        Лицевой счёт readonly
                    </span>
                </div>

                <div class="billing-period-required-callout rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-900/60 dark:bg-red-950/20">
                    <p class="text-sm font-semibold text-red-900 dark:text-red-100">Расчётный месяц не открыт</p>
                    <p class="mt-1 text-sm text-red-800 dark:text-red-200">
                        Откройте расчётный месяц в разделе «Расчётные месяцы», чтобы вводить оплаты, показания, корректировки и закрывать месяц.
                    </p>
                </div>

                <div class="mt-3 rounded-xl border border-sky-200 bg-sky-50 p-4 dark:border-sky-900/60 dark:bg-sky-950/20">
                    <p class="text-sm font-semibold text-sky-900 dark:text-sky-100">Расчётный месяц закрывается</p>
                    <p class="mt-1 text-sm text-sky-800 dark:text-sky-200">
                        Идёт расчёт начислений по всем активным абонентам. Уведомление о результате придёт, когда расчёт закончится.
                    </p>
                </div>

                <form class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                    <label class="flex flex-col gap-2 text-sm font-medium">
                        Лицевой счёт
                        <input readonly class="h-10 rounded-md border border-zinc-300 bg-zinc-100 px-3 text-sm font-normal text-zinc-600 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-400" value="100001">
                    </label>

                    <label class="flex flex-col gap-2 text-sm font-medium">
                        ФИО / Наименование *
                        <input class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" value="Иванов Иван">
                    </label>

                    <label class="flex flex-col gap-2 text-sm font-medium">
                        ИИН *
                        <input class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" value="870101300123">
                    </label>

                    <label class="flex flex-col gap-2 text-sm font-medium">
                        Тип клиента *
                        <select class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50">
                            <option>Физ. лицо</option>
                        </select>
                    </label>

                    <label class="flex flex-col gap-2 text-sm font-medium">
                        Количество проживающих *
                        <input type="number" min="1" class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" value="1">
                    </label>

                    <label class="flex flex-col gap-2 text-sm font-medium">
                        Статус *
                        <select class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50">
                            <option>Активный</option>
                        </select>
                    </label>

                    <label class="flex flex-col gap-2 text-sm font-medium">
                        Телефон *
                        <input class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" value="+7 777 111 22 33">
                    </label>

                    <label class="flex flex-col gap-2 text-sm font-medium">
                        Договор *
                        <input class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" value="Договор №15">
                    </label>

                    <label class="flex flex-col gap-2 text-sm font-medium">
                        Тех. условия
                        <input class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" value="ТУ-2026-15">
                    </label>

                    <label class="flex flex-col gap-2 text-sm font-medium">
                        Город *
                        <select class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50">
                            <option>Алматы</option>
                        </select>
                    </label>

                    <label class="flex flex-col gap-2 text-sm font-medium">
                        Регион *
                        <select class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50">
                            <option>Алмалинский</option>
                        </select>
                    </label>

                    <label class="flex flex-col gap-2 text-sm font-medium">
                        Улица *
                        <select class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50">
                            <option>Абая</option>
                        </select>
                    </label>

                    <div class="flex flex-col gap-2 text-sm font-medium">
                        Контроллеры
                        <p class="flex min-h-10 items-center text-sm font-normal text-zinc-700 dark:text-zinc-300">Айгуль Сейтова, Ержан Касымов</p>
                    </div>

                    <label class="flex flex-col gap-2 text-sm font-medium">
                        Дом
                        <input class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" value="10">
                    </label>

                    <label class="flex flex-col gap-2 text-sm font-medium">
                        Квартира / помещение
                        <input class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" value="15">
                    </label>
                </form>
            </section>

            <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Total</p>
                    <p class="mt-2 text-2xl font-semibold">1,284</p>
                    <p class="mt-2 text-sm text-emerald-700 dark:text-emerald-300">+12.4%</p>
                </div>
                <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Pending</p>
                    <p class="mt-2 text-2xl font-semibold">37</p>
                    <p class="mt-2 text-sm text-amber-700 dark:text-amber-300">Needs review</p>
                </div>
                <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Errors</p>
                    <p class="mt-2 text-2xl font-semibold">4</p>
                    <p class="mt-2 text-sm text-red-700 dark:text-red-300">Action required</p>
                </div>
            </section>

            <section class="overflow-hidden rounded-lg border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-col gap-4 border-b border-zinc-200 p-4 dark:border-zinc-800 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Dashboard / стартовая страница панели</p>
                        <h2 class="text-base font-semibold">Дашборд</h2>
                        <p class="mt-2 max-w-2xl text-sm text-zinc-500 dark:text-zinc-400">
                            Картина организации за один расчётный месяц: абоненты, снятие показаний, потребление, начисления, оплаты, долг, динамика по месяцам, прогресс контроллеров и срез по районам.
                        </p>
                    </div>

                    <label class="flex flex-col gap-1 text-sm sm:w-64">
                        <span class="font-medium text-zinc-700 dark:text-zinc-200">Расчётный месяц</span>
                        <select class="rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100">
                            <option>08.2026 — Открыт</option>
                            <option>07.2026 — Закрыт</option>
                            <option>06.2026 — Закрыт</option>
                        </select>
                    </label>
                </div>

                <div class="grid grid-cols-1 gap-4 border-b border-zinc-200 p-4 dark:border-zinc-800 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Абоненты</p>
                        <p class="mt-2 text-2xl font-semibold">1 240</p>
                        <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">всего 1 310 · новых за месяц 24</p>
                    </div>
                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Счётчики</p>
                        <p class="mt-2 text-2xl font-semibold">1 118</p>
                        <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">по счётчику 1 118</p>
                    </div>
                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Снято показаний</p>
                        <p class="mt-2 text-2xl font-semibold text-amber-700 dark:text-amber-300">86.4 %</p>
                        <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">966 из 1 118</p>
                    </div>
                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Потребление</p>
                        <p class="mt-2 text-2xl font-semibold">18 402</p>
                        <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">за выбранный месяц, м³</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 border-b border-zinc-200 p-4 dark:border-zinc-800 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Начислено</p>
                        <p class="mt-2 text-2xl font-semibold text-amber-700 dark:text-amber-300">12 480 000 ₸</p>
                        <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">предварительно, по 966 квитанциям</p>
                    </div>
                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Оплачено</p>
                        <p class="mt-2 text-2xl font-semibold text-emerald-700 dark:text-emerald-300">9 120 000 ₸</p>
                        <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">412 оплат · сбор 73.1 %</p>
                    </div>
                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Долг абонентов</p>
                        <p class="mt-2 text-2xl font-semibold text-red-700 dark:text-red-300">3 360 000 ₸</p>
                        <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">на сегодня · 318 абонентов</p>
                        <p class="mt-1 text-xs text-zinc-400 dark:text-zinc-500">Закрытый месяц: «на конец месяца · N абонентов».</p>
                    </div>
                </div>

                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-semibold">Начисления и оплаты по месяцам</h3>
                            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Последние 12 расчётных месяцев организации.</p>
                        </div>

                        <div class="flex items-center gap-4 text-sm text-zinc-600 dark:text-zinc-300">
                            <span class="flex items-center gap-2">
                                <span class="inline-block size-3 rounded-sm bg-amber-500"></span>
                                Начислено
                            </span>
                            <span class="flex items-center gap-2">
                                <span class="inline-block size-3 rounded-sm bg-emerald-500"></span>
                                Оплачено
                            </span>
                        </div>
                    </div>

                    <div class="mt-4 flex h-64 items-end gap-2 rounded-lg border border-dashed border-zinc-300 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-zinc-950">
                        @foreach ([[45, 32], [52, 40], [61, 47], [58, 44], [66, 51], [72, 58], [69, 55], [74, 60], [80, 63], [77, 61], [85, 68], [90, 66]] as $bar)
                            <div class="flex h-full flex-1 items-end gap-1">
                                <div class="w-full rounded-t bg-amber-500" style="height: {{ $bar[0] }}%"></div>
                                <div class="w-full rounded-t bg-emerald-500" style="height: {{ $bar[1] }}%"></div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 border-b border-zinc-200 p-4 dark:border-zinc-800 lg:grid-cols-2">
                    <div class="overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-800">
                        <div class="border-b border-zinc-200 bg-zinc-50 px-4 py-3 dark:border-zinc-800 dark:bg-zinc-950">
                            <h3 class="text-sm font-semibold">Прогресс снятия по контроллерам</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[36rem] text-left text-sm">
                                <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                                    <tr>
                                        <th class="px-4 py-2 font-medium">Контроллер</th>
                                        <th class="px-4 py-2 font-medium">Всего</th>
                                        <th class="px-4 py-2 font-medium">Снято</th>
                                        <th class="px-4 py-2 font-medium">Не снято</th>
                                        <th class="px-4 py-2 font-medium">Процент</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                    <tr>
                                        <td class="px-4 py-2">Абаев Абай</td>
                                        <td class="px-4 py-2">412</td>
                                        <td class="px-4 py-2">268</td>
                                        <td class="px-4 py-2">144</td>
                                        <td class="px-4 py-2">
                                            <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800 dark:bg-red-500/15 dark:text-red-300">65 %</span>
                                        </td>
                                    </tr>
                                    <tr class="bg-zinc-50 dark:bg-zinc-950">
                                        <td class="px-4 py-2">Букеев Букей</td>
                                        <td class="px-4 py-2">356</td>
                                        <td class="px-4 py-2">311</td>
                                        <td class="px-4 py-2">45</td>
                                        <td class="px-4 py-2">
                                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/15 dark:text-amber-300">87.4 %</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2">Валиев Валихан</td>
                                        <td class="px-4 py-2">350</td>
                                        <td class="px-4 py-2">350</td>
                                        <td class="px-4 py-2">0</td>
                                        <td class="px-4 py-2">
                                            <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300">100 %</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-800">
                        <div class="border-b border-zinc-200 bg-zinc-50 px-4 py-3 dark:border-zinc-800 dark:bg-zinc-950">
                            <h3 class="text-sm font-semibold">Срез по районам</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[42rem] text-left text-sm">
                                <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                                    <tr>
                                        <th class="px-4 py-2 font-medium">Район</th>
                                        <th class="px-4 py-2 font-medium">Абонентов</th>
                                        <th class="px-4 py-2 font-medium">Снято</th>
                                        <th class="px-4 py-2 font-medium">Начислено</th>
                                        <th class="px-4 py-2 font-medium">Оплачено</th>
                                        <th class="px-4 py-2 font-medium">Долг</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                    <tr>
                                        <td class="px-4 py-2">Алматы / Бостандыкский</td>
                                        <td class="px-4 py-2">512</td>
                                        <td class="px-4 py-2">74.2 %</td>
                                        <td class="px-4 py-2">5 120 000 ₸</td>
                                        <td class="px-4 py-2">3 480 000 ₸</td>
                                        <td class="px-4 py-2 text-red-700 dark:text-red-300">1 640 000 ₸</td>
                                    </tr>
                                    <tr class="bg-zinc-50 dark:bg-zinc-950">
                                        <td class="px-4 py-2">Алматы / Алмалинский</td>
                                        <td class="px-4 py-2">438</td>
                                        <td class="px-4 py-2">91.6 %</td>
                                        <td class="px-4 py-2">4 380 000 ₸</td>
                                        <td class="px-4 py-2">3 260 000 ₸</td>
                                        <td class="px-4 py-2 text-red-700 dark:text-red-300">1 120 000 ₸</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2">Алматы / Медеуский</td>
                                        <td class="px-4 py-2">290</td>
                                        <td class="px-4 py-2">96.8 %</td>
                                        <td class="px-4 py-2">2 980 000 ₸</td>
                                        <td class="px-4 py-2">2 380 000 ₸</td>
                                        <td class="px-4 py-2 text-red-700 dark:text-red-300">600 000 ₸</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 p-4 lg:grid-cols-2">
                    <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">
                        <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Контроллер: денежные блоки скрыты</p>

                        <div class="mt-3 grid grid-cols-2 gap-3">
                            <div class="rounded-md border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-800 dark:bg-zinc-950">
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">Абоненты</p>
                                <p class="mt-1 text-lg font-semibold">412</p>
                            </div>
                            <div class="rounded-md border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-800 dark:bg-zinc-950">
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">Счётчики</p>
                                <p class="mt-1 text-lg font-semibold">412</p>
                            </div>
                            <div class="rounded-md border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-800 dark:bg-zinc-950">
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">Снято показаний</p>
                                <p class="mt-1 text-lg font-semibold text-red-700 dark:text-red-300">65 %</p>
                            </div>
                            <div class="rounded-md border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-800 dark:bg-zinc-950">
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">Потребление</p>
                                <p class="mt-1 text-lg font-semibold">6 140</p>
                            </div>
                        </div>

                        <p class="mt-3 text-sm text-zinc-500 dark:text-zinc-400">
                            В прогрессе снятия контроллер видит одну строку — свою.
                        </p>
                    </div>

                    <div class="rounded-lg border border-dashed border-zinc-300 p-6 text-center dark:border-zinc-700">
                        <p class="text-sm font-semibold text-zinc-700 dark:text-zinc-200">Расчётный месяц не открыт</p>
                        <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                            Откройте расчётный месяц в разделе «Расчётные месяцы», чтобы увидеть показатели.
                        </p>
                    </div>
                </div>
            </section>

            <section class="overflow-hidden rounded-lg border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-col gap-4 border-b border-zinc-200 p-4 dark:border-zinc-800 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Meter reading entry / страница контроллера</p>
                        <h2 class="text-base font-semibold">Ввод показаний</h2>
                        <p class="mt-2 max-w-2xl text-sm text-zinc-500 dark:text-zinc-400">
                            Контролёр выбирает город, район и улицу, получает список активных счётчиков в порядке обхода и вводит текущее показание прямо в строке. Показание сохраняется по уходу из поля или по Enter, кнопки «Сохранить всё» нет.
                        </p>
                    </div>

                    <span class="inline-flex shrink-0 items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">
                        Расчётный месяц: 08.2026 — открыт
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-3 border-b border-zinc-200 p-4 dark:border-zinc-800 sm:grid-cols-3">
                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                        <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Счётчиков в выборке</p>
                        <p class="mt-1 text-lg font-semibold">120</p>
                    </div>

                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <p class="text-xs font-medium text-emerald-700 dark:text-emerald-300">Снято</p>
                        <p class="mt-1 text-lg font-semibold text-emerald-700 dark:text-emerald-300">
                            42 из 120 <span class="text-sm font-normal">(35%)</span>
                        </p>
                        <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-emerald-200 dark:bg-emerald-900/60">
                            <div class="h-full rounded-full bg-emerald-500 dark:bg-emerald-400" style="width: 35%"></div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 dark:border-amber-900/60 dark:bg-amber-950/30">
                        <p class="text-xs font-medium text-amber-700 dark:text-amber-300">Проблемных</p>
                        <p class="mt-1 text-lg font-semibold text-amber-700 dark:text-amber-300">1</p>
                        <p class="mt-1 text-xs text-amber-700 dark:text-amber-300">
                            Расход отрицательный. Пока такие показания не исправлены, месяц закрыть нельзя.
                        </p>
                    </div>
                </div>

                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Фильтры обхода</p>
                    <div class="mt-3 grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <div class="flex flex-col gap-3">
                            <div>
                                <label class="text-sm font-medium">Город</label>
                                <div class="mt-1 flex items-center justify-between rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-700 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200">
                                    <span>Алматы</span>
                                    <span aria-hidden="true" class="text-zinc-400">▾</span>
                                </div>
                            </div>
                            <div>
                                <label class="text-sm font-medium">Район</label>
                                <div class="mt-1 flex items-center justify-between rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-700 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200">
                                    <span>Алмалинский</span>
                                    <span aria-hidden="true" class="text-zinc-400">▾</span>
                                </div>
                            </div>
                            <div>
                                <label class="text-sm font-medium">Улицы</label>
                                <div class="mt-1 flex flex-wrap items-center gap-2 rounded-md border border-zinc-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-900">
                                    <span class="inline-flex items-center gap-1 rounded bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                                        Абая
                                        <button type="button" class="text-zinc-400 transition hover:text-zinc-700 dark:hover:text-zinc-100">&times;</button>
                                    </span>
                                    <span class="text-sm text-zinc-400 dark:text-zinc-500">Выберите улицы…</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-4">
                            <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                                <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Флажки обхода</p>
                                <div class="mt-3 flex flex-col gap-2 text-sm">
                                    <label class="flex items-center gap-2">
                                        <span class="flex h-4 w-4 items-center justify-center rounded border border-teal-600 bg-teal-600 text-[10px] font-bold text-white dark:border-teal-400 dark:bg-teal-400 dark:text-zinc-950">✓</span>
                                        Только не снятые
                                    </label>
                                    <label class="flex items-center gap-2">
                                        <span class="h-4 w-4 rounded border border-zinc-300 bg-white dark:border-zinc-600 dark:bg-zinc-900"></span>
                                        Только проблемные
                                    </label>
                                </div>
                                <p class="mt-3 text-xs text-zinc-500 dark:text-zinc-400">«Только не снятые» включён по умолчанию: снятая строка сразу уходит из списка, и всегда видно, сколько осталось.</p>
                            </div>

                            <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                                <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Индикаторы активного фильтра</p>
                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-violet-100 px-3 py-1 text-xs font-medium text-violet-800 dark:bg-violet-950/60 dark:text-violet-200">
                                        Город: Алматы
                                        <button type="button" class="text-violet-500 transition hover:text-violet-700 dark:hover:text-violet-100">&times;</button>
                                    </span>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-violet-100 px-3 py-1 text-xs font-medium text-violet-800 dark:bg-violet-950/60 dark:text-violet-200">
                                        Улицы: Абая
                                        <button type="button" class="text-violet-500 transition hover:text-violet-700 dark:hover:text-violet-100">&times;</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <div>
                        <p class="text-sm font-medium text-teal-700 dark:text-teal-300">Широкий экран</p>
                        <h3 class="mt-1 text-base font-semibold">Плотная таблица</h3>
                        <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                            От 640px строка остаётся табличной. Порядок строк — маршрут обхода: улица, дом, квартира, поэтому дом 2 идёт раньше дома 10. Строка — это счётчик, а не абонент: у абонента с несколькими счётчиками они идут соседними строками с одним адресом и разными номерами.
                        </p>
                    </div>

                    <div class="mt-4 overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-800">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[56rem] text-left text-sm">
                                <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                                    <tr>
                                        <th class="px-4 py-2 font-medium">Адрес</th>
                                        <th class="px-4 py-2 font-medium">
                                            <button type="button" class="inline-flex items-center gap-1 uppercase tracking-wide transition hover:text-zinc-700 dark:hover:text-zinc-200" title="Сортировка по лицевому счёту: по возрастанию, по убыванию, по порядку обхода">
                                                Лицевой счёт
                                                <span aria-hidden="true" class="text-zinc-400">↕</span>
                                            </button>
                                        </th>
                                        <th class="px-4 py-2 font-medium">Счётчик</th>
                                        <th class="px-4 py-2 font-medium">Предыдущее</th>
                                        <th class="px-4 py-2 font-medium">Текущее показание</th>
                                        <th class="px-4 py-2 font-medium">Расход</th>
                                        <th class="px-4 py-2 font-medium">Снято</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                    <tr>
                                        <td class="px-4 py-3">
                                            <p class="font-semibold">Абая, д. 2, кв. 15</p>
                                            <p class="text-xs text-zinc-500 dark:text-zinc-400">Иванов Иван</p>
                                        </td>
                                        <td class="px-4 py-3">100001</td>
                                        <td class="px-4 py-3">MTR-100001</td>
                                        <td class="px-4 py-3">1 204</td>
                                        <td class="px-4 py-3">
                                            <input inputmode="numeric" placeholder="—" class="w-32 rounded-md border border-zinc-300 bg-white px-3 py-1.5 text-sm text-zinc-950 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-50" value="">
                                        </td>
                                        <td class="px-4 py-3 text-zinc-400 dark:text-zinc-500">-</td>
                                        <td class="px-4 py-3 text-zinc-400 dark:text-zinc-500">-</td>
                                    </tr>
                                    <tr class="bg-zinc-50 dark:bg-zinc-950">
                                        <td class="px-4 py-3">
                                            <p class="font-semibold">Абая, д. 10, кв. 4</p>
                                            <p class="text-xs text-zinc-500 dark:text-zinc-400">Петрова Мария</p>
                                        </td>
                                        <td class="px-4 py-3">100002</td>
                                        <td class="px-4 py-3">MTR-100002</td>
                                        <td class="px-4 py-3">880</td>
                                        <td class="px-4 py-3">
                                            <input inputmode="numeric" class="w-32 rounded-md border border-zinc-300 bg-white px-3 py-1.5 text-sm text-zinc-950 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-50" value="898">
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">18</span>
                                        </td>
                                        <td class="px-4 py-3">23.08.2026</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3">
                                            <p class="font-semibold">Абая, д. 10, кв. 7</p>
                                            <p class="text-xs text-zinc-500 dark:text-zinc-400">Ким Ольга</p>
                                        </td>
                                        <td class="px-4 py-3">100004</td>
                                        <td class="px-4 py-3">MTR-100004-A</td>
                                        <td class="px-4 py-3">640</td>
                                        <td class="px-4 py-3">
                                            <input inputmode="numeric" class="w-32 rounded-md border border-zinc-300 bg-white px-3 py-1.5 text-sm text-zinc-950 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-50" value="659">
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">19</span>
                                        </td>
                                        <td class="px-4 py-3">23.08.2026</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3">
                                            <p class="font-semibold">Абая, д. 10, кв. 7</p>
                                            <p class="text-xs text-zinc-500 dark:text-zinc-400">Ким Ольга — второй счётчик</p>
                                        </td>
                                        <td class="px-4 py-3">100004</td>
                                        <td class="px-4 py-3">MTR-100004-B</td>
                                        <td class="px-4 py-3">310</td>
                                        <td class="px-4 py-3">
                                            <input inputmode="numeric" placeholder="—" class="w-32 rounded-md border border-zinc-300 bg-white px-3 py-1.5 text-sm text-zinc-950 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-50" value="">
                                        </td>
                                        <td class="px-4 py-3 text-zinc-400 dark:text-zinc-500">-</td>
                                        <td class="px-4 py-3 text-zinc-400 dark:text-zinc-500">-</td>
                                    </tr>
                                    <tr class="bg-amber-50 dark:bg-amber-950/30">
                                        <td class="px-4 py-3">
                                            <p class="font-semibold">Абая, д. 10, кв. 9</p>
                                            <p class="text-xs text-zinc-500 dark:text-zinc-400">Сидоров Пётр</p>
                                        </td>
                                        <td class="px-4 py-3">100003</td>
                                        <td class="px-4 py-3">MTR-100003</td>
                                        <td class="px-4 py-3">500</td>
                                        <td class="px-4 py-3">
                                            <input inputmode="numeric" class="w-32 rounded-md border border-amber-400 bg-white px-3 py-1.5 text-sm text-zinc-950 dark:border-amber-500 dark:bg-zinc-900 dark:text-zinc-50" value="400">
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-950/60 dark:text-amber-200">-100</span>
                                        </td>
                                        <td class="px-4 py-3">23.08.2026</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <div>
                        <p class="text-sm font-medium text-teal-700 dark:text-teal-300">Телефон в поле</p>
                        <h3 class="mt-1 text-base font-semibold">Карточка на телефоне</h3>
                        <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                            До 640px строка превращается в карточку: адрес теряет метку колонки и становится самым заметным элементом, поле ввода вырастает и открывает цифровую клавиатуру.
                        </p>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <div class="mx-auto w-full max-w-sm rounded-xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-950">
                            <p class="text-base font-semibold text-zinc-950 dark:text-white">Абая, д. 2, кв. 15</p>
                            <p class="mt-0.5 text-sm text-zinc-500 dark:text-zinc-400">Иванов Иван</p>

                            <dl class="mt-3 grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Лицевой счёт</dt>
                                    <dd class="mt-0.5 font-medium">100001</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Счётчик</dt>
                                    <dd class="mt-0.5 font-medium">MTR-100001</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Предыдущее</dt>
                                    <dd class="mt-0.5 font-medium">1 204</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Расход</dt>
                                    <dd class="mt-0.5 font-medium text-zinc-400 dark:text-zinc-500">-</dd>
                                </div>
                            </dl>

                            <label class="mt-4 flex flex-col gap-2 text-sm font-medium">
                                Текущее показание
                                <input inputmode="numeric" class="h-12 rounded-lg border border-zinc-300 bg-white px-3 text-lg font-semibold text-zinc-950 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-50" value="1222">
                            </label>

                            <p class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">Сохраняется по уходу из поля или по Enter.</p>
                        </div>

                        <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                            <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Состояния поля ввода</p>
                            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="rounded-lg border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900">
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Пусто</p>
                                    <input inputmode="numeric" placeholder="—" class="mt-2 w-full rounded-md border border-zinc-300 bg-white px-3 py-1.5 text-sm dark:border-zinc-700 dark:bg-zinc-950" value="">
                                </div>
                                <div class="rounded-lg border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900">
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Сохраняется</p>
                                    <input inputmode="numeric" disabled class="mt-2 w-full cursor-not-allowed rounded-md border border-zinc-300 bg-zinc-100 px-3 py-1.5 text-sm text-zinc-400 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-500" value="898">
                                </div>
                                <div class="rounded-lg border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900">
                                    <p class="text-xs text-emerald-700 dark:text-emerald-300">Сохранено</p>
                                    <input inputmode="numeric" class="mt-2 w-full rounded-md border border-emerald-400 bg-white px-3 py-1.5 text-sm dark:border-emerald-500 dark:bg-zinc-950" value="898">
                                </div>
                                <div class="rounded-lg border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900">
                                    <p class="text-xs text-red-700 dark:text-red-300">Ошибка валидации</p>
                                    <input inputmode="numeric" class="mt-2 w-full rounded-md border border-red-400 bg-white px-3 py-1.5 text-sm dark:border-red-500 dark:bg-zinc-950" value="12.7">
                                    <p class="mt-1 text-xs text-red-700 dark:text-red-300">Показание должно быть целым числом.</p>
                                </div>
                                <div class="rounded-lg border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900">
                                    <p class="text-xs text-red-700 dark:text-red-300">Больше допустимого</p>
                                    <input inputmode="numeric" class="mt-2 w-full rounded-md border border-red-400 bg-white px-3 py-1.5 text-sm dark:border-red-500 dark:bg-zinc-950" value="100000">
                                    <p class="mt-1 text-xs text-red-700 dark:text-red-300">Показание не может быть больше 99999.</p>
                                </div>
                                <div class="rounded-lg border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900 sm:col-span-2">
                                    <p class="text-xs text-red-700 dark:text-red-300">Меньше предыдущего — у контроллера</p>
                                    <input inputmode="numeric" class="mt-2 w-full rounded-md border border-red-400 bg-white px-3 py-1.5 text-sm dark:border-red-500 dark:bg-zinc-950" value="14180">
                                    <p class="mt-1 text-xs text-red-700 dark:text-red-300">Показание не может быть меньше предыдущего (14320). Если счётчик перекрутился или заменён, показание вводит оператор.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <div>
                        <p class="text-sm font-medium text-teal-700 dark:text-teal-300">Проверка перед сохранением</p>
                        <h3 class="mt-1 text-base font-semibold">Подтверждение большого расхода</h3>
                        <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                            Окно показывается контролёру, когда расход строго больше тройного среднего за три непосредственно предшествующих месяца. Отмена возвращает к полю с тем же значением и явной меткой «не сохранено»; оператор сохраняет без этого шага.
                        </p>
                    </div>

                    <div class="mt-4 max-w-xl rounded-lg border border-primary-200 bg-primary-50 p-3 text-sm text-primary-800 dark:border-primary-400/30 dark:bg-primary-400/10 dark:text-primary-200">
                        <span class="font-semibold">Не сохранено:</span> контролёр отменил подтверждение. Поле с показанием 14 381 остаётся доступным для исправления.
                    </div>

                    <div class="mt-4 max-w-xl rounded-xl border border-zinc-200 bg-white shadow-xl dark:border-zinc-800 dark:bg-zinc-950">
                        <div class="border-b border-zinc-200 px-5 py-4 dark:border-zinc-800">
                            <p class="text-base font-semibold text-zinc-950 dark:text-white">Подтвердите большой расход</p>
                            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Проверьте цифры со счётчика перед сохранением.</p>
                        </div>

                        <dl class="grid grid-cols-1 gap-3 px-5 py-4 text-sm sm:grid-cols-3">
                            <div class="rounded-lg bg-zinc-50 p-3 dark:bg-zinc-900">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Показание</dt>
                                <dd class="mt-1 text-base font-semibold text-zinc-950 dark:text-white">14 381</dd>
                            </div>
                            <div class="rounded-lg bg-amber-50 p-3 dark:bg-amber-950/30">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-amber-700 dark:text-amber-300">Расход</dt>
                                <dd class="mt-1 text-base font-semibold text-amber-900 dark:text-amber-100">61</dd>
                            </div>
                            <div class="rounded-lg bg-zinc-50 p-3 dark:bg-zinc-900">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Средний расход</dt>
                                <dd class="mt-1 text-base font-semibold text-zinc-950 dark:text-white">20</dd>
                            </div>
                        </dl>

                        <p class="px-5 pb-4 text-sm text-zinc-600 dark:text-zinc-300">Расход 61 больше тройного среднего (60). Сохранить показание?</p>

                        <div class="flex flex-col-reverse gap-2 border-t border-zinc-200 px-5 py-4 sm:flex-row sm:justify-end dark:border-zinc-800">
                            <button type="button" class="h-10 rounded-lg border border-zinc-300 bg-white px-4 text-sm font-semibold text-zinc-700 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200">Вернуться к вводу</button>
                            <button type="button" class="h-10 rounded-lg bg-teal-600 px-4 text-sm font-semibold text-white">Подтвердить и сохранить</button>
                        </div>
                    </div>
                </div>

                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <div>
                        <p class="text-sm font-medium text-teal-700 dark:text-teal-300">Модальное окно строки</p>
                        <h3 class="mt-1 text-base font-semibold">Фото и примечание</h3>
                        <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                            Действие доступно на каждой строке, в том числе до ввода показания. Контролёр работает с телефона, поэтому камера и галерея разведены на две явные кнопки: системный диалог выбора файла на разных прошивках предлагает камеру по-разному, а «Сделать фото» открывает её всегда. На компьютере кнопок нет — там остаётся обычная область загрузки.
                        </p>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <div class="mx-auto w-full max-w-sm rounded-xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-950">
                            <p class="text-base font-semibold text-zinc-950 dark:text-white">Показание счётчика MTR-100004</p>
                            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                                Если показание снять не удалось, оставьте фото и примечание без него: счётчик останется в списке не снятых.
                            </p>

                            <label class="mt-4 flex flex-col gap-2 text-sm font-medium">
                                Дата снятия
                                <input class="rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900" value="05.09.2026">
                            </label>

                            <label class="mt-3 flex flex-col gap-2 text-sm font-medium">
                                Примечание
                                <textarea rows="2" class="rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">Счётчик заварен, доступа нет</textarea>
                            </label>

                            <p class="mt-4 text-sm font-medium">Фото счётчика</p>
                            <div class="mt-2 grid grid-cols-2 gap-2">
                                <span class="flex h-12 items-center justify-center rounded-lg bg-teal-600 px-3 text-sm font-semibold text-white">Сделать фото</span>
                                <span class="flex h-12 items-center justify-center rounded-lg border border-zinc-300 bg-white px-3 text-sm font-semibold text-zinc-950 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white">Из галереи</span>
                            </div>

                            <div class="mt-3 flex items-center gap-3 rounded-lg border border-zinc-200 p-2 dark:border-zinc-800">
                                <div class="h-12 w-12 shrink-0 rounded bg-zinc-200 dark:bg-zinc-800"></div>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium">meter-mtr-100004.jpg</p>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Сжато до 1920px · 412 КБ</p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                            <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Визит без показания</p>
                            <p class="mt-3 text-sm text-zinc-600 dark:text-zinc-300">
                                Сохранённые без показания фото и примечание не делают счётчик снятым. Строка остаётся в списке «Только не снятые», процент снятия не растёт, квитанция не выписывается, а закрытие месяца останавливается с ошибкой, в которой видна оставленная отметка.
                            </p>

                            <div class="mt-4 rounded-lg border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900">
                                <p class="text-sm font-semibold">Абая, д. 7, кв. 3</p>
                                <p class="mt-0.5 text-sm text-zinc-500 dark:text-zinc-400">Ким Ольга</p>
                                <dl class="mt-3 grid grid-cols-3 gap-3 text-sm">
                                    <div>
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Текущее</dt>
                                        <dd class="mt-0.5 font-medium text-zinc-400 dark:text-zinc-500">Не снято</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Расход</dt>
                                        <dd class="mt-0.5 font-medium text-zinc-400 dark:text-zinc-500">-</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Примечание</dt>
                                        <dd class="mt-0.5 font-medium">Счётчик заварен</dd>
                                    </div>
                                </dl>
                            </div>

                            <div class="mt-3 rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-900/60 dark:bg-red-950/30">
                                <p class="text-sm font-semibold text-red-800 dark:text-red-200">Ошибка закрытия месяца</p>
                                <p class="mt-1 text-sm text-red-700 dark:text-red-300">
                                    Нет показания счётчика MTR-100004 за период. Отметка контролёра: Счётчик заварен, доступа нет
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 border-b border-zinc-200 p-4 dark:border-zinc-800 lg:grid-cols-2">
                    <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 dark:border-amber-900/60 dark:bg-amber-950/30">
                        <p class="text-xs font-semibold uppercase tracking-wide text-amber-700 dark:text-amber-300">Предупреждение — у оператора</p>
                        <h3 class="mt-2 font-semibold text-amber-800 dark:text-amber-200">Расход отрицательный</h3>
                        <p class="mt-1 text-sm text-amber-700 dark:text-amber-300">
                            Счётчик MTR-100003: расход -100. Такое показание вводит только оператор: оно сохранено, строка подсвечена и попадает в «Проблемных», но закрыть месяц с отрицательным расходом нельзя, пока оператор не исправит значение. У контроллера то же показание не сохранится вовсе.
                        </p>
                    </div>

                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                        <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Доступ</p>
                        <ul class="mt-3 flex flex-col gap-2 text-sm text-zinc-600 dark:text-zinc-300">
                            <li><span class="font-medium text-zinc-950 dark:text-white">Контроллер</span> — видит только счётчики своей зоны ответственности, фильтр контроллеров ему не показывается. Показание меньше предыдущего он сохранить не может: поле остаётся красным с текстом «Показание не может быть меньше предыдущего (14320). Если счётчик перекрутился или заменён, показание вводит оператор.» Равное предыдущему допускается — нулевой расход в пустой квартире это норма.</li>
                            <li><span class="font-medium text-zinc-950 dark:text-white">Оператор</span> — видит все счётчики организации и может дополнительно отфильтровать список по контроллерам. Показание меньше предыдущего ему разрешено: только он может заменить счётчик и поправить начисление.</li>
                        </ul>

                        <p class="mt-3 text-xs text-zinc-500 dark:text-zinc-400">Одно и то же значение даёт разный исход: у контроллера — красная ошибка и несохранённое показание, у оператора — сохранённая строка с жёлтой подсветкой и предупреждением «Расход отрицательный».</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 p-4 md:grid-cols-3">
                    <div class="rounded-lg border border-dashed border-zinc-300 p-6 text-center dark:border-zinc-700">
                        <p class="text-sm font-semibold text-zinc-700 dark:text-zinc-200">Нет счётчиков по выбранному адресу</p>
                        <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">Снимите фильтры или выберите другую улицу.</p>
                    </div>

                    <div class="rounded-lg border border-zinc-200 p-6 dark:border-zinc-800">
                        <div class="h-3 w-1/2 animate-pulse rounded bg-zinc-200 dark:bg-zinc-800"></div>
                        <div class="mt-3 h-3 w-full animate-pulse rounded bg-zinc-200 dark:bg-zinc-800"></div>
                        <div class="mt-3 h-3 w-3/4 animate-pulse rounded bg-zinc-200 dark:bg-zinc-800"></div>
                        <p class="mt-4 text-xs text-zinc-500 dark:text-zinc-400">Загрузка списка счётчиков</p>
                    </div>

                    <div class="rounded-lg border border-red-200 bg-red-50 p-6 dark:border-red-900/60 dark:bg-red-950/30">
                        <p class="text-sm font-semibold text-red-800 dark:text-red-200">Не удалось сохранить показание</p>
                        <p class="mt-2 text-sm text-red-700 dark:text-red-300">
                            Закрытый расчётный месяц нельзя изменять. Уведомление не исчезает само, чтобы контролёр не принял потерянное значение за сохранённое.
                        </p>
                    </div>
                </div>

                <div class="border-t border-zinc-200 p-4 dark:border-zinc-800">
                    <div class="rounded-lg border border-dashed border-zinc-300 p-6 text-center dark:border-zinc-700">
                        <p class="text-sm font-semibold text-zinc-700 dark:text-zinc-200">Расчётный месяц не открыт</p>
                        <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                            Откройте расчётный месяц в разделе «Расчётные месяцы», чтобы вводить оплаты, показания, корректировки и закрывать месяц. Список счётчиков остаётся виден, но сохранить показание нельзя.
                        </p>
                    </div>
                </div>
            </section>

            @php
                $paymentDeskKbd = 'inline-flex items-center rounded-md border border-b-2 border-zinc-300 bg-white px-1.5 font-mono text-[11px] leading-4 font-semibold whitespace-nowrap text-zinc-700 dark:border-white/25 dark:bg-white/10 dark:text-zinc-100';
                $paymentDeskKbdOnPrimary = 'inline-flex items-center rounded-md border border-b-2 border-current/40 bg-current/10 px-1.5 font-mono text-[11px] leading-4 font-semibold whitespace-nowrap';
            @endphp

            <section class="overflow-hidden rounded-lg border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-col gap-4 border-b border-zinc-200 p-4 dark:border-zinc-800 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Payment desk / рабочее место кассира</p>
                        <h2 class="text-base font-semibold">Приём оплат</h2>
                        <p class="mt-2 max-w-2xl text-sm text-zinc-500 dark:text-zinc-400">
                            Один абонент за раз, как очередь у окна. Оператор находит абонента одним поиском и принимает оплату кнопкой «Оплатить» прямо из строки результата — в модалке с карточкой абонента и долгом. Поиск и список остаются на месте, после сохранения курсор снова в поле поиска, а текст в нём выделен. Всё делается с клавиатуры: счёт, Enter, сумма, Enter.
                        </p>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">
                            Расчётный месяц: 08.2026 — открыт
                        </span>
                        <button type="button" aria-expanded="true" aria-controls="preview-payment-desk-hotkeys" class="inline-flex items-center gap-2 rounded-md border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-900">
                            Горячие клавиши
                            <kbd class="{{ $paymentDeskKbd }}">F1</kbd>
                        </button>
                    </div>
                </div>

                <section id="preview-payment-desk-hotkeys" aria-labelledby="preview-payment-desk-hotkeys-heading" class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <div class="flex items-baseline justify-between gap-3">
                        <h3 id="preview-payment-desk-hotkeys-heading" class="text-base font-semibold">Горячие клавиши</h3>
                        <button type="button" class="text-sm font-medium text-zinc-600 hover:text-zinc-950 dark:text-zinc-300 dark:hover:text-white">Скрыть</button>
                    </div>
                    <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">Открывается клавишей F1 из любого места страницы или кнопкой в шапке. Обычная секция с заголовком; клавиши — чипы &lt;kbd&gt;.</p>

                    <div class="mt-4 grid gap-6 md:grid-cols-2">
                        <div>
                            <h4 class="text-sm font-semibold">В поиске</h4>
                            <dl class="mt-3 flex flex-col gap-2 text-sm">
                                <div class="flex items-baseline gap-3"><dt class="w-32 shrink-0"><kbd class="{{ $paymentDeskKbd }}">↓</kbd> <kbd class="{{ $paymentDeskKbd }}">↑</kbd></dt><dd class="text-zinc-700 dark:text-zinc-300">следующий, предыдущий абонент</dd></div>
                                <div class="flex items-baseline gap-3"><dt class="w-32 shrink-0"><kbd class="{{ $paymentDeskKbd }}">Enter</kbd></dt><dd class="text-zinc-700 dark:text-zinc-300">оплатить выделенного абонента; у абонента без долга приём не открывается</dd></div>
                                <div class="flex items-baseline gap-3"><dt class="w-32 shrink-0"><kbd class="{{ $paymentDeskKbd }}">Esc</kbd></dt><dd class="text-zinc-700 dark:text-zinc-300">очистить поиск</dd></div>
                                <div class="flex items-baseline gap-3"><dt class="w-32 shrink-0"><kbd class="{{ $paymentDeskKbd }}">⌫</kbd></dt><dd class="text-zinc-700 dark:text-zinc-300">после оплаты счёт выделен целиком — одно нажатие стирает весь поиск</dd></div>
                                <div class="flex items-baseline gap-3"><dt class="w-32 shrink-0"><kbd class="{{ $paymentDeskKbd }}">F1</kbd></dt><dd class="text-zinc-700 dark:text-zinc-300">показать, скрыть эту справку</dd></div>
                            </dl>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold">В окне приёма</h4>
                            <dl class="mt-3 flex flex-col gap-2 text-sm">
                                <div class="flex items-baseline gap-3"><dt class="w-32 shrink-0"><kbd class="{{ $paymentDeskKbd }}">Enter</kbd></dt><dd class="text-zinc-700 dark:text-zinc-300">пустая сумма — подставить весь долг, иначе принять оплату</dd></div>
                                <div class="flex items-baseline gap-3"><dt class="w-32 shrink-0"><kbd class="{{ $paymentDeskKbd }}">F4</kbd></dt><dd class="text-zinc-700 dark:text-zinc-300">вся сумма долга</dd></div>
                                <div class="flex items-baseline gap-3"><dt class="w-32 shrink-0"><kbd class="{{ $paymentDeskKbd }}">Tab</kbd> <kbd class="{{ $paymentDeskKbd }}">Shift</kbd> <kbd class="{{ $paymentDeskKbd }}">Tab</kbd></dt><dd class="text-zinc-700 dark:text-zinc-300">сумма, дата, примечание</dd></div>
                                <div class="flex items-baseline gap-3"><dt class="w-32 shrink-0"><kbd class="{{ $paymentDeskKbd }}">Ctrl</kbd> <kbd class="{{ $paymentDeskKbd }}">Enter</kbd></dt><dd class="text-zinc-700 dark:text-zinc-300">принять из примечания, на Mac — <kbd class="{{ $paymentDeskKbd }}">⌘</kbd> <kbd class="{{ $paymentDeskKbd }}">Enter</kbd>; просто Enter переносит строку</dd></div>
                                <div class="flex items-baseline gap-3"><dt class="w-32 shrink-0"><kbd class="{{ $paymentDeskKbd }}">Esc</kbd></dt><dd class="text-zinc-700 dark:text-zinc-300">отмена, курсор снова в поиске</dd></div>
                            </dl>
                        </div>
                    </div>
                </section>

                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <div>
                        <p class="text-sm font-medium text-teal-700 dark:text-teal-300">Шаг 1</p>
                        <h3 class="mt-1 text-base font-semibold">Поиск абонента</h3>
                        <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                            Одно поле: лицевой счёт, фамилия или телефон. Поиск начинается с двух символов, показывает не больше десяти абонентов, точное совпадение лицевого счёта поднимается наверх. Строки не кликабельны: у абонента с долгом справа от состояния — кнопка «Оплатить», у абонента без долга или с переплатой — только состояние. Без открытого расчётного месяца кнопки нет ни у кого. Стрелки ↓ ↑ двигают выделение по строкам без запросов к серверу: по умолчанию и после каждого нового текста поиска выделена первая строка. Выделенная строка — светлый фон, рамка цветом primary, шеврон слева и чип Enter на её «Оплатить»; Enter нажимает эту кнопку.
                        </p>
                    </div>

                    <div class="mt-4 max-w-3xl">
                        <input type="search" aria-label="Поиск абонента" placeholder="Лицевой счёт, фамилия или телефон" value="Иванов" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-base text-zinc-950 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-50">

                        <p class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-zinc-600 dark:text-zinc-400">
                            <span><kbd class="{{ $paymentDeskKbd }}">↓</kbd> <kbd class="{{ $paymentDeskKbd }}">↑</kbd> выбрать</span>
                            <span><kbd class="{{ $paymentDeskKbd }}">Enter</kbd> оплатить</span>
                            <span><kbd class="{{ $paymentDeskKbd }}">⌫</kbd> стереть выделенный счёт</span>
                            <span><kbd class="{{ $paymentDeskKbd }}">Esc</kbd> очистить</span>
                            <span><kbd class="{{ $paymentDeskKbd }}">F1</kbd> все клавиши</span>
                        </p>

                        <ul class="mt-3 divide-y divide-zinc-200 overflow-hidden rounded-xl border border-zinc-200 dark:divide-zinc-800 dark:border-zinc-800">
                            <li aria-current="true" class="flex flex-col gap-3 bg-amber-50 px-4 py-3 ring-2 ring-teal-700 ring-inset sm:flex-row sm:items-center sm:justify-between dark:bg-teal-400/10 dark:ring-teal-400">
                                <div class="flex min-w-0 items-center gap-2">
                                    <svg class="size-4 shrink-0 text-teal-700 dark:text-teal-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="m9 6 6 6-6 6"></path></svg>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold">100001 — Иванов Иван</p>
                                        <p class="text-xs text-zinc-500 dark:text-zinc-400">Абая, д. 2, кв. 15 · +7 701 000 11 22</p>
                                    </div>
                                </div>
                                <div class="flex shrink-0 flex-wrap items-center gap-3">
                                    <span class="inline-flex items-center rounded-full bg-rose-100 px-2 py-0.5 text-xs font-medium text-rose-800 dark:bg-rose-950/60 dark:text-rose-200">Долг 1 800,00 ₸</span>
                                    <button type="button" class="inline-flex items-center gap-1.5 rounded-md bg-teal-700 px-3 py-2 text-sm font-medium text-white transition hover:bg-teal-800 dark:bg-teal-500 dark:text-zinc-950 dark:hover:bg-teal-400">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2"></circle></svg>
                                        Оплатить
                                        <kbd class="{{ $paymentDeskKbdOnPrimary }}">Enter</kbd>
                                    </button>
                                </div>
                            </li>
                            <li class="flex flex-col gap-3 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0 pl-6">
                                    <p class="text-sm font-semibold">100017 — Иванова Мария</p>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Гоголя, д. 8, кв. 3</p>
                                </div>
                                <div class="flex shrink-0 flex-wrap items-center gap-3">
                                    <span class="inline-flex items-center rounded-full bg-sky-100 px-2 py-0.5 text-xs font-medium text-sky-800 dark:bg-sky-950/60 dark:text-sky-200">Переплата 500,00 ₸</span>
                                </div>
                            </li>
                            <li class="flex flex-col gap-3 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0 pl-6">
                                    <p class="text-sm font-semibold">100042 — Иванов Пётр</p>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Абая, д. 10, кв. 4</p>
                                </div>
                                <div class="flex shrink-0 flex-wrap items-center gap-3">
                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">Долга нет</span>
                                </div>
                            </li>
                        </ul>

                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <p class="rounded-lg border border-dashed border-zinc-300 p-3 text-sm text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">Введите минимум 2 символа: лицевой счёт, фамилию или телефон.</p>
                            <p class="rounded-lg border border-dashed border-zinc-300 p-3 text-sm text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">Ничего не найдено. Проверьте лицевой счёт или попробуйте фамилию.</p>
                            <p class="rounded-lg border border-dashed border-zinc-300 p-3 text-sm text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">Расчётный месяц не открыт: приём оплат недоступен. В строке клавиш: <kbd class="{{ $paymentDeskKbd }}">Enter</kbd> не принимает оплату: расчётный месяц не открыт.</p>
                        </div>

                        <div class="mt-4">
                            <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Enter на абоненте без долга или с переплатой — приём не открывается, под поиском подсказка:</p>
                            <p class="mt-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-900 dark:border-amber-400/30 dark:bg-amber-400/10 dark:text-amber-200">100042 — долга нет, приём оплаты не требуется.</p>
                        </div>

                        <div class="mt-4">
                            <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">После приёма оплаты: курсор в поиске, текст выделен целиком, подсказка исчезает при первом нажатии в поиске.</p>
                            <div class="mt-2 flex w-full items-center rounded-lg border border-teal-600 bg-white px-3 py-2 text-base text-zinc-950 ring-1 ring-teal-600 dark:bg-zinc-900 dark:text-zinc-50">
                                <span class="bg-amber-300 text-zinc-950">100001</span><span aria-hidden="true" class="ml-px h-5 w-px bg-zinc-950 dark:bg-zinc-50"></span>
                            </div>
                            <p aria-live="polite" class="mt-3 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-800 dark:border-emerald-400/30 dark:bg-emerald-400/10 dark:text-emerald-200">
                                <span class="font-semibold">Счёт 100001</span>
                                выделен целиком: <kbd class="{{ $paymentDeskKbd }}">⌫</kbd> стирает всё одним нажатием, или просто набирайте следующий счёт поверх.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <div>
                        <p class="text-sm font-medium text-teal-700 dark:text-teal-300">Шаг 2</p>
                        <h3 class="mt-1 text-base font-semibold">Модалка приёма оплаты</h3>
                        <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                            Открывается кнопкой «Оплатить» поверх поиска; поиск и список под ней не сбрасываются. Долг считается тем же движком, что и оборотно-сальдовая ведомость. Плитка «Корректировки» появляется, только когда корректировки не нулевые. Поле суммы всегда пустое: оператор вводит фактически принятую сумму, а весь долг подставляет кнопкой «Вся сумма», клавишей F4 или Enter на пустой сумме — оплата всего долга это Enter Enter. Enter в сумме и дате принимает оплату, в примечании Enter переносит строку, а Ctrl+Enter принимает. Способа оплаты в окне нет: ручная оплата всегда наличные, Kaspi приходит только через интеграцию. Дата — обычное поле браузера, чтобы Enter не раскрывал в ней календарь. После «Принять оплату» или «Отмена» модалка закрывается, курсор возвращается в поиск; при ошибке модалка остаётся открытой с введённой суммой.
                        </p>
                    </div>

                    <div class="mt-4 rounded-2xl bg-zinc-950/50 p-4 sm:p-8 dark:bg-black/60">
                        <div role="dialog" aria-label="Приём оплаты" class="mx-auto max-w-2xl overflow-hidden rounded-xl bg-white shadow-xl dark:bg-zinc-900 dark:ring-1 dark:ring-white/10">
                            <div class="flex items-start justify-between gap-4 border-b border-zinc-200 px-5 py-4 dark:border-zinc-800">
                                <div class="min-w-0">
                                    <p class="text-base font-semibold">100001 — Иванов Иван</p>
                                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Абая, д. 2, кв. 15</p>
                                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Расчётный месяц: 08.2026</p>
                                </div>
                                <span aria-hidden="true" class="text-zinc-400">✕</span>
                            </div>

                            <div class="flex flex-col gap-4 px-5 py-4">
                                <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-800">
                                    <div class="flex items-center justify-between gap-3 border-b border-zinc-200 bg-zinc-50 px-4 py-2 dark:border-zinc-800 dark:bg-zinc-950">
                                        <p class="text-xs font-semibold text-zinc-600 dark:text-zinc-300">Карточка абонента</p>
                                        <span class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-950/60 dark:text-amber-200">Абонент не активен</span>
                                    </div>
                                    <dl class="grid grid-cols-1 gap-px bg-zinc-100 sm:grid-cols-2 dark:bg-zinc-800">
                                        <div class="bg-white px-4 py-2 dark:bg-zinc-900">
                                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Телефон</dt>
                                            <dd class="mt-0.5 text-sm font-medium">+7 701 000 11 22</dd>
                                        </div>
                                        <div class="bg-white px-4 py-2 dark:bg-zinc-900">
                                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Проживающих</dt>
                                            <dd class="mt-0.5 text-sm font-medium">4</dd>
                                        </div>
                                        <div class="bg-white px-4 py-2 dark:bg-zinc-900">
                                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Услуги</dt>
                                            <dd class="mt-0.5 text-sm font-medium">Холодная вода</dd>
                                        </div>
                                        <div class="bg-white px-4 py-2 dark:bg-zinc-900">
                                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Последняя оплата</dt>
                                            <dd class="mt-0.5 text-sm font-medium">12.07.2026 — 2 700,00 ₸</dd>
                                        </div>
                                    </dl>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-800 dark:bg-zinc-950">
                                        <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Сальдо на начало</p>
                                        <p class="mt-1 text-sm font-semibold">0,00 ₸</p>
                                    </div>
                                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-800 dark:bg-zinc-950">
                                        <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Начислено</p>
                                        <p class="mt-1 text-sm font-semibold">3 000,00 ₸</p>
                                    </div>
                                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-800 dark:bg-zinc-950">
                                        <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Оплачено</p>
                                        <p class="mt-1 text-sm font-semibold">1 400,00 ₸</p>
                                    </div>
                                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-800 dark:bg-zinc-950">
                                        <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Корректировки</p>
                                        <p class="mt-1 text-sm font-semibold">200,00 ₸</p>
                                    </div>
                                    <div class="col-span-2 rounded-lg border border-rose-200 bg-rose-50 p-3 dark:border-rose-900/60 dark:bg-rose-950/30">
                                        <p class="text-xs font-medium text-rose-700 dark:text-rose-300">К оплате</p>
                                        <p class="mt-1 text-lg font-semibold text-rose-700 dark:text-rose-300">1 800,00 ₸</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label class="text-sm font-medium">Сумма<span class="text-rose-600 dark:text-rose-400">*</span></label>
                                        <div class="mt-1 flex items-stretch overflow-hidden rounded-md border border-zinc-300 bg-white dark:border-zinc-700 dark:bg-zinc-900">
                                            <input inputmode="decimal" placeholder="0,00" class="w-full bg-transparent px-3 py-2 text-base text-zinc-950 outline-none dark:text-zinc-50" value="">
                                            <button type="button" class="inline-flex shrink-0 items-center gap-1.5 border-l border-zinc-300 px-3 text-xs font-medium whitespace-nowrap text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800">Вся сумма <kbd class="{{ $paymentDeskKbd }}">F4</kbd></button>
                                        </div>
                                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Пустая сумма и <kbd class="{{ $paymentDeskKbd }}">Enter</kbd> — подставить весь долг. <kbd class="{{ $paymentDeskKbd }}">Enter</kbd> с суммой — принять оплату.</p>
                                        <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">Поле «Сумма» обязательно.</p>
                                    </div>
                                    <div>
                                        <label class="text-sm font-medium">Дата оплаты</label>
                                        <div class="mt-1 rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">24.08.2026</div>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="text-sm font-medium">Примечание</label>
                                        <div class="mt-1 rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-400">Необязательно. Ctrl+Enter — принять оплату</div>
                                    </div>
                                </div>

                                <p class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-zinc-600 dark:text-zinc-300">
                                    <span><kbd class="{{ $paymentDeskKbd }}">Enter</kbd> принять</span>
                                    <span><kbd class="{{ $paymentDeskKbd }}">F4</kbd> вся сумма</span>
                                    <span><kbd class="{{ $paymentDeskKbd }}">Esc</kbd> отмена</span>
                                    <span><kbd class="{{ $paymentDeskKbd }}">Tab</kbd> поля</span>
                                    <span><kbd class="{{ $paymentDeskKbd }}">Ctrl</kbd> <kbd class="{{ $paymentDeskKbd }}">Enter</kbd> принять из примечания</span>
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 border-t border-zinc-200 px-5 py-4 dark:border-zinc-800">
                                <button class="inline-flex items-center gap-2 rounded-md bg-teal-700 px-3 py-2 text-sm font-medium text-white transition hover:bg-teal-800 dark:bg-teal-500 dark:text-zinc-950 dark:hover:bg-teal-400">Принять оплату <kbd class="{{ $paymentDeskKbdOnPrimary }}">Enter</kbd></button>
                                <button class="rounded-md border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-900">Отмена</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <div>
                        <p class="text-sm font-medium text-teal-700 dark:text-teal-300">Шаг 3</p>
                        <h3 class="mt-1 text-base font-semibold">Лента за сегодня</h3>
                        <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                            Все оплаты организации за сегодня, свежие сверху. Ручную оплату можно исправить или удалить, пока расчётный месяц редактируем; исправление способ не меняет. Оплату из Kaspi править и удалять нельзя: в «Принял» у неё Kaspi, под способом — номер Kaspi. Старая ручная оплата Kaspi подписана «внесена вручную».
                        </p>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                            <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Оплат за сегодня</p>
                            <p class="mt-1 text-lg font-semibold">14</p>
                        </div>
                        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                            <p class="text-xs font-medium text-emerald-700 dark:text-emerald-300">Принято за сегодня</p>
                            <p class="mt-1 text-lg font-semibold text-emerald-700 dark:text-emerald-300">62 400,00 ₸</p>
                        </div>
                    </div>

                    <div class="mt-4 overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-800">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[52rem] text-left text-sm">
                                <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                                    <tr>
                                        <th class="px-4 py-2 font-medium">Время</th>
                                        <th class="px-4 py-2 font-medium">Лицевой счёт</th>
                                        <th class="px-4 py-2 font-medium">Абонент</th>
                                        <th class="px-4 py-2 font-medium">Сумма</th>
                                        <th class="px-4 py-2 font-medium">Способ</th>
                                        <th class="px-4 py-2 font-medium">Принял</th>
                                        <th class="px-4 py-2 font-medium">Действия</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                    <tr>
                                        <td class="px-4 py-3">14:22</td>
                                        <td class="px-4 py-3">100001</td>
                                        <td class="px-4 py-3">Иванов Иван</td>
                                        <td class="px-4 py-3 font-semibold">1 800,00 ₸</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">Наличные</span>
                                        </td>
                                        <td class="px-4 py-3">Петрова А.</td>
                                        <td class="px-4 py-3">
                                            <span class="text-xs text-teal-700 dark:text-teal-300">Исправить · Удалить</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3">14:05</td>
                                        <td class="px-4 py-3">100017</td>
                                        <td class="px-4 py-3">Иванова Мария</td>
                                        <td class="px-4 py-3 font-semibold">2 000,00 ₸</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2 py-0.5 text-xs font-medium text-rose-800 dark:bg-rose-950/60 dark:text-rose-200">Kaspi</span>
                                            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">№ Kaspi 48213377190</p>
                                        </td>
                                        <td class="px-4 py-3">Kaspi</td>
                                        <td class="px-4 py-3 text-xs text-zinc-400 dark:text-zinc-500">🔒 Оплата из Kaspi, правка недоступна</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3">13:40</td>
                                        <td class="px-4 py-3">100042</td>
                                        <td class="px-4 py-3">Ахметова Дана</td>
                                        <td class="px-4 py-3 font-semibold">900,00 ₸</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2 py-0.5 text-xs font-medium text-rose-800 dark:bg-rose-950/60 dark:text-rose-200">Kaspi</span>
                                            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">внесена вручную</p>
                                        </td>
                                        <td class="px-4 py-3">Петрова А.</td>
                                        <td class="px-4 py-3">
                                            <span class="text-xs text-teal-700 dark:text-teal-300">Исправить · Удалить</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 p-4 md:grid-cols-3">
                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-6 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <p class="text-sm font-semibold text-emerald-800 dark:text-emerald-200">Оплата принята</p>
                        <p class="mt-2 text-sm text-emerald-700 dark:text-emerald-300">100001 — 1 800,00 ₸. Долга нет.</p>
                    </div>

                    <div class="rounded-lg border border-dashed border-zinc-300 p-6 text-center dark:border-zinc-700">
                        <p class="text-sm font-semibold text-zinc-700 dark:text-zinc-200">Сегодня оплат ещё не было</p>
                        <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">Принятые оплаты появятся здесь сразу после сохранения.</p>
                    </div>

                    <div class="rounded-lg border border-red-200 bg-red-50 p-6 dark:border-red-900/60 dark:bg-red-950/30">
                        <p class="text-sm font-semibold text-red-800 dark:text-red-200">Оплата не принята</p>
                        <p class="mt-2 text-sm text-red-700 dark:text-red-300">
                            Нет открытого расчётного месяца. Уведомление не исчезает само, чтобы принятую оплату не посчитали проведённой.
                        </p>
                    </div>
                </div>
            </section>

            <section id="preview-client-payments" class="overflow-hidden rounded-lg border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <p class="text-sm font-medium text-teal-700 dark:text-teal-300">Учёт / Абоненты / 100417</p>
                    <h2 class="mt-1 text-base font-semibold">Оплаты абонента</h2>
                    <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                        Та же таблица в карточке абонента и в разделе «Оплаты». Оплату из Kaspi нельзя изменить и удалить нигде, включая массовое удаление: под способом — номер Kaspi, действий нет. Старая ручная оплата Kaspi подписана «внесена вручную». В форме ручной оплаты способа нет: она всегда наличные.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 p-4 xl:grid-cols-[1fr_22rem]">
                    <div class="overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-800">
                        <div class="flex items-center justify-between gap-3 border-b border-zinc-200 bg-zinc-50 px-4 py-2 dark:border-zinc-800 dark:bg-zinc-950">
                            <p class="text-sm font-semibold">Оплаты</p>
                            <span class="rounded-md bg-teal-700 px-3 py-1.5 text-xs font-medium text-white dark:bg-teal-500 dark:text-zinc-950">Добавить оплату</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[40rem] text-left text-sm">
                                <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                                    <tr>
                                        <th class="px-4 py-2 font-medium"><span class="sr-only">Выбрать</span></th>
                                        <th class="px-4 py-2 font-medium">Период</th>
                                        <th class="px-4 py-2 font-medium">Сумма</th>
                                        <th class="px-4 py-2 font-medium">Способ</th>
                                        <th class="px-4 py-2 font-medium">Дата оплаты</th>
                                        <th class="px-4 py-2 font-medium">Действия</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                    <tr>
                                        <td class="px-4 py-3"><input type="checkbox" checked class="rounded border-zinc-300 dark:border-zinc-600" aria-label="Выбрать"></td>
                                        <td class="px-4 py-3">11.2026</td>
                                        <td class="px-4 py-3 font-semibold">4 250,00 ₸</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2 py-0.5 text-xs font-medium text-rose-800 dark:bg-rose-950/60 dark:text-rose-200">Kaspi</span>
                                            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">№ Kaspi 48213377190</p>
                                        </td>
                                        <td class="px-4 py-3">24.11.2026</td>
                                        <td class="px-4 py-3 text-xs text-zinc-400 dark:text-zinc-500">🔒 из Kaspi</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3"><input type="checkbox" checked class="rounded border-zinc-300 dark:border-zinc-600" aria-label="Выбрать"></td>
                                        <td class="px-4 py-3">11.2026</td>
                                        <td class="px-4 py-3 font-semibold">1 600,00 ₸</td>
                                        <td class="px-4 py-3"><span class="inline-flex items-center rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">Наличные</span></td>
                                        <td class="px-4 py-3">06.11.2026</td>
                                        <td class="px-4 py-3"><span class="text-xs text-teal-700 dark:text-teal-300">Изменить · Удалить</span></td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3"><input type="checkbox" class="rounded border-zinc-300 dark:border-zinc-600" aria-label="Выбрать"></td>
                                        <td class="px-4 py-3">09.2026</td>
                                        <td class="px-4 py-3 font-semibold">4 780,00 ₸</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2 py-0.5 text-xs font-medium text-rose-800 dark:bg-rose-950/60 dark:text-rose-200">Kaspi</span>
                                            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">внесена вручную</p>
                                        </td>
                                        <td class="px-4 py-3">18.09.2026</td>
                                        <td class="px-4 py-3 text-xs text-zinc-400 dark:text-zinc-500">месяц закрыт</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="border-t border-red-200 bg-red-50 px-4 py-3 dark:border-red-900/60 dark:bg-red-950/30">
                            <p class="text-sm font-semibold text-red-800 dark:text-red-200">Оплаты не удалены</p>
                            <p class="mt-1 text-sm text-red-700 dark:text-red-300">В выборке оплат из Kaspi: 1. Оплату из интеграции нельзя удалить, поэтому не удалена ни одна оплата. Снимите такие оплаты с выборки; ошибку в них исправляют корректировкой сальдо.</p>
                        </div>
                    </div>

                    <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">
                        <p class="text-sm font-semibold">Добавить оплату</p>
                        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-1">
                            <div>
                                <label class="text-sm font-medium">Сумма<span class="text-rose-600 dark:text-rose-400">*</span></label>
                                <div class="mt-1 rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">1 600,00</div>
                            </div>
                            <div>
                                <label class="text-sm font-medium">Дата оплаты</label>
                                <div class="mt-1 rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">24.11.2026</div>
                            </div>
                            <div class="sm:col-span-2 xl:col-span-1">
                                <label class="text-sm font-medium">Примечание</label>
                                <div class="mt-1 rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-400">Необязательно</div>
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-zinc-500 dark:text-zinc-400">Способа оплаты в форме нет: ручная оплата сохраняется наличными, что бы ни прислал браузер.</p>

                        <div class="mt-5 border-t border-zinc-200 pt-4 dark:border-zinc-800">
                            <p class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Учёт / Оплаты / Создать</p>
                            <p class="mt-1 text-sm font-semibold">Раздел «Оплаты»: новая оплата</p>
                            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-1">
                                <div class="sm:col-span-2 xl:col-span-1">
                                    <label class="text-sm font-medium">Абонент<span class="text-rose-600 dark:text-rose-400">*</span></label>
                                    <div class="mt-1 flex items-center justify-between rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-400">
                                        <span>Выберите абонента — лицевой счёт или ФИО</span>
                                        <span aria-hidden="true">▾</span>
                                    </div>
                                    <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">Поле «Абонент» обязательно.</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium">Сумма<span class="text-rose-600 dark:text-rose-400">*</span></label>
                                    <div class="mt-1 rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">1 600,00</div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium">Дата оплаты</label>
                                    <div class="mt-1 rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">24.11.2026</div>
                                </div>
                                <div class="sm:col-span-2 xl:col-span-1">
                                    <label class="text-sm font-medium">Примечание</label>
                                    <div class="mt-1 rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-400">Необязательно</div>
                                </div>
                            </div>
                            <p class="mt-3 text-xs text-zinc-500 dark:text-zinc-400">Та же форма без способа оплаты, но с выбором абонента; пока абонент не выбран, оплата не сохраняется.</p>
                            <div class="mt-3 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700 dark:border-red-900/60 dark:bg-red-950/30 dark:text-red-300">Расчётный месяц закрывается: оплату можно будет внести после закрытия, в следующий месяц.</div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="overflow-hidden rounded-lg border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-col gap-4 border-b border-zinc-200 p-4 dark:border-zinc-800 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Reports / XLSX export</p>
                        <h2 class="text-base font-semibold">Отчёты учёта</h2>
                        <p class="mt-2 max-w-2xl text-sm text-zinc-500 dark:text-zinc-400">
                            Список отчётов показывает показания, оплаты, неоплаченные квитанции, установку/замену счётчиков, долги, потребления, новые лицевые счета и оборотно-сальдовую ведомость. На странице отчёта доступны возврат к списку и скачивание Excel-файла.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button class="rounded-md border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-950">
                            Все отчёты
                        </button>
                        <button class="rounded-md bg-emerald-700 px-3 py-2 text-sm font-medium text-white transition hover:bg-emerald-800 dark:bg-emerald-500 dark:text-zinc-950 dark:hover:bg-emerald-400">
                            Скачать Excel
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 border-b border-zinc-200 p-4 dark:border-zinc-800 md:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                        <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Отчёт</p>
                        <h3 class="mt-2 font-semibold">Ведомость снятия показаний</h3>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Форма обхода по активным счётчикам.</p>
                    </div>

                    <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 dark:border-amber-900/60 dark:bg-amber-950/30">
                        <p class="text-xs font-semibold uppercase tracking-wide text-amber-700 dark:text-amber-300">Новый отчёт</p>
                        <h3 class="mt-2 font-semibold">Список не снятых показаний</h3>
                        <p class="mt-1 text-sm text-amber-800/80 dark:text-amber-200/80">Счётчики без показания за текущий расчётный месяц.</p>
                    </div>

                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700 dark:text-emerald-300">Новый отчёт</p>
                        <h3 class="mt-2 font-semibold">Процент снятия по контроллерам</h3>
                        <p class="mt-1 text-sm text-emerald-800/80 dark:text-emerald-200/80">Снято, не снято и процент по зонам ответственности.</p>
                    </div>

                    <div class="rounded-lg border border-sky-200 bg-sky-50 p-4 dark:border-sky-900/60 dark:bg-sky-950/30">
                        <p class="text-xs font-semibold uppercase tracking-wide text-sky-700 dark:text-sky-300">Новый отчёт</p>
                        <h3 class="mt-2 font-semibold">Новые лицевые счета</h3>
                        <p class="mt-1 text-sm text-sky-800/80 dark:text-sky-200/80">Абоненты, созданные в текущем расчётном месяце.</p>
                    </div>

                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-900/60 dark:bg-blue-950/30">
                        <p class="text-xs font-semibold uppercase tracking-wide text-blue-700 dark:text-blue-300">Новый отчёт</p>
                        <h3 class="mt-2 font-semibold">Отчёт по оплатам</h3>
                        <p class="mt-1 text-sm text-blue-800/80 dark:text-blue-200/80">Оплаты за текущий расчётный месяц.</p>
                    </div>

                    <div class="rounded-lg border border-rose-200 bg-rose-50 p-4 dark:border-rose-900/60 dark:bg-rose-950/30">
                        <p class="text-xs font-semibold uppercase tracking-wide text-rose-700 dark:text-rose-300">Новый отчёт</p>
                        <h3 class="mt-2 font-semibold">Отчёт по неоплаченным</h3>
                        <p class="mt-1 text-sm text-rose-800/80 dark:text-rose-200/80">Квитанции, где начислено больше оплаченного.</p>
                    </div>

                    <div class="rounded-lg border border-cyan-200 bg-cyan-50 p-4 dark:border-cyan-900/60 dark:bg-cyan-950/30">
                        <p class="text-xs font-semibold uppercase tracking-wide text-cyan-700 dark:text-cyan-300">Новый отчёт</p>
                        <h3 class="mt-2 font-semibold">Замена/установка счётчика</h3>
                        <p class="mt-1 text-sm text-cyan-800/80 dark:text-cyan-200/80">Установленные и снятые счётчики периода.</p>
                    </div>

                    <div class="rounded-lg border border-orange-200 bg-orange-50 p-4 dark:border-orange-900/60 dark:bg-orange-950/30">
                        <p class="text-xs font-semibold uppercase tracking-wide text-orange-700 dark:text-orange-300">Новый отчёт</p>
                        <h3 class="mt-2 font-semibold">Отчёт по долгам</h3>
                        <p class="mt-1 text-sm text-orange-800/80 dark:text-orange-200/80">Положительное конечное сальдо по квитанциям.</p>
                    </div>

                    <div class="rounded-lg border border-lime-200 bg-lime-50 p-4 dark:border-lime-900/60 dark:bg-lime-950/30">
                        <p class="text-xs font-semibold uppercase tracking-wide text-lime-700 dark:text-lime-300">Новый отчёт</p>
                        <h3 class="mt-2 font-semibold">Отчёт по потреблениям</h3>
                        <p class="mt-1 text-sm text-lime-800/80 dark:text-lime-200/80">Потребление по показаниям счётчиков.</p>
                    </div>

                    <div class="rounded-lg border border-violet-200 bg-violet-50 p-4 dark:border-violet-900/60 dark:bg-violet-950/30">
                        <p class="text-xs font-semibold uppercase tracking-wide text-violet-700 dark:text-violet-300">Новый отчёт</p>
                        <h3 class="mt-2 font-semibold">Оборотно-сальдовая ведомость</h3>
                        <p class="mt-1 text-sm text-violet-800/80 dark:text-violet-200/80">Сальдо и обороты за выбранный расчётный месяц.</p>
                    </div>
                </div>

                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <div>
                        <p class="text-sm font-medium text-violet-700 dark:text-violet-300">Фильтры по датам</p>
                        <h3 class="mt-1 text-base font-semibold">Диапазон «с» / «по» для каждой колонки даты</h3>
                        <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                            Каждая колонка даты детального отчёта фильтруется диапазоном с включительными границами. Активные границы отображаются индикаторами над таблицей и снимаются по отдельности. Сводный режим фильтры не учитывает; XLSX-выгрузка детального режима повторяет применённые фильтры по датам вместе с фильтрами по адресу и контроллерам.
                        </p>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                            <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Панель фильтра</p>
                            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="text-sm font-medium">Дата оплаты с</label>
                                    <div class="mt-1 flex items-center justify-between rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-700 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200">
                                        <span>01.06.2026</span>
                                        <span aria-hidden="true" class="text-zinc-400">📅</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium">Дата оплаты по</label>
                                    <div class="mt-1 flex items-center justify-between rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-400 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-500">
                                        <span>дд.мм.гггг</span>
                                        <span aria-hidden="true" class="text-zinc-400">📅</span>
                                    </div>
                                </div>
                            </div>
                            <p class="mt-3 text-xs text-zinc-500 dark:text-zinc-400">Каждую границу можно указать отдельно. Строки без даты скрываются, пока фильтр активен.</p>
                        </div>

                        <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                            <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Индикаторы активного фильтра</p>
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center gap-1 rounded-full bg-violet-100 px-3 py-1 text-xs font-medium text-violet-800 dark:bg-violet-950/60 dark:text-violet-200">
                                    Дата оплаты: с 01.06.2026
                                    <button type="button" class="text-violet-500 transition hover:text-violet-700 dark:hover:text-violet-100">&times;</button>
                                </span>
                                <span class="inline-flex items-center gap-1 rounded-full bg-violet-100 px-3 py-1 text-xs font-medium text-violet-800 dark:bg-violet-950/60 dark:text-violet-200">
                                    Дата оплаты: по 15.06.2026
                                    <button type="button" class="text-violet-500 transition hover:text-violet-700 dark:hover:text-violet-100">&times;</button>
                                </span>
                            </div>
                            <p class="mt-3 text-xs text-zinc-500 dark:text-zinc-400">
                                Фильтры есть у дат: оплата, снятие показания, установка и снятие счётчика, создание абонента, формирование квитанции. «Замена/установка счётчика» имеет два независимых фильтра, которые работают одновременно.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <div>
                        <p class="text-sm font-medium text-violet-700 dark:text-violet-300">Фильтры по адресу и контроллерам</p>
                        <h3 class="mt-1 text-base font-semibold">Адрес каскадом и зоны контроллеров</h3>
                        <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                            В детальном режиме ведомости снятия показаний, оборотно-сальдовой ведомости, списка не снятых показаний, новых лицевых счетов, отчётов по оплатам, неоплаченным, долгам и потреблениям и отчёта «Замена/установка счётчика» есть фильтры по городу, району и улицам абонента и по контроллерам. Город сужает список районов, район — список улиц. Улиц и контроллеров можно выбрать несколько. Фильтры по датам отчёта остаются рядом, сводный режим фильтры не учитывает.
                        </p>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                            <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Панель фильтра</p>
                            <div class="mt-3 flex flex-col gap-3">
                                <div>
                                    <label class="text-sm font-medium">Город</label>
                                    <div class="mt-1 flex items-center justify-between rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-700 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200">
                                        <span>Алматы</span>
                                        <span aria-hidden="true" class="text-zinc-400">▾</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium">Район</label>
                                    <div class="mt-1 flex items-center justify-between rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-700 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200">
                                        <span>Алмалинский</span>
                                        <span aria-hidden="true" class="text-zinc-400">▾</span>
                                    </div>
                                    <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Без выбранного города список показывает все районы как «Город / Район».</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium">Улицы</label>
                                    <div class="mt-1 flex flex-wrap items-center gap-2 rounded-md border border-zinc-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-900">
                                        <span class="inline-flex items-center gap-1 rounded bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                                            Абая
                                            <button type="button" class="text-zinc-400 transition hover:text-zinc-700 dark:hover:text-zinc-100">&times;</button>
                                        </span>
                                        <span class="inline-flex items-center gap-1 rounded bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                                            Гоголя
                                            <button type="button" class="text-zinc-400 transition hover:text-zinc-700 dark:hover:text-zinc-100">&times;</button>
                                        </span>
                                        <span class="text-sm text-zinc-400 dark:text-zinc-500">Выберите улицы…</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium">Контроллеры</label>
                                    <div class="mt-1 flex flex-wrap items-center gap-2 rounded-md border border-zinc-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-900">
                                        <span class="inline-flex items-center gap-1 rounded bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                                            Иванов И. (ivanov@example.kz)
                                            <button type="button" class="text-zinc-400 transition hover:text-zinc-700 dark:hover:text-zinc-100">&times;</button>
                                        </span>
                                        <span class="text-sm text-zinc-400 dark:text-zinc-500">Выберите контроллеров…</span>
                                    </div>
                                </div>
                            </div>
                            <p class="mt-3 text-xs text-zinc-500 dark:text-zinc-400">Смена города очищает район и улицы, смена района очищает улицы. Любое поле можно заполнить отдельно от остальных.</p>
                        </div>

                        <div class="flex flex-col gap-4">
                            <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                                <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Индикаторы активного фильтра</p>
                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-violet-100 px-3 py-1 text-xs font-medium text-violet-800 dark:bg-violet-950/60 dark:text-violet-200">
                                        Город: Алматы
                                        <button type="button" class="text-violet-500 transition hover:text-violet-700 dark:hover:text-violet-100">&times;</button>
                                    </span>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-violet-100 px-3 py-1 text-xs font-medium text-violet-800 dark:bg-violet-950/60 dark:text-violet-200">
                                        Район: Алмалинский
                                        <button type="button" class="text-violet-500 transition hover:text-violet-700 dark:hover:text-violet-100">&times;</button>
                                    </span>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-violet-100 px-3 py-1 text-xs font-medium text-violet-800 dark:bg-violet-950/60 dark:text-violet-200">
                                        Улицы: Абая, Гоголя
                                        <button type="button" class="text-violet-500 transition hover:text-violet-700 dark:hover:text-violet-100">&times;</button>
                                    </span>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-violet-100 px-3 py-1 text-xs font-medium text-violet-800 dark:bg-violet-950/60 dark:text-violet-200">
                                        Контроллеры: Иванов И. (ivanov@example.kz)
                                        <button type="button" class="text-violet-500 transition hover:text-violet-700 dark:hover:text-violet-100">&times;</button>
                                    </span>
                                </div>
                                <p class="mt-3 text-xs text-zinc-500 dark:text-zinc-400">Город, район и улицы снимаются по отдельности, хотя относятся к одному фильтру адреса.</p>
                            </div>

                            <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700 dark:text-emerald-300">XLSX по фильтру</p>
                                <p class="mt-2 text-sm text-emerald-800/80 dark:text-emerald-200/80">
                                    «Скачать Excel» в детальном режиме выгружает те же строки, что видны на экране с теми же фильтрами: выгрузка повторяет применённые фильтры по адресу, контроллерам и датам. Отложенные значения, которые ещё не применены кнопкой, в выгрузку не попадают. Поиск по таблице на выгрузку по-прежнему не влияет.
                                </p>
                                <p class="mt-2 text-sm text-emerald-800/80 dark:text-emerald-200/80">
                                    Строка остаётся при фильтре по контроллерам, если абонент попадает в зону хотя бы одного выбранного контроллера. Контроллер видит только свою зону, поэтому выбор коллеги не расширяет список.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                        <div>
                            <p class="text-sm font-medium text-indigo-700 dark:text-indigo-300">Сводный режим</p>
                            <h3 class="mt-1 text-base font-semibold">Отчёт по оплатам: по контроллерам</h3>
                            <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                                Сводка использует те же строки отчёта, но группирует их по городам, районам, улицам или контроллерам. Если абонент подходит нескольким контроллерам, он отображается в строке каждого подходящего контроллера. Последняя строка сводки — «Итого». Колонки «Строк» в сводке нет: она повторяла либо «Абонентов», либо профильный счётчик самого отчёта.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <button class="rounded-md border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-950">
                                Детально
                            </button>
                            <button class="rounded-md border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-950">
                                По городам
                            </button>
                            <button class="rounded-md border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-950">
                                По районам
                            </button>
                            <button class="rounded-md border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-950">
                                По улицам
                            </button>
                            <button class="rounded-md bg-indigo-700 px-3 py-2 text-sm font-medium text-white transition hover:bg-indigo-800 dark:bg-indigo-400 dark:text-zinc-950 dark:hover:bg-indigo-300">
                                По контроллерам
                            </button>
                        </div>
                    </div>

                    <div class="mt-4 overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-800">
                        <table class="w-full min-w-200 text-left text-sm">
                            <thead class="bg-indigo-50 text-xs font-semibold uppercase text-indigo-800 dark:bg-indigo-950/40 dark:text-indigo-200">
                                <tr>
                                    <th class="px-4 py-3">Контроллер</th>
                                    <th class="px-4 py-3">Абонентов</th>
                                    <th class="px-4 py-3">Оплат</th>
                                    <th class="px-4 py-3">Сумма оплат</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 bg-white dark:divide-zinc-800 dark:bg-zinc-900">
                                <tr>
                                    <td class="px-4 py-3 font-medium">Controller By Region</td>
                                    <td class="px-4 py-3">1</td>
                                    <td class="px-4 py-3">1</td>
                                    <td class="px-4 py-3 font-semibold text-emerald-700 dark:text-emerald-300">3 500.00 KZT</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 font-medium">Controller By Street</td>
                                    <td class="px-4 py-3">1</td>
                                    <td class="px-4 py-3">1</td>
                                    <td class="px-4 py-3 font-semibold text-emerald-700 dark:text-emerald-300">3 500.00 KZT</td>
                                </tr>
                                <tr class="bg-zinc-50 font-semibold dark:bg-zinc-950">
                                    <td class="px-4 py-3">Итого</td>
                                    <td class="px-4 py-3">2</td>
                                    <td class="px-4 py-3">2</td>
                                    <td class="px-4 py-3 text-emerald-700 dark:text-emerald-300">7 000.00 KZT</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">
                        <div>
                            <p class="text-sm font-medium text-violet-700 dark:text-violet-300">Оборотно-сальдовая ведомость</p>
                            <h3 class="mt-1 text-base font-semibold">Сальдо и обороты за выбранный расчётный месяц</h3>
                            <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                                Дебет — долг абонента, кредит — переплата. Дебет оборота складывается из начисления и положительной корректировки, кредит оборота — из оплаты и модуля отрицательной корректировки. Разложение считается по каждому абоненту, поэтому группа показывает и общий долг, и общую переплату. Строка «Итого» сходится: дебет минус кредит слева равен дебету минус кредит справа. Колонка объёма подписана единицей измерения услуги организации и заполняется только для расчёта по счётчику; у абонентов с фиксированной суммой и с расчётом на одного человека там стоит прочерк.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <button class="inline-flex items-center gap-2 rounded-md border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-950">
                                Расчётный месяц: 05.2026
                            </button>
                            <button class="rounded-md bg-violet-700 px-3 py-2 text-sm font-medium text-white transition hover:bg-violet-800 dark:bg-violet-400 dark:text-zinc-950 dark:hover:bg-violet-300">
                                Детально
                            </button>
                            <button class="rounded-md border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-950">
                                По городам
                            </button>
                        </div>
                    </div>

                    <div class="mt-4 overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-800">
                        <table class="w-full min-w-280 text-left text-sm">
                            <thead class="bg-violet-50 text-xs font-semibold uppercase text-violet-800 dark:bg-violet-950/40 dark:text-violet-200">
                                <tr>
                                    <th class="px-4 py-2 align-bottom" rowspan="2">Лицевой счёт</th>
                                    <th class="px-4 py-2 align-bottom" rowspan="2">Абонент</th>
                                    <th class="px-4 py-2 align-bottom" rowspan="2">Адрес</th>
                                    <th class="border-l border-violet-200 px-4 py-2 align-bottom dark:border-violet-900/60" rowspan="2">Объём, м3</th>
                                    <th class="border-l border-violet-200 px-4 py-2 text-center dark:border-violet-900/60" colspan="2">Сальдо на начало периода</th>
                                    <th class="border-l border-violet-200 px-4 py-2 text-center dark:border-violet-900/60" colspan="2">Обороты за период</th>
                                    <th class="border-l border-violet-200 px-4 py-2 text-center dark:border-violet-900/60" colspan="2">Сальдо на конец периода</th>
                                    <th class="border-l border-violet-200 px-4 py-2 text-center dark:border-violet-900/60" colspan="3">Расшифровка оборотов</th>
                                </tr>
                                <tr>
                                    <th class="border-l border-violet-200 px-4 py-2 dark:border-violet-900/60">Дебет</th>
                                    <th class="px-4 py-2">Кредит</th>
                                    <th class="border-l border-violet-200 px-4 py-2 dark:border-violet-900/60">Дебет</th>
                                    <th class="px-4 py-2">Кредит</th>
                                    <th class="border-l border-violet-200 px-4 py-2 dark:border-violet-900/60">Дебет</th>
                                    <th class="px-4 py-2">Кредит</th>
                                    <th class="border-l border-violet-200 px-4 py-2 dark:border-violet-900/60">Начислено</th>
                                    <th class="px-4 py-2">Корректировка</th>
                                    <th class="px-4 py-2">Оплачено</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 bg-white dark:divide-zinc-800 dark:bg-zinc-900">
                                <tr>
                                    <td class="px-4 py-3 font-medium">800001</td>
                                    <td class="px-4 py-3">Должник</td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">Алмалинский, Абая, д. 10, кв. 1</td>
                                    <td class="px-4 py-3">20</td>
                                    <td class="px-4 py-3">1 000.00</td>
                                    <td class="px-4 py-3 text-zinc-400 dark:text-zinc-600">—</td>
                                    <td class="px-4 py-3">5 500.00</td>
                                    <td class="px-4 py-3">2 000.00</td>
                                    <td class="px-4 py-3 font-semibold text-rose-700 dark:text-rose-300">4 500.00</td>
                                    <td class="px-4 py-3 text-zinc-400 dark:text-zinc-600">—</td>
                                    <td class="px-4 py-3">5 000.00</td>
                                    <td class="px-4 py-3">500.00</td>
                                    <td class="px-4 py-3">2 000.00</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 font-medium">800002</td>
                                    <td class="px-4 py-3">Переплатил</td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">Есильский, Кабанбай батыра, д. 20, кв. 2</td>
                                    <td class="px-4 py-3 text-zinc-400 dark:text-zinc-600">-</td>
                                    <td class="px-4 py-3 text-zinc-400 dark:text-zinc-600">—</td>
                                    <td class="px-4 py-3">300.00</td>
                                    <td class="px-4 py-3">1 000.00</td>
                                    <td class="px-4 py-3">2 700.00</td>
                                    <td class="px-4 py-3 text-zinc-400 dark:text-zinc-600">—</td>
                                    <td class="px-4 py-3 font-semibold text-emerald-700 dark:text-emerald-300">2 000.00</td>
                                    <td class="px-4 py-3">1 000.00</td>
                                    <td class="px-4 py-3">-200.00</td>
                                    <td class="px-4 py-3">2 500.00</td>
                                </tr>
                                <tr class="bg-zinc-50 font-semibold dark:bg-zinc-950">
                                    <td class="px-4 py-3" colspan="3">Итого</td>
                                    <td class="px-4 py-3">20</td>
                                    <td class="px-4 py-3">1 000.00</td>
                                    <td class="px-4 py-3">300.00</td>
                                    <td class="px-4 py-3">6 500.00</td>
                                    <td class="px-4 py-3">4 700.00</td>
                                    <td class="px-4 py-3">4 500.00</td>
                                    <td class="px-4 py-3">2 000.00</td>
                                    <td class="px-4 py-3">6 000.00</td>
                                    <td class="px-4 py-3">300.00</td>
                                    <td class="px-4 py-3">4 500.00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-950">
                            <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Закрытый расчётный месяц</p>
                            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">
                                Месяц зафиксирован, поэтому значения берутся из начислений. В ведомость попадают только абоненты, у которых есть начисление за этот месяц.
                            </p>
                        </div>

                        <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 dark:border-amber-900/60 dark:bg-amber-950/30">
                            <p class="text-xs font-semibold uppercase tracking-wide text-amber-700 dark:text-amber-300">Незакрытый расчётный месяц</p>
                            <p class="mt-2 text-sm text-amber-800/80 dark:text-amber-200/80">
                                В ведомость попадают все активные абоненты. Начальное сальдо берётся из прошлого закрытия и входящих остатков периода, начисление и объём — из квитанции периода, оплата — из оплат, корректировка — из корректировок сальдо, кроме входящих остатков. Квитанция создаётся при сохранении показания, поэтому у абонентов с фиксированной суммой и расчётом на человека начислено остаётся нулевым до закрытия месяца.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="border-b border-zinc-200 p-4 dark:border-zinc-800">
                    <div>
                        <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Ведомость снятия показаний</p>
                        <h3 class="mt-1 text-base font-semibold">Предыдущее и текущее показание за расчётный месяц</h3>
                        <p class="mt-1 max-w-3xl text-sm text-zinc-500 dark:text-zinc-400">
                            «Предыдущее показание» — показание на начало текущего расчётного месяца: последнее снятое показание за более ранний месяц, без таких показаний — начальное показание счётчика. «Текущее показание» — показание текущего месяца; пока оно не снято, ячейка пустая, и контроллер пишет показание от руки на распечатке. Отметка о визите без показания не заполняет ни одну из колонок. XLSX-выгрузка повторяет те же колонки и значения.
                        </p>
                    </div>

                    <div class="mt-4 overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-800">
                        <table class="w-full min-w-240 text-left text-sm">
                            <thead class="bg-zinc-100 text-xs font-semibold uppercase text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                                <tr>
                                    <th class="px-4 py-3">Лицевой счёт</th>
                                    <th class="px-4 py-3">ФИО</th>
                                    <th class="px-4 py-3">Адрес</th>
                                    <th class="px-4 py-3">Кол. проживающих</th>
                                    <th class="px-4 py-3">Счётчик</th>
                                    <th class="px-4 py-3">Дата установки</th>
                                    <th class="px-4 py-3 text-right">Предыдущее показание</th>
                                    <th class="px-4 py-3 text-right">Текущее показание</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                <tr>
                                    <td class="px-4 py-3 font-medium">100001</td>
                                    <td class="px-4 py-3">Иванов Иван</td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">Алмалинский, Абая, д. 10, кв. 5</td>
                                    <td class="px-4 py-3">3</td>
                                    <td class="px-4 py-3 font-medium">MTR-001</td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">15.01.2024</td>
                                    <td class="px-4 py-3 text-right font-medium">15</td>
                                    <td class="px-4 py-3 text-right font-medium">21</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 font-medium">100001</td>
                                    <td class="px-4 py-3">Иванов Иван</td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">Алмалинский, Абая, д. 10, кв. 5</td>
                                    <td class="px-4 py-3">3</td>
                                    <td class="px-4 py-3 font-medium">MTR-002</td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">-</td>
                                    <td class="px-4 py-3 text-right font-medium">20</td>
                                    <td class="px-4 py-3 text-right font-medium"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-240 text-left text-sm">
                        <thead class="bg-zinc-100 text-xs font-semibold uppercase text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                            <tr>
                                <th class="px-4 py-3">Лицевой счёт</th>
                                <th class="px-4 py-3">ФИО</th>
                                <th class="px-4 py-3">Адрес</th>
                                <th class="px-4 py-3">Прож.</th>
                                <th class="px-4 py-3">Счётчик</th>
                                <th class="px-4 py-3">Дата установки</th>
                                <th class="px-4 py-3">Период</th>
                                <th class="px-4 py-3">Предыдущее</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                            <tr>
                                <td class="px-4 py-3 font-medium">100001</td>
                                <td class="px-4 py-3">Иванов Иван</td>
                                <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">Алмалинский, Абая, д. 10, кв. 5</td>
                                <td class="px-4 py-3">3</td>
                                <td class="px-4 py-3 font-medium">MTR-001</td>
                                <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">15.01.2024</td>
                                <td class="px-4 py-3">06.2026</td>
                                <td class="px-4 py-3 font-medium">22</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 font-medium">100001</td>
                                <td class="px-4 py-3">Иванов Иван</td>
                                <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">Алмалинский, Абая, д. 10, кв. 5</td>
                                <td class="px-4 py-3">3</td>
                                <td class="px-4 py-3 font-medium">MTR-002</td>
                                <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">-</td>
                                <td class="px-4 py-3">06.2026</td>
                                <td class="px-4 py-3 font-medium">20</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-zinc-200 p-4 dark:border-zinc-800">
                    <h3 class="text-sm font-semibold">Процент снятия по контроллерам</h3>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Отдельная таблица показывает прогресс за текущий расчётный месяц.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-220 text-left text-sm">
                        <thead class="bg-zinc-100 text-xs font-semibold uppercase text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                            <tr>
                                <th class="px-4 py-3">Контроллер</th>
                                <th class="px-4 py-3">Регионы</th>
                                <th class="px-4 py-3">Улицы</th>
                                <th class="px-4 py-3">Период</th>
                                <th class="px-4 py-3">Всего</th>
                                <th class="px-4 py-3">Снято</th>
                                <th class="px-4 py-3">Не снято</th>
                                <th class="px-4 py-3">%</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                            <tr>
                                <td class="px-4 py-3 font-medium">Controller A</td>
                                <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">Алмалинский</td>
                                <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">-</td>
                                <td class="px-4 py-3">06.2026</td>
                                <td class="px-4 py-3">3</td>
                                <td class="px-4 py-3">2</td>
                                <td class="px-4 py-3">1</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-800 dark:bg-amber-900/50 dark:text-amber-200">66.67%</span></td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 font-medium">Controller B</td>
                                <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">-</td>
                                <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">Медеуский / Достык</td>
                                <td class="px-4 py-3">06.2026</td>
                                <td class="px-4 py-3">1</td>
                                <td class="px-4 py-3">1</td>
                                <td class="px-4 py-3">0</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200">100.00%</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-zinc-200 p-4 dark:border-zinc-800">
                    <h3 class="text-sm font-semibold">Новые лицевые счета</h3>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Таблица показывает абонентов, созданных в текущем расчётном месяце, и использует тот же XLSX-набор колонок.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-260 text-left text-sm">
                        <thead class="bg-zinc-100 text-xs font-semibold uppercase text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                            <tr>
                                <th class="px-4 py-3">Лицевой счёт</th>
                                <th class="px-4 py-3">ФИО</th>
                                <th class="px-4 py-3">Адрес</th>
                                <th class="px-4 py-3">Тип</th>
                                <th class="px-4 py-3">Начисление</th>
                                <th class="px-4 py-3">Статус</th>
                                <th class="px-4 py-3">Прож.</th>
                                <th class="px-4 py-3">Телефон</th>
                                <th class="px-4 py-3">Период</th>
                                <th class="px-4 py-3">Создан</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                            <tr>
                                <td class="px-4 py-3 font-medium">400001</td>
                                <td class="px-4 py-3">Новый абонент</td>
                                <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">Наурызбайский, Жандосова, д. 7, кв. 21</td>
                                <td class="px-4 py-3">Физ. лицо</td>
                                <td class="px-4 py-3">На одного человека</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200">Активный</span></td>
                                <td class="px-4 py-3">4</td>
                                <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">+7 701 000 00 01</td>
                                <td class="px-4 py-3">06.2026</td>
                                <td class="px-4 py-3">05.06.2026 09:15</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 font-medium">400002</td>
                                <td class="px-4 py-3">Закрытый новый счёт</td>
                                <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">-</td>
                                <td class="px-4 py-3">Коммерческие объекты</td>
                                <td class="px-4 py-3">Фиксированная сумма</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-zinc-200 px-2 py-1 text-xs font-semibold text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">Неактивный</span></td>
                                <td class="px-4 py-3">1</td>
                                <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">-</td>
                                <td class="px-4 py-3">06.2026</td>
                                <td class="px-4 py-3">16.06.2026 18:30</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-zinc-200 p-4 dark:border-zinc-800">
                    <h3 class="text-sm font-semibold">Финансовые отчёты</h3>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Отчёты по оплатам, неоплаченным квитанциям и долгам используют текущий расчётный месяц и один XLSX-паттерн.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-240 text-left text-sm">
                        <thead class="bg-zinc-100 text-xs font-semibold uppercase text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                            <tr>
                                <th class="px-4 py-3">Отчёт</th>
                                <th class="px-4 py-3">Лицевой счёт</th>
                                <th class="px-4 py-3">Абонент</th>
                                <th class="px-4 py-3">Период</th>
                                <th class="px-4 py-3">Начислено</th>
                                <th class="px-4 py-3">Оплачено</th>
                                <th class="px-4 py-3">Остаток</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                            <tr>
                                <td class="px-4 py-3 font-medium">Оплаты</td>
                                <td class="px-4 py-3">500001</td>
                                <td class="px-4 py-3">Плательщик</td>
                                <td class="px-4 py-3">06.2026</td>
                                <td class="px-4 py-3 text-zinc-400">-</td>
                                <td class="px-4 py-3 font-semibold text-emerald-700 dark:text-emerald-300">3 500.00 KZT</td>
                                <td class="px-4 py-3 text-zinc-400">-</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 font-medium">Неоплаченные</td>
                                <td class="px-4 py-3">510001</td>
                                <td class="px-4 py-3">Неоплаченный абонент</td>
                                <td class="px-4 py-3">06.2026</td>
                                <td class="px-4 py-3">6 000.00 KZT</td>
                                <td class="px-4 py-3">2 000.00 KZT</td>
                                <td class="px-4 py-3 font-semibold text-rose-700 dark:text-rose-300">4 000.00 KZT</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 font-medium">Долги</td>
                                <td class="px-4 py-3">510002</td>
                                <td class="px-4 py-3">Абонент с долгом</td>
                                <td class="px-4 py-3">06.2026</td>
                                <td class="px-4 py-3">1 000.00 KZT</td>
                                <td class="px-4 py-3">1 000.00 KZT</td>
                                <td class="px-4 py-3 font-semibold text-orange-700 dark:text-orange-300">2 500.00 KZT</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-zinc-200 p-4 dark:border-zinc-800">
                    <h3 class="text-sm font-semibold">Счётчики и потребления</h3>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Операционный блок показывает установку/снятие счётчиков и потребление по введённым показаниям.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-240 text-left text-sm">
                        <thead class="bg-zinc-100 text-xs font-semibold uppercase text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                            <tr>
                                <th class="px-4 py-3">Отчёт</th>
                                <th class="px-4 py-3">Лицевой счёт</th>
                                <th class="px-4 py-3">Счётчик</th>
                                <th class="px-4 py-3">Операция / период</th>
                                <th class="px-4 py-3">Предыдущее</th>
                                <th class="px-4 py-3">Текущее</th>
                                <th class="px-4 py-3">Потребление</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                            <tr>
                                <td class="px-4 py-3 font-medium">Замена/установка</td>
                                <td class="px-4 py-3">520001</td>
                                <td class="px-4 py-3 font-medium">MTR-INSTALL</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200">Установка</span></td>
                                <td class="px-4 py-3 text-zinc-400">-</td>
                                <td class="px-4 py-3 text-zinc-400">-</td>
                                <td class="px-4 py-3 text-zinc-400">-</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 font-medium">Потребления</td>
                                <td class="px-4 py-3">530001</td>
                                <td class="px-4 py-3 font-medium">MTR-CONSUME</td>
                                <td class="px-4 py-3">06.2026</td>
                                <td class="px-4 py-3">10</td>
                                <td class="px-4 py-3">26</td>
                                <td class="px-4 py-3 font-semibold text-lime-700 dark:text-lime-300">16</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="preview-report-builder" class="overflow-hidden rounded-lg border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-col gap-4 border-b border-zinc-200 p-4 dark:border-zinc-800 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Reports / Builder</p>
                        <h2 class="text-base font-semibold">Конструктор отчётов</h2>
                        <p class="mt-2 max-w-2xl text-sm text-zinc-500 dark:text-zinc-400">
                            Разовый отчёт для оператора организации: соберите из разрешённых полей, посмотрите и выгрузите. Сборка живёт в адресе страницы — ссылку можно переслать, ничего не сохраняется.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-950">
                            Сбросить
                        </button>
                        <button type="button" class="inline-flex min-h-11 items-center gap-2 rounded-md bg-amber-600 px-3 py-2 text-sm font-medium text-white transition hover:bg-amber-700 dark:bg-amber-500 dark:text-zinc-950 dark:hover:bg-amber-400">
                            Скачать XLSX
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 items-start gap-6 p-4 lg:grid-cols-[minmax(0,20rem)_minmax(0,1fr)]">
                    <div class="flex flex-col gap-4">
                        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">
                            <h3 class="text-sm font-semibold">1. Источник данных</h3>
                            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Источник задаёт колонки, измерения и показатели.</p>

                            <div class="mt-3 flex flex-col gap-2">
                                <label class="flex items-start gap-3 rounded-lg border border-zinc-200 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950">
                                    <input type="radio" name="preview-report-builder-source" class="mt-0.5 accent-amber-600">
                                    <span>
                                        <span class="block text-sm font-semibold">Оплаты</span>
                                        <span class="block text-xs text-zinc-500 dark:text-zinc-400">Строка — одна оплата абонента.</span>
                                    </span>
                                </label>
                                <label class="flex items-start gap-3 rounded-lg border border-amber-600 bg-amber-50 px-3 py-2.5 dark:border-amber-400 dark:bg-amber-400/10">
                                    <input type="radio" name="preview-report-builder-source" checked class="mt-0.5 accent-amber-600">
                                    <span>
                                        <span class="block text-sm font-semibold">Начисления</span>
                                        <span class="block text-xs text-zinc-500 dark:text-zinc-400">Строка — начисление абонента за месяц.</span>
                                    </span>
                                </label>
                                <label class="flex items-start gap-3 rounded-lg border border-zinc-200 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950">
                                    <input type="radio" name="preview-report-builder-source" class="mt-0.5 accent-amber-600">
                                    <span>
                                        <span class="block text-sm font-semibold">Показания счётчиков</span>
                                        <span class="block text-xs text-zinc-500 dark:text-zinc-400">Строка — показание по счётчику.</span>
                                    </span>
                                </label>
                                <label class="flex items-start gap-3 rounded-lg border border-zinc-200 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950">
                                    <input type="radio" name="preview-report-builder-source" class="mt-0.5 accent-amber-600">
                                    <span>
                                        <span class="block text-sm font-semibold">Абоненты</span>
                                        <span class="block text-xs text-zinc-500 dark:text-zinc-400">Строка — абонент организации.</span>
                                    </span>
                                </label>
                            </div>
                        </div>

                        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">
                            <div class="flex items-baseline justify-between gap-3">
                                <h3 class="text-sm font-semibold">2. Колонки</h3>
                                <span class="text-xs text-zinc-500 dark:text-zinc-400">выбрано 6 из 10</span>
                            </div>

                            <div class="mt-3 flex flex-col gap-1 text-sm">
                                @foreach ([
                                    ['Лицевой счёт', 'текст', true, false],
                                    ['Абонент', 'текст', true, false],
                                    ['Адрес', 'текст', false, false],
                                    ['Расчётный месяц', 'текст', false, false],
                                    ['Сальдо на начало', 'сумма', true, false],
                                    ['Начислено', 'сумма', true, false],
                                    ['Оплачено', 'сумма', true, false],
                                    ['Долг на конец', 'сумма', false, false],
                                    ['Собираемость, %', 'вычисляемое', true, true],
                                    ['Прирост долга', 'вычисляемое', false, true],
                                ] as [$label, $kind, $checked, $computed])
                                    <label class="flex items-center gap-3 rounded-md px-2 py-1.5">
                                        <input type="checkbox" @checked($checked) class="accent-amber-600">
                                        <span class="min-w-0 flex-1">{{ $label }}</span>
                                        @if ($computed)
                                            <span class="shrink-0 rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-800 dark:border-amber-400/30 dark:bg-amber-400/10 dark:text-amber-200">{{ $kind }}</span>
                                        @else
                                            <span class="shrink-0 text-xs text-zinc-500 dark:text-zinc-400">{{ $kind }}</span>
                                        @endif
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">
                            <h3 class="text-sm font-semibold">3. Группировка</h3>
                            <label class="mt-3 block text-xs font-medium text-zinc-600 dark:text-zinc-300">Группировать по</label>
                            <div class="mt-1 rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950">По районам</div>
                            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Без группировки · По городам · По районам · По улицам · По контроллерам · По типам абонентов</p>

                            <div class="mt-4 text-xs font-medium text-zinc-600 dark:text-zinc-300">Показатели в сводке</div>
                            <div class="mt-1 flex flex-col gap-1 text-sm">
                                @foreach ([['Абонентов', true], ['Начислений', true], ['Начислено', true], ['Среднее начисление', false], ['Собираемость, %', true]] as [$label, $checked])
                                    <label class="flex items-center gap-3 rounded-md px-2 py-1.5">
                                        <input type="checkbox" @checked($checked) class="accent-amber-600">
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">Суммы в сводке складываются, проценты и средние пересчитываются от итогов группы — как «Процент снятия» в готовых отчётах.</p>
                        </div>
                    </div>

                    <div class="flex min-w-0 flex-col gap-4">
                        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">
                            <div class="flex items-baseline justify-between gap-3">
                                <h3 class="text-sm font-semibold">Фильтры</h3>
                                <span class="text-xs text-zinc-500 dark:text-zinc-400">те же, что в остальных отчётах, и действуют в обоих режимах</span>
                            </div>

                            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                                @foreach ([
                                    ['Расчётный месяц', '05.2026 — Закрыт'],
                                    ['Город', 'Алматы'],
                                    ['Район', 'Все районы'],
                                    ['Улицы', 'Все улицы'],
                                    ['Контроллеры', 'Все контроллеры'],
                                    ['Тип абонента', 'Все типы'],
                                    ['Дата начисления с', 'дд.мм.гггг'],
                                    ['Дата начисления по', 'дд.мм.гггг'],
                                ] as [$label, $value])
                                    <div>
                                        <div class="text-xs font-medium text-zinc-600 dark:text-zinc-300">{{ $label }}</div>
                                        <div class="mt-1 min-h-11 rounded-md border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-700 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-200">{{ $value }}</div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <span class="text-xs text-zinc-500 dark:text-zinc-400">Применено:</span>
                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800 dark:bg-amber-950/60 dark:text-amber-200">
                                    Город: Алматы
                                    <button type="button" class="text-amber-600 transition hover:text-amber-800 dark:hover:text-amber-100" aria-label="Снять фильтр по городу">&times;</button>
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex gap-1 rounded-lg bg-zinc-100 p-1 dark:bg-zinc-950">
                                <button type="button" class="min-h-10 rounded-md px-4 text-sm font-semibold text-zinc-600 dark:text-zinc-300">Детально</button>
                                <button type="button" class="min-h-10 rounded-md bg-white px-4 text-sm font-semibold text-amber-800 shadow-sm dark:bg-zinc-800 dark:text-amber-200">Сводно</button>
                            </div>
                            <span class="text-sm text-zinc-500 dark:text-zinc-400">Сводка: начисления, по районам, 05.2026. Фильтры применены.</span>
                        </div>

                        <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-800">
                            <p class="border-b border-zinc-200 bg-zinc-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-400">Сводка с «Итого»</p>
                            <table class="min-w-full text-left text-sm">
                                <thead class="bg-zinc-50 text-zinc-600 dark:bg-zinc-950 dark:text-zinc-300">
                                    <tr>
                                        <th class="px-4 py-3 font-medium">Район</th>
                                        <th class="px-4 py-3 text-right font-medium">Абонентов</th>
                                        <th class="px-4 py-3 text-right font-medium">Начислений</th>
                                        <th class="px-4 py-3 text-right font-medium">Начислено</th>
                                        <th class="px-4 py-3 text-right font-medium">Собираемость, %</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                    <tr>
                                        <td class="px-4 py-3 font-medium">Алмалинский</td>
                                        <td class="px-4 py-3 text-right tabular-nums">2</td>
                                        <td class="px-4 py-3 text-right tabular-nums">2</td>
                                        <td class="px-4 py-3 text-right tabular-nums">₸1,000.00</td>
                                        <td class="px-4 py-3 text-right tabular-nums">80.00%</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 font-medium">Бостандыкский</td>
                                        <td class="px-4 py-3 text-right tabular-nums">1</td>
                                        <td class="px-4 py-3 text-right tabular-nums">1</td>
                                        <td class="px-4 py-3 text-right tabular-nums">₸2,000.00</td>
                                        <td class="px-4 py-3 text-right tabular-nums">125.00%</td>
                                    </tr>
                                    <tr class="bg-zinc-50 font-bold dark:bg-zinc-950">
                                        <td class="px-4 py-3">Итого</td>
                                        <td class="px-4 py-3 text-right tabular-nums">3</td>
                                        <td class="px-4 py-3 text-right tabular-nums">3</td>
                                        <td class="px-4 py-3 text-right tabular-nums">₸3,000.00</td>
                                        <td class="px-4 py-3 text-right tabular-nums">110.00%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-800">
                            <p class="border-b border-zinc-200 bg-zinc-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-zinc-500 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-400">Детальная таблица</p>
                            <table class="min-w-full text-left text-sm">
                                <thead class="bg-zinc-50 text-zinc-600 dark:bg-zinc-950 dark:text-zinc-300">
                                    <tr>
                                        <th class="px-4 py-3 font-medium">Лицевой счёт ↑</th>
                                        <th class="px-4 py-3 font-medium">Абонент</th>
                                        <th class="px-4 py-3 text-right font-medium">Сальдо на начало</th>
                                        <th class="px-4 py-3 text-right font-medium">Начислено</th>
                                        <th class="px-4 py-3 text-right font-medium">Оплачено</th>
                                        <th class="px-4 py-3 text-right font-medium">Собираемость, %</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                    <tr>
                                        <td class="px-4 py-3 font-semibold">100001</td>
                                        <td class="px-4 py-3">Иванов Иван</td>
                                        <td class="px-4 py-3 text-right tabular-nums">₸100.00</td>
                                        <td class="px-4 py-3 text-right tabular-nums">₸1,000.00</td>
                                        <td class="px-4 py-3 text-right tabular-nums">₸800.00</td>
                                        <td class="px-4 py-3 text-right tabular-nums">80.00%</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 font-semibold">100002</td>
                                        <td class="px-4 py-3">Петров Пётр</td>
                                        <td class="px-4 py-3 text-right tabular-nums">₸0.00</td>
                                        <td class="px-4 py-3 text-right tabular-nums">₸0.00</td>
                                        <td class="px-4 py-3 text-right tabular-nums">₸0.00</td>
                                        <td class="px-4 py-3 text-right text-zinc-400" title="Начислено 0: собираемость не определена">—</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                            <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 dark:border-amber-400/30 dark:bg-amber-400/10 dark:text-amber-200">
                                Выберите измерение в «Группировка», чтобы собрать сводку.
                            </div>
                            <div class="rounded-lg border border-dashed border-zinc-300 px-4 py-3 text-sm text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                                <span class="block font-semibold text-zinc-700 dark:text-zinc-200">Строк нет</span>
                                Ни одной строки по текущим фильтрам.
                            </div>
                            <div class="rounded-lg border border-dashed border-zinc-300 px-4 py-3 text-sm text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                                <span class="block font-semibold text-zinc-700 dark:text-zinc-200">Расчётный месяц не найден</span>
                                Откройте расчётный месяц, чтобы собрать отчёт.
                            </div>
                        </div>

                        <p class="text-xs text-zinc-500 dark:text-zinc-400">
                            Фильтры действуют и в детальном, и в сводном режиме. XLSX выгружает все строки с теми же фильтрами и теми же колонками, что на экране; поиск по таблице в выгрузку не попадает.
                        </p>
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-6 lg:grid-cols-[1fr_24rem]">
                <div class="overflow-hidden rounded-lg border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex flex-col gap-3 border-b border-zinc-200 p-4 dark:border-zinc-800 sm:flex-row sm:items-center sm:justify-between">
                        <h2 class="text-base font-semibold">Table State</h2>
                        <input class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm text-zinc-950 placeholder:text-zinc-400 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" placeholder="Filter">
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-160 text-left text-sm">
                            <thead class="bg-zinc-100 text-xs font-semibold uppercase text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                                <tr>
                                    <th class="px-4 py-3">Name</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Updated</th>
                                    <th class="px-4 py-3 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                <tr>
                                    <td class="px-4 py-3 font-medium">Record alpha</td>
                                    <td class="px-4 py-3"><span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-medium text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">Active</span></td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">Today</td>
                                    <td class="px-4 py-3 text-right font-medium">42,000</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 font-medium">Record beta</td>
                                    <td class="px-4 py-3"><span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-800 dark:bg-amber-900/40 dark:text-amber-200">Pending</span></td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">Yesterday</td>
                                    <td class="px-4 py-3 text-right font-medium">18,500</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 font-medium">Record gamma</td>
                                    <td class="px-4 py-3"><span class="rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-800 dark:bg-red-900/40 dark:text-red-200">Failed</span></td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">May 20</td>
                                    <td class="px-4 py-3 text-right font-medium">7,100</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
                    <h2 class="text-base font-semibold">Form State</h2>

                    <form class="mt-4 flex flex-col gap-4">
                        <label class="flex flex-col gap-2 text-sm font-medium">
                            Title
                            <input class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50" value="Example title">
                        </label>

                        <label class="flex flex-col gap-2 text-sm font-medium">
                            Status
                            <select class="h-10 rounded-md border border-zinc-300 bg-white px-3 text-sm font-normal text-zinc-950 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-50">
                                <option>Active</option>
                                <option>Pending</option>
                                <option>Disabled</option>
                            </select>
                        </label>

                        <label class="flex items-center gap-3 text-sm font-medium">
                            <input type="checkbox" class="size-4 rounded border-zinc-300 text-teal-700" checked>
                            Enabled
                        </label>
                    </form>
                </div>
            </section>

            <section class="overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-col gap-4 border-b border-zinc-200 bg-linear-to-br from-amber-100 via-white to-teal-100 p-6 dark:border-zinc-800 dark:from-amber-950/50 dark:via-zinc-900 dark:to-teal-950/50 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.22em] text-teal-800 dark:text-teal-300">Печатная карточка</p>
                        <h2 class="mt-2 text-3xl font-semibold tracking-tight">Карточка абонента A4</h2>
                        <p class="mt-3 max-w-3xl text-sm text-zinc-600 dark:text-zinc-300">
                            Preview Blade-страницы с кнопкой «Печатать PDF». В печати блоки сжимаются до плотных A4-таблиц: данные абонента, адрес, начисление, счётчики, показания, оплаты, корректировки, начисления и квитанции.
                        </p>
                    </div>

                    <button class="rounded-md bg-zinc-950 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-zinc-800 dark:bg-zinc-100 dark:text-zinc-950 dark:hover:bg-white">
                        Печатать PDF
                    </button>
                </div>

                <div class="grid gap-5 p-6">
                    <div class="rounded-2xl border border-zinc-200 p-5 dark:border-zinc-800">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-teal-800 dark:text-teal-300">Карточка абонента</p>
                                <h3 class="mt-1 text-2xl font-semibold tracking-tight">ТОО Водоканал · Иванов Иван</h3>
                            </div>
                            <dl class="grid grid-cols-[6rem_1fr] gap-x-2 gap-y-1 rounded-xl bg-zinc-50 px-4 py-3 text-sm dark:bg-zinc-950">
                                <dt class="text-zinc-500 dark:text-zinc-400">Лицевой счёт</dt>
                                <dd class="font-semibold">100010</dd>
                                <dt class="text-zinc-500 dark:text-zinc-400">Сформирована</dt>
                                <dd class="font-semibold">19.06.2026 10:15</dd>
                            </dl>
                        </div>

                        <dl class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                            <div class="rounded-xl bg-zinc-50 px-4 py-3 dark:bg-zinc-950">
                                <dt class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Тип клиента</dt>
                                <dd class="mt-1 text-sm font-medium">Физ. лицо</dd>
                            </div>
                            <div class="rounded-xl bg-zinc-50 px-4 py-3 dark:bg-zinc-950">
                                <dt class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Адрес</dt>
                                <dd class="mt-1 text-sm font-medium">Алмалинский, Абая, 10/15</dd>
                            </div>
                            <div class="rounded-xl bg-zinc-50 px-4 py-3 dark:bg-zinc-950">
                                <dt class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Тип начисления</dt>
                                <dd class="mt-1 text-sm font-medium">По счётчику</dd>
                            </div>
                            <div class="rounded-xl bg-zinc-50 px-4 py-3 dark:bg-zinc-950">
                                <dt class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Статус</dt>
                                <dd class="mt-1 text-sm font-medium">Активный</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="grid gap-4 lg:grid-cols-2">
                        <div class="rounded-2xl border border-zinc-200 p-5 dark:border-zinc-800">
                            <h3 class="text-lg font-semibold">Счётчики и показания</h3>
                            <div class="mt-4 overflow-x-auto rounded-2xl border border-zinc-200 dark:border-zinc-800">
                                <table class="w-full min-w-[34rem] text-left text-xs">
                                    <thead class="bg-zinc-100 text-[11px] uppercase tracking-wide text-zinc-600 dark:bg-zinc-950 dark:text-zinc-300">
                                        <tr>
                                            <th class="border-b border-r border-zinc-200 px-3 py-2 dark:border-zinc-800">Период</th>
                                            <th class="border-b border-r border-zinc-200 px-3 py-2 dark:border-zinc-800">Счётчик</th>
                                            <th class="border-b border-r border-zinc-200 px-3 py-2 text-right dark:border-zinc-800">Текущее</th>
                                            <th class="border-b border-r border-zinc-200 px-3 py-2 text-right dark:border-zinc-800">Расход</th>
                                            <th class="border-b border-zinc-200 px-3 py-2 dark:border-zinc-800">Фото</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="odd:bg-zinc-50/70 dark:odd:bg-zinc-950/60">
                                            <td class="border-r border-zinc-200 px-3 py-2 font-semibold dark:border-zinc-800">05.2026</td>
                                            <td class="border-r border-zinc-200 px-3 py-2 dark:border-zinc-800">MTR-100010</td>
                                            <td class="border-r border-zinc-200 px-3 py-2 text-right dark:border-zinc-800">48</td>
                                            <td class="border-r border-zinc-200 px-3 py-2 text-right font-semibold dark:border-zinc-800">12</td>
                                            <td class="px-3 py-2">
                                                <span class="inline-flex h-8 w-10 items-center justify-center rounded border border-zinc-300 bg-zinc-100 text-[10px] font-medium text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-400">Фото</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-zinc-200 p-5 dark:border-zinc-800">
                            <h3 class="text-lg font-semibold">Оплаты и корректировки</h3>
                            <div class="mt-4 overflow-x-auto rounded-2xl border border-zinc-200 dark:border-zinc-800">
                                <table class="w-full min-w-[36rem] text-left text-xs">
                                    <thead class="bg-zinc-100 text-[11px] uppercase tracking-wide text-zinc-600 dark:bg-zinc-950 dark:text-zinc-300">
                                        <tr>
                                            <th class="border-b border-r border-zinc-200 px-3 py-2 dark:border-zinc-800">Раздел</th>
                                            <th class="border-b border-r border-zinc-200 px-3 py-2 dark:border-zinc-800">Период</th>
                                            <th class="border-b border-r border-zinc-200 px-3 py-2 dark:border-zinc-800">Способ</th>
                                            <th class="border-b border-r border-zinc-200 px-3 py-2 text-right dark:border-zinc-800">Сумма</th>
                                            <th class="border-b border-zinc-200 px-3 py-2 dark:border-zinc-800">Дата</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="odd:bg-zinc-50/70 dark:odd:bg-zinc-950/60">
                                            <td class="border-r border-zinc-200 px-3 py-2 font-semibold dark:border-zinc-800">Оплата</td>
                                            <td class="border-r border-zinc-200 px-3 py-2 dark:border-zinc-800">05.2026</td>
                                            <td class="border-r border-zinc-200 px-3 py-2 dark:border-zinc-800">Наличные</td>
                                            <td class="border-r border-zinc-200 px-3 py-2 text-right font-semibold dark:border-zinc-800">2 500.00 KZT</td>
                                            <td class="px-3 py-2">26.05.2026</td>
                                        </tr>
                                        <tr>
                                            <td class="border-r border-zinc-200 px-3 py-2 font-semibold dark:border-zinc-800">Корректировка</td>
                                            <td class="border-r border-zinc-200 px-3 py-2 dark:border-zinc-800">05.2026</td>
                                            <td class="border-r border-zinc-200 px-3 py-2 dark:border-zinc-800">-</td>
                                            <td class="border-r border-zinc-200 px-3 py-2 text-right font-semibold dark:border-zinc-800">-500.00 KZT</td>
                                            <td class="px-3 py-2">27.05.2026</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-zinc-200 p-5 dark:border-zinc-800">
                        <h3 class="text-lg font-semibold">Начисления и квитанции</h3>
                        <div class="mt-4 overflow-x-auto rounded-2xl border border-zinc-200 dark:border-zinc-800">
                            <table class="w-full min-w-[58rem] text-left text-xs">
                                <thead class="bg-zinc-100 text-[11px] uppercase tracking-wide text-zinc-600 dark:bg-zinc-950 dark:text-zinc-300">
                                    <tr>
                                        <th class="border-b border-r border-zinc-200 px-3 py-2 dark:border-zinc-800">Документ</th>
                                        <th class="border-b border-r border-zinc-200 px-3 py-2 dark:border-zinc-800">Период</th>
                                        <th class="border-b border-r border-zinc-200 px-3 py-2 text-right dark:border-zinc-800">Начислено</th>
                                        <th class="border-b border-r border-zinc-200 px-3 py-2 text-right dark:border-zinc-800">Оплачено</th>
                                        <th class="border-b border-r border-zinc-200 px-3 py-2 text-right dark:border-zinc-800">Кон. сальдо</th>
                                        <th class="border-b border-zinc-200 px-3 py-2 dark:border-zinc-800">Дата</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd:bg-zinc-50/70 dark:odd:bg-zinc-950/60">
                                        <td class="border-r border-zinc-200 px-3 py-2 font-semibold dark:border-zinc-800">Квитанция 202605-100010</td>
                                        <td class="border-r border-zinc-200 px-3 py-2 dark:border-zinc-800">05.2026</td>
                                        <td class="border-r border-zinc-200 px-3 py-2 text-right dark:border-zinc-800">6 435.00 KZT</td>
                                        <td class="border-r border-zinc-200 px-3 py-2 text-right dark:border-zinc-800">2 500.00 KZT</td>
                                        <td class="border-r border-zinc-200 px-3 py-2 text-right font-semibold dark:border-zinc-800">3 435.00 KZT</td>
                                        <td class="px-3 py-2">31.05.2026</td>
                                    </tr>
                                    <tr>
                                        <td class="px-3 py-4 text-center text-zinc-500" colspan="6">Пустое состояние: «Нет квитанций.»</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <section class="overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-col gap-4 border-b border-zinc-200 p-6 dark:border-zinc-800 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.22em] text-teal-800 dark:text-teal-300">ReceiptResource</p>
                        <h2 class="mt-2 text-3xl font-semibold tracking-tight">Печать квитанций A5</h2>
                        <p class="mt-3 max-w-2xl text-sm text-zinc-600 dark:text-zinc-300">
                            Раздел «Квитанции» доступен в навигации. Один лист A5 содержит два компактных экземпляра: для организации и для абонента. Bulk-печать в таблице квитанций использует тот же шаблон для выбранных строк и раскладывает экземпляры на A4 сеткой 2×4 — до 8 экземпляров на листе.
                        </p>
                    </div>

                    <button class="rounded-md bg-zinc-950 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-zinc-800 dark:bg-zinc-100 dark:text-zinc-950 dark:hover:bg-white">
                        Печатать PDF
                    </button>
                </div>

                <div class="grid gap-4 border-b border-zinc-200 p-6 dark:border-zinc-800 lg:grid-cols-[minmax(0,1fr)_18rem]">
                    <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-amber-700 dark:text-amber-300">Bulk action</p>
                        <h3 class="mt-2 text-lg font-semibold tracking-tight">Печатать выбранные / по фильтру</h3>
                        <p class="mt-2 text-sm leading-6 text-zinc-500 dark:text-zinc-400">
                            Оператор фильтрует таблицу квитанций по периоду, региону, улице или контроллеру, печатает все строки текущего фильтра или выбирает конкретные строки для bulk-печати без перерасчёта.
                        </p>

                        <div class="mt-5 grid gap-2">
                            <label class="text-sm font-medium">Текущий фильтр</label>
                            <div class="rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm shadow-sm dark:border-zinc-700 dark:bg-zinc-950">
                                05.2026 · Регион Север · ул. Абая · 24 квитанции
                            </div>
                        </div>

                        <button class="mt-5 rounded-lg bg-zinc-950 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-zinc-800 dark:bg-zinc-100 dark:text-zinc-950 dark:hover:bg-white">
                            Печатать по фильтру
                        </button>

                        <div class="mt-6 grid gap-3">
                            <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-teal-200 bg-teal-50 px-3 py-2 text-sm dark:border-teal-500/30 dark:bg-teal-500/10">
                                <span class="font-medium text-teal-900 dark:text-teal-100">Выбрано 10 000 записей · выбор остаётся после отказа</span>
                                <button class="rounded-md border border-zinc-300 bg-white px-3 py-1 text-xs font-semibold shadow-sm dark:border-zinc-700 dark:bg-zinc-900">Печатать выбранные</button>
                            </div>

                            <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 shadow-sm dark:border-emerald-500/30 dark:bg-emerald-500/10">
                                <p class="text-sm font-semibold text-emerald-900 dark:text-emerald-100">Печать выбранных квитанций открыта в новой вкладке</p>
                                <p class="mt-1 text-sm text-emerald-800 dark:text-emerald-200">Если вкладка не открылась, нажмите «Открыть».</p>
                                <a href="#" class="mt-2 inline-block text-sm font-semibold text-emerald-900 underline underline-offset-2 dark:text-emerald-100">Открыть</a>
                            </div>

                            <div class="rounded-lg border border-red-200 bg-red-50 p-4 shadow-sm dark:border-red-900/60 dark:bg-red-950/30">
                                <p class="text-sm font-semibold text-red-800 dark:text-red-200">Выбрано больше 10 000 квитанций</p>
                                <p class="mt-1 text-sm text-red-700 dark:text-red-300">
                                    Сузьте выбор или используйте «Печатать по фильтру»: одна массовая печать выбранных строк ограничена 10 000 квитанциями. Уведомление не исчезает само, отмеченные строки остаются отмеченными.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm leading-6 text-amber-950 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-100">
                        <h3 class="font-semibold">Состояния</h3>
                        <ul class="mt-3 list-disc space-y-2 pl-5">
                            <li>Выбран любой фильтр: появляется «Печатать по фильтру».</li>
                            <li>Выбран контроллер: печатаются квитанции абонентов из его зоны ответственности.</li>
                            <li>Выбраны квитанции: доступно «Печатать выбранные» — печать открывается в новой вкладке, выбор снимается.</li>
                            <li>Выбрано больше 10 000 квитанций: печать не открывается, выбор строк остаётся.</li>
                            <li>В строке таблицы нет стандартного просмотра, только действие «Печать».</li>
                            <li>Массовая печать: лист A4, сетка 2×4, до 8 экземпляров (8 квитанций при одном экземпляре, 4 — при двух).</li>
                            <li>Нет квитанций: показывается пустое состояние.</li>
                            <li>Больше 10 000 квитанций: вместо печати — «Слишком много квитанций для одной печати» с просьбой сузить фильтры.</li>
                            <li>Сбой во время выдачи: «Печать прервана», листы и кнопка печати скрыты, автопечати нет.</li>
                            <li>Чужая квитанция: доступ закрыт tenant-проверкой.</li>
                        </ul>

                        <div class="mt-4 grid aspect-[210/297] w-28 grid-cols-2 grid-rows-4 gap-0.5 rounded-sm bg-white p-1 shadow-sm dark:bg-zinc-100" aria-label="Схема листа A4 массовой печати">
                            @foreach (range(1, 8) as $cellNumber)
                                <div class="flex items-center justify-center border border-dashed border-zinc-400 text-[8px] font-semibold text-zinc-500">{{ $cellNumber }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="border-b border-zinc-200 p-6 dark:border-zinc-800">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-amber-700 dark:text-amber-300">Массовая печать: превышен предел</p>
                    <section class="mt-3 rounded-2xl border border-dashed border-amber-300 bg-amber-50 p-8 text-center shadow-sm dark:border-amber-500/40 dark:bg-amber-500/10">
                        <h2 class="text-xl font-semibold tracking-tight text-amber-950 dark:text-amber-100">Слишком много квитанций для одной печати</h2>
                        <p class="mt-2 text-sm text-amber-900 dark:text-amber-200">
                            Выбрано 12 480 квитанций, а за один раз можно напечатать не больше 10 000.
                            Сузьте фильтры — выберите регион, улицу или контроллера — или отметьте меньше квитанций и напечатайте их частями.
                        </p>
                    </section>

                    <p class="mt-6 text-xs font-semibold uppercase tracking-[0.22em] text-rose-700 dark:text-rose-300">Массовая печать: сбой во время выдачи</p>
                    <section class="mt-3 rounded-2xl border border-dashed border-rose-300 bg-rose-50 p-8 text-center shadow-sm dark:border-rose-500/40 dark:bg-rose-500/10">
                        <h2 class="text-xl font-semibold tracking-tight text-rose-950 dark:text-rose-100">Печать прервана</h2>
                        <p class="mt-2 text-sm text-rose-900 dark:text-rose-200">
                            Не удалось сформировать все квитанции, поэтому листы скрыты и не печатаются.
                            Обновите страницу, чтобы сформировать печать заново; если ошибка повторится, сузьте фильтры или обратитесь к администратору.
                        </p>
                    </section>
                </div>

                <div class="bg-stone-100 p-6 dark:bg-zinc-950">
                    <div class="receipt-sheet">
                        @foreach (['Для организации', 'Для абонента'] as $copyTitle)
                            <article class="receipt-copy flex flex-col rounded-xl border border-zinc-900 bg-white p-4 text-[10px] leading-tight text-zinc-950 shadow-sm dark:border-zinc-200 dark:bg-white">
                                <header class="grid grid-cols-[minmax(0,1fr)_10.5rem] gap-3 border-b border-zinc-900 pb-2">
                                    <div>
                                        <p class="text-[9px] font-bold uppercase tracking-[0.18em] text-zinc-500">{{ $copyTitle }}</p>
                                        <p class="mt-1 text-[9px] font-semibold uppercase tracking-[0.12em] text-zinc-500">Квитанция на оплату коммунальной услуги</p>
                                        <h3 class="mt-1 text-base font-bold tracking-tight">ТОО Водоканал</h3>
                                        <p class="mt-0.5 text-[10px] text-zinc-600">Алматы, Абая 10</p>
                                    </div>

                                    <dl class="grid grid-cols-[3.4rem_1fr] gap-x-1 gap-y-1 text-[10px]">
                                        <dt class="text-zinc-500">Номер</dt>
                                        <dd class="font-semibold">202605-100010</dd>
                                        <dt class="text-zinc-500">Период</dt>
                                        <dd class="font-semibold">05.2026</dd>
                                        <dt class="text-zinc-500">Дата</dt>
                                        <dd class="font-semibold">14.06.2026</dd>
                                    </dl>
                                </header>

                                <div class="grid grid-cols-2 gap-3 border-b border-zinc-300 py-2">
                                    <section>
                                        <h4 class="text-[10px] font-bold uppercase tracking-wide">Абонент</h4>
                                        <dl class="mt-1 grid grid-cols-[4.8rem_1fr] gap-x-1 gap-y-0.5 text-[9px]">
                                            <dt class="text-zinc-500">Лицевой счёт</dt>
                                            <dd class="font-semibold">100010</dd>
                                            <dt class="text-zinc-500">Абонент</dt>
                                            <dd class="font-semibold">Иванов Иван</dd>
                                            <dt class="text-zinc-500">Адрес</dt>
                                            <dd class="font-semibold">Алматы, Абая 10</dd>
                                            <dt class="text-zinc-500">Услуга</dt>
                                            <dd class="font-semibold">Водоснабжение</dd>
                                        </dl>
                                    </section>

                                    <section>
                                        <h4 class="text-[10px] font-bold uppercase tracking-wide">Реквизиты</h4>
                                        <dl class="mt-1 grid grid-cols-[3.6rem_1fr] gap-x-1 gap-y-0.5 text-[9px]">
                                            <dt class="text-zinc-500">БИН / ИИН</dt>
                                            <dd class="font-semibold">123456789012</dd>
                                            <dt class="text-zinc-500">Телефон</dt>
                                            <dd class="font-semibold">+7 777 000 00 00</dd>
                                            <dt class="text-zinc-500">IBAN</dt>
                                            <dd class="font-semibold">KZ86125KZT5004100100</dd>
                                        </dl>
                                    </section>
                                </div>

                                <section class="mt-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="text-[10px] font-bold uppercase tracking-wide">Счётчики</h4>
                                        <p class="text-[8px] text-zinc-500">Сформирована: 14.06.2026 10:00</p>
                                    </div>

                                    <div class="mt-1 overflow-hidden rounded-lg border border-zinc-900">
                                        <table class="w-full text-left text-[9px]">
                                            <thead class="bg-zinc-100 uppercase tracking-wide text-zinc-600">
                                                <tr>
                                                    <th class="border-b border-r border-zinc-900 px-2 py-1.5">№ счётчика</th>
                                                    <th class="border-b border-r border-zinc-900 px-2 py-1.5 text-right">Предыдущее</th>
                                                    <th class="border-b border-r border-zinc-900 px-2 py-1.5 text-right">Текущее</th>
                                                    <th class="border-b border-r border-zinc-900 px-2 py-1.5 text-right">Расход</th>
                                                    <th class="border-b border-r border-zinc-900 px-2 py-1.5 text-right">Тариф</th>
                                                    <th class="border-b border-zinc-900 px-2 py-1.5 text-right">Сумма</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="border-r border-zinc-900 px-2 py-1.5 font-semibold">MTR-100010</td>
                                                    <td class="border-r border-zinc-900 px-2 py-1.5 text-right">100</td>
                                                    <td class="border-r border-zinc-900 px-2 py-1.5 text-right">120</td>
                                                    <td class="border-r border-zinc-900 px-2 py-1.5 text-right">20</td>
                                                    <td class="border-r border-zinc-900 px-2 py-1.5 text-right">90.00 KZT</td>
                                                    <td class="px-2 py-1.5 text-right font-bold">1 800.00 KZT</td>
                                                </tr>
                                                <tr class="bg-zinc-50 font-bold">
                                                    <td class="border-t border-r border-zinc-900 px-2 py-1.5" colspan="3">Итого</td>
                                                    <td class="border-t border-r border-zinc-900 px-2 py-1.5 text-right">20</td>
                                                    <td class="border-t border-r border-zinc-900 px-2 py-1.5"></td>
                                                    <td class="border-t border-zinc-900 px-2 py-1.5 text-right">1 800.00 KZT</td>
                                                </tr>
                                                <tr>
                                                    <td class="border-t border-r border-zinc-900 px-2 py-1 font-semibold" colspan="5">Долг</td>
                                                    <td class="border-t border-zinc-900 px-2 py-1 text-right font-semibold">0.00 KZT</td>
                                                </tr>
                                                <tr>
                                                    <td class="border-t border-r border-zinc-900 px-2 py-1 font-semibold" colspan="5">Оплачено</td>
                                                    <td class="border-t border-zinc-900 px-2 py-1 text-right font-semibold">0.00 KZT</td>
                                                </tr>
                                                <tr class="bg-zinc-50 font-bold">
                                                    <td class="border-t border-r border-zinc-900 px-2 py-1.5" colspan="5">К оплате</td>
                                                    <td class="border-t border-zinc-900 px-2 py-1.5 text-right">1 800.00 KZT</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </section>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-col gap-4 border-b border-zinc-200 p-6 dark:border-zinc-800 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.22em] text-emerald-800 dark:text-emerald-300">ReceiptTemplatePage</p>
                        <h2 class="mt-2 text-3xl font-semibold tracking-tight">Конструктор шаблона квитанции</h2>
                        <p class="mt-3 max-w-2xl text-sm text-zinc-600 dark:text-zinc-300">
                            Страница «Шаблон квитанции» в панели организации с визуальным редактором GrapesJS: перетаскивание элементов и переменных из палитры, правка текста на холсте, свои стили. Палитра содержит все данные квитанции (организация, абонент, суммы), таблицу счётчиков, логотип и QR-код; предпросмотр показывает шаблон на реальных данных.
                        </p>
                    </div>
                </div>

                <div class="grid gap-4 border-b border-zinc-200 p-6 dark:border-zinc-800 lg:grid-cols-2">
                    <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-emerald-700 dark:text-emerald-300">Стандартный шаблон</p>
                        <h3 class="mt-2 text-lg font-semibold tracking-tight">Стандартный шаблон</h3>
                        <p class="mt-2 text-sm leading-6 text-zinc-500 dark:text-zinc-400">
                            HTML-шаблон по умолчанию с плейсхолдерами @verbatim{{переменная}}@endverbatim: шапка, абонент и реквизиты, таблица счётчиков, итоги. Используется, пока организация не сохранила свой шаблон, и служит стартовым содержимым редактора.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-emerald-700 dark:text-emerald-300">Свой шаблон</p>
                        <h3 class="mt-2 text-lg font-semibold tracking-tight">Свой шаблон</h3>
                        <p class="mt-2 text-sm leading-6 text-zinc-500 dark:text-zinc-400">
                            Визуальный редактор GrapesJS на странице «Шаблон квитанции» (ReceiptTemplatePage): перетаскивание элементов и переменных из палитры, правка текста на холсте, свои стили. Сервер санитизирует HTML и подставляет значения с экранированием; предпросмотр — на последней квитанции организации.
                        </p>
                    </div>
                </div>
            </section>

            <section class="overflow-hidden rounded-lg border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-col gap-3 border-b border-zinc-200 p-4 dark:border-zinc-800 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">BillingPeriodResource</p>
                        <h2 class="text-base font-semibold">Расчётные месяцы</h2>
                        <p class="mt-2 max-w-2xl text-sm text-zinc-500 dark:text-zinc-400">
                            После успешного закрытия следующий месяц открывается сам, в той же транзакции, — «Кто открыл» у него пустой. Кнопки «Новый расчётный месяц» здесь нет: она появляется только у организации без единого месяца.
                        </p>
                    </div>
                    <div class="w-full rounded-md border border-dashed border-zinc-300 p-3 text-sm sm:w-72 dark:border-zinc-700">
                        <p class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Организация без месяцев</p>
                        <button class="mt-2 w-full rounded-md bg-amber-600 px-3 py-2 text-sm font-medium text-white hover:bg-amber-700 dark:bg-amber-400 dark:text-zinc-950 dark:hover:bg-amber-300">
                            Новый расчётный месяц
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 p-4 xl:grid-cols-[1fr_22rem]">
                    <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-800">
                        <table class="w-full min-w-180 text-left text-sm">
                            <thead class="bg-zinc-100 text-xs font-semibold uppercase text-zinc-500 dark:bg-zinc-950 dark:text-zinc-400">
                                <tr>
                                    <th class="px-4 py-3">Месяц</th>
                                    <th class="px-4 py-3">Статус</th>
                                    <th class="px-4 py-3">Создано</th>
                                    <th class="px-4 py-3">Ошибок</th>
                                    <th class="px-4 py-3">Закрыт</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                <tr>
                                    <td class="px-4 py-3 font-medium">05.2026</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-medium text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">Открыт</span>
                                        <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">открыт автоматически после закрытия 04.2026</p>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">0</td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">0</td>
                                    <td class="px-4 py-3 text-zinc-400 dark:text-zinc-600">-</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 font-medium">04.2026</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full bg-zinc-200 px-2 py-1 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">Закрыт</span>
                                    </td>
                                    <td class="px-4 py-3">128</td>
                                    <td class="px-4 py-3">0</td>
                                    <td class="px-4 py-3">30.04.2026 18:20</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 font-medium">03.2026</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full bg-rose-100 px-2 py-1 text-xs font-medium text-rose-700 dark:bg-rose-900/60 dark:text-rose-200">Ошибка закрытия</span>
                                    </td>
                                    <td class="px-4 py-3">124</td>
                                    <td class="px-4 py-3">4</td>
                                    <td class="px-4 py-3 text-zinc-400 dark:text-zinc-600">-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 dark:border-amber-900/60 dark:bg-amber-950/20">
                        <p class="text-sm font-medium text-amber-950 dark:text-amber-100">Текущий месяц</p>
                        <div class="mt-4 rounded-md border border-amber-300 bg-white p-3 dark:border-amber-800 dark:bg-zinc-950">
                            <p class="text-xs font-medium uppercase tracking-wide text-amber-700 dark:text-amber-300">Будет закрыт</p>
                            <p class="mt-1 text-2xl font-semibold text-zinc-950 dark:text-zinc-50">05.2026</p>
                            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Статус: открыт</p>
                        </div>
                        <button class="mt-4 w-full rounded-md bg-amber-600 px-3 py-2 text-sm font-medium text-white hover:bg-amber-700 dark:bg-amber-400 dark:text-zinc-950 dark:hover:bg-amber-300">
                            Закрыть месяц
                        </button>
                        <p class="mt-3 text-xs text-amber-800 dark:text-amber-200">
                            Оплаты, показания и корректировки автоматически относятся к 05.2026. Пока он открыт, система не позволит открыть 06.2026.
                        </p>

                        <div class="mt-4 border-t border-amber-300 pt-4 dark:border-amber-800">
                            <p class="text-xs font-medium uppercase tracking-wide text-amber-700 dark:text-amber-300">Пока идёт расчёт</p>
                            <button disabled title="Расчётный месяц закрывается. Дождитесь результата." class="mt-2 w-full cursor-not-allowed rounded-md bg-zinc-200 px-3 py-2 text-sm font-medium text-zinc-500 dark:bg-white/10 dark:text-zinc-400">
                                Закрыть месяц
                            </button>
                            <p class="mt-2 text-xs text-amber-800 dark:text-amber-200">
                                Статус: закрывается. Кнопка недоступна, пока очередь считает начисления.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-xl border border-zinc-200 bg-white shadow-sm ring-1 ring-zinc-950/5 dark:border-white/10 dark:bg-zinc-900 dark:ring-white/10">
                <div class="flex flex-col gap-3 border-b border-zinc-200 p-5 dark:border-white/10 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm text-sky-700 dark:text-sky-300">Уведомления</p>
                        <h2 class="text-base font-semibold">Результат закрытия месяца</h2>
                        <p class="mt-2 max-w-2xl text-sm text-zinc-500 dark:text-zinc-400">
                            Закрытие месяца считается в очереди, поэтому результат приходит операторам организации как уведомление в базе данных.
                        </p>
                    </div>
                    <span class="flex w-fit items-center gap-2 rounded-md bg-sky-100 px-2 py-1 text-xs font-medium text-sky-700 ring-1 ring-sky-600/10 dark:bg-sky-400/10 dark:text-sky-300 dark:ring-sky-400/20">
                        Колокольчик
                        <span class="inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-sky-600 px-1 text-[10px] font-semibold text-white dark:bg-sky-400 dark:text-zinc-950">3</span>
                    </span>
                </div>

                <div class="grid gap-3 p-5 sm:grid-cols-3">
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-900/50 dark:bg-emerald-950/20">
                        <p class="text-sm font-semibold text-emerald-900 dark:text-emerald-100">Месяц закрыт</p>
                        <p class="mt-1 text-xs text-emerald-800 dark:text-emerald-200">
                            Расчётный месяц: 05.2026. Активных абонентов: 12 480. Создано начислений: 12 480. Пропущено ранее созданных: 0. Ошибок данных: 0.
                        </p>
                    </div>

                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-900/50 dark:bg-amber-950/20">
                        <p class="text-sm font-semibold text-amber-900 dark:text-amber-100">Месяц закрыт с ошибками</p>
                        <p class="mt-1 text-xs text-amber-800 dark:text-amber-200">
                            Расчётный месяц: 05.2026. Активных абонентов: 12 480. Создано начислений: 0. Ошибок данных: 37. Откройте отчёт ошибок в разделе «Расчётные месяцы».
                        </p>
                    </div>

                    <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 dark:border-rose-900/50 dark:bg-rose-950/20">
                        <p class="text-sm font-semibold text-rose-900 dark:text-rose-100">Не удалось закрыть месяц</p>
                        <p class="mt-1 text-xs text-rose-800 dark:text-rose-200">
                            Расчётный месяц: 05.2026. Закрытие прервано технической ошибкой, начисления не созданы. Запустите закрытие месяца заново.
                        </p>
                        <p class="mt-2 text-xs text-rose-800 dark:text-rose-200">
                            Расчётный месяц: 05.2026. Не удалось открыть следующий расчётный месяц 06.2026, поэтому закрытие отменено и начисления не созданы. Запустите закрытие месяца заново.
                        </p>
                    </div>
                </div>
            </section>

            <section class="rounded-xl border border-zinc-200 bg-white shadow-sm ring-1 ring-zinc-950/5 dark:border-white/10 dark:bg-zinc-900 dark:ring-white/10">
                <div class="flex flex-col gap-3 border-b border-zinc-200 p-5 dark:border-white/10 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm text-rose-700 dark:text-rose-300">Расчётные месяцы</p>
                        <h2 class="text-base font-semibold">Отчёт ошибок закрытия</h2>
                        <p class="mt-2 max-w-2xl text-sm text-zinc-500 dark:text-zinc-400">
                            Отдельная страница показывает сводку, разбивку по стабильным кодам ошибок и постраничную таблицу по абонентам с выгрузкой в Excel.
                        </p>
                    </div>
                    <span class="w-fit rounded-md bg-rose-100 px-2 py-1 text-xs font-medium text-rose-700 ring-1 ring-rose-600/10 dark:bg-rose-400/10 dark:text-rose-300 dark:ring-rose-400/20">Ошибка закрытия</span>
                </div>

                <div class="p-5">
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="rounded-xl border border-zinc-200 bg-zinc-50 p-4 dark:border-white/10 dark:bg-white/5">
                            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Расчётный месяц</div>
                            <div class="mt-1 text-lg font-semibold text-zinc-950 dark:text-white">03.2026</div>
                        </div>
                        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 dark:border-rose-900/50 dark:bg-rose-950/20">
                            <div class="text-xs font-medium text-rose-700 dark:text-rose-300">Ошибок данных</div>
                            <div class="mt-1 text-lg font-semibold text-rose-700 dark:text-rose-300">11 166</div>
                        </div>
                        <div class="rounded-xl border border-zinc-200 bg-zinc-50 p-4 dark:border-white/10 dark:bg-white/5">
                            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Статус</div>
                            <div class="mt-2">
                                <span class="rounded-md bg-rose-100 px-2 py-1 text-xs font-medium text-rose-700 ring-1 ring-rose-600/10 dark:bg-rose-400/10 dark:text-rose-300 dark:ring-rose-400/20">Ошибка закрытия</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 rounded-xl border border-zinc-200 bg-white p-5 shadow-sm ring-1 ring-zinc-950/5 dark:border-white/10 dark:bg-zinc-900 dark:ring-white/10">
                        <h3 class="text-sm font-semibold text-zinc-950 dark:text-white">Причины ошибок</h3>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Сколько абонентов остановились на каждой причине.</p>

                        <ul class="mt-3 divide-y divide-zinc-200 dark:divide-white/10">
                            <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                                <div class="min-w-0">
                                    <div class="text-sm font-medium text-zinc-950 dark:text-white">Не найдены активные счётчики по услуге организации.</div>
                                    <div class="mt-1">
                                        <span class="rounded-md bg-amber-100 px-2 py-1 text-xs font-medium text-amber-700 ring-1 ring-amber-600/10 dark:bg-amber-400/10 dark:text-amber-300 dark:ring-amber-400/20">missing_active_meters</span>
                                    </div>
                                </div>
                                <div class="text-lg font-semibold text-zinc-950 dark:text-white">11 164</div>
                            </li>
                            <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                                <div class="min-w-0">
                                    <div class="text-sm font-medium text-zinc-950 dark:text-white">Не указана фиксированная сумма.</div>
                                    <div class="mt-1">
                                        <span class="rounded-md bg-amber-100 px-2 py-1 text-xs font-medium text-amber-700 ring-1 ring-amber-600/10 dark:bg-amber-400/10 dark:text-amber-300 dark:ring-amber-400/20">missing_fixed_amount</span>
                                    </div>
                                </div>
                                <div class="text-lg font-semibold text-zinc-950 dark:text-white">2</div>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-5 overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm ring-1 ring-zinc-950/5 dark:border-white/10 dark:bg-zinc-900 dark:ring-white/10">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-200 divide-y divide-zinc-200 text-left text-sm dark:divide-white/5">
                                <thead>
                                    <tr class="bg-zinc-50 dark:bg-white/5">
                                        <th class="px-4 py-3 font-semibold text-zinc-950 dark:text-white">Лицевой счёт</th>
                                        <th class="px-4 py-3 font-semibold text-zinc-950 dark:text-white">ФИО</th>
                                        <th class="px-4 py-3 font-semibold text-zinc-950 dark:text-white">Тип начисления</th>
                                        <th class="px-4 py-3 font-semibold text-zinc-950 dark:text-white">Код ошибки</th>
                                        <th class="px-4 py-3 font-semibold text-zinc-950 dark:text-white">Причина</th>
                                        <th class="px-4 py-3 font-semibold text-zinc-950 dark:text-white">Контекст</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200 dark:divide-white/5">
                                    <tr class="transition hover:bg-zinc-50 dark:hover:bg-white/5">
                                        <td class="px-4 py-4 align-top text-zinc-950 dark:text-white">80502</td>
                                        <td class="px-4 py-4 align-top text-zinc-950 dark:text-white">Без суммы</td>
                                        <td class="px-4 py-4 align-top">
                                            <span class="rounded-md bg-zinc-100 px-2 py-1 text-xs font-medium text-zinc-700 ring-1 ring-zinc-600/10 dark:bg-white/10 dark:text-zinc-200 dark:ring-white/20">Фиксированная сумма</span>
                                        </td>
                                        <td class="px-4 py-4 align-top">
                                            <span class="rounded-md bg-amber-100 px-2 py-1 text-xs font-medium text-amber-700 ring-1 ring-amber-600/10 dark:bg-amber-400/10 dark:text-amber-300 dark:ring-amber-400/20">missing_fixed_amount</span>
                                        </td>
                                        <td class="min-w-80 whitespace-normal px-4 py-4 align-top text-zinc-700 dark:text-zinc-200">Не указана фиксированная сумма.</td>
                                        <td class="px-4 py-4 align-top text-zinc-500 dark:text-zinc-400">-</td>
                                    </tr>
                                    <tr class="transition hover:bg-zinc-50 dark:hover:bg-white/5">
                                        <td class="px-4 py-4 align-top text-zinc-950 dark:text-white">90002</td>
                                        <td class="px-4 py-4 align-top text-zinc-950 dark:text-white">Иванов Иван</td>
                                        <td class="px-4 py-4 align-top">
                                            <span class="rounded-md bg-zinc-100 px-2 py-1 text-xs font-medium text-zinc-700 ring-1 ring-zinc-600/10 dark:bg-white/10 dark:text-zinc-200 dark:ring-white/20">По счётчику</span>
                                        </td>
                                        <td class="px-4 py-4 align-top">
                                            <span class="rounded-md bg-amber-100 px-2 py-1 text-xs font-medium text-amber-700 ring-1 ring-amber-600/10 dark:bg-amber-400/10 dark:text-amber-300 dark:ring-amber-400/20">missing_meter_reading</span>
                                        </td>
                                        <td class="min-w-80 whitespace-normal px-4 py-4 align-top text-zinc-700 dark:text-zinc-200">Нет показания счётчика MTR-90002-2 за период.</td>
                                        <td class="min-w-60 whitespace-normal px-4 py-4 align-top text-zinc-700 dark:text-zinc-200">meter_id: 42; meter_number: MTR-90002-2</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-zinc-200 px-4 py-3 text-sm text-zinc-500 dark:border-white/10 dark:text-zinc-400">
                            <span>Показано с 1 по 50 из 11 166</span>
                            <div class="flex items-center gap-1">
                                <span class="rounded-md bg-amber-100 px-2 py-1 text-xs font-medium text-amber-700 ring-1 ring-amber-600/10 dark:bg-amber-400/10 dark:text-amber-300 dark:ring-amber-400/20">1</span>
                                <span class="rounded-md px-2 py-1 text-xs font-medium ring-1 ring-zinc-950/10 dark:ring-white/20">2</span>
                                <span class="rounded-md px-2 py-1 text-xs font-medium ring-1 ring-zinc-950/10 dark:ring-white/20">3</span>
                                <span class="px-1 text-xs">…</span>
                                <span class="rounded-md px-2 py-1 text-xs font-medium ring-1 ring-zinc-950/10 dark:ring-white/20">224</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-lg border border-dashed border-zinc-300 bg-white p-6 text-center dark:border-zinc-700 dark:bg-zinc-900">
                    <h2 class="text-base font-semibold">Empty State</h2>
                    <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">No records match the current filters.</p>
                </div>
                <div class="rounded-lg border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">
                    <h2 class="text-base font-semibold">Loading State</h2>
                    <div class="mt-4 flex flex-col gap-3">
                        <div class="h-3 rounded bg-zinc-200 dark:bg-zinc-800"></div>
                        <div class="h-3 w-2/3 rounded bg-zinc-200 dark:bg-zinc-800"></div>
                        <div class="h-3 w-5/6 rounded bg-zinc-200 dark:bg-zinc-800"></div>
                    </div>
                </div>
                <div class="rounded-lg border border-red-200 bg-red-50 p-6 text-red-950 dark:border-red-900/60 dark:bg-red-950/30 dark:text-red-100">
                    <h2 class="text-base font-semibold">Error State</h2>
                    <p class="mt-2 text-sm text-red-800 dark:text-red-200">The request could not be completed.</p>
                </div>
            </section>
        </main>
    </body>
</html>
