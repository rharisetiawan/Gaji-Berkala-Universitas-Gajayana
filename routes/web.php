<?php

use App\Models\KgbSubmission; // Import KgbSubmission model
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/admin/print/surat-pengantar/{record}', function (KgbSubmission $record) {
    // Auto-generate nomor surat dynamic pattern if needed, for now placeholder
    $nomor_surat = "00" . $record->id . "/YAS/IX/" . date('Y');

    return view('filament.pages.print.surat-pengantar-kgb', [
        'submission' => $record,
        'nomor_surat' => $nomor_surat,
    ]);
})->name('print.surat-pengantar')->middleware('auth');

// Route khusus untuk setup awal di production (karena tidak ada akses terminal)
Route::get('/setup-production', function () {
    // Basic protection
    if (request()->query('secret') !== 'uniga_live_2025') {
        abort(403, 'Unauthorized action. Please provide the correct secret key.');
    }

    try {
        Artisan::call('migrate', ['--force' => true]);
        Artisan::call('optimize:clear');
        Artisan::call('storage:link'); // Create link for storage if possible (might fail on serverless read-only FS but worth a try or just ignore)

        return 'Setup Success! Database migrated and cache cleared. <br> <a href="/admin">Go to Admin</a>';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});
