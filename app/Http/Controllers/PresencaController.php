<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PresencaController extends Controller
{
    use Carbon\Carbon;
use App\Models\Horario;
use App\Models\Presenca;

public function marcar($id)
{
    $horario = Horario::findOrFail($id);

    $agora = Carbon::now();
    $inicio = Carbon::parse($horario->hora_inicio);

    $limite = $inicio->copy()->addMinutes(15);

    $status = $agora <= $limite ? 'presente' : 'falta';

    Presenca::create([
        'horario_id' => $horario->id,
        'hora_entrada' => $agora,
        'status' => $status
    ]);

    return response()->json($status);
}
}
