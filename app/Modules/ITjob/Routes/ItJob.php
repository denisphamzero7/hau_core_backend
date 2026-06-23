<?php
use App\Modules\ITjob\Controllers\ItJobController;
use Illuminate\Support\Facades\Route;

Route::get('/export', [ItJobController::class, 'export'])->middleware('permission:itjobs.export,web');
Route::post('/import', [ItJobController::class, 'import'])->middleware('permission:itjobs.import,web');
Route::post('/bulk-delete', [ItJobController::class, 'bulkDestroy'])->middleware('permission:itjobs.bulkDestroy,web');
Route::patch('/bulk-status', [ItJobController::class, 'bulkUpdateStatus'])->middleware('permission:itjobs.bulkUpdateStatus,web');
Route::get('/stats', [ItJobController::class, 'stats'])->middleware('permission:itjobs.stats,web');
Route::get('/', [ItJobController::class, 'index'])->middleware('permission:itjobs.index,web');
Route::get('/{itJob}', [ItJobController::class, 'show'])->middleware('permission:itjobs.show,web');
Route::post('/', [ItJobController::class, 'store'])->middleware('permission:itjobs.store,web');
Route::put('/{itJob}', [ItJobController::class, 'update'])->middleware('permission:itjobs.update,web');
Route::patch('/{itJob}', [ItJobController::class, 'update'])->middleware('permission:itjobs.update,web');
Route::delete('/{itJob}', [ItJobController::class, 'destroy'])->middleware('permission:itjobs.destroy,web');
Route::patch('/{itJob}/status', [ItJobController::class, 'changeStatus'])->middleware('permission:itjobs.changeStatus,web');
