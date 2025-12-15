<?php

use App\Models\KgbSubmission; // Import KgbSubmission model
use Illuminate\Support\Facades\Route;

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
