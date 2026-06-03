<?php

namespace App\Services;

class MtLicenseInjector
{
    /**
     * Inject EAPacks License validation code into an MQL5 EA file.
     */
    public static function inject(string $mq5Content, string $licenseKey, string $productId): string
    {
        // Add the include at the top (after existing includes)
        $includeLine = "#include <EAPacksLicense.mqh>\n";

        // Find a good place to add the include (after the last #include or at the top)
        if (str_contains($mq5Content, '#include')) {
            $lastIncludePos = strrpos($mq5Content, '#include');
            $endOfLinePos = strpos($mq5Content, "\n", $lastIncludePos);
            if ($endOfLinePos !== false) {
                $mq5Content = substr_replace($mq5Content, "\n" . $includeLine, $endOfLinePos, 0);
            }
        } else {
            $mq5Content = $includeLine . $mq5Content;
        }

        // Inject validation at the beginning of OnInit()
        $validationCode = <<<MQL5

    // --- EAPacks License Validation ---
    if(!EAPacksCheckLicense()) {
        return INIT_FAILED;
    }
    // --- End EAPacks License Validation ---

MQL5;

        // Find OnInit() function and inject after the opening brace
        $pattern = '/(int\s+OnInit\s*\([^)]*\)\s*\{)(\s*)/';
        $replacement = '$1' . $validationCode . '$2';
        $mq5Content = preg_replace($pattern, $replacement, $mq5Content, 1);

        return $mq5Content;
    }
}
