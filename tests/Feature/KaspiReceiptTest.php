<?php

use App\Actions\BuildReceiptPdfHtml;
use App\Actions\BuildReceiptPrintViewData;
use App\Kaspi\KaspiActivity;
use App\Models\Client;
use App\Models\Organization;
use App\Models\Receipt;
use App\Models\ReceiptTemplate;
use App\Models\UtilityService;
use App\Support\ReceiptTemplateImageStorage;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;

uses(RefreshDatabase::class);

// Kaspi and the web server in front of the application, as in KaspiOnlineTest.
const KASPI_RECEIPT_TEST_IP = '194.187.247.152';
const KASPI_RECEIPT_TEST_PROXY = '172.18.0.1';

const KASPI_RECEIPT_FAKE_PDF = "%PDF-1.7\n% квитанция в тесте\n%%EOF\n";

beforeEach(function (): void {
    $this->travelTo(now()->setDate(2026, 12, 5)->setTime(10, 15, 20));
    config([
        'trustedproxy.proxies' => [KASPI_RECEIPT_TEST_PROXY],
        'trustedproxy.configured' => [KASPI_RECEIPT_TEST_PROXY],
    ]);

    // The disk keeps its address of the site, as on the server: APP_URL/storage/...
    Storage::fake(ReceiptTemplateImageStorage::disk(), ['url' => config('filesystems.disks.public.url')]);

    // One stub for Gotenberg — the first stub of Http::fake() wins — whose answer a test may change.
    $this->gotenberg = fn (): PromiseInterface => Http::response(KASPI_RECEIPT_FAKE_PDF, 200, ['Content-Type' => 'application/pdf']);
    Http::preventStrayRequests();
    Http::fake(['*gotenberg:3000/*' => fn (HttpRequest $request, array $options): mixed => ($this->gotenberg)($request, $options)]);
});

/**
 * @return array{organization: Organization, utilityService: UtilityService}
 */
function kaspiReceiptOrganization(bool $enabled = true): array
{
    $organization = Organization::factory()->create();
    $organization->forceFill(['kaspi_enabled' => $enabled])->save();
    $utilityService = UtilityService::factory()->for($organization)->create();

    return compact('organization', 'utilityService');
}

/**
 * @param  array<string, mixed>  $attributes
 */
function kaspiReceiptClient(Organization $organization, UtilityService $utilityService, array $attributes = []): Client
{
    static $number = 0;
    $number++;

    $client = Client::factory()->for($organization)->for($utilityService)->create([
        'account_number' => '100417',
        'name' => 'Иванов Илья Игоревич',
        'status' => 'active',
        'billing_type' => 'meter',
        'iin' => sprintf('9001013%05d', $number),
        'phone' => sprintf('+7701%07d', $number),
        ...$attributes,
    ]);

    expect($client->organization_id)->toBe($organization->id);

    return $client;
}

/**
 * A saved receipt of the subscriber for the billing period «YYYYMM».
 *
 * @param  array<string, mixed>  $attributes
 */
function kaspiReceiptOf(Client $client, string $period, array $attributes = []): Receipt
{
    $receipt = Receipt::factory()->create([
        'organization_id' => $client->organization_id,
        'client_id' => $client->id,
        'period' => $period,
        'receipt_number' => $period.'-'.$client->account_number,
        'account_number' => $client->account_number,
        'client_name' => $client->name,
        'billing_type' => 'meter',
        'volume' => 8,
        'tariff_price' => 150,
        'amount' => 1200,
        'paid_amount' => 0,
        'adjustment_amount' => 0,
        'opening_balance' => 3050,
        'closing_balance' => 4250,
        ...$attributes,
    ]);

    expect($receipt->organization_id)->toBe($client->organization_id);

    return $receipt;
}

/**
 * A request as the web server passes it on: from the proxy's address, with the
 * client's address in X-Forwarded-For.
 */
function kaspiReceiptGet(Organization|string $organization, string $query, string $ip = KASPI_RECEIPT_TEST_IP, string $method = 'GET', string $remoteAddress = KASPI_RECEIPT_TEST_PROXY): TestResponse
{
    $uid = $organization instanceof Organization ? $organization->kaspi_uid : $organization;

    return test()->call($method, '/kaspi/'.$uid.'/getreceipt?'.$query, server: [
        'REMOTE_ADDR' => $remoteAddress,
        'HTTP_X_FORWARDED_FOR' => $ip,
    ]);
}

