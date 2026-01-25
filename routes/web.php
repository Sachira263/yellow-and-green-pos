<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|----------------------------------------------------------------------
| Web Routes
|----------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [UserController::class, 'Home'])->name('login');
Route::post('/login', [UserController::class, 'Login']);


Route::middleware('auth:sanctum')->group(function () {

    Route::get('/dashboard', [UserController::class, 'Dashboard']);
    Route::get('/logout', [UserController::class, 'Logout']);

    // User Management Routes
    Route::get('/userManagement', [UserController::class, 'UserManagement']);
    Route::post('/addUser', [UserController::class, 'AddUser']);
    Route::post('/editUser', [UserController::class, 'EditUser']);
    Route::get('/disableUser{id}', [UserController::class, 'DisableUser']);
    Route::get('/reactiveUser{id}', [UserController::class, 'ReactiveUser']);
    Route::post('/resetPassword', [UserController::class, 'ResetPassword']);

    // Profile Management Routes
    Route::get('/userProfile', [UserController::class, 'UserProfile']);
    Route::post('/editProfile', [UserController::class, 'EditProfile']);
    Route::get('/changePasswordView', [UserController::class, 'changePasswordView']);
    Route::post('/changePassword', [UserController::class, 'ChangePassword']);

    //Product Management
    Route::get('/productManagement', [ProductController::class, 'ProductManagement']);
    Route::post('/addProduct', [ProductController::class, 'AddProduct']);
    Route::post('/editProduct', [ProductController::class, 'EditProduct']);
    Route::post('/productDelete', [ProductController::class, 'DeleteProduct']);
    Route::get('/print-barcode/{barcode}', [ProductController::class, 'printBarcode']);

    //Product Management
    Route::get('/stockManagement', [StockController::class, 'StockManagement']);
    Route::post('/addStock', [StockController::class, 'AddStock']);
    Route::post('/editStock', [StockController::class, 'EditStock']);
    Route::post('/stockDelete', [StockController::class, 'DeleteStock']);
    Route::get('/viewStock{productId}', [StockController::class, 'ViewStock']);

    //pos
    Route::get('/posView', [PosController::class, 'PosView']);
    Route::get('/pos/search-item', [PosController::class, 'PosBarcode']);
    Route::post('/pos/complete-sale', [PosController::class, 'CompleteSale']);
    Route::get('/pos/bill/{invoiceId}', [PosController::class, 'BillView']);
    Route::get('/invoiceView/{invoiceId}', [PosController::class, 'BillView']);

    //Transaction 

    Route::get('/transactions', [PosController::class, 'Transactions']);
    Route::get('/invoiceView/{invoiceId}', [PosController::class, 'InvoiceView']);

    //Return and Exchange
    Route::get('/addReturn', [PosController::class, 'AddReturnPage']);
    Route::get('/returnAndExchange', [PosController::class, 'ReturnAndExchange']);
    Route::post('/getProductDetails', [PosController::class, 'GetProductDetails']);

    //Supplier Management
    Route::get('/supplierManagement', [SupplierController::class, 'SupplierManagement']);
    Route::post('/addSupplier', [SupplierController::class, 'AddSupplier']);
    Route::post('/editSupplier', [SupplierController::class, 'EditSupplier']);
    Route::post('/supplierDelete', [SupplierController::class, 'DeleteSupplier']);

    //Category Management
    Route::get('/categoryManagement', [CategoryController::class, 'CategoryManagement']);
    Route::post('/addCategory', [CategoryController::class, 'AddCategory']);
    Route::post('/editCategory', [CategoryController::class, 'EditCategory']);
    Route::post('/categoryDelete', [CategoryController::class, 'DeleteCategory']);
});