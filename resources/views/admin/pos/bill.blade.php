<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $billId }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            color: #000 !important;
        }

        @page {
            size: 80mm auto;
            margin: 0;
        }

        body {
            font-family: 'Courier New', monospace;
            width: 80mm;
            margin: 0 auto;
            padding: 0;
            background: white;
            font-weight: 600;
        }

        .receipt {
            width: 100%;
            padding: 10px;
        }

        .text-center {
            text-align: center;
        }

        .shop-name {
            font-size: 22px;
            font-weight: 900;
            text-transform: uppercase;
            margin-bottom: 2px;
            letter-spacing: 1px;
        }

        .shop-info {
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 3px;
        }

        .divider {
            border-top: 2px dashed #000;
            margin: 8px 0;
        }

        .stars {
            text-align: center;
            font-size: 13px;
            letter-spacing: 1px;
            margin: 5px 0;
            font-weight: bold;
        }

        .receipt-title {
            font-size: 18px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 8px 0;
        }

        .info-line {
            font-size: 13px;
            margin: 4px 0;
            display: flex;
            justify-content: space-between;
        }

        .items-table,
        .total-section {
            width: 100%;
            margin: 10px 0;
        }

        .items-table table,
        .total-section table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .items-table th,
        .items-table td,
        .total-section td {
            padding: 3px 0;
        }

        .items-table th {
            font-weight: 900;
            border-bottom: 2px solid #000;
        }

        .total-section tr {
            font-weight: 700;
        }

        .grand-total {
            font-size: 16px;
            font-weight: 900;
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            padding: 6px 0;
            margin: 10px 0;
        }

        .thank-you {
            font-size: 16px;
            font-weight: 900;
            text-transform: uppercase;
            margin: 10px 0;
        }

        .footer-text {
            font-size: 12px;
            font-weight: bold;
            line-height: 1.4;
            margin-top: 8px;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                width: 80mm;
            }
        }

        .button-center {
            text-align: center;
            margin-bottom: 10px;
        }

        .button-center .print-btn {
            display: inline-block;
            margin: 0 5px;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            color: #fff !important;
            cursor: pointer;
            text-decoration: none;
        }

        .button-center .print-btn.print {
            background: #333;
        }

        .button-center .print-btn.back {
            background: #666;
        }
    </style>
</head>

<body>
    <div class="receipt">

        <!-- Buttons -->
        <div class="button-center no-print">
            <button class="print-btn print" onclick="window.print()">🖨️ Print</button>
            <a href="{{ url('/posView') }}" class="print-btn back">⬅️ Back</a>
        </div>

        <!-- Shop Header -->
        <div class="text-center">
            <div class="shop-name">Yellow & Green</div>
            <div class="shop-info">Address: No: 118 A Natharanpotha Kundasale</div>
            <div class="shop-info">Telp. 0776441994 / 0762085502</div>
        </div>

        <div class="stars">* * * * * * * * * * * * * * * *</div>
        <div class="text-center receipt-title">Cash Receipt</div>
        <div class="stars">* * * * * * * * * * * * * * * *</div>

        <!-- Receipt Info -->
        <div style="margin: 10px 0;">
            <div class="info-line">
                <span>Receipt No:</span>
                <span><strong>{{ $billId }}</strong></span>
            </div>
            <div class="info-line">
                <span>Payment Method:</span>
                <span><strong>{{ \Illuminate\Support\Str::ucfirst($invoice->paymentMethod) }}</strong></span>
            </div>
            <div class="info-line">
                <span>Date:</span>
                <span>{{ $invoice->created_at ? $invoice->created_at->format('d/m/Y') : date('d/m/Y') }}</span>
            </div>
            <div class="info-line">
                <span>Time:</span>
                <span>{{ $invoice->created_at ? $invoice->created_at->format('h:i A') : date('h:i A') }}</span>
            </div>
        </div>

        <div class="divider"></div>

        <!-- Items Table -->
        <div class="items-table">
            <table>
                <thead>
                    <tr>
                        <th style="text-align: left;">Description</th>
                        <th style="text-align: center;">Qty x Price</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php $subtotal = 0; @endphp
                    @foreach ($invoiceData as $item)
                        @php
                            $itemTotal = $item->discountPrice * $item->qty;
                            $subtotal += $itemTotal;
                        @endphp
                        <tr>
                            <td>{{ $item->category }}</td>
                            <td style="text-align: center;">{{ $item->qty }} x {{ number_format($item->discountPrice, 1) }}</td>
                            <td style="text-align: right;">{{ number_format($itemTotal, 1) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="stars">* * * * * * * * * * * * * * * *</div>

        <!-- Totals Table -->
        <div class="total-section">
            <table>
                <tr>
                    <td>Subtotal:</td>
                    <td style="text-align: right;">{{ number_format($subtotal, 1) }}</td>
                </tr>
                <tr>
                    <td>Tax (0%):</td>
                    <td style="text-align: right;">0.0</td>
                </tr>
                <tr class="grand-total">
                    <td>TOTAL</td>
                    <td style="text-align: right;">{{ number_format($subtotal, 1) }}</td>
                </tr>
                <tr>
                    <td>Cash:</td>
                    <td style="text-align: right;">{{ number_format($invoice->paidAmount, 2) }}</td>
                </tr>
                <tr>
                    <td>Change:</td>
                    <td style="text-align: right;">{{ number_format(($invoice->paidAmount) - $subtotal, 1) }}</td>
                </tr>
            </table>
        </div>

        <div class="stars">* * * * * * * * * * * * * * * *</div>

        <!-- Footer -->
        <div class="text-center">
            <div class="thank-you">Thank You!</div>
            <div class="footer-text">Please visit us again</div>
        </div>

        <div class="text-center footer-text" style="margin-top: 15px;">
            ================================
        </div>

        <div style="height: 30px;"></div>
    </div>
</body>

</html>
