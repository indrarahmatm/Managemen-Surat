<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DispositionController;
use App\Http\Controllers\LetterAttachmentController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\LetterExportController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [LetterController::class, 'dashboard'])->name('dashboard');

    Route::get('kata-sandi', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('kata-sandi', [PasswordController::class, 'update'])
        ->name('password.update');

    Route::get('api-token', [ApiTokenController::class, 'edit'])
        ->name('api-token.edit');
    Route::post('api-token', [ApiTokenController::class, 'store'])
        ->name('api-token.store');
    Route::delete('api-token', [ApiTokenController::class, 'destroy'])
        ->name('api-token.destroy');

    Route::resource('pengguna', UserController::class)
        ->except(['show'])
        ->parameters(['pengguna' => 'user'])
        ->names('users');

    Route::post('pengguna/{user}/reset-sandi', [UserController::class, 'resetPassword'])
        ->name('users.reset-password');

    Route::get('surat/{type}/ekspor/excel', [LetterExportController::class, 'excel'])
        ->whereIn('type', ['keluar', 'masuk'])
        ->name('letters.export.excel');

    Route::get('surat/{type}/ekspor/pdf', [LetterExportController::class, 'pdf'])
        ->whereIn('type', ['keluar', 'masuk'])
        ->name('letters.export.pdf');

    Route::get('surat/{type}', [LetterController::class, 'index'])
        ->whereIn('type', ['keluar', 'masuk'])
        ->name('letters.index');

    Route::get('surat/{type}/tambah', [LetterController::class, 'create'])
        ->whereIn('type', ['keluar', 'masuk'])
        ->name('letters.create');

    Route::post('surat/{type}', [LetterController::class, 'store'])
        ->whereIn('type', ['keluar', 'masuk'])
        ->name('letters.store');

    Route::post('surat/{type}/impor', [LetterController::class, 'import'])
        ->whereIn('type', ['keluar', 'masuk'])
        ->name('letters.import');

    Route::post('surat/{type}/massal', [LetterController::class, 'bulk'])
        ->whereIn('type', ['keluar', 'masuk'])
        ->name('letters.bulk');

    Route::patch('surat/{letter}/status', [LetterController::class, 'updateStatus'])
        ->whereNumber('letter')
        ->name('letters.status');

    Route::post('surat/{letter}/disposisi', [DispositionController::class, 'store'])
        ->whereNumber('letter')
        ->name('dispositions.store');

    Route::patch('surat/{letter}/disposisi/{disposition}', [DispositionController::class, 'update'])
        ->whereNumber('letter')
        ->whereNumber('disposition')
        ->name('dispositions.update');

    Route::delete('surat/{letter}/disposisi/{disposition}', [DispositionController::class, 'destroy'])
        ->whereNumber('letter')
        ->whereNumber('disposition')
        ->name('dispositions.destroy');

    Route::post('surat/{letter}/lampiran', [LetterAttachmentController::class, 'store'])
        ->whereNumber('letter')
        ->name('letters.attachments.store');

    Route::delete('surat/{letter}/lampiran/{attachment}', [LetterAttachmentController::class, 'destroy'])
        ->whereNumber('letter')
        ->whereNumber('attachment')
        ->name('letters.attachments.destroy');

    Route::patch('surat/{letter}/lampiran/{attachment}/nama', [LetterAttachmentController::class, 'rename'])
        ->whereNumber('letter')
        ->whereNumber('attachment')
        ->name('letters.attachments.rename');

    Route::get('surat/{letter}', [LetterController::class, 'show'])
        ->whereNumber('letter')
        ->name('letters.show');

    Route::get('surat/{letter}/edit', [LetterController::class, 'edit'])
        ->whereNumber('letter')
        ->name('letters.edit');

    Route::put('surat/{letter}', [LetterController::class, 'update'])
        ->whereNumber('letter')
        ->name('letters.update');

    Route::delete('surat/{letter}', [LetterController::class, 'destroy'])
        ->whereNumber('letter')
        ->name('letters.destroy');

    Route::get('surat/sampah/daftar', [LetterController::class, 'trash'])
        ->name('letters.trash');

    Route::post('surat/sampah/{id}/pulihkan', [LetterController::class, 'restore'])
        ->whereNumber('id')
        ->name('letters.restore');

    Route::delete('surat/sampah/{id}/hapus', [LetterController::class, 'forceDelete'])
        ->whereNumber('id')
        ->name('letters.force-delete');

    Route::get('aktivitas', [ActivityLogController::class, 'index'])
        ->name('activity.index');

    Route::get('backup/unduh', [BackupController::class, 'download'])
        ->name('backup.download');
    Route::post('backup/pulihkan', [BackupController::class, 'restore'])
        ->name('backup.restore');
});
