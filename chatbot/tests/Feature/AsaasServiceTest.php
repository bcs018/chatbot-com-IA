<?php

namespace Tests\Feature;

use App\Services\AsaasService;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AsaasServiceTest extends TestCase
{
    public function test_cria_cliente_e_cobranca(): void
    {
        config(['services.asaas.api_key' => 'chave-de-teste', 'services.asaas.base_url' => 'https://api-sandbox.asaas.com/v3']);
        Http::fake([
            '*/customers' => Http::response(['id' => 'cus_teste']),
            '*/payments' => Http::response(['id' => 'pay_teste']),
        ]);

        $asaas = app(AsaasService::class);
        $cliente = $asaas->criarCliente(['name' => 'Cliente teste']);
        $cobranca = $asaas->criarCobranca(['customer' => $cliente['id'], 'billingType' => 'PIX', 'value' => 25, 'dueDate' => '2030-01-01']);

        $this->assertSame('pay_teste', $cobranca['id']);
        Http::assertSent(fn (Request $request) => $request->url() === 'https://api-sandbox.asaas.com/v3/payments'
            && $request->hasHeader('access_token', 'chave-de-teste')
            && $request['customer'] === 'cus_teste');
    }

    public function test_propaga_erro_da_api(): void
    {
        config(['services.asaas.api_key' => 'chave-de-teste']);
        Http::fake(['*' => Http::response([], 400)]);

        $this->expectException(RequestException::class);
        app(AsaasService::class)->criarCobranca([]);
    }
}