function kaspiReceiptQuery(string $txnId = '48213377190', string $account = '100417'): string
{
    return "txn_id={$txnId}&account={$account}";
}

function kaspiReceiptSent(string $txnId = '48213377190', string $filename = '100417_202611 - квитанция.pdf'): string
{
    return '{"txn_id":'.$txnId.',"result":0,"comment":"Квитанция сформирована!","data":"'.base64_encode(KASPI_RECEIPT_FAKE_PDF).'","filename":"'.$filename.'"}';
}

function kaspiReceiptNotFound(string $txnId = '48213377190'): string
{
    return '{"txn_id":'.($txnId === '' ? '""' : $txnId).',"result":1,"comment":"Квитанция не найдена"}';
}

function kaspiReceiptFailed(string $txnId = '48213377190'): string
{
    return '{"txn_id":'.$txnId.',"result":1,"comment":"Ошибка формирования квитанции!"}';
}

/**
 * The HTML pages that went to Gotenberg.
 *
 * @return list<string>
 */
function kaspiReceiptSentHtml(): array
{
    return Http::recorded()
        ->map(fn (array $pair): string => (string) collect($pair[0]->data())->firstWhere('name', 'files')['contents'])
        ->values()
        ->all();
}

/**
 * A 1×1 PNG with its own colour, so every picture has its own bytes.
 */
function kaspiReceiptPng(int $red): string
{
    $chunk = fn (string $type, string $data): string => pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));

    return "\x89PNG\r\n\x1a\n"
        .$chunk('IHDR', pack('NNCCCCC', 1, 1, 8, 2, 0, 0, 0))
        .$chunk('IDAT', (string) gzcompress("\x00".chr($red)."\x00\x00"))
        .$chunk('IEND', '');
}

// --- Ответ 0 -------------------------------------------------------------------

test('getreceipt отдаёт PDF последней по расчётному периоду квитанции абонента в формате протокола', function (): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    $client = kaspiReceiptClient($organization, $utilityService);

    closedBillingPeriodFor($organization, '202609');
    closedBillingPeriodFor($organization, '202610');

    // Saved out of order: the latest by billing period wins, not the latest saved.
    kaspiReceiptOf($client, '202609');
    kaspiReceiptOf($client, '202611');
    kaspiReceiptOf($client, '202610');

    $response = kaspiReceiptGet($organization, kaspiReceiptQuery())
        ->assertOk()
        ->assertHeader('Content-Type', 'application/json; charset=utf-8');

    expect($response->getContent())->toBe(kaspiReceiptSent())
        ->and($response->headers->get('Cache-Control'))->toContain('no-store')
        ->and($response->headers->getCookies())->toBe([])
        ->and(base64_decode($response->json('data')))->toBe(KASPI_RECEIPT_FAKE_PDF)
        // A number, digits as they came.
        ->and($response->json('txn_id'))->toBe(48213377190);

    Http::assertSentCount(1);
    Http::assertSent(fn (HttpRequest $request): bool => $request->url() === 'http://gotenberg:3000/forms/chromium/convert/html'
        && $request->method() === 'POST'
        && $request->hasFile('files', filename: 'index.html')
        && collect($request->data())->firstWhere('name', 'preferCssPageSize')['contents'] === 'true');

    [$html] = kaspiReceiptSentHtml();

    expect($html)->toContain('202611-100417')
        ->not->toContain('202610-100417')
        ->not->toContain('202609-100417');
});

test('одинаковый лицевой счёт в двух организациях — каждая отдаёт квитанцию только своего абонента', function (): void {
    ['organization' => $first, 'utilityService' => $firstService] = kaspiReceiptOrganization();
    ['organization' => $second, 'utilityService' => $secondService] = kaspiReceiptOrganization();

    kaspiReceiptOf(kaspiReceiptClient($first, $firstService, ['name' => 'Абонент Первой']), '202611');
    kaspiReceiptOf(kaspiReceiptClient($second, $secondService, ['name' => 'Абонент Второй']), '202610');

    expect(kaspiReceiptGet($first, kaspiReceiptQuery('48213377190'))->getContent())->toBe(kaspiReceiptSent('48213377190'))
        ->and(kaspiReceiptGet($second, kaspiReceiptQuery('48213377191'))->getContent())->toBe(kaspiReceiptSent('48213377191', '100417_202610 - квитанция.pdf'));

    [$firstHtml, $secondHtml] = kaspiReceiptSentHtml();

    expect($firstHtml)->toContain('Абонент Первой')->not->toContain('Абонент Второй')
        ->and($secondHtml)->toContain('Абонент Второй')->not->toContain('Абонент Первой');
});

