<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Configuracion;
use App\Models\Equipo;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'equipo'          => Equipo::actual(),
            'temporadaActiva' => Configuracion::temporadaActiva(),
        ]);
    }
}
