<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Models\CadastroPendente;
use App\Models\Plano;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CadastroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function planos()
    {
        $planoGratuito = Plano::where('nome', 'Gratuito')->firstOrFail();
        $planoMax      = Plano::where('nome', 'Max')->firstOrFail();
        $planoGolden   = Plano::where('nome', 'Golden')->firstOrFail();

        return view('cadastro.planos', compact('planoGratuito', 'planoMax', 'planoGolden'));
    }

    public function selecionarPlano(Request $request)
    {
        $dados = $request->validate([
            'plano_id' => ['required', 'integer', 'exists:planos,id'],
        ]);

        $plano = Plano::findOrFail($dados['plano_id']);

        // Guarda apenas o ID do plano escolhido na sessão.
        $request->session()->put('cadastro.plano_id', $plano->id);

        return redirect()->route('cadastro.dados');
    }

    public function dados()
    {
        $plano = Plano::findOrFail(session('cadastro.plano_id'));

        return view('cadastro.dados', compact('plano'));
    }

    public function salvarDados(UsuarioRequest $request)
    {
        $request->session()->put('cadastro.dados', $request->all());

        $planoGratuito = Plano::where('nome', 'Gratuito')->where('id', session('cadastro.plano_id'))->first();

        if (!$planoGratuito)
        {
            $cadastroPendente = new CadastroPendente();
            $cadastroPendente->plano_id     = session('cadastro.plano_id');
            $cadastroPendente->nome_empresa = session('cadastro.dados.empresa');
            $cadastroPendente->nome         = session('cadastro.dados.name');
            $cadastroPendente->email        = session('cadastro.dados.email');
            $cadastroPendente->celular      = session('cadastro.dados.celular');
            $cadastroPendente->senha        = Hash::make(session('cadastro.dados.celular'));
            $cadastroPendente->save();

            // Criar uma cobrança Asaas
        }

        // Plano Free, liberar acesso





        dd(session('cadastro'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
