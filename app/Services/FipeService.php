<?php

namespace App\Services;

use App\Models\Car;
use DateTimeInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Consulta a tabela FIPE em https://fipe.parallelum.com.br.
 *
 * O preço nunca vai para o banco. As respostas ficam em cache por pouco tempo
 * porque a API permite 1000 consultas por dia sem token.
 *
 * @phpstan-type Option array{code: string, name: string}
 * @phpstan-type Vehicle array{price: string, brand: string, model: string, modelYear: int, fuel: string, codeFipe: string, referenceMonth: string}
 */
class FipeService
{
    /** @return list<Option> */
    public function brands(): array
    {
        /** @var list<Option> $brands */
        $brands = $this->get('cars/brands', now()->addDay());

        usort($brands, fn (array $a, array $b) => strcasecmp($a['name'], $b['name']));

        return $brands;
    }

    /** @return list<Option> */
    public function models(string $brand): array
    {
        /** @var list<Option> */
        return $this->get("cars/brands/{$this->code($brand)}/models", now()->addDay());
    }

    /** @return list<Option> */
    public function years(string $brand, string $model): array
    {
        /** @var list<Option> $years */
        $years = $this->get("cars/brands/{$this->code($brand)}/models/{$this->code($model)}/years", now()->addDay());

        return array_map(fn (array $year) => [
            'code' => $year['code'],
            'name' => (string) preg_replace('/^'.Car::ZERO_KM_YEAR.'\b/', 'Zero km', $year['name']),
        ], $years);
    }

    /** @return Vehicle */
    public function vehicle(string $brand, string $model, string $year): array
    {
        /** @var Vehicle */
        return $this->get(
            "cars/brands/{$this->code($brand)}/models/{$this->code($model)}/years/{$this->code($year)}",
            now()->addHour(),
        );
    }

    /** @return array<mixed> */
    private function get(string $path, DateTimeInterface $expiresAt): array
    {
        return Cache::remember("fipe:{$path}", $expiresAt, function () use ($path): array {
            try {
                $response = Http::baseUrl(config()->string('services.fipe.url'))
                    ->acceptJson()
                    ->connectTimeout(5)
                    ->timeout(10)
                    ->get($path);
            } catch (ConnectionException $e) {
                throw new FipeException('Não foi possível conectar à tabela FIPE. Tente de novo em instantes.', previous: $e);
            }

            if ($response->status() === 429) {
                throw new FipeException('O limite diário de consultas à tabela FIPE foi atingido. Tente de novo amanhã.');
            }

            $data = $response->json();

            if ($response->failed() || ! is_array($data)) {
                throw new FipeException('A tabela FIPE não respondeu como esperado. Tente de novo em alguns minutos.');
            }

            return $data;
        });
    }

    /** Os códigos vêm do navegador e não podem alterar o caminho da URL. */
    private function code(string $code): string
    {
        if (! preg_match('/^\d+(-\d+)?$/D', $code)) {
            throw new FipeException('Código de veículo inválido.');
        }

        return $code;
    }
}
