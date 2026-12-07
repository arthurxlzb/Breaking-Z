<?php

namespace App\Http\Controllers;

use App\Services\SimplexService;
use Illuminate\Http\Request;

class SimplexController extends Controller
{
    public function index()
    {
        return view('simplex.index', ['entrada' => session('simplex.entrada')]);
    }

    public function resolver(Request $request, SimplexService $simplex)
    {
        $dados = $request->validate([
            'tipo' => 'required|in:max,min',
            'c' => 'required|array|min:2',
            'c.*' => 'required|numeric',
            'a' => 'required|array|min:1',
            'a.*' => 'required|array',
            'a.*.*' => 'required|numeric',
            'op' => 'required|array',
            'op.*' => 'required|in:<=,>=,=',
            'b' => 'required|array',
            'b.*' => 'required|numeric',
        ]);

        $toFloat = fn($v) => (float) $v;
        $c = array_map($toFloat, array_values($dados['c']));
        $A = array_map(fn($l) => array_map($toFloat, array_values($l)), array_values($dados['a']));
        $b = array_map($toFloat, array_values($dados['b']));
        $ops = array_values($dados['op']);

        $entrada = ['tipo' => $dados['tipo'], 'c' => $c, 'a' => $A, 'op' => $ops, 'b' => $b];
        $request->session()->put('simplex.entrada', $entrada);
        $resultado = $simplex->resolver($c, $A, $b, $ops, $dados['tipo']);

        if ($request->expectsJson()) {
            return response()->json($resultado);
        }

        return view('simplex.results', [
            'resultado' => $resultado,
            'entrada' => $entrada,
        ]);
    }

    public function limpar()
    {
        session()->forget('simplex.entrada');

        return redirect()->route('simplex.index');
    }
}
