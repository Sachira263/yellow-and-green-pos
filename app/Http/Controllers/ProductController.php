<?php

namespace App\Http\Controllers;

use App\Models\PosProduct;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function ProductManagement()
    {
        try {

            $data = PosProduct::where('isActive', '=', 1)->orderBy('created_at', 'asc')->get();

            return view('admin.products.productManagement', compact('data'));
        } catch (Exception $e) {
            return redirect()->back()->withErrors('message', 'Something Went Wrong');
        }
    }

    public function AddProduct(Request $request)
    {
        try {

            if (DB::table('pos_products')->where('productName', $request->productName)->where('isActive', 1)
                ->exists()
            ) {

                return redirect()->back()->withErrors(['Product Already Exists!']);
            } else {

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
                $Product->barcode =  $barcode;
                $Product->productName = $request->productName;
                $Product->size = $request->size;
                $Product->qty = 0;
                $Product->save();
            }
            return redirect()->back()->with('message', 'Product Added Successfully!');
        } catch (Exception $e) {
            return redirect()->back()->withErrors('Something Went Wrong');
        }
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
            return redirect()->back()->withErrors('Something Went Wrong');
        }
    }

    public function DeleteProduct(Request $request)
    {

        try {

            PosProduct::where(['productId' => $request->productId])->update([
                'isActive' => 0,
            ]);
            return redirect()->back()->with('message', 'Product Deleted Successfully!');
        } catch (Exception $e) {
            return redirect()->back()->withErrors('Something Went Wrong');
        }
    }

    public function printBarcode($barcode)
    {
        try {
            return view('admin.products.printBarcode', compact('barcode'));
        } catch (Exception $e) {
            return redirect()->back()->withErrors('Something Went Wrong');
        }
    }
}