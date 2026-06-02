<?php

namespace App\Console\Commands;

use App\Models\License;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class BuildLicense extends Command
{
    protected $signature = 'ea:build-license
                            {license : ID da licença no Laravel}';

    protected $description = 'Gera ficheiros .mq5 personalizados com dados hardcoded (zero inputs), prontos para compilar';

    public function handle(): int
    {
        $licenseId = $this->argument('license');
        $license = License::with('product', 'user')->find($licenseId);

        if (! $license) {
            $this->error("Licença #{$licenseId} não encontrada.");
            return 1;
        }

        $accountNumbers = $license->account_numbers ?? [];
        if (empty($accountNumbers)) {
            $this->error("Licença #{$licenseId} não tem conta MT5 associada.");
            return 1;
        }

        $slug = $license->product->slug;
        $productPath = storage_path("app/products/{$slug}");
        $outputPath = storage_path("app/compiled/{$license->license_key}");
        $templatePath = storage_path('app/templates/EAPacksLicense.mqh');

        if (! is_dir($productPath)) {
            $this->error("Pasta do produto não encontrada: {$productPath}");
            return 1;
        }

        if (! file_exists($templatePath)) {
            $this->error("Template não encontrado: {$templatePath}");
            return 1;
        }

        if (! is_dir($outputPath)) {
            mkdir($outputPath, 0755, true);
        }

        // Read template and substitute placeholders
        $templateContent = file_get_contents($templatePath);
        $templateContent = str_replace('REPLACE_LICENSE_KEY', $license->license_key, $templateContent);
        $templateContent = str_replace('REPLACE_PRODUCT_ID', (string) $license->product_id, $templateContent);
        $templateContent = str_replace('REPLACE_SERVER_URL', config('app.url', 'https://eapacksmt5.com').'/api/license/validate', $templateContent);
        $templateContent = str_replace('REPLACE_ACCOUNT_NUMBERS', implode(', ', $accountNumbers), $templateContent);

        // Broker servers — se existirem na licença, senão array vazio
        $brokers = $license->broker_servers ?? [];
        if (! empty($brokers)) {
            $brokerStrings = array_map(fn($b) => '"' . $b . '"', $brokers);
            $templateContent = str_replace('REPLACE_BROKER_SERVERS', implode(', ', $brokerStrings), $templateContent);
        } else {
            $templateContent = str_replace('REPLACE_BROKER_SERVERS', '', $templateContent);
        }

        // Save personalized .mqh
        $mqhPath = "{$outputPath}/EAPacksLicense.mqh";
        file_put_contents($mqhPath, $templateContent);

        $files = scandir($productPath);
        $mq5Files = array_values(array_filter($files, fn($f) => str_ends_with($f, '.mq5')));

        if (empty($mq5Files)) {
            $this->error("Nenhum .mq5 em {$productPath}");
            return 1;
        }

        $accountsStr = implode(', ', $accountNumbers);
        $this->info("A gerar .mq5 personalizado para:");
        $this->line("  Cliente: {$license->user->name} ({$license->user->email})");
        $this->line("  Licença: {$license->license_key}");
        $this->line("  Conta(s) MT5: {$accountsStr}");
        $this->line("  Produto: {$license->product->localized_name}");
        $this->line("  Output: {$outputPath}/");
        $this->newLine();

        $count = 0;
        foreach ($mq5Files as $file) {
            $content = file_get_contents("{$productPath}/{$file}");

            // 1. Add #include at the top (after any existing #include or #property)
            $content = $this->addIncludeDirective($content);

            // 2. Inject validation call at the start of OnInit()
            $content = $this->injectValidationCall($content);

            // 3. Inject checkpoint at the start of OnTick()
            $content = $this->injectCheckpoint($content);

            file_put_contents("{$outputPath}/{$file}", $content);
            $this->info("  ✅ {$file}");
            $count++;
        }

        $license->update(['is_built' => true]);

        $this->newLine();
        $this->info("{$count} ficheiro(s) pronto(s) para compilar.");
        $this->line("Próximo passo: Abre os .mq5 no MetaEditor, pressiona F7, guarda os .ex5 em {$outputPath}/");
        $this->newLine();
        $this->line("  Nota: O ficheiro EAPacksLicense.mqh foi gerado na mesma pasta.");
        $this->line("  Certifica-te de que o MetaEditor o encontra (coloca na pasta MQL5/Include).");

        return 0;
    }

    /**
     * Add #include <EAPacksLicense.mqh> after the last #property or #include line.
     */
    private function addIncludeDirective(string $content): string
    {
        // Find the last #property or #include line
        $lines = explode("\n", $content);
        $lastDirectiveIndex = -1;

        foreach ($lines as $i => $line) {
            if (preg_match('/^#(property|include)/', trim($line))) {
                $lastDirectiveIndex = $i;
            }
        }

        if ($lastDirectiveIndex >= 0) {
            array_splice($lines, $lastDirectiveIndex + 1, 0, [
                '',
                '#include <EAPacksLicense.mqh>',
                '',
            ]);
            return implode("\n", $lines);
        }

        // Fallback: prepend at the very top
        return "#include <EAPacksLicense.mqh>\n\n" . $content;
    }

    /**
     * Inject EAPacksValidateLicense() call at the start of OnInit().
     */
    private function injectValidationCall(string $content): string
    {
        $validationCode = <<<'MQL5'

    // --- EAPacks License Validation ---
    if(!EAPacksValidateLicense()) {
        return INIT_FAILED;
    }
    // --- End License Validation ---

MQL5;

        // Match "int OnInit() {" or "int OnInit(void) {" etc.
        $pattern = '/(int\s+OnInit\s*\([^)]*\)\s*\{)(\s*)/';
        $replacement = '$1' . $validationCode . '$2';
        $content = preg_replace($pattern, $replacement, $content, 1);

        return $content;
    }

    /**
     * Inject EAPacksCheckpoint() call at the start of OnTick().
     */
    private function injectCheckpoint(string $content): string
    {
        $checkpointCode = <<<'MQL5'

    // --- EAPacks License Checkpoint ---
    EAPacksCheckpoint();
    // --- End License Checkpoint ---

MQL5;

        // Match "void OnTick() {" or similar
        $pattern = '/(void\s+OnTick\s*\(\)\s*\{)(\s*)/';
        $replacement = '$1' . $checkpointCode . '$2';
        $content = preg_replace($pattern, $replacement, $content, 1);

        return $content;
    }
}