test('абонент с сохранённой квитанцией получает её при любом текущем типе расчёта', function (string $billingType): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();

    // The receipt is from the time the subscriber was billed by the meter.
    $client = kaspiReceiptClient($organization, $utilityService);
    kaspiReceiptOf($client, '202611');
    $client->forceFill(['billing_type' => $billingType])->save();

    expect(kaspiReceiptGet($organization, kaspiReceiptQuery())->getContent())->toBe(kaspiReceiptSent());
})->with(['fixed', 'per_person', 'meter']);

test('txn_id 0 возвращается числом 0', function (): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    expect(kaspiReceiptGet($organization, kaspiReceiptQuery('0'))->getContent())->toBe(kaspiReceiptSent('0'));
});

// --- HTML для Gotenberg ------------------------------------------------------

test('PDF — тот же шаблон организации, что печать одной квитанции: один экземпляр «Для абонента», стили A5, без кнопок и скрипта печати', function (?int $copiesPerPage): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();

    if ($copiesPerPage !== null) {
        ReceiptTemplate::factory()->for($organization)->create([
            'html' => '<div class="rt-own"><p class="rt-own-copy">{{copy_title}}</p><p>Свой шаблон, счёт {{account_number}}</p>{{meters_table}}</div>',
            'css' => '.rt-own { font-size: 11px; }',
            'copies_per_page' => $copiesPerPage,
        ]);
    }

    $receipt = kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    expect(kaspiReceiptGet($organization, kaspiReceiptQuery())->json('result'))->toBe(0);

    [$html] = kaspiReceiptSentHtml();

    // The very copy «Для абонента» of the print of one receipt.
    $print = app(BuildReceiptPrintViewData::class)->handle($receipt->fresh());

    expect($html)->toContain($print['renderedCopies']['Для абонента'])
        ->toContain($print['templateCss'])
        ->and(substr_count($html, 'data-receipt-copy='))->toBe(1)
        ->and($html)->toContain('data-receipt-copy="Для абонента"')
        ->not->toContain('Для организации')
        ->toContain('receipt-sheet receipt-sheet-single')
        // The A5 print styles of resources/css/receipt.css inside.
        ->toContain('size: A5 portrait')
        ->toContain(file_get_contents(resource_path('css/receipt.css')))
        ->not->toContain('<script')
        ->not->toContain('<button')
        ->not->toContain('Печатать PDF')
        ->not->toContain('<link');

    if ($copiesPerPage !== null) {
        expect($html)->toContain('Свой шаблон, счёт 100417');
    }
})->with([
    'стандартный шаблон' => [null],
    'один экземпляр на листе' => [1],
    'два экземпляра на листе' => [2],
]);

test('логотип, QR и картинка из самого шаблона встроены в HTML для Gotenberg, картинка без файла пропущена', function (): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    $directory = ReceiptTemplateImageStorage::directoryFor($organization->id);
    $disk = Storage::disk(ReceiptTemplateImageStorage::disk());

    $disk->put($directory.'/logo.png', kaspiReceiptPng(10));
    $disk->put($directory.'/qr.png', kaspiReceiptPng(20));
    $disk->put($directory.'/stamp.png', kaspiReceiptPng(30));

    ReceiptTemplate::factory()->for($organization)->create([
        'logo_path' => $directory.'/logo.png',
        'qr_path' => $directory.'/qr.png',
        'html' => '<div class="rt-copy">{{logo}}{{qr}}'
            .'<img src="/storage/'.$directory.'/stamp.png" alt="Печать организации">'
            .'<img src="/storage/'.$directory.'/missing.png" alt="Файла нет">'
            .'<p>{{account_number}}</p></div>',
        'copies_per_page' => 1,
    ]);

    kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    // The logo and the QR come with the full address of the site, the picture of the template with /storage/...
    expect(ReceiptTemplateImageStorage::url($directory.'/logo.png'))->toStartWith('http');

    expect(kaspiReceiptGet($organization, kaspiReceiptQuery())->json('result'))->toBe(0);

    [$html] = kaspiReceiptSentHtml();

    expect($html)->toContain('src="data:image/png;base64,'.base64_encode(kaspiReceiptPng(10)).'" alt="Логотип организации"')
        ->toContain('src="data:image/png;base64,'.base64_encode(kaspiReceiptPng(20)).'" alt="QR-код для оплаты"')
        ->toContain('src="data:image/png;base64,'.base64_encode(kaspiReceiptPng(30)).'" alt="Печать организации"')
        ->not->toContain('Файла нет')
        ->not->toContain('missing.png')
        ->not->toContain('/storage/')
        ->and(substr_count($html, '<img'))->toBe(3);
});

