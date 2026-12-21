<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\RecetaLocalModel;
use App\Models\AppConfigModel;

class RecomendacionesController extends Controller
{
    protected UserModel $usuario;
    protected RecetaLocalModel $recetaModel;

    public function __construct()
    {
        $this->usuario = new UserModel();
        $this->recetaModel = new RecetaLocalModel();
    }

    // Vista de Recomendaciones según condiciones médicas, alergias, intolerancias y dieta
    public function view()
    {
        $session = session();
        if (empty($session->get('logged_in'))) {
            return redirect()->to(base_url('/login'));
        }

        $userId = $session->get('id');
        $perfil = $this->usuario->find($userId);
        if (!$perfil) {
            return redirect()->to(base_url('/perfil'));
        }

        $recetas = $this->recetaModel->recomendarPorPerfil($perfil);
        echo view('layout/admin/header');
        echo view('layout/admin/navbar');
        echo view('layout/admin/sidebar');
        echo view('layout/recomendaciones/recomendacion', [
            'userId'      => $userId,
            'perfil'      => $perfil,
            'condiciones' => $perfil,
            'recetas'     => $recetas,
        ]);
        echo view('layout/admin/footer');
    }

    // API JSON de recomendaciones según perfil (catálogo propio)
    public function recomendaciones()
    {
        $userId = session()->get('id');
        $perfil = $this->usuario->find($userId);
        if (!$perfil) {
            return $this->response->setJSON(['ok' => false, 'error' => 'Perfil no encontrado.']);
        }
        $recetas = $this->recetaModel->recomendarPorPerfil($perfil);
        return $this->response->setJSON(['ok' => true, 'recetas' => $recetas]);
    }

    // Vista Recomendaciones IA (PHP cURL a Gemini si está configurado, o Motor Nutricional Inteligente Local)
    public function iaView()
    {
        $session = session();
        if (empty($session->get('logged_in'))) {
            return redirect()->to(base_url('/login'));
        }

        $userId = $session->get('id');
        $perfil = $this->usuario->find($userId);
        if (!$perfil) {
            return redirect()->to(base_url('/perfil'));
        }

        $resultado = $this->generarRecomendacionInteligente($perfil);

        echo view('layout/admin/header');
        echo view('layout/admin/navbar');
        echo view('layout/admin/sidebar');
        echo view('layout/recomendaciones/ia', [
            'userId'    => $userId,
            'perfil'    => $perfil,
            'resultado' => $resultado,
        ]);
        echo view('layout/admin/footer');
    }

