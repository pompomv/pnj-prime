<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Menyimpan dan memeriksa matriks hak akses modul per role yang diatur Superadmin RTPU.
 */
class RolePermissions
{
    public const CACHE_KEY = 'pnj_prime_role_permissions';
    public const STORAGE_PATH = 'role_permissions.json';

    public const MODULES = ['pengajuan', 'kurasi', 'hpp', 'kyc', 'etalase', 'laporan'];

    public static function defaults(): array
    {
        return [
            'pengajuan' => ['p3m' => true,  'pimp' => false, 'rtpu' => true],
            'kurasi'    => ['p3m' => true,  'pimp' => true,  'rtpu' => true],
            'hpp'       => ['p3m' => false, 'pimp' => true,  'rtpu' => false],
            'kyc'       => ['p3m' => false, 'pimp' => false, 'rtpu' => true],
            'etalase'   => ['p3m' => false, 'pimp' => false, 'rtpu' => true],
            'laporan'   => ['p3m' => false, 'pimp' => true,  'rtpu' => true],
        ];
    }

    public static function matrix(): array
    {
        $cached = Cache::get(self::CACHE_KEY);
        if (is_array($cached) && ! empty($cached)) {
            return self::normalize($cached);
        }

        if (Storage::disk('local')->exists(self::STORAGE_PATH)) {
            $decoded = json_decode((string) Storage::disk('local')->get(self::STORAGE_PATH), true);
            if (is_array($decoded)) {
                $normalized = self::normalize($decoded);
                Cache::forever(self::CACHE_KEY, $normalized);
                return $normalized;
            }
        }

        return self::defaults();
    }

    public static function save(array $input): array
    {
        $normalized = self::normalize($input);
        Cache::forever(self::CACHE_KEY, $normalized);
        Storage::disk('local')->put(self::STORAGE_PATH, json_encode($normalized, JSON_PRETTY_PRINT));

        return $normalized;
    }

    public static function allows(?User $user, string $module): bool
    {
        if (! $user) {
            return false;
        }

        $col = match ($user->role) {
            'p3m'      => 'p3m',
            'pimpinan' => 'pimp',
            'rtpu'     => 'rtpu',
            default    => null,
        };

        if ($col === null) {
            return false;
        }

        $matrix = self::matrix();

        return (bool) ($matrix[$module][$col] ?? false);
    }

    private static function normalize(array $input): array
    {
        $defaults = self::defaults();
        $result = [];

        foreach (self::MODULES as $mod) {
            foreach (['p3m', 'pimp', 'rtpu'] as $col) {
                $val = $input[$mod][$col] ?? $defaults[$mod][$col];
                $result[$mod][$col] = filter_var($val, FILTER_VALIDATE_BOOLEAN);
            }
        }

        return $result;
    }
}