test('логотип и QR без загруженного файла пропускаются', function (): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    $directory = ReceiptTemplateImageStorage::directoryFor($organization->id);

    ReceiptTemplate::factory()->for($organization)->create([
        'logo_path' => $directory.'/logo.png',
        'qr_path' => $directory.'/qr.png',
        'html' => '<div class="rt-copy">{{logo}}{{qr}}<p>{{account_number}}</p></div>',
    ]);

    kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    expect(kaspiReceiptGet($organization, kaspiReceiptQuery())->json('result'))->toBe(0);

    [$html] = kaspiReceiptSentHtml();

    expect($html)->not->toContain('<img')
        ->not->toContain('Логотип организации')
        ->not->toContain('QR-код для оплаты');
});

// --- Ответы 1 «Квитанция не найдена» -----------------------------------------

test('каждый отказ даёт 1 «Квитанция не найдена» без data и filename и без запроса к Gotenberg', function (string $case, string $query, string $echoedTxnId): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization($case !== 'приём выключен');
    $client = kaspiReceiptClient($organization, $utilityService, match ($case) {
        'неактивный абонент' => ['status' => 'inactive'],
        'фиксированная сумма без квитанций' => ['billing_type' => 'fixed', 'fixed_amount' => 1000],
        'на одного человека без квитанций' => ['billing_type' => 'per_person'],
        default => [],
    });

    if (! in_array($case, ['фиксированная сумма без квитанций', 'на одного человека без квитанций', 'по счётчику без квитанций'], true)) {
        kaspiReceiptOf($client, '202611');
    }

    $uid = match ($case) {
        'неизвестный uid' => '3f1b4c1e-7c2d-4f43-9a51-1d6c0f7e9b20',
        'uid не UUID' => 'organization-1',
        default => $organization,
    };

    $response = kaspiReceiptGet($uid, $query)->assertOk()->assertHeader('Content-Type', 'application/json; charset=utf-8');

    expect($response->getContent())->toBe(kaspiReceiptNotFound($echoedTxnId))
        ->and($response->json())->not->toHaveKeys(['data', 'filename']);

    Http::assertNothingSent();
})->with([
    'неизвестный uid' => ['неизвестный uid', 'txn_id=48213377190&account=100417', '48213377190'],
    'uid не UUID' => ['uid не UUID', 'txn_id=48213377190&account=100417', '48213377190'],
    'приём выключен' => ['приём выключен', 'txn_id=48213377190&account=100417', '48213377190'],
    'нет txn_id' => ['параметры', 'account=100417', ''],
    'пустой txn_id' => ['параметры', 'txn_id=&account=100417', ''],
    'txn_id с ведущим нулём' => ['параметры', 'txn_id=048213377190&account=100417', ''],
    'txn_id из 19 цифр' => ['параметры', 'txn_id=1234567890123456789&account=100417', ''],
    'txn_id с буквой' => ['параметры', 'txn_id=4821337719a&account=100417', ''],
    'отрицательный txn_id' => ['параметры', 'txn_id=-48213377190&account=100417', ''],
    'дробный txn_id' => ['параметры', 'txn_id=48213377190.0&account=100417', ''],
    'повтор txn_id' => ['параметры', 'txn_id=48213377190&txn_id=48213377191&account=100417', ''],
    'txn_id массивом' => ['параметры', 'txn_id%5B%5D=48213377190&account=100417', ''],
    'нет account' => ['параметры', 'txn_id=48213377190', '48213377190'],
    'пустой account' => ['параметры', 'txn_id=48213377190&account=', '48213377190'],
    'account из 5 цифр' => ['параметры', 'txn_id=48213377190&account=10041', '48213377190'],
    'account из 11 цифр' => ['параметры', 'txn_id=48213377190&account=10041710024', '48213377190'],
    'account с буквой' => ['параметры', 'txn_id=48213377190&account=10041A', '48213377190'],
    'account с пробелом впереди' => ['параметры', 'txn_id=48213377190&account=%20100417', '48213377190'],
    'повтор account' => ['параметры', 'txn_id=48213377190&account=100417&account=100417', '48213377190'],
    'account массивом' => ['параметры', 'txn_id=48213377190&account%5B%5D=100417', '48213377190'],
    'абонент не найден' => ['абонент', 'txn_id=48213377190&account=999990', '48213377190'],
    'ведущий ноль — другой счёт' => ['абонент', 'txn_id=48213377190&account=0100417', '48213377190'],
    'неактивный абонент' => ['неактивный абонент', 'txn_id=48213377190&account=100417', '48213377190'],
    'по счётчику без квитанций' => ['по счётчику без квитанций', 'txn_id=48213377190&account=100417', '48213377190'],
    'фиксированная сумма без квитанций' => ['фиксированная сумма без квитанций', 'txn_id=48213377190&account=100417', '48213377190'],
    'на одного человека без квитанций' => ['на одного человека без квитанций', 'txn_id=48213377190&account=100417', '48213377190'],
]);

