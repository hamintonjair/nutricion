<?php

namespace App\Libraries;

use App\Models\AppConfigModel;

class NotificacionEmailService
{
    public function enviar(string $para, string $asunto, string $contenidoHtml): array
    {
        $cfgModel = new AppConfigModel();
        $cfg = $cfgModel->obtenerConfig(true);

        if (empty($cfg['email_activo'])) {
            return ['ok' => false, 'message' => 'El servicio de correo no está activado en Administración > Configuración.'];
        }

        $nombreApp = $cfg['nombre_app'] ?: 'NutriPlan Pro';
        $htmlCompleto = '<div style="font-family:Arial,Helvetica,sans-serif;max-width:600px;margin:0 auto;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">'
            . '<div style="background:linear-gradient(135deg,#0f766e 0%,#10b981 100%);padding:18px 24px;color:#fff;">'
            . '<h2 style="margin:0;font-size:20px;">' . htmlspecialchars($nombreApp, ENT_QUOTES, 'UTF-8') . '</h2>'
            . '</div>'
            . '<div style="padding:24px;color:#1e293b;line-height:1.6;">' . $contenidoHtml . '</div>'
            . '<div style="background:#f8fafc;padding:12px 24px;text-align:center;font-size:12px;color:#64748b;">'
            . '&copy; ' . date('Y') . ' ' . htmlspecialchars($nombreApp, ENT_QUOTES, 'UTF-8') . ' — Plataforma de Planificación Nutricional'
            . '</div></div>';

        $prov = $cfg['email_proveedor'] ?? 'brevo';
        if ($prov === 'brevo') {
            return $this->enviarBrevo($cfg, $para, $asunto, $htmlCompleto);
        }
        if ($prov === 'resend') {
            return $this->enviarResend($cfg, $para, $asunto, $htmlCompleto);
        }
        return $this->enviarSmtp($cfg, $para, $asunto, $htmlCompleto);
    }

    private function enviarBrevo(array $cfg, string $para, string $asunto, string $html): array
    {
        if (empty($cfg['email_api_key']) || empty($cfg['email_remitente'])) {
            return ['ok' => false, 'message' => 'Configura el API Key y correo remitente de Brevo.'];
        }
        $payload = [
            'sender'      => ['name' => $cfg['email_nombre'] ?: 'NutriPlan Pro', 'email' => $cfg['email_remitente']],
            'to'          => [['email' => $para]],
            'subject'     => $asunto,
            'htmlContent' => $html,
        ];
        $ch = curl_init('https://api.brevo.com/v3/smtp/email');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => [
                'accept: application/json',
                'content-type: application/json',
                'api-key: ' . $cfg['email_api_key'],
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload),
        ]);
        $resp = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) return ['ok' => false, 'message' => 'Error de conexión Brevo: ' . $err];
        if ($code >= 200 && $code < 300) return ['ok' => true, 'message' => 'Correo enviado correctamente vía Brevo.'];
        return ['ok' => false, 'message' => 'Brevo respondió HTTP ' . $code . ': ' . substr((string) $resp, 0, 180)];
    }

    private function enviarResend(array $cfg, string $para, string $asunto, string $html): array
    {
        if (empty($cfg['email_api_key']) || empty($cfg['email_remitente'])) {
            return ['ok' => false, 'message' => 'Configura el API Key y correo remitente de Resend.'];
        }
        $payload = [
            'from'    => ($cfg['email_nombre'] ?: 'NutriPlan Pro') . ' <' . $cfg['email_remitente'] . '>',
            'to'      => [$para],
            'subject' => $asunto,
            'html'    => $html,
        ];
        $ch = curl_init('https://api.resend.com/emails');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $cfg['email_api_key'],
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload),
        ]);
        $resp = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) return ['ok' => false, 'message' => 'Error de conexión Resend: ' . $err];
        if ($code >= 200 && $code < 300) return ['ok' => true, 'message' => 'Correo enviado correctamente vía Resend.'];
        return ['ok' => false, 'message' => 'Resend respondió HTTP ' . $code . ': ' . substr((string) $resp, 0, 180)];
    }

    private function enviarSmtp(array $cfg, string $para, string $asunto, string $html): array
    {
        if (empty($cfg['smtp_host']) || empty($cfg['smtp_user']) || empty($cfg['smtp_pass'])) {
            return ['ok' => false, 'message' => 'Completa los datos SMTP (host, usuario y contraseña).'];
        }
        try {
            $email = \Config\Services::email();
            $email->initialize([
                'protocol'   => 'smtp',
                'SMTPHost'   => $cfg['smtp_host'],
                'SMTPPort'   => (int) ($cfg['smtp_port'] ?: 587),
                'SMTPUser'   => $cfg['smtp_user'],
                'SMTPPass'   => $cfg['smtp_pass'],
                'SMTPCrypto' => $cfg['smtp_crypto'] ?: 'tls',
                'mailType'   => 'html',
                'charset'    => 'utf-8',
                'newline'    => "\r\n",
            ]);
            $email->setFrom($cfg['email_remitente'] ?: $cfg['smtp_user'], $cfg['email_nombre'] ?: 'NutriPlan Pro');
            $email->setTo($para);
            $email->setSubject($asunto);
            $email->setMessage($html);
            if ($email->send()) {
                return ['ok' => true, 'message' => 'Correo enviado correctamente vía SMTP.'];
            }
            return ['ok' => false, 'message' => 'No se pudo enviar vía SMTP.'];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => 'Error SMTP: ' . $e->getMessage()];
        }
    }
}
