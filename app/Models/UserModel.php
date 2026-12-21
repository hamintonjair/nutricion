<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nombre',
        'apellidos',
        'email',
        'password',
        'rol',
        'estado',
        'edad',
        'peso',
        'altura',
        'genero',
        'nivel_actividad',
        'objetivo_salud',
        'calorias_diarias',
        'carbohidratos_diarios',
        'proteinas_diarias',
        'grasas_diarias',
        'condiciones_medicas',
        'alergias',
        'intolerancias',
        'tipo_dieta',
        'otro_objetivo',
        'otro_condicion',
        'otro_alergia',
        'otra_intolerancia',
        'otra_dieta',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected static bool $schemaChecked = false;

    public function __construct()
    {
        parent::__construct();
        if (!self::$schemaChecked) {
            self::$schemaChecked = true;
            $this->asegurarEsquemaYDemo();
        }
    }

    public function asegurarEsquemaYDemo(): void
    {
        try {
            $db = \Config\Database::connect();
            $cols = [
                'rol'    => "VARCHAR(20) NOT NULL DEFAULT 'usuario'",
                'estado' => "TINYINT(1) NOT NULL DEFAULT 1",
            ];
            foreach ($cols as $col => $def) {
                $exists = $db->query("SHOW COLUMNS FROM `usuarios` LIKE '{$col}'")->getResultArray();
                if (empty($exists)) {
                    $db->query("ALTER TABLE `usuarios` ADD COLUMN `{$col}` {$def}");
                }
            }

            // Garantizar usuario Administrador demo
            $admin = $db->table('usuarios')->where('email', 'admin@nutricion.com')->get()->getRowArray();
            if (!$admin) {
                $db->table('usuarios')->insert([
                    'nombre'                => 'Administrador',
                    'apellidos'             => 'NutriPlan',
                    'email'                 => 'admin@nutricion.com',
                    'password'              => password_hash('123456', PASSWORD_DEFAULT),
                    'rol'                   => 'admin',
                    'estado'                => 1,
                    'edad'                  => 30,
                    'peso'                  => 72.00,
                    'altura'                => 175.00,
                    'genero'                => 'masculino',
                    'nivel_actividad'       => 'moderado',
                    'objetivo_salud'        => 'mantener salud',
                    'calorias_diarias'      => 2100,
                    'carbohidratos_diarios' => 235,
                    'proteinas_diarias'     => 140,
                    'grasas_diarias'        => 65,
                    'condiciones_medicas'   => 'otro',
                    'otro_condicion'        => 'Ninguna',
                    'alergias'              => 'otro',
                    'otro_alergia'          => 'Ninguna',
                    'intolerancias'         => 'otro',
                    'otra_intolerancia'     => 'Ninguna',
                    'tipo_dieta'            => 'sin_restricciones',
                ]);
            } elseif (($admin['rol'] ?? '') !== 'admin') {
                $db->table('usuarios')->where('id', $admin['id'])->update(['rol' => 'admin', 'estado' => 1]);
            }

            // Garantizar usuario Demo estándar
            $demo = $db->table('usuarios')->where('email', 'demo@nutricion.com')->get()->getRowArray();
            if (!$demo) {
                $db->table('usuarios')->insert([
                    'nombre'                => 'Camila',
                    'apellidos'             => 'Gómez Demo',
                    'email'                 => 'demo@nutricion.com',
                    'password'              => password_hash('123456', PASSWORD_DEFAULT),
                    'rol'                   => 'usuario',
                    'estado'                => 1,
                    'edad'                  => 27,
                    'peso'                  => 64.50,
                    'altura'                => 165.00,
                    'genero'                => 'femenino',
                    'nivel_actividad'       => 'moderado',
                    'objetivo_salud'        => 'bajar peso',
                    'calorias_diarias'      => 1750,
                    'carbohidratos_diarios' => 185,
                    'proteinas_diarias'     => 125,
                    'grasas_diarias'        => 55,
                    'condiciones_medicas'   => 'otro',
                    'otro_condicion'        => 'Ninguna',
                    'alergias'              => 'otro',
                    'otro_alergia'          => 'Ninguna',
                    'intolerancias'         => 'lactosa',
                    'tipo_dieta'            => 'omnívora',
                ]);
                $demoId = (int) $db->insertID();
                if ($demoId > 0) {
                    $registros = [
                        ['2026-10-01', 67.20, 26.50, 32.10],
                        ['2026-10-15', 66.40, 25.80, 32.50],
                        ['2026-11-01', 65.80, 25.10, 32.90],
                        ['2026-11-15', 65.10, 24.40, 33.40],
                        ['2026-12-01', 64.50, 23.80, 33.80],
                    ];
                    foreach ($registros as $r) {
                        $db->table('progreso_salud')->insert([
                            'user_id'        => $demoId,
                            'fecha_registro' => $r[0],
                            'peso'           => $r[1],
                            'grasa_corporal' => $r[2],
                            'masa_muscular'  => $r[3],
                        ]);
                    }
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error asegurando esquema usuarios: ' . $e->getMessage());
        }
    }

    public function getProgreso()
    {
        return $this->db->table('progreso_salud')
            ->where('user_id', session()->get('id'))
            ->orderBy('fecha_registro', 'DESC')
            ->get()
            ->getResultArray();
    }
}