test('квитанция абонента другой организации с тем же счётом не отдаётся', function (): void {
    ['organization' => $first, 'utilityService' => $firstService] = kaspiReceiptOrganization();
    ['organization' => $second, 'utilityService' => $secondService] = kaspiReceiptOrganization();

    kaspiReceiptClient($first, $firstService);
    kaspiReceiptOf(kaspiReceiptClient($second, $secondService), '202611');

    expect(kaspiReceiptGet($first, kaspiReceiptQuery())->getContent())->toBe(kaspiReceiptNotFound());
    Http::assertNothingSent();
});

test('отправитель не принят — 1 «Квитанция не найдена» и строка «Kaspi: запрос не принят» до поиска организации', function (string $remoteAddress, string $forwardedFor, string $reason): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    Log::spy();
    $organizationQueries = 0;
    DB::listen(function ($query) use (&$organizationQueries): void {
        if (str_contains($query->sql, 'organizations')) {
            $organizationQueries++;
        }
    });

    $response = kaspiReceiptGet($organization, kaspiReceiptQuery(), ip: $forwardedFor, remoteAddress: $remoteAddress)->assertOk();

    expect($response->getContent())->toBe(kaspiReceiptNotFound())
        ->and($response->headers->get('Cache-Control'))->toContain('no-store')
        ->and($organizationQueries)->toBe(0)
        ->and(DB::table('kaspi_request_log')->count())->toBe(0);

    Log::shouldHaveReceived('info')->once()->with('Kaspi: запрос не принят', ['reason' => $reason, 'remote_addr' => $remoteAddress]);
    Http::assertNothingSent();
})->with([
    'через веб-сервер не с адреса Kaspi' => [KASPI_RECEIPT_TEST_PROXY, '203.0.113.9', 'not_kaspi'],
    'подложенный X-Forwarded-For' => [KASPI_RECEIPT_TEST_PROXY, KASPI_RECEIPT_TEST_IP.', 203.0.113.9', 'not_kaspi'],
    'прямое подключение' => ['203.0.113.9', KASPI_RECEIPT_TEST_IP, 'not_through_proxy'],
]);

test('пока TRUSTED_PROXIES не задан, getreceipt отвечает 1 «Квитанция не найдена»', function (): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    config(['trustedproxy.configured' => []]);

    expect(kaspiReceiptGet($organization, kaspiReceiptQuery())->getContent())->toBe(kaspiReceiptNotFound());
    Http::assertNothingSent();
});

test('другие методы на адресе getreceipt получают 405 с no-store', function (string $method): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    $response = kaspiReceiptGet($organization, kaspiReceiptQuery(), method: $method)
        ->assertStatus(405)
        ->assertHeader('Allow', 'GET');

    expect($response->headers->get('Cache-Control'))->toContain('no-store');
    Http::assertNothingSent();
})->with(['HEAD', 'OPTIONS', 'POST', 'PUT', 'PATCH', 'DELETE', 'TRACE', 'PROPFIND']);

// --- Ответы 1 «Ошибка формирования квитанции!» -------------------------------

