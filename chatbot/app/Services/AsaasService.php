<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use LogicException;

class AsaasService
{
    public function criarCliente(array $dados): array
    {
        return $this->requisicao()->post('/customers', $dados)->throw()->json();
    }

    public function criarCobranca(array $dados): array
    {
        return $this->requisicao()->post('/subscriptions', $dados)->throw()->json();
    }

    private function requisicao(): PendingRequest
    {
        $chave = config('services.asaas.api_key');
        $url = config('services.asaas.base_url');

        if (! is_string($chave) || trim($chave) === '' || ! ($url) || trim($url) === '') {
            throw new LogicException('Configuração do Asaas ausente.');
        }

        return Http::baseUrl(rtrim($url, '/'))
            ->acceptJson()
            ->asJson()
            ->withHeaders(['access_token' => $chave, 'User-Agent' => 'Chatbot/1.0'])
            ->connectTimeout(3)
            ->timeout(10);
    }
}
