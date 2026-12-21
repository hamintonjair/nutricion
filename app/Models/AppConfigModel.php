<?php

namespace App\Models;

use CodeIgniter\Model;

class AppConfigModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
        $this->asegurarTabla();
    }

    public function asegurarTabla(): void
    {
        try {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `configuracion_app` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `nombre_app` VARCHAR(120) NOT NULL DEFAULT 'NutriPlan Pro',
                    `logo_data` LONGTEXT NULL,
                    `gemini_activo` TINYINT(1) NOT NULL DEFAULT 0,
                    `gemini_modelo` VARCHAR(60) NOT NULL DEFAULT 'gemini-2.0-flash',
                    `gemini_api_key_enc` TEXT NULL,
                    `email_activo` TINYINT(1) NOT NULL DEFAULT 0,
                    `email_proveedor` VARCHAR(20) NOT NULL DEFAULT 'brevo',
                    `email_remitente` VARCHAR(150) NULL,
                    `email_nombre` VARCHAR(120) NULL DEFAULT 'NutriPlan Pro',
                    `email_api_key_enc` TEXT NULL,
                    `smtp_host` VARCHAR(150) NULL,
                    `smtp_port` INT(11) NULL DEFAULT 587,
                    `smtp_user` VARCHAR(150) NULL,
                    `smtp_pass_enc` TEXT NULL,
                    `smtp_crypto` VARCHAR(10) NULL DEFAULT 'tls',
                    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ");
        } catch (\Throwable $e) {
            log_message('error', 'Error creando configuracion_app: ' . $e->getMessage());
        }
    }

    private function claveCifrado(): string
    {
        $seed = (string) (getenv('APP_CONFIG_SECRET') ?: getenv('encryption.key') ?: 'NutriPlanPro#SecretKey2026!');
        return hash('sha256', $seed, true);
    }

    public function cifrar(string $plain): string
    {
        $plain = trim($plain);
        if ($plain === '') return '';
        $iv = random_bytes(16);
        $cipher = openssl_encrypt($plain, 'AES-256-CBC', $this->claveCifrado(), OPENSSL_RAW_DATA, $iv);
        return base64_encode($iv . $cipher);
    }

    public function descifrar(?string $encoded): string
    {
        $encoded = trim((string) $encoded);
        if ($encoded === '') return '';
        $raw = base64_decode($encoded, true);
        if ($raw === false || strlen($raw) <= 16) return '';
        $plain = openssl_decrypt(substr($raw, 16), 'AES-256-CBC', $this->claveCifrado(), OPENSSL_RAW_DATA, substr($raw, 0, 16));
        return $plain !== false ? $plain : '';
    }

    public function obtenerConfig(bool $incluirSecretos = false): array
    {
        $row = $this->db->table('configuracion_app')->orderBy('id', 'ASC')->get()->getRowArray();
        if (!$row) {
            return [
                'nombre_app'      => 'NutriPlan Pro',
                'logo_data'       => '',
                'gemini_activo'   => 0,
                'gemini_modelo'   => 'gemini-2.0-flash',
                'has_gemini_key'  => false,
                'gemini_api_key'  => '',
                'email_activo'    => 0,
                'email_proveedor' => 'brevo',
                'email_remitente' => '',
                'email_nombre'    => 'NutriPlan Pro',
                'has_email_key'   => false,
                'email_api_key'   => '',
                'smtp_host'       => '',
                'smtp_port'       => 587,
                'smtp_user'       => '',
                'has_smtp_pass'   => false,
                'smtp_pass'       => '',
                'smtp_crypto'     => 'tls',
            ];
        }

        $gemKey = $this->descifrar($row['gemini_api_key_enc'] ?? '');
        $mailKey = $this->descifrar($row['email_api_key_enc'] ?? '');
        $smtpPass = $this->descifrar($row['smtp_pass_enc'] ?? '');

        $res = [
            'id'              => (int) $row['id'],
            'nombre_app'      => (string) ($row['nombre_app'] ?: 'NutriPlan Pro'),
            'logo_data'       => (string) ($row['logo_data'] ?? ''),
            'gemini_activo'   => (int) ($row['gemini_activo'] ?? 0),
            'gemini_modelo'   => (string) ($row['gemini_modelo'] ?: 'gemini-2.0-flash'),
            'has_gemini_key'  => $gemKey !== '',
            'email_activo'    => (int) ($row['email_activo'] ?? 0),
            'email_proveedor' => (string) ($row['email_proveedor'] ?: 'brevo'),
            'email_remitente' => (string) ($row['email_remitente'] ?? ''),
            'email_nombre'    => (string) ($row['email_nombre'] ?: 'NutriPlan Pro'),
            'has_email_key'   => $mailKey !== '',
            'smtp_host'       => (string) ($row['smtp_host'] ?? ''),
            'smtp_port'       => (int) ($row['smtp_port'] ?: 587),
            'smtp_user'       => (string) ($row['smtp_user'] ?? ''),
            'has_smtp_pass'   => $smtpPass !== '',
            'smtp_crypto'     => (string) ($row['smtp_crypto'] ?: 'tls'),
        ];

        if ($incluirSecretos) {
            $res['gemini_api_key'] = $gemKey;
            $res['email_api_key'] = $mailKey;
            $res['smtp_pass'] = $smtpPass;
        }
        return $res;
    }

    public function guardarConfig(array $input): bool
    {
        $existing = $this->db->table('configuracion_app')->orderBy('id', 'ASC')->get()->getRowArray();
        $data = [
            'nombre_app'      => trim((string) ($input['nombre_app'] ?? 'NutriPlan Pro')) ?: 'NutriPlan Pro',
            'gemini_activo'   => !empty($input['gemini_activo']) ? 1 : 0,
            'gemini_modelo'   => trim((string) ($input['gemini_modelo'] ?? 'gemini-2.0-flash')) ?: 'gemini-2.0-flash',
            'email_activo'    => !empty($input['email_activo']) ? 1 : 0,
            'email_proveedor' => in_array($input['email_proveedor'] ?? 'brevo', ['brevo', 'resend', 'smtp'], true) ? $input['email_proveedor'] : 'brevo',
            'email_remitente' => trim((string) ($input['email_remitente'] ?? '')),
            'email_nombre'    => trim((string) ($input['email_nombre'] ?? 'NutriPlan Pro')) ?: 'NutriPlan Pro',
            'smtp_host'       => trim((string) ($input['smtp_host'] ?? '')),
            'smtp_port'       => (int) ($input['smtp_port'] ?? 587) ?: 587,
            'smtp_user'       => trim((string) ($input['smtp_user'] ?? '')),
            'smtp_crypto'     => in_array($input['smtp_crypto'] ?? 'tls', ['tls', 'ssl', ''], true) ? $input['smtp_crypto'] : 'tls',
        ];

        if (!empty($input['logo_data'])) {
            $data['logo_data'] = (string) $input['logo_data'];
        }
        if (!empty($input['gemini_api_key'])) {
            $data['gemini_api_key_enc'] = $this->cifrar((string) $input['gemini_api_key']);
        }
        if (!empty($input['email_api_key'])) {
            $data['email_api_key_enc'] = $this->cifrar((string) $input['email_api_key']);
        }
        if (!empty($input['smtp_pass'])) {
            $data['smtp_pass_enc'] = $this->cifrar((string) $input['smtp_pass']);
        }

        if ($existing) {
            return (bool) $this->db->table('configuracion_app')->where('id', $existing['id'])->update($data);
        }
        return (bool) $this->db->table('configuracion_app')->insert($data);
    }

    public static function obtenerMarca(): array
    {
        try {
            $m = new self();
            $cfg = $m->obtenerConfig(false);
            return [
                'nombre' => $cfg['nombre_app'] ?: 'NutriPlan Pro',
                'logo'   => $cfg['logo_data'] ?? '',
            ];
        } catch (\Throwable $e) {
            return ['nombre' => 'NutriPlan Pro', 'logo' => ''];
        }
    }
}