test('сбой Gotenberg или ответ не PDF — 1 «Ошибка формирования квитанции!» и запись в лог ошибок', function (Closure $gotenberg, string $reported): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    Exceptions::fake();
    $this->gotenberg = $gotenberg;

    $response = kaspiReceiptGet($organization, kaspiReceiptQuery())->assertOk();

    expect($response->getContent())->toBe(kaspiReceiptFailed())
        ->and($response->json())->not->toHaveKeys(['data', 'filename']);

    Exceptions::assertReportedCount(1);
    Exceptions::assertReported($reported);
})->with([
    'Gotenberg недоступен' => [fn () => fn (): never => throw new ConnectionException('cURL error 7: Could not resolve host: gotenberg'), ConnectionException::class],
    'Gotenberg ответил ошибкой' => [fn () => fn () => Http::response('Internal Server Error', 500), RuntimeException::class],
    'Gotenberg ответил не PDF' => [fn () => fn () => Http::response('<html>не PDF</html>', 200, ['Content-Type' => 'text/html']), RuntimeException::class],
    'Gotenberg ответил пустым телом' => [fn () => fn () => Http::response('', 200), RuntimeException::class],
]);

test('сбой сборки HTML — 1 «Ошибка формирования квитанции!», запись в лог ошибок, Gotenberg не вызывается', function (): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    Exceptions::fake();
    $this->mock(BuildReceiptPdfHtml::class)->shouldReceive('handle')->andThrow(new RuntimeException('Сборка HTML упала в тесте.'));

    expect(kaspiReceiptGet($organization, kaspiReceiptQuery())->getContent())->toBe(kaspiReceiptFailed());

    Exceptions::assertReported(fn (RuntimeException $exception): bool => $exception->getMessage() === 'Сборка HTML упала в тесте.');
    Http::assertNothingSent();
});

test('сбой базы при поиске организации — 1 «Ошибка формирования квитанции!» в формате протокола', function (): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    Exceptions::fake();
    Organization::retrieved(function (): void {
        throw new RuntimeException('База недоступна в тесте.');
    });

    $response = kaspiReceiptGet($organization, kaspiReceiptQuery())->assertOk();

    Organization::flushEventListeners();

    expect($response->getContent())->toBe(kaspiReceiptFailed());
    Exceptions::assertReported(RuntimeException::class);
});

// --- Срок ответа -----------------------------------------------------------------

test('целевое время ответа по умолчанию — 10 секунд, запас — 1 секунда: Gotenberg получает остаток за вычетом запаса', function (): void {
    expect(config('kaspi.receipt.response_seconds'))->toBe(10.0)
        ->and(config('kaspi.receipt.reserve_seconds'))->toBe(1.0);

    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    $timeout = null;
    $this->gotenberg = function (HttpRequest $request, array $options) use (&$timeout): PromiseInterface {
        $timeout = $options['timeout'];

        return Http::response(KASPI_RECEIPT_FAKE_PDF, 200);
    };

    expect(kaspiReceiptGet($organization, kaspiReceiptQuery())->getContent())->toBe(kaspiReceiptSent())
        ->and($timeout)->toBeFloat()->toBeLessThanOrEqual(9.0)->toBeGreaterThan(8.0);
});

test('Gotenberg, занявший весь свой остаток, даёт ответ 1 в пределах целевого времени', function (): void {
    config(['kaspi.receipt.response_seconds' => 2.0, 'kaspi.receipt.reserve_seconds' => 1.0]);

    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    Exceptions::fake();
    $timeout = null;
    $connectTimeout = null;
    $this->gotenberg = function (HttpRequest $request, array $options) use (&$timeout, &$connectTimeout): never {
        $timeout = $options['timeout'];
        $connectTimeout = $options['connect_timeout'];

        // Gotenberg answers nothing until the client gives up.
        usleep((int) round($timeout * 1_000_000));

        throw new ConnectionException('cURL error 28: Operation timed out after '.$timeout.' seconds');
    };

    $startedAt = hrtime(true);
    $response = kaspiReceiptGet($organization, kaspiReceiptQuery());
    $elapsed = (hrtime(true) - $startedAt) / 1_000_000_000;

    expect($response->getContent())->toBe(kaspiReceiptFailed())
        ->and($timeout)->toBeLessThanOrEqual(1.0)->toBeGreaterThan(0.5)
        ->and($connectTimeout)->toBe($timeout)
        ->and($elapsed)->toBeLessThan(2.0)
        ->and(DB::table('kaspi_request_log')->value('result'))->toBe(1);

    Exceptions::assertReported(ConnectionException::class);
});

