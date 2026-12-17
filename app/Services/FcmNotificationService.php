<?php

namespace App\Services;

use App\Models\DeviceToken;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class FcmNotificationService
{
    public function sendToWarehouseAndAdmins(
        string $destWarehouseId,
        string $branchTitle,
        string $branchBody,
        string $adminTitle,
        string $adminBody,
        array $data = []
    ): void {
        $branchTokens = DeviceToken::query()
            ->whereHas('user', function ($query) use ($destWarehouseId) {
                $query->where('is_active', 1)
                    ->where('warehouse_id', $destWarehouseId);
            })
            ->pluck('fcm_token')
            ->unique()
            ->values()
            ->all();

        $adminTokens = DeviceToken::query()
            ->whereHas('user', function ($query) {
                $query->where('is_active', 1)
                    ->where('role', 'admin');
            })
            ->pluck('fcm_token')
            ->unique()
            ->values()
            ->all();

        // Hindari duplikasi jika akun admin juga punya warehouse_id yang sama
        $branchOnlyTokens = array_values(array_diff($branchTokens, $adminTokens));

        foreach ($branchOnlyTokens as $token) {
            $this->sendToToken($token, $branchTitle, $branchBody, $data);
        }

        foreach ($adminTokens as $token) {
            $this->sendToToken($token, $adminTitle, $adminBody, $data);
        }
    }

    public function sendToToken(string $token, string $title, string $body, array $data = []): void
    {
        try {
            $credentialsPath = $this->resolveCredentialsPath();
            $credentials = json_decode(file_get_contents($credentialsPath), true);

            if (!is_array($credentials) || empty($credentials['project_id'])) {
                throw new RuntimeException('File service account Firebase tidak valid.');
            }

            $accessToken = $this->getAccessToken($credentials);
            $projectId = $credentials['project_id'];
            $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

            $stringData = [];
            foreach ($data as $key => $value) {
                $stringData[(string) $key] = (string) $value;
            }

            $response = Http::withToken($accessToken)
                ->timeout(10)
                ->post($url, [
                    'message' => [
                        'token' => $token,
                        'notification' => [
                            'title' => $title,
                            'body'  => $body,
                        ],
                        'android' => [
                            'priority' => 'high',
                            'notification' => [
                                'sound' => 'default',
                            ],
                        ],
                        'data' => $stringData,
                    ],
                ]);

            if ($response->failed()) {
                Log::warning('Gagal mengirim FCM', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);

                // Hapus token jika sudah tidak terdaftar / tidak valid di FCM
                if (str_contains($response->body(), 'UNREGISTERED')) {
                    DeviceToken::where('fcm_token', $token)->delete();
                }
            }
        } catch (\Throwable $e) {
            Log::error('Error FcmNotificationService: ' . $e->getMessage());
        }
    }

    private function resolveCredentialsPath(): string
    {
        $configured = env('FIREBASE_CREDENTIALS', 'storage/app/firebase/service-account.json');

        if (file_exists($configured)) {
            return $configured;
        }

        $basePath = base_path($configured);
        if (file_exists($basePath)) {
            return $basePath;
        }

        throw new RuntimeException("File kredensial Firebase tidak ditemukan di: {$configured}");
    }

    private function getAccessToken(array $credentials): string
    {
        return Cache::remember('fcm_oauth_access_token', 3300, function () use ($credentials) {
            $now = time();
            $header = $this->base64UrlEncode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
            $claims = $this->base64UrlEncode(json_encode([
                'iss'   => $credentials['client_email'],
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                'aud'   => 'https://oauth2.googleapis.com/token',
                'iat'   => $now,
                'exp'   => $now + 3600,
            ]));

            $signingInput = "{$header}.{$claims}";
            $privateKey = openssl_pkey_get_private($credentials['private_key']);

            if (!$privateKey) {
                throw new RuntimeException('Private key pada service account tidak dapat dibaca.');
            }

            $signature = '';
            $signed = openssl_sign($signingInput, $signature, $privateKey, OPENSSL_ALGO_SHA256);

            if (!$signed) {
                throw new RuntimeException('Gagal menandatangani JWT untuk OAuth2 FCM.');
            }

            $jwt = "{$signingInput}." . $this->base64UrlEncode($signature);

            $response = Http::asForm()
                ->timeout(10)
                ->post('https://oauth2.googleapis.com/token', [
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion'  => $jwt,
                ]);

            if ($response->failed() || empty($response['access_token'])) {
                throw new RuntimeException('Gagal meminta access token Google OAuth2: ' . $response->body());
            }

            return $response['access_token'];
        });
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}