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
        }

        .receipt {
            width: 100%;
            padding: 10px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .logo {
            max-width: 50mm;
            height: auto;
            margin: 0 auto 5px;
            display: block;
        }

        .shop-name {
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 2px;
            letter-spacing: 1px;
        }

        .shop-info {
            font-size: 11px;
            line-height: 1.4;
            margin-bottom: 3px;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        .stars {
            text-align: center;
            font-size: 11px;
            letter-spacing: 1px;
            margin: 5px 0;
        }

        .receipt-title {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 8px 0;
        }

        .info-line {
            font-size: 11px;
            margin: 3px 0;
            display: flex;
            justify-content: space-between;
        }

        .items-table {
            width: 100%;
            font-size: 11px;
            margin: 10px 0;
        }

        .items-header {
            font-weight: bold;
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
            margin-bottom: 5px;
        }

        .item-row {
            margin: 5px 0;
        }

        .item-details {
            display: flex;
            justify-content: space-between;
            padding-left: 10px;
            font-size: 10px;
        }

        .total-section {
            margin-top: 10px;
            font-size: 11px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 4px 0;
        }

        .grand-total {
            font-size: 14px;
            font-weight: bold;
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            padding: 5px 0;
            margin: 8px 0;
        }

        .payment-info {
            font-size: 11px;
            margin: 5px 0;
        }

        .thank-you {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 10px 0;
        }

        .footer-text {
            font-size: 10px;
            line-height: 1.4;
            margin-top: 8px;
        }

        @media print {
            body {
                width: 80mm;
            }

            .no-print {
                display: none !important;
            }
        }

        /* Centered buttons */
        .button-center {
            text-align: center;
            margin-bottom: 10px;
        }

        .button-center .print-btn {
            display: inline-block;
            margin: 0 5px;
            padding: 10px 18px;
            font-size: 13px;
            border: none;
            border-radius: 5px;
            color: #fff;
            cursor: pointer;
        }

        .button-center .print-btn.print {
            background: #333;
        }

        .button-center .print-btn.print:hover {
            background: #555;
        }

        .button-center .print-btn.back {
            background: #666;
        }

        .button-center .print-btn.back:hover {
            background: #888;
        }
    </style>
</head>

<body>
    <div class="receipt">

        <!-- Centered Buttons -->
        <div class="button-center no-print">
            <button class="print-btn print" onclick="window.print()">🖨️ Print</button>
            <a href="{{ url('/posView') }}" class="print-btn back">⬅️ Back</a>
        </div>

        <!-- Header -->
        <div class="text-center">
            <img class="logo" src="{{ URL::asset('/assets/img/logo-top.png') }}" alt="Logo">
            {{-- <div class="shop-name">Yellow & Green</div> --}}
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

        <!-- Items -->
        <div class="items-table">
            <div class="items-header">
                <div style="display: flex; justify-content: space-between;">
                    <span>Description</span>
                    <span>Qty x Price</span>
                    <span>Total</span>
                </div>
            </div>

            @php
                $subtotal = 0;
            @endphp

            @foreach ($invoiceData as $item)
                @php
                    $itemTotal = $item->price * $item->qty;
                    $subtotal += $itemTotal;
                @endphp
                <div class="item-row">
                    <div style="display: flex; justify-content: space-between; margin: 3px 0;">
                        <div>{{ $item->productName }}</div>
                        <div>{{ $item->qty }} x {{ number_format($item->price, 1) }}</div>
                        <div>{{ number_format($itemTotal, 1) }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="stars">* * * * * * * * * * * * * * * *</div>

        <!-- Totals -->
        <div class="total-section">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>{{ number_format($subtotal, 1) }}</span>
            </div>
            <div class="total-row">
                <span>Tax (0%):</span>
                <span>0.0</span>
            </div>
            <div class="total-row grand-total">
                <span>TOTAL</span>
                <span>{{ number_format($subtotal, 1) }}</span>
            </div>
            <div class="total-row">
                <span>Cash:</span>
                <span>{{ number_format($invoice->paidAmount, 2) }}</span>
            </div>
            <div class="total-row">
                <span>Change:</span>
                <span>{{ number_format(($invoice->paidAmount) - $subtotal, 1) }}</span>
            </div>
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

        <div style="height: 20px;"></div>
    </div>

    <!-- Optional Auto-print & Close -->
    <script>
        // window.onload = () => window.print();
        // window.onafterprint = () => window.close();
    </script>
</body>

</html>
