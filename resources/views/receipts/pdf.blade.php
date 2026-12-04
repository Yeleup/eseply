{{--
    The PDF of one receipt for Kaspi `getreceipt` (App\Actions\BuildReceiptPdfHtml):
    the print of one receipt (receipts/print.blade.php) without its buttons and
    script, always the one copy «Для абонента», every style inside. Gotenberg
    prints it with the print media and the A5 page of the print styles.
--}}
<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">

        <title>Квитанция {{ $receipt->receipt_number }}</title>

        {{-- What the print page takes from the application CSS: its base styles and the frame of a copy in print. --}}
        <style>
            *, ::before, ::after {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
                border: 0 solid;
            }

            html {
                line-height: 1.5;
                -webkit-text-size-adjust: 100%;
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif, 'Noto Color Emoji';
            }

            body {
                background: #fff;
                color: #09090b;
                -webkit-font-smoothing: antialiased;
            }

            h1, h2, h3, h4, h5, h6 {
                font-size: inherit;
                font-weight: inherit;
            }

            b, strong {
                font-weight: bolder;
            }

            small {
                font-size: 80%;
            }

            table {
                text-indent: 0;
                border-color: inherit;
                border-collapse: collapse;
            }

            ol, ul {
                list-style: none;
            }

            img {
                display: block;
                vertical-align: middle;
                max-width: 100%;
                height: auto;
            }

            hr {
                height: 0;
                color: inherit;
                border-top-width: 1px;
            }

            .receipt-print-main {
                width: 100%;
            }

            .receipt-copy {
                border: 1px solid #18181b;
                background: #fff;
                padding: 0.5rem;
            }
        </style>

        <style>{!! $printCss !!}</style>

        <style>{!! $templateCss !!}</style>
    </head>
    <body>
        <main class="receipt-print-main">
            <section class="receipt-sheet receipt-sheet-single">
                @foreach ($renderedCopies as $copyTitle => $renderedCopy)
                    <article class="receipt-copy" data-receipt-copy="{{ $copyTitle }}">
                        {!! $renderedCopy !!}
                    </article>
                @endforeach
            </section>
        </main>
    </body>
</html>
