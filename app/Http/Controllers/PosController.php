<?php

namespace App\Http\Controllers;

use App\Models\PosSaleInvoice;
use App\Models\PosSaleInvoiceCart;
use App\Models\PosSaleReturns;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PosController extends Controller
{
    public function PosView()
    {
        return view('admin.pos.pos');
    }


    public function PosBarcode(Request $request)
{
    try {
        $input = $request->barcode; // This can be barcode or productCode

        // Determine whether to search by productCode or barcode
        $query = DB::table('pos_product_stocks')
            ->join('pos_products', 'pos_products.productId', '=', 'pos_product_stocks.productId')
            ->join('pos_suppliers', 'pos_suppliers.supplierId', '=', 'pos_products.supplierId')
            ->join('pos_categories', 'pos_categories.categoryId', '=', 'pos_products.categoryId')
            ->where('pos_products.isActive', 1);

        if (is_numeric($input)) {
            $query->where('pos_products.barcode', $input);
        } else {
            $query->where('pos_products.productCode', $input);
        }

        $query->where('pos_product_stocks.qty', '>', 0);

        $Invoices = $query->select(
            'pos_products.productId',
            'pos_products.productCode',
            'pos_categories.category',
            'pos_products.barcode',
            'pos_product_stocks.discountPrice as sellingPrice',
            'pos_product_stocks.sellingPrice as sell',
            'pos_product_stocks.buyingPrice as buy',
            'pos_product_stocks.qty',
            'pos_product_stocks.stockId'
        )->get();

        if ($Invoices->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Item not found']);
        }

        return response()->json(['success' => true, 'items' => $Invoices]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Server error'], 500);
    }
}


    public function CompleteSale(Request $request)
    {

        try {

            $cartItems = json_decode($request->cart_data, true);
            $totalAmount = $request->total_amount;
            $paidAmount = $request->paid_amount;
            $paymentMethod = $request->payment_method;

            $prefix = 'INV-';

            $lastInvoice = PosSaleInvoice::latest('id')->first();

            if (!$lastInvoice) {
                $invoiceId = $prefix . str_pad(1, 5, '0', STR_PAD_LEFT);
            } else {
                $lastNumber = (int) preg_replace('/[^0-9]/', '', $lastInvoice->invoiceId);
                $nextNumber = $lastNumber + 1;
                $invoiceId = $prefix . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }
            while (PosSaleInvoice::where('invoiceId', $invoiceId)->exists()) {
                $nextNumber++;
                $invoiceId = $prefix . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }

            $Invoice = new PosSaleInvoice();
            $Invoice->invoiceId = $invoiceId;
            $Invoice->totalAmount = $totalAmount;
            $Invoice->paidAmount = $paidAmount;
            $Invoice->paymentMethod = $paymentMethod;
            $Invoice->date = Carbon::now();
            $Invoice->isActive = 1;
            $Invoice->save();

            foreach ($cartItems as $item) {
                $cart = new PosSaleInvoiceCart();
                $cart->invoiceId = $invoiceId;
                $cart->productId = $item['id'];
                $cart->qty       = $item['quantity'];
                $cart->buyingPrice     = $item['buy'];
                $cart->sellingPrice     = $item['sell'];
                $cart->discountPrice     = $item['price'];
                $cart->isActive  = 1;
                $cart->save();
            }

            return redirect('pos/bill/' . $invoiceId);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    public function BillView($invoiceId)
    {
        try {
            $invoice = PosSaleInvoice::where('invoiceId', $invoiceId)->first();

 
                $invoiceData = DB::table('pos_sale_invoice_carts')
                ->join('pos_products', 'pos_products.productId', '=', 'pos_sale_invoice_carts.productId')
                ->join('pos_categories', 'pos_categories.categoryId', '=', 'pos_products.categoryId')
                ->where('pos_products.isActive', '=', 1)
                ->where('pos_sale_invoice_carts.invoiceId', $invoiceId)
                ->select('pos_categories.category','pos_sale_invoice_carts.discountPrice','pos_products.productCode',
                    'pos_sale_invoice_carts.qty')
                ->get();


            return view('admin.pos.bill', [
                'billId'        => $invoiceId,
                'invoiceData'   => $invoiceData,
                'invoice'       => $invoice
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    public function Transactions()
    {
        try {


            $invoice = PosSaleInvoice::whereDate('date', Carbon::today())->get();


            return view('admin.transactions.transactions', [
                'invoice'       => $invoice
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }
    public function InvoiceView($invoiceId)
    {
        try {
            $invoice = PosSaleInvoice::where('invoiceId', $invoiceId)->first();

            if (!$invoice) {
                return response()->json(['success' => false, 'message' => 'Invoice not found']);
            }



                $items = DB::table('pos_sale_invoice_carts')
                ->join('pos_products', 'pos_products.productId', '=', 'pos_sale_invoice_carts.productId')
                ->join('pos_categories', 'pos_categories.categoryId', '=', 'pos_products.categoryId')
                ->where('pos_products.isActive', '=', 1)
                ->where('pos_sale_invoice_carts.invoiceId', $invoiceId)
                ->select('pos_categories.category','pos_sale_invoice_carts.discountPrice','pos_products.productCode',
                    'pos_sale_invoice_carts.qty')
                ->get();

            return response()->json([
                'success' => true,
                'invoice' => [
                    'invoiceId'     => $invoice->invoiceId,
                    'date'          => $invoice->date,
                    'paymentMethod' => ucfirst($invoice->paymentMethod),
                    'totalAmount'   => number_format($invoice->totalAmount, 2),
                    'paidAmount'    => number_format($invoice->paidAmount, 2),
                ],
                'items' => $items
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }



    public function GetProductDetails(Request $request)
    {
        try {

            $items = PosSaleInvoiceCart::join(
                'pos_products',
                'pos_products.productId',
                '=',
                'pos_sale_invoice_carts.productId'
            )
                ->where('pos_sale_invoice_carts.invoiceId', $request->invoiceId)
                ->select(
                    'pos_products.productId',
                    'pos_products.productName',
                    'pos_sale_invoice_carts.discountPrice',
                    'pos_sale_invoice_carts.buyingPrice',
                    'pos_sale_invoice_carts.qty'
                )
                ->get();

            return response()->json([
                'success' => true,
                'items' => $items
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }



    public function ReturnAndExchange()
    {
        try {


            $invoice = PosSaleReturns::orderBy('created_at', 'desc')->get();

            return view('admin.return.returnAndExchange', [
                'invoice'       => $invoice
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    public function AddReturnPage()
    {
        return view('admin.return.addReturn');
    }
}