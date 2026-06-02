<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Ecdsa\Sha256;
use Lcobucci\JWT\Signer\Key\InMemory;

class GenerateAppleSecret extends Command
{
    protected $signature = 'apple:generate-secret
                            {--team-id= : Apple Team ID}
                            {--client-id= : Apple Services ID (Client ID)}
                            {--key-id= : Apple Key ID}
                            {--key-path= : Path to the .p8 private key file}';

    protected $description = 'Generate Apple Sign In client_secret JWT';

    public function handle(): int
    {
        $teamId = $this->option('team-id') ?: config('services.apple.team_id');
        $clientId = $this->option('client-id') ?: config('services.apple.client_id');
        $keyId = $this->option('key-id') ?: config('services.apple.key_id');
        $keyPath = $this->option('key-path');

        if (empty($teamId)) {
            $teamId = $this->ask('Apple Team ID');
        }
        if (empty($clientId)) {
            $clientId = $this->ask('Apple Services ID (Client ID)');
        }
        if (empty($keyId)) {
            $keyId = $this->ask('Apple Key ID');
        }
        if (empty($keyPath)) {
            $keyPath = $this->ask('Path to the .p8 private key file');
        }

        if (! file_exists($keyPath)) {
            $this->error("Key file not found: {$keyPath}");
            return self::FAILURE;
        }

        try {
            $config = Configuration::forAsymmetricSigner(
                Sha256::create(),
                InMemory::file($keyPath),
                InMemory::plainText('')
            );

            $now = new \DateTimeImmutable();
            $token = $config->builder()
                ->issuedBy($teamId)
                ->issuedAt($now)
                ->expiresAt($now->modify('+6 months'))
                ->permittedFor('https://appleid.apple.com')
                ->relatedTo($clientId)
                ->withHeader('kid', $keyId)
                ->getToken($config->signer(), $config->signingKey());

            $secret = $token->toString();

            $this->info('Apple Client Secret JWT generated successfully!');
            $this->newLine();
            $this->line('<fg=yellow>Copy this value to your .env as APPLE_CLIENT_SECRET:</>');
            $this->newLine();
            $this->line($secret);
            $this->newLine();
            $this->line('<fg=gray>Expires in 6 months. Save this somewhere safe.</>');

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Failed to generate JWT: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
