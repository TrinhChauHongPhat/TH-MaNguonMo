<?php
namespace App\Api\Core;

class JwtAuth {
    private const SECRET = 'JWT_SECRET_KEY_CHANGE_ME';

    public static function encode(array $payload, int $expHours = 24): string {
        $header = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode(json_encode(['typ'=>'JWT', 'alg'=>'HS256'])));
        $payload['exp'] = time() + ($expHours * 3600);
        $payloadRaw = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode(json_encode($payload)));
        $signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode(hash_hmac('sha256', "$header.$payloadRaw", self::SECRET, true)));
        return "$header.$payloadRaw.$signature";
    }

    public static function decode(string $jwt): ?array {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) return null;
        [$header, $payload, $signature] = $parts;
        $validSig = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode(hash_hmac('sha256', "$header.$payload", self::SECRET, true)));
        if (!hash_equals($validSig, $signature)) return null;
        $data = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $payload)), true);
        if (isset($data['exp']) && $data['exp'] < time()) return null;
        return $data;
    }

    public static function getToken(): ?string {
        $authHeader = getallheaders()['Authorization'] ?? getallheaders()['authorization'] ?? '';
        return preg_match('/Bearer\s(\S+)/', $authHeader, $m) ? $m[1] : null;
    }
}

function auth(string $role = null) {
    return function() use ($role) {
        $token = JwtAuth::getToken();
        if (!$token) return ['status' => 401, 'message' => 'Unauthorized'];
        
        $payload = JwtAuth::decode($token);
        if (!$payload) return ['status' => 401, 'message' => 'Invalid/Expired Token'];
        
        if ($role && strtolower($payload['role'] ?? '') !== strtolower($role)) return ['status' => 403, 'message' => 'Forbidden'];
        
        $GLOBALS['user'] = $payload; 
        return true;
    };
}
