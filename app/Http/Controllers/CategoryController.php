<?php

namespace App\Http\Controllers;

use App\Models\PosCategory;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
      public function CategoryManagement()
    {
        try {
            $data = PosCategory::where('isActive', '=', 1)->orderBy('id', 'desc')->get();

            return view('admin.category.categoryManagement', compact('data'));
        } catch (Exception $e) {
             return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    public function AddCategory(Request $request)
    {
        try {

             if (
                PosCategory::where('category', $request->category)
                ->where('isActive', 1)
                ->exists()
            ) {
                return back()->withErrors(['Category already exists']);
            }

            do {
                $categoryId = Str::random(7);
            } while (
                PosCategory::where('categoryId', $categoryId)->exists()
            );

            $data = new PosCategory();
            $data->categoryId = $categoryId;
            $data->category = $request->category;
            $data->isActive = 1;

            $data->save();

             return redirect()->back()->with('message', 'Category Added Successfully!');
            
        } catch (Exception $e) {
             return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }
    
    public function EditCategory(Request $request)
    {
        try {
            $categoryId = $request->categoryId;

            PosCategory::where(['categoryId' => $categoryId])->update([
                'category' => $request->category,
            ]);
           return redirect()->back()->with('message', 'Category Edited Successfully!');
        } catch (Exception $e) {
             return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    public function DeleteCategory(Request $request)
    {
        
        try {
            PosCategory::where(['categoryId' => $request->categoryId])->update([
                'isActive' => 0,
            ]);
         return redirect()->back()->with('message', 'Category Deleted Successfully!');
        } catch (Exception $e) {
           return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }
}