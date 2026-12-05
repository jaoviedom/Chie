<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportAprendicesRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AprendizImportController extends Controller
{
    public function create(Request $request): View
    {
        abort_unless($request->user()?->role === 'Admin', 403);

        return view('aprendices.import');
    }

    public function store(ImportAprendicesRequest $request): RedirectResponse
    {
        $lines = file($request->file('archivo')->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        $created = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($lines ?: [] as $index => $line) {
            $delimiter = str_contains($line, ';') ? ';' : ',';
            $cols = array_map('trim', str_getcsv($line, $delimiter));

            if ($index === 0 && isset($cols[0]) && strtolower($cols[0]) === 'nombre') {
                continue;
            }

            if (count($cols) < 3 || $cols[0] === '' || $cols[1] === '' || ! filter_var($cols[2], FILTER_VALIDATE_EMAIL)) {
                $errors++;

                continue;
            }

            [$nombre, $documento, $email] = [$cols[0], $cols[1], strtolower($cols[2])];

            $exists = User::where('email', $email)->orWhere('documento', $documento)->exists();
            if ($exists) {
                $skipped++;

                continue;
            }

            User::create([
                'name' => $nombre,
                'documento' => $documento,
                'email' => $email,
                'password' => Hash::make($documento),
                'role' => 'Aprendiz',
            ]);

            $created++;
        }

        return redirect()->route('aprendices.import')->with('import_summary', [
            'created' => $created,
            'skipped' => $skipped,
            'errors' => $errors,
        ]);
    }
}
