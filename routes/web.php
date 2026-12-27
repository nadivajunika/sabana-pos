<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,ProductController,CategoryController,UserController,TransactionController,ReportController,ExpenseController};
Route::get('/',fn()=>auth()->check()?redirect()->route('dashboard'):redirect()->route('login'));
Route::middleware('guest')->group(function(){Route::get('/login',[AuthController::class,'show'])->name('login');Route::post('/login',[AuthController::class,'login'])->name('login.post');});
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function(){
 Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
 Route::get('/kasir',[TransactionController::class,'pos'])->middleware('role:owner,cashier')->name('transactions.pos');Route::post('/transaksi',[TransactionController::class,'store'])->middleware('role:owner,cashier')->name('transactions.store');
 Route::get('/transaksi',[TransactionController::class,'index'])->name('transactions.index');Route::get('/transaksi/{transaction}',[TransactionController::class,'show'])->name('transactions.show');Route::post('/transaksi/{transaction}/batal',[TransactionController::class,'cancel'])->middleware('role:owner')->name('transactions.cancel');
 Route::resource('produk',ProductController::class)->parameters(['produk'=>'product'])->names('products')->middleware('role:owner');
 Route::resource('kategori',CategoryController::class)->parameters(['kategori'=>'category'])->names('categories')->middleware('role:owner');
 Route::resource('pengguna',UserController::class)->parameters(['pengguna'=>'user'])->names('users')->middleware('role:owner');
 Route::get('/pengeluaran',[ExpenseController::class,'index'])->name('expenses.index');Route::get('/pengeluaran/tambah',[ExpenseController::class,'create'])->middleware('role:owner')->name('expenses.create');Route::post('/pengeluaran',[ExpenseController::class,'store'])->middleware('role:owner')->name('expenses.store');Route::delete('/pengeluaran/{expense}',[ExpenseController::class,'destroy'])->middleware('role:owner')->name('expenses.destroy');
 Route::get('/laporan',[ReportController::class,'index'])->middleware('role:owner')->name('reports.index');Route::get('/laporan/csv',[ReportController::class,'csv'])->middleware('role:owner')->name('reports.csv');Route::get('/laporan/pdf',[ReportController::class,'pdf'])->middleware('role:owner')->name('reports.pdf');
});
