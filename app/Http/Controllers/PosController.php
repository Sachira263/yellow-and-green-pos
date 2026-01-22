<?php

namespace App\Http\Controllers;

use App\Models\PosSaleInvoice;
use App\Models\PosSaleInvoiceCart;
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
            $barcode = $request->barcode;

            $Invoices = DB::table('pos_product_stocks')
                ->join('pos_products', 'pos_products.productId', '=', 'pos_product_stocks.productId')
                ->where('pos_products.isActive', 1)
                ->where('pos_products.barcode', $barcode)
                ->where('pos_product_stocks.qty', '>', 0)
                ->select(
                    'pos_products.productId',
                    'pos_products.productName',
                    'pos_products.barcode',
                    'pos_product_stocks.discountPrice as sellingPrice',
                    'pos_product_stocks.sellingPrice as sell',
                    'pos_product_stocks.buyingPrice as buy',
                    'pos_product_stocks.qty',
                    'pos_product_stocks.stockId'
                )
                ->get();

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
            return $cartItems;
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
                $cart->price     = $item['price'];
                $cart->qty       = $item['quantity'];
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

            $invoiceData = PosSaleInvoiceCart::join('pos_products', 'pos_products.productId', '=', 'pos_sale_invoice_carts.productId')
                ->where('pos_sale_invoice_carts.invoiceId', $invoiceId)
                ->select(
                    'pos_products.productName',
                    'pos_sale_invoice_carts.price',
                    'pos_sale_invoice_carts.qty',
                )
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

            $items = PosSaleInvoiceCart::join(
                'pos_products',
                'pos_products.productId',
                '=',
                'pos_sale_invoice_carts.productId'
            )
                ->where('pos_sale_invoice_carts.invoiceId', $invoiceId)
                ->select(
                    'pos_products.productName',
                    'pos_sale_invoice_carts.price',
                    'pos_sale_invoice_carts.qty'
                )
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
}