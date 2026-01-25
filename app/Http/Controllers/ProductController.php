<?php

namespace App\Http\Controllers;

use App\Models\PosCategory;
use App\Models\PosProduct;
use App\Models\PosProductStock;
use App\Models\PosSupplier;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function ProductManagement()
    {
        try {


            $data = DB::table('pos_products')
                ->join('pos_suppliers', 'pos_suppliers.supplierId', '=', 'pos_products.supplierId')
                ->join('pos_categories', 'pos_categories.categoryId', '=', 'pos_products.categoryId')
                ->where('pos_products.isActive', '=', 1)
                ->select('pos_products.*', 'pos_suppliers.supplierName', 'pos_categories.category')
                ->get();

            $supplier = PosSupplier::where('isActive', '=', 1)->orderBy('supplierName', 'asc')->get();

            $category = PosCategory::where('isActive', '=', 1)->orderBy('category', 'asc')->get();

            return view('admin.products.productManagement', compact('data', 'supplier', 'category'));
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    public function AddProduct(Request $request)
    {
        // try {

            $categoryId  = $request->categoryId;
            $supplierId  = $request->supplierId;

            $supplier = PosSupplier::where('supplierId', '=', $supplierId)->first();

            $shortCode = $supplier->shortCode;

            $lastProduct = PosProduct::where('productCode', 'LIKE', $shortCode . '%')
                ->orderBy('productCode', 'DESC')
                ->first();

            if ($lastProduct) {
                $lastNumber = (int) substr($lastProduct->productCode, strlen($shortCode));
                $newNumber  = $lastNumber + 1;
            } else {
                $newNumber = 1;
            }

            $productCode = $shortCode . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

            $productId = Str::random(7);

            if (
                DB::table('pos_products')->where('productId', $productId)
                ->exists()
            ) {
                $productId = Str::random(7);
            }

            do {
                $barcode = mt_rand(100000000000, 999999999999);
            } while (DB::table('pos_products')->where('barcode', $barcode)->exists());


            $Product = new PosProduct();
            $Product->productId = $productId;
            $Product->productCode = $productCode;
            $Product->categoryId = $categoryId;
            $Product->supplierId = $supplierId;
            $Product->barcode =  $barcode;
            $Product->qty = $request->qty;
            $Product->save();

            $stockId = Str::random(7);

            while (PosProductStock::where('stockId', $stockId)->exists()) {
                $stockId = Str::random(7);
            }

            $stock = new PosProductStock();
            $stock->productId = $productId;
            $stock->stockId = $stockId;
            $stock->qty = $request->qty;
            $stock->buyingPrice = $request->buyingPrice;
            $stock->sellingPrice = $request->sellingPrice;
            $stock->discountPrice = $request->discountPrice;
            $stock->isActive = 1;
            $stock->save();

            return redirect()->back()->with('message', 'Product Added Successfully!');
        // } catch (Exception $e) {
        //     return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        // }
    }


    public function EditProduct(Request $request)
    {
        try {

            $id = $request->id;

            if (DB::table('pos_products')->where('productName', $request->productName)->where('productId', '!=', $request->productId)->where('isActive', 1)
                ->exists()
            ) {
                return redirect()->back()->withErrors(['Product Already Exists!']);
            } else {

                PosProduct::where('productId', $request->productId)->update([
                    'productName' => $request->productName,
                    'size' => $request->size,
                ]);

                return redirect()->back()->with('message', 'Product Edited Successfully!');
            }
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    public function DeleteProduct(Request $request)
    {

        try {

            PosProduct::where(['productId' => $request->productId])->update([
                'isActive' => 0,
            ]);
            PosProductStock::where(['StockId' => $request->StockId])->update([
                'isActive' => 0,
            ]);
            return redirect()->back()->with('message', 'Product Deleted Successfully!');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    public function printBarcode($barcode)
    {
        try {
            return view('admin.products.printBarcode', compact('barcode'));
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }
}