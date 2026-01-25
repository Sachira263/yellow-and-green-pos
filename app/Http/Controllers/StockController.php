<?php

namespace App\Http\Controllers;

use App\Models\PosProduct;
use App\Models\PosProductStock;
use App\Models\PosStockUpdateHistory;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StockController extends Controller
{
    public function StockManagement()
    {
        try {

            $stock = DB::table('pos_products')
                ->join('pos_suppliers', 'pos_suppliers.supplierId', '=', 'pos_products.supplierId')
                ->join('pos_categories', 'pos_categories.categoryId', '=', 'pos_products.categoryId')
                ->where('pos_products.isActive', '=', 1)
                ->select('pos_products.*', 'pos_suppliers.supplierName', 'pos_categories.category')->orderBy('pos_products.productCode')->get();

            $product = PosProduct::where('isActive', '=', 1)->orderBy('productCode', 'asc')->get();

            return view('admin.stock.stockManagement', compact('stock', 'product'));
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }


    public function AddStock(Request $request)
    {
        try {

            $existingStock = PosProductStock::where('productId', $request->productId)
                ->where('buyingPrice', $request->buyingPrice)
                ->where('sellingPrice', $request->sellingPrice)
                ->where('discountPrice', $request->discountPrice)
                ->where('isActive', 1)
                ->first();

            if ($existingStock) {

                $existingStock->qty += $request->qty;
                $existingStock->save();

                $currentStock = PosProduct::where('productId', $request->productId)
                    ->first();

                $newQty = $request->qty + $currentStock->qty;

                PosProduct::where(['productId' => $request->productId])->update([
                    'qty' => $newQty,
                ]);

                return redirect()->back()->with('message', 'Stock already exists. Quantity updated!');
            }

            $stockId = Str::random(7);

            while (PosProductStock::where('stockId', $stockId)->exists()) {
                $stockId = Str::random(7);
            }

            $stock = new PosProductStock();
            $stock->productId = $request->productId;
            $stock->stockId = $stockId;
            $stock->qty = $request->qty;
            $stock->buyingPrice = $request->buyingPrice;
            $stock->sellingPrice = $request->sellingPrice;
            $stock->discountPrice = $request->discountPrice;
            $stock->isActive = 1;
            $stock->save();


            $history = new PosStockUpdateHistory();
            $history->productId = $request->productId;
            $history->stockId = $stockId;
            $history->qty = $request->qty;
            $history->buyingPrice = $request->buyingPrice;
            $history->sellingPrice = $request->sellingPrice;
            $history->discountPrice = $request->discountPrice;
            $history->date = date('Y-m-d');  
            $stock->save();


            $currentStock = PosProduct::where('productId', $request->productId)
                ->first();

            $newQty = $request->qty + $currentStock->qty;

            PosProduct::where(['productId' => $request->productId])->update([
                'qty' => $newQty,
            ]);

            return redirect()->back()->with('message', 'Stock Added Successfully!');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }



    public function EditStock(Request $request)
    {
        try {

            $id = $request->id;

            if (DB::table('pos_product_stocks')->where('stockId', '!=', $request->stockId)->where('isActive', 1)
                ->exists()
            ) {
                return redirect()->back()->withErrors(['Stock Not Exists!']);
            } else {

                PosProductStock::where('stockId', $request->stockId)->update([
                    'qty' => $request->qty,
                    'buyingPrice' => $request->buyingPrice,
                    'sellingPrice' => $request->sellingPrice,
                    'discountPrice' => $request->discountPrice,
                ]);

                return redirect()->back()->with('message', 'Stock Edited Successfully!');
            }
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    public function DeleteStock(Request $request)
    {

        try {

            PosProductStock::where(['StockId' => $request->StockId])->update([
                'isActive' => 0,
            ]);
            return redirect()->back()->with('message', 'Stock Deleted Successfully!');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    public function ViewStock($productId)
    {
        try {

            $stock = DB::table('pos_product_stocks')
                ->join('pos_products', 'pos_products.productId', '=', 'pos_product_stocks.productId')
                ->where('pos_products.isActive', '=', 1)
                ->where('pos_product_stocks.productId', '=', $productId)
                ->select('pos_products.productCode', 'pos_product_stocks.*')->orderBy('pos_products.productCode')->get();

           

            return view('admin.stock.viewStock', compact('stock'));
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }
}