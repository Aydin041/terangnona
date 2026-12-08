<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitasJuri;
use Illuminate\Http\Request;

class LogJuriController extends Controller
{
    public function index(Request $request)
    {
        $logs = LogAktivitasJuri::with(['juri', 'pengajuan'])
            ->latest('created_at')
            ->paginate(30);

        return view('log-juri.index', [
            'logs' => $logs,
            'layout' => $this->resolveLayout($request),
        ]);
    }

    private function resolveLayout(Request $request): string
    {
        if ($request->is('admin/*')) {
            return 'layouts.admin';
        }
        if ($request->is('panitia/*')) {
            return 'layouts.panitia';
        }

        return 'layouts.pimpinan';
    }
}
