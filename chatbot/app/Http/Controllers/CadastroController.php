<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Models\CadastroPendente;
use App\Models\Plano;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Services\AsaasService;
use Carbon\Carbon;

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

        $plano = Plano::where('id', session('cadastro.plano_id'))->first();

        if ($plano->preco > 0)
        {
            $cadastroPendente = new CadastroPendente();
            $cadastroPendente->plano_id     = session('cadastro.plano_id');
            $cadastroPendente->nome_empresa = session('cadastro.dados.empresa');
            $cadastroPendente->nome         = session('cadastro.dados.name');
            $cadastroPendente->email        = session('cadastro.dados.email');
            $cadastroPendente->celular      = session('cadastro.dados.celular');
            $cadastroPendente->senha        = Hash::make(session('cadastro.dados.password'));
            $cadastroPendente->status       = ' ';
            $cadastroPendente->expira_em    = now()->addDay();
            $cadastroPendente->save();

            // Criar uma cobrança Asaas
            $asaas = new AsaasService();
            // $clientAsaasId = $asaas->criarCliente([
            //     "name" => session('cadastro.dados.name'),
            //     "cpfCnpj"  => '38606845825',
            //     "email" => session('cadastro.dados.email'),
            //     "phone" => session('cadastro.dados.celular')
            // ]);

            $cobrancaAsaasId = $asaas->criarCobranca([
                // "customer" => $clientAsaasId['id'],
                "billingTypes" => ["CREDIT_CARD"],
                "chargeTypes" => ["RECURRENT"],
                "minutesToExpire" => 30,
                "callback" => [
                    "cancelUrl" => "http://127.0.0.1:8000",
                    "expiredUrl" => "http://127.0.0.1:8000",
                    "successUrl" => "http://127.0.0.1:8000"
                ],
                // "customerData" => [
                //     "name" => session('cadastro.dados.name'),
                //     "email" => session('cadastro.dados.email'),
                //     "phone" =>session('cadastro.dados.celular'),
                //     "cpfCnpj" => '38606845825'
                // ],
                "items"=> [
                    [
                    "name"=> $plano->nome,
                    "description"=> $plano->nome,
                    "quantity"=> 1,
                    "value"=> $plano->preco
                    ]
                ],
                "subscription"=> [
                    "cycle"=> "MONTHLY",
                    "nextDueDate"=> date('Y-m-d'),
                    // "endDate"=> "2027-12-31 15:02:38"
                ]
            ]);

            return redirect()->away($cobrancaAsaasId['link']);

            // $cobrancaAsaasId = $asaas->criarCobranca([
            //     "customer"    => $clientAsaasId['id'],
            //     "billingType" => "CREDIT_CARD",
            //     "nextDueDate" => date('Y-m-d'),
            //     "value"       => $plano->preco,
            //     "cycle"       => "MONTHLY",
            //     "description" => $plano->nome,
            //     "creditCard"  => [
            //         "holderName"  => "Marcelo Henrique Almeida",
            //         "number"      => "5162306219378829",
            //         "expiryMonth" => "05",
            //         "expiryYear"  => "2030",
            //         "ccv"         => "318"
            //     ],
            //     "creditCardHolderInfo" => [
            //         "name"          => "Marcelo Henrique Almeida",
            //         "email"         => "marcelo.almeida@gmail.com",
            //         "cpfCnpj"       => "24971563792",
            //         "postalCode"    => "89223005",
            //         "addressNumber" => "277",
            //         "phone"         => "4738010919",
            //     ],
            //     "remoteIp" => $request->ip()
            // ]);

            dd($cobrancaAsaasId);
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
