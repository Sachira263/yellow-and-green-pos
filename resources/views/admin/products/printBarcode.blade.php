<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Barcodes - JsBarcode Method</title>
    
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

    <style>
        /* A4 Setup */
        @page {
            size: A4;
            margin: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 10mm;
            background-color: #f0f0f0;
        }

        /* The Grid Container */
        .sheet {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 3 columns */
            gap: 5mm;
            background-color: white;
            padding: 5mm;
            width: 190mm; /* A4 width minus margins */
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        /* Individual Sticker Design */
        .sticker {
            border: 1px solid #eee;
            width: 60mm;
            height: 30mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2mm;
            box-sizing: border-box;
        }

        /* Barcode SVG styling */
        .barcode-svg {
            max-width: 100%;
            height: auto;
        }

        /* Print Controls */
        @media print {
            body { background: none; margin: 0; }
            .no-print { display: none; }
            .sheet { box-shadow: none; padding: 10mm; }
            .sticker { border: 1px dashed #ccc; } /* Optional: help for cutting */
        }
    </style>
</head>
<body>

<div class="no-print" style="text-align: center; padding: 20px;">
    <button onclick="window.print()" style="padding: 10px 25px; cursor: pointer;">
        🖨️ Print Labels
    </button>
</div>

<div class="sheet">
    @for ($i = 1; $i <= 24; $i++)
        <div class="sticker">
            <svg class="barcode-gen" 
                 data-value="{{ $barcode }}"
                 data-label="{{ $barcode }}">
            </svg>
        </div>
    @endfor
</div>

<script>
    // Initialize Barcodes
    document.querySelectorAll('.barcode-gen').forEach(function(el) {
        JsBarcode(el, el.getAttribute('data-value'), {
            format: "CODE128",
            width: 1.5,      // Width of a single bar
            height: 45,       // Height of the barcode
            displayValue: true, // Show the text below the bars
            fontSize: 14,
            margin: 0
        });
    });
</script>

</body>
</html>