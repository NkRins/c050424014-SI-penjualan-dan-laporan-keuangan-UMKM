<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\View\View;

class LogController extends Controller
{
    public function index(): View
    {
        $logs = LogAktivitas::orderBy('waktu', 'desc')->paginate(20);

        return view('logs.index', [
            'logs' => $logs,
        ]);
    }
}