test('остаток 0,5 секунды при запасе 1 секунда — ответ 1 без запроса к Gotenberg', function (): void {
    config(['kaspi.receipt.response_seconds' => 0.5, 'kaspi.receipt.reserve_seconds' => 1.0]);

    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    Exceptions::fake();

    expect(kaspiReceiptGet($organization, kaspiReceiptQuery())->getContent())->toBe(kaspiReceiptFailed());

    Http::assertNothingSent();
    Exceptions::assertReported(fn (RuntimeException $exception): bool => str_contains($exception->getMessage(), 'Gotenberg не вызывается'));
});

// --- Статистика ------------------------------------------------------------------

test('запрос к известной организации записан в журнал запросов с результатом ответа; «ошибок за сутки» код 1 не считает', function (): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    kaspiReceiptGet($organization, kaspiReceiptQuery('48213377190'));
    kaspiReceiptGet($organization, kaspiReceiptQuery('48213377191', '999990'));
    kaspiReceiptGet($organization, 'txn_id=abc&account=100417');

    Exceptions::fake();
    $this->gotenberg = fn (): PromiseInterface => Http::response('', 500);
    kaspiReceiptGet($organization, kaspiReceiptQuery('48213377192'));

    // Not recorded: an unknown organization and a rejected sender.
    kaspiReceiptGet('3f1b4c1e-7c2d-4f43-9a51-1d6c0f7e9b20', kaspiReceiptQuery('48213377193'));
    kaspiReceiptGet($organization, kaspiReceiptQuery('48213377194'), ip: '203.0.113.9');

    expect(DB::table('kaspi_request_log')->orderBy('id')->pluck('result')->map(fn ($result): int => (int) $result)->all())->toBe([0, 1, 1, 1])
        ->and(DB::table('kaspi_request_log')->where('organization_id', '!=', $organization->id)->count())->toBe(0)
        ->and(KaspiActivity::lastRequestAt($organization)?->format('Y-m-d H:i:s'))->toBe('2026-12-05 10:15:20')
        ->and(KaspiActivity::errorsInLastDay($organization))->toBe(0);
});

test('сбой записи в журнал запросов ответ не меняет', function (): void {
    ['organization' => $organization, 'utilityService' => $utilityService] = kaspiReceiptOrganization();
    kaspiReceiptOf(kaspiReceiptClient($organization, $utilityService), '202611');

    DB::connection()->beforeExecuting(function (string $query, array $bindings): void {
        if (str_starts_with($query, 'insert into `kaspi_request_log`')) {
            throw new QueryException(DB::connection()->getName(), $query, $bindings, new PDOException('Запись статистики упала в тесте.'));
        }
    });

    Log::spy();

    expect(kaspiReceiptGet($organization, kaspiReceiptQuery())->getContent())->toBe(kaspiReceiptSent())
        ->and(DB::table('kaspi_request_log')->count())->toBe(0);

    Log::shouldHaveReceived('info')->with('Kaspi: запрос не учтён в статистике', Mockery::any());
});

// --- Контейнер Gotenberg -----------------------------------------------------------

test('Gotenberg — сервис стека без опубликованного порта, Chromium в нём не загружает внешние адреса, адрес — из .env', function (): void {
    $compose = (string) file_get_contents(base_path('docker-compose.yml'));

    expect(preg_match('/^  gotenberg:\n((?:    .*\n|\n)+?)(?=^  \S|\z)/m', $compose, $matches))->toBe(1);

    $service = $matches[1];

    expect($service)->toContain('image: gotenberg/gotenberg:8.')
        ->not->toContain('ports:')
        ->not->toContain('network_mode')
        ->toContain('--chromium-allow-list=^file:///tmp/.*')
        ->toContain('--api-disable-download-from=true')
        ->and($compose)->toContain('GOTENBERG_URL: ${GOTENBERG_URL:-http://gotenberg:3000}')
        ->and((string) file_get_contents(base_path('.env.docker.example')))->toContain("\nGOTENBERG_URL=http://gotenberg:3000\n")
        ->and(config('services.gotenberg.url'))->toBe('http://gotenberg:3000');
});
