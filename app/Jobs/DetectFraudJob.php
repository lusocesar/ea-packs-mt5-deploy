<?php

namespace App\Jobs;

use App\Models\Blacklist;
use App\Models\License;
use App\Models\LicenseActivation;
use App\Events\FraudDetected;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Deteção automática de fraude — CONSERVADORA
 *
 * Princípio: É melhor deixar passar 1 fraude do que banir 1 cliente legítimo.
 * Todos os bans automáticos são sujeitos a revisão manual.
 * O cliente tem sempre direito a appeal (suporte@eapacksmt5.com).
 */
class DetectFraudJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // Thresholds — balanceados para detetar fraude sem falsos positivos
    const MIN_ACCOUNTS_FOR_SHARING = 2;      // Mínimo 2 contas DIFERENTES
    const MIN_ATTEMPTS_FOR_SHARING = 3;      // Mínimo 3 tentativas rejeitadas
    const SHARING_WINDOW_HOURS = 24;         // Janela de 24 horas

    const MIN_ATTEMPTS_FOR_BRUTE_FORCE = 10; // Mínimo 10 tentativas
    const BRUTE_FORCE_WINDOW_HOURS = 1;      // Janela de 1 hora

    const INACTIVE_DAYS_THRESHOLD = 90;      // 90 dias sem atividade

    public function handle(): void
    {
        Log::info("[DetectFraudJob] A analisar padrões de fraude (modo conservador)...");

        $fraudsDetected = 0;

        // 1. Detetar partilha de licença (threshold ALTO)
        $fraudsDetected += $this->detectLicenseSharing();

        // 2. Detetar brute force (threshold MUITO ALTO)
        $fraudsDetected += $this->detectBruteForce();

        // 3. Detetar contas inativas (apenas alerta, NÃO bane)
        $fraudsDetected += $this->detectInactiveAccounts();

        Log::info("[DetectFraudJob] Análise concluída. {$fraudsDetected} alertas gerados.");
    }

    /**
     * Detetar partilha de licença: mesma licença, MÚLTIPLAS contas diferentes,
     * MÚLTIPLAS rejeições em curto espaço de tempo.
     *
     * AÇÃO: Apenas REVOGA a licença (não bane contas). O cliente pode contactar
     * suporte para rever. Contas NÃO são banidas automaticamente.
     */
    private function detectLicenseSharing(): int
    {
        $count = 0;
        $since = now()->subHours(self::SHARING_WINDOW_HOURS);

        $suspicious = LicenseActivation::where('status', 'rejected')
            ->where('created_at', '>=', $since)
            ->selectRaw('license_id, COUNT(DISTINCT account_number) as unique_accounts, COUNT(*) as total_attempts')
            ->groupBy('license_id')
            ->having('unique_accounts', '>=', self::MIN_ACCOUNTS_FOR_SHARING)
            ->having('total_attempts', '>=', self::MIN_ATTEMPTS_FOR_SHARING)
            ->get();

        foreach ($suspicious as $s) {
            $license = License::find($s->license_id);
            if (! $license || ! $license->is_active) {
                continue;
            }

            // AÇÃO CONSERVADORA: Apenas REVOGA (não bane)
            $license->update(['is_active' => false]);

            event(new FraudDetected(
                type: 'license_sharing',
                licenseKey: $license->license_key,
                details: "{$s->unique_accounts} contas diferentes tentaram usar esta licença em 24h (threshold: " . self::MIN_ACCOUNTS_FOR_SHARING . ")",
                autoAction: 'Licença revogada automaticamente. Cliente pode contactar suporte para rever. Nenhuma conta foi banida.'
            ));

            $count++;
        }

        return $count;
    }

    /**
     * Detetar brute force: muitas tentativas falhadas do mesmo IP.
     *
     * AÇÃO: Bane o IP, mas o cliente com conta legítima não é afetado
     * (pode usar outro IP ou contactar suporte).
     */
    private function detectBruteForce(): int
    {
        $count = 0;
        $since = now()->subHours(self::BRUTE_FORCE_WINDOW_HOURS);

        $suspicious = LicenseActivation::where('status', 'rejected')
            ->where('created_at', '>=', $since)
            ->selectRaw('ip_address, COUNT(*) as attempts')
            ->groupBy('ip_address')
            ->having('attempts', '>=', self::MIN_ATTEMPTS_FOR_BRUTE_FORCE)
            ->get();

        foreach ($suspicious as $s) {
            if (! Blacklist::isBanned('ip_address', $s->ip_address)) {
                Blacklist::create([
                    'type' => 'ip_address',
                    'value' => $s->ip_address,
                    'reason' => "Brute force: {$s->attempts} tentativas falhadas em 1h (threshold: " . self::MIN_ATTEMPTS_FOR_BRUTE_FORCE . ")",
                    'banned_at' => now(),
                ]);

                event(new FraudDetected(
                    type: 'brute_force',
                    licenseKey: null,
                    details: "IP {$s->ip_address} fez {$s->attempts} tentativas falhadas em 1h",
                    autoAction: 'IP banido automaticamente. Clientes legítimos deste IP podem contactar suporte.'
                ));

                $count++;
            }
        }

        return $count;
    }

    /**
     * Detetar contas inativas há muito tempo.
     *
     * AÇÃO: NENHUMA — apenas notificação ao admin para revisão manual.
     * Nunca banimos automaticamente por inatividade.
     */
    private function detectInactiveAccounts(): int
    {
        $count = 0;
        $threshold = now()->subDays(self::INACTIVE_DAYS_THRESHOLD);

        $inactive = License::where('last_seen_at', '<', $threshold)
            ->where('is_active', true)
            ->whereNotNull('last_seen_at')
            ->get();

        foreach ($inactive as $license) {
            event(new FraudDetected(
                type: 'inactive_account',
                licenseKey: $license->license_key,
                details: "Sem atividade há mais de " . self::INACTIVE_DAYS_THRESHOLD . " dias (último ping: {$license->last_seen_at->format('d/m/Y')})",
                autoAction: 'Apenas notificação — requer revisão manual. NENHUMA ação automática tomada.'
            ));

            $count++;
        }

        return $count;
    }
}
