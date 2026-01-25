<?php

namespace App\Http\Controllers;

use App\Models\PosSupplier;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SupplierController extends Controller
{

    public function SupplierManagement()
    {
        try {
            $data = PosSupplier::where('isActive', 1)
                ->orderBy('id', 'desc')
                ->get();

            return view('admin.suppliers.suppliersManagement', compact('data'));
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }


    public function AddSupplier(Request $request)
    {
        try {
            $request->validate([
                'supplierName' => 'required|string|max:255',
                'shortCode'    => 'nullable|string|max:50',
                'phone'        => 'nullable|string|max:20',
            ]);

            if (
                PosSupplier::where('supplierName', $request->supplierName)
                ->where('isActive', 1)
                ->exists()
            ) {
                return back()->withErrors(['Supplier already exists']);
            }

            do {
                $supplierId = Str::random(7);
            } while (
                PosSupplier::where('supplierId', $supplierId)->exists()
            );

            $supplier = new PosSupplier();
            $supplier->supplierId   = $supplierId;
            $supplier->supplierName = $request->supplierName;
            $supplier->shortCode    = $request->shortCode;
            $supplier->phone        = $request->phone;
            $supplier->isActive     = 1;
            $supplier->save();

            return redirect()->back()->with('message', 'Supplier Added Successfully!');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }


    public function EditSupplier(Request $request)
    {
        try {


            PosSupplier::where('supplierId', $request->supplierId)
                ->update([
                    'supplierName' => $request->supplierName,
                    'shortCode'    => $request->shortCode,
                    'phone'        => $request->phone,
                ]);

            return redirect()->back()->with('message', 'Supplier Edited Successfully!');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    public function SupplierDelete(Request $request)
    {
        try {
            PosSupplier::where('supplierId', $request->supplierId)
                ->update([
                    'isActive' => 0,
                ]);

            return redirect()->back()->with('message', 'Supplier Deleted Successfully!');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }
}