    public function regenerarIa()
    {
        if (empty(session()->get('logged_in'))) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Sesión expirada.']);
        }
        $perfil = $this->usuario->find(session()->get('id'));
        if (!$perfil) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Perfil no encontrado.']);
        }
        $res = $this->generarRecomendacionInteligente($perfil);
        return $this->response->setJSON(['ok' => true, 'data' => $res]);
    }

    private function generarRecomendacionInteligente(array $perfil): array
    {
        $peso = max(30, (float) ($perfil['peso'] ?: 70));
        $alturaCm = max(120, (float) ($perfil['altura'] ?: 170));
        $alturaM = $alturaCm / 100;
        $edad = max(15, (int) ($perfil['edad'] ?: 28));
        $genero = strtolower((string) ($perfil['genero'] ?: 'masculino'));
        $imc = round($peso / ($alturaM * $alturaM), 1);

        if ($imc < 18.5) $catImc = 'Bajo peso';
        elseif ($imc < 25) $catImc = 'Peso saludable';
        elseif ($imc < 30) $catImc = 'Sobrepeso';
        else $catImc = 'Obesidad';

        // Fórmula Mifflin-St Jeor
        $tmb = ($genero === 'femenino')
            ? (10 * $peso) + (6.25 * $alturaCm) - (5 * $edad) - 161
            : (10 * $peso) + (6.25 * $alturaCm) - (5 * $edad) + 5;

        $actividad = strtolower((string) ($perfil['nivel_actividad'] ?: 'moderado'));
        $factor = $actividad === 'alto' ? 1.725 : ($actividad === 'bajo' ? 1.375 : 1.55);
        $calMantenimiento = (int) round($tmb * $factor);

        $objetivo = strtolower((string) ($perfil['objetivo_salud'] ?: 'mantener salud'));
        $calObjetivo = $objetivo === 'bajar peso'
            ? max(1300, $calMantenimiento - 400)
            : ($objetivo === 'aumentar musculo' ? $calMantenimiento + 300 : $calMantenimiento);

        $protG = (int) round($peso * ($objetivo === 'aumentar musculo' ? 2.0 : 1.6));
        $grasG = (int) round(($calObjetivo * 0.27) / 9);
        $carbG = max(50, (int) round(($calObjetivo - ($protG * 4) - ($grasG * 9)) / 4));
        $aguaLitros = round($peso * 0.035, 1);

        // Intentar Google Gemini API si el Admin la activó y configuró clave
        $cfgModel = new AppConfigModel();
        $cfg = $cfgModel->obtenerConfig(true);
        $fuente = 'Motor Nutricional Inteligente Local';
        $textoIa = '';

        if (!empty($cfg['gemini_activo']) && !empty($cfg['gemini_api_key'])) {
            $prompt = "Actúa como nutricionista clínico y entrenador personal. Responde en español, de forma clara, estructurada y práctica (sin markdown excesivo) para este usuario:\n"
                . "- Edad: {$edad} años | Género: {$genero} | Peso: {$peso} kg | Altura: {$alturaCm} cm | IMC: {$imc} ({$catImc})\n"
                . "- Nivel de actividad: {$actividad} | Objetivo: {$objetivo}\n"
                . "- Dieta: " . ($perfil['tipo_dieta'] ?? 'omnívora') . " | Condiciones: " . ($perfil['condiciones_medicas'] ?? 'ninguna') . "\n"
                . "- Alergias: " . ($perfil['alergias'] ?? 'ninguna') . " | Intolerancias: " . ($perfil['intolerancias'] ?? 'ninguna') . "\n"
                . "- Meta calórica estimada: {$calObjetivo} kcal (P: {$protG}g, C: {$carbG}g, G: {$grasG}g)\n\n"
                . "Entrega:\n1. Evaluación nutricional breve.\n2. Plan de alimentación sugerido (Desayuno, Almuerzo, Cena y Snack).\n3. Rutina de ejercicio semanal recomendada.\n4. 4 hábitos clave de hidratación y descanso.";

            $modelo = preg_replace('/[^a-zA-Z0-9._-]/', '', (string) ($cfg['gemini_modelo'] ?: 'gemini-2.0-flash'));
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $modelo . ':generateContent?key=' . urlencode($cfg['gemini_api_key']);
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 20,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_POSTFIELDS     => json_encode([
                    'contents' => [['parts' => [['text' => $prompt]]]],
                ]),
            ]);
            $resp = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($code >= 200 && $code < 300 && $resp) {
                $json = json_decode($resp, true);
                $cand = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
                if (trim((string) $cand) !== '') {
                    $textoIa = trim((string) $cand);
                    $fuente = 'Google Gemini (' . $modelo . ')';
                }
            }
        }

        // Sugerir menú de 1 día con recetas reales del catálogo local filtradas por su perfil
        $recetasPerfil = $this->recetaModel->recomendarPorPerfil($perfil);
        $menuSugerido = [];
        foreach (['Desayuno', 'Almuerzo', 'Cena', 'Snack'] as $cat) {
            foreach ($recetasPerfil as $r) {
                if (strcasecmp((string) $r['categoria'], $cat) === 0) {
                    $menuSugerido[$cat] = $r;
                    break;
                }
            }
        }

        if ($textoIa === '') {
            $consejoObj = $objetivo === 'bajar peso'
                ? 'Mantén un déficit calórico moderado (~400 kcal/día), prioriza proteína en cada comida para preservar masa muscular y combina 3 días de fuerza con 150 min/semana de caminata rápida o cardio suave.'
                : ($objetivo === 'aumentar musculo'
                    ? 'Asegura un superávit controlado (~300 kcal/día), alcanza tus ' . $protG . 'g de proteína diarios repartidos en 4 tomas y realiza entrenamiento de fuerza progresivo 4 veces por semana.'
                    : 'Mantén una alimentación equilibrada basada en alimentos naturales, 30 minutos de actividad física diaria y control de porciones.');

            $textoIa = "1. EVALUACIÓN DE TU PERFIL:\n"
                . "Tu Índice de Masa Corporal (IMC) es de {$imc} ({$catImc}) con una tasa metabólica basal aproximada de " . round($tmb) . " kcal/día. Para tu objetivo de \"{$objetivo}\" con actividad {$actividad}, recomendamos ~{$calObjetivo} kcal diarias.\n\n"
                . "2. DISTRIBUCIÓN DE MACRONUTRIENTES RECOMENDADA:\n"
                . "• Proteínas: {$protG} g/día (construcción y saciedad)\n"
                . "• Carbohidratos complejos: {$carbG} g/día (energía sostenida)\n"
                . "• Grasas saludables: {$grasG} g/día (salud hormonal y cerebral)\n"
                . "• Hidratación mínima sugerida: {$aguaLitros} litros de agua al día.\n\n"
                . "3. ESTRATEGIA DE EJERCICIO Y HÁBITOS:\n"
                . "{$consejoObj}\n\n"
                . "4. RECOMENDACIONES SEGÚN TUS RESTRICCIONES:\n"
                . "Se priorizaron recetas compatibles con dieta \"" . ($perfil['tipo_dieta'] ?: 'equilibrada') . "\" evitando alérgenos (" . ($perfil['alergias'] ?: 'ninguno') . ") e intolerancias (" . ($perfil['intolerancias'] ?: 'ninguna') . ").";
        }

        return [
            'fuente'        => $fuente,
            'imc'           => $imc,
            'cat_imc'       => $catImc,
            'cal_objetivo'  => $calObjetivo,
            'prot_g'        => $protG,
            'carb_g'        => $carbG,
            'gras_g'        => $grasG,
            'agua_litros'   => $aguaLitros,
            'texto'         => $textoIa,
            'menu_sugerido' => $menuSugerido,
        ];
    }
}
