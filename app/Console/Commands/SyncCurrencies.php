<?php

namespace App\Console\Commands;

use App\Models\Currency;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncCurrencies extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'currencies:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create or update top currencies relative to USD using ExchangeRate-API';

    private const TOP_CURRENCIES = [
        'USD' => ['US Dollar', '$'],
        'EUR' => ['Euro', '€'],
        'GBP' => ['British Pound', '£'],
        'JPY' => ['Japanese Yen', '¥'],
        'AUD' => ['Australian Dollar', 'A$'],
        'CAD' => ['Canadian Dollar', 'C$'],
        'CHF' => ['Swiss Franc', 'CHF'],
        'CNY' => ['Chinese Yuan', '¥'],
        'SEK' => ['Swedish Krona', 'kr'],
        'NZD' => ['New Zealand Dollar', 'NZ$'],
        'MXN' => ['Mexican Peso', '$'],
        'SGD' => ['Singapore Dollar', 'S$'],
        'HKD' => ['Hong Kong Dollar', 'HK$'],
        'NOK' => ['Norwegian Krone', 'kr'],
        'KRW' => ['South Korean Won', '₩'],
        'TRY' => ['Turkish Lira', '₺'],
        'INR' => ['Indian Rupee', '₹'],
        'RUB' => ['Russian Ruble', '₽'],
        'ZAR' => ['South African Rand', 'R'],
        'PKR' => ['Pakistani Rupee', '₨'],
    ];

    public function handle(): int
    {
        $apiKey = config('services.exchangerate_api.api_key');
        $baseUrl = config('services.exchangerate_api.base_url');

        if (! $apiKey) {
            $this->error('EXCHANGERATE_API_KEY is not set in your .env file.');
            $this->info('Please add: EXCHANGERATE_API_KEY=your-api-key');

            return self::FAILURE;
        }

        $this->info('Fetching exchange rates from ExchangeRate-API...');

        try {
            $response = Http::get("{$baseUrl}/{$apiKey}/latest/USD");

            if (! $response->successful()) {
                $this->error('Failed to fetch exchange rates. HTTP Status: '.$response->status());
                Log::error('ExchangeRate-API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return self::FAILURE;
            }

            $data = $response->json();

            if (! isset($data['result']) || $data['result'] !== 'success') {
                $this->error('API returned an error: '.($data['error-type'] ?? 'Unknown error'));
                Log::error('ExchangeRate-API error response', ['data' => $data]);

                return self::FAILURE;
            }

            if (! isset($data['conversion_rates'])) {
                $this->error('Invalid API response: conversion_rates not found');
                Log::error('ExchangeRate-API invalid response', ['data' => $data]);

                return self::FAILURE;
            }

            $conversionRates = $data['conversion_rates'];
            $syncedCount = 0;
            $skippedCount = 0;

            foreach (self::TOP_CURRENCIES as $code => [$name, $symbol]) {
                if (! isset($conversionRates[$code])) {
                    $this->warn("Currency code {$code} not found in API response, skipping...");
                    $skippedCount++;
                    continue;
                }

                $apiRate = (float) $conversionRates[$code];
                $rate = $code === 'USD' ? 1.0 : (1.0 / $apiRate);

                Currency::updateOrCreate(
                    ['name' => $name],
                    [
                        'symbol' => $symbol,
                        'exchange_rate' => $rate,
                    ]
                );

                $this->info("Synced: {$name} ({$code}) @ rate {$rate}");
                $syncedCount++;
            }

            $this->newLine();
            $this->info("Currency sync completed successfully!");
            $this->info("Synced: {$syncedCount} currencies");
            if ($skippedCount > 0) {
                $this->warn("Skipped: {$skippedCount} currencies");
            }
            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('An error occurred while syncing currencies: '.$e->getMessage());
            Log::error('Currency sync exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return self::FAILURE;
        }
    }
}
