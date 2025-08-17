<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SanitizeInput
{
    protected array $maliciousPatterns = [
        // XSS & PHP Injection
        '/<script\b[^>]*>(.*?)<\/script>/is',
        '/<\?php/i',

        // Dangerous PHP functions
        '/\b(shell_exec|exec|passthru|system|proc_open|popen|eval|assert|phpinfo|preg_replace|chmod|chown|unlink|fopen|fwrite|fclose)\b\s*\(/i',

        // SQL Injection
        '/\b(select|insert|update|delete|drop|union|truncate|alter|create)\b\s/i',
        '/\b(and|or)\b\s+[\'"]?\w+[\'"]?\s*=\s*[\'"]?\w+[\'"]?/i',
        '/(--|\/\*|\*\/)/',
        '/\b(sleep|benchmark|load_file|outfile)\b/i',
        '/(dbms_pipe\.receive_message|dbms_lock\.sleep|utl_http\.request|utl_file)/i',
        '/(chr\(\d+\)|concat\s*\(|\w+\s*\(\s*chr\(\d+\))/i',

        // Superglobals abuse
        '/(\$_GET|\$_POST|\$_REQUEST|\$_SESSION)/i',

        // Shells and commands
        '/(\/bin\/bash|python|perl|ruby|nc\s|-e\s|whoami)/i',
        '/(phar:\/\/)/i',

        // Known Web Shells
        '/(PHPShell|FilesMan|c99shell|b374k)/i',
    ];

    protected array $dangerousFileExtensions = [
        'php', 'php3', 'php4', 'php5', 'phtml',
        'exe', 'bat', 'sh', 'cmd', 'vbs', 'js',
    ];

    protected array $allowedMimePatterns = [
        'image/',
        'video/',
        'audio/',
        'application/pdf',
    ];

    public function handle(Request $request, Closure $next)
    {
        // Sanitize request input
        $maliciousInput = $this->sanitizeInputRecursive($request->all());
        if ($maliciousInput) {
            Log::warning("Blocked malicious input detected in request: " . json_encode($maliciousInput));
            return $this->abortResponse("Invalid input detected.");
        }

        // Validate uploaded files
        foreach ($request->files->all() as $key => $file) {
            if (is_array($file)) {
                foreach ($file as $f) {
                    if ($f && $f->isValid()) {
                        if ($this->isDangerousFile($f, $key)) {
                            return $this->abortResponse("Invalid file uploaded.");
                        }
                    }
                }
            } else {
                if ($file && $file->isValid()) {
                    if ($this->isDangerousFile($file, $key)) {
                        return $this->abortResponse("Invalid file uploaded.");
                    }
                }
            }
        }

        return $next($request);
    }
    protected function isDangerousFile($file, $key): bool
    {
        $ext = strtolower($file->getClientOriginalExtension());
        if (in_array($ext, $this->dangerousFileExtensions)) {
            Log::warning("Blocked dangerous file extension [$ext] in [$key]");
            return true;
        }

        $mime = $file->getMimeType();
        $allowed = collect($this->allowedMimePatterns)
            ->contains(fn($pattern) => str_starts_with($mime, $pattern));

        if (!$allowed) {
            Log::warning("Blocked MIME [$mime] not matching any allowed types in [$key]");
            return true;
        }

        return false;
    }

    protected function sanitizeInputRecursive(array $inputs): ?array
    {
        foreach ($inputs as $key => $value) {
            if (is_string($value)) {
                if ($this->isMalicious($value)) {
                    return [$key => $value];
                }
            } elseif (is_array($value)) {
                $malicious = $this->sanitizeInputRecursive($value);
                if ($malicious) return $malicious;
            }
        }
        return null;
    }

    protected function isMalicious(string $value): bool
    {
        $value = strtolower($value);
        foreach ($this->maliciousPatterns as $pattern) {
            if (preg_match($pattern, $value)) {
                return true;
            }
        }
        return false;
    }

    protected function abortResponse(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'status' => 422,
            'message' => $message,
        ], 422);
    }
}
