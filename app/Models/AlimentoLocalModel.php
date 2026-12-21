<?php

namespace App\Models;

use CodeIgniter\Model;

class AlimentoLocalModel extends Model
{
    protected $table = 'alimentos_catalogo';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'nombre',
        'categoria',
        'porcion_g',
        'calorias',
        'proteinas',
        'carbohidratos',
        'grasas',
        'fibra',
        'estado',
    ];

    protected static bool $seeded = false;

    public function __construct()
    {
        parent::__construct();
        if (!self::$seeded) {
            self::$seeded = true;
            $this->asegurarTablaYSeed();
        }
    }

    public function asegurarTablaYSeed(): void
    {
        try {
            $db = \Config\Database::connect();
            $db->query("
                CREATE TABLE IF NOT EXISTS `alimentos_catalogo` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `nombre` VARCHAR(140) NOT NULL,
                    `categoria` VARCHAR(60) NOT NULL DEFAULT 'General',
                    `porcion_g` INT(11) NOT NULL DEFAULT 100,
                    `calorias` DECIMAL(7,1) NOT NULL DEFAULT 0,
                    `proteinas` DECIMAL(6,1) NOT NULL DEFAULT 0,
                    `carbohidratos` DECIMAL(6,1) NOT NULL DEFAULT 0,
                    `grasas` DECIMAL(6,1) NOT NULL DEFAULT 0,
                    `fibra` DECIMAL(6,1) NOT NULL DEFAULT 0,
                    `estado` TINYINT(1) NOT NULL DEFAULT 1,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ");

            $count = (int) $db->table('alimentos_catalogo')->countAllResults();
            if ($count === 0) {
                $db->table('alimentos_catalogo')->insertBatch($this->alimentosIniciales());
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error asegurando alimentos_catalogo: ' . $e->getMessage());
        }
    }

    public function buscar(string $q = '', ?float $maxCalorias = null): array
    {
        $builder = $this->where('estado', 1);
        $q = trim($q);
        if ($q !== '') {
            $builder->groupStart()
                ->like('nombre', $q)
                ->orLike('categoria', $q)
                ->groupEnd();
        }
        if ($maxCalorias !== null && $maxCalorias > 0) {
            $builder->where('calorias <=', $maxCalorias);
        }
        return $builder->orderBy('nombre', 'ASC')->findAll();
    }

    private function alimentosIniciales(): array
    {
        $rows = [
            ['Pechuga de pollo (cocida)', 'Proteínas', 100, 165, 31.0, 0.0, 3.6, 0.0],
            ['Huevo entero cocido', 'Proteínas', 100, 155, 13.0, 1.1, 11.0, 0.0],
            ['Claras de huevo', 'Proteínas', 100, 52, 11.0, 0.7, 0.2, 0.0],
            ['Atún en agua (escurrido)', 'Proteínas', 100, 116, 25.5, 0.0, 0.8, 0.0],
            ['Salmón fresco', 'Proteínas', 100, 208, 20.4, 0.0, 13.4, 0.0],
            ['Filete de tilapia', 'Proteínas', 100, 128, 26.2, 0.0, 2.7, 0.0],
            ['Lomo de res magro', 'Proteínas', 100, 187, 27.0, 0.0, 8.2, 0.0],
            ['Pechuga de pavo', 'Proteínas', 100, 135, 29.0, 0.0, 1.5, 0.0],
            ['Tofu firme', 'Proteínas', 100, 144, 15.8, 2.8, 8.7, 2.3],
            ['Yogur griego natural sin azúcar', 'Lácteos', 100, 73, 10.0, 3.9, 1.9, 0.0],
            ['Queso fresco bajo en grasa', 'Lácteos', 100, 174, 18.0, 3.0, 10.0, 0.0],
            ['Leche descremada', 'Lácteos', 100, 35, 3.4, 5.0, 0.2, 0.0],
            ['Bebida de almendras sin azúcar', 'Lácteos', 100, 15, 0.5, 0.6, 1.2, 0.4],
            ['Arroz blanco cocido', 'Carbohidratos', 100, 130, 2.7, 28.2, 0.3, 0.4],
            ['Arroz integral cocido', 'Carbohidratos', 100, 112, 2.6, 23.5, 0.9, 1.8],
            ['Avena en hojuelas (seca)', 'Carbohidratos', 100, 389, 16.9, 66.3, 6.9, 10.6],
            ['Quinua cocida', 'Carbohidratos', 100, 120, 4.4, 21.3, 1.9, 2.8],
            ['Arepa de maíz blanco', 'Carbohidratos', 100, 218, 4.8, 45.0, 1.9, 4.0],
            ['Plátano maduro asado', 'Carbohidratos', 100, 122, 1.3, 31.9, 0.4, 2.3],
            ['Papa criolla cocida', 'Carbohidratos', 100, 87, 2.0, 20.1, 0.1, 1.8],
            ['Batata / Camote horneado', 'Carbohidratos', 100, 90, 2.0, 20.7, 0.2, 3.3],
            ['Pan 100% integral', 'Carbohidratos', 100, 247, 13.0, 41.3, 3.4, 7.0],
            ['Pasta integral cocida', 'Carbohidratos', 100, 124, 5.3, 26.5, 0.5, 4.5],
            ['Yuca cocida', 'Carbohidratos', 100, 160, 1.4, 38.1, 0.3, 1.8],
            ['Lentejas cocidas', 'Legumbres', 100, 116, 9.0, 20.1, 0.4, 7.9],
            ['Frijoles rojos cocidos', 'Legumbres', 100, 127, 8.7, 22.8, 0.5, 6.4],
            ['Garbanzos cocidos', 'Legumbres', 100, 164, 8.9, 27.4, 2.6, 7.6],
            ['Aguacate Hass', 'Grasas Saludables', 100, 160, 2.0, 8.5, 14.7, 6.7],
            ['Aceite de oliva extra virgen', 'Grasas Saludables', 100, 884, 0.0, 0.0, 100.0, 0.0],
            ['Almendras naturales', 'Grasas Saludables', 100, 579, 21.2, 21.6, 49.9, 12.5],
            ['Nueces', 'Grasas Saludables', 100, 654, 15.2, 13.7, 65.2, 6.7],
            ['Mantequilla de maní natural', 'Grasas Saludables', 100, 588, 25.0, 20.0, 50.0, 6.0],
            ['Semillas de chía', 'Grasas Saludables', 100, 486, 16.5, 42.1, 30.7, 34.4],
            ['Banano', 'Frutas', 100, 89, 1.1, 22.8, 0.3, 2.6],
            ['Manzana verde', 'Frutas', 100, 52, 0.3, 13.8, 0.2, 2.4],
            ['Fresas', 'Frutas', 100, 32, 0.7, 7.7, 0.3, 2.0],
            ['Arándanos', 'Frutas', 100, 57, 0.7, 14.5, 0.3, 2.4],
            ['Papaya', 'Frutas', 100, 43, 0.5, 10.8, 0.3, 1.7],
            ['Piña', 'Frutas', 100, 50, 0.5, 13.1, 0.1, 1.4],
            ['Mango', 'Frutas', 100, 60, 0.8, 15.0, 0.4, 1.6],
            ['Naranja', 'Frutas', 100, 47, 0.9, 11.8, 0.1, 2.4],
            ['Brócoli', 'Verduras', 100, 34, 2.8, 6.6, 0.4, 2.6],
            ['Espinaca fresca', 'Verduras', 100, 23, 2.9, 3.6, 0.4, 2.2],
            ['Tomate rojo', 'Verduras', 100, 18, 0.9, 3.9, 0.2, 1.2],
            ['Pepino cohombro', 'Verduras', 100, 15, 0.7, 3.6, 0.1, 0.5],
            ['Zanahoria', 'Verduras', 100, 41, 0.9, 9.6, 0.2, 2.8],
            ['Coliflor', 'Verduras', 100, 25, 1.9, 5.0, 0.3, 2.0],
            ['Calabacín (Zucchini)', 'Verduras', 100, 17, 1.2, 3.1, 0.3, 1.0],
            ['Champiñones frescos', 'Verduras', 100, 22, 3.1, 3.3, 0.3, 1.0],
            ['Ahuyama / Calabaza', 'Verduras', 100, 26, 1.0, 6.5, 0.1, 0.5],
            ['Espárragos', 'Verduras', 100, 20, 2.2, 3.9, 0.1, 2.1],
            ['Lechuga crespa', 'Verduras', 100, 15, 1.4, 2.9, 0.2, 1.3],
        ];
        $out = [];
        foreach ($rows as $r) {
            $out[] = [
                'nombre'        => $r[0],
                'categoria'     => $r[1],
                'porcion_g'     => $r[2],
                'calorias'      => $r[3],
                'proteinas'     => $r[4],
                'carbohidratos' => $r[5],
                'grasas'        => $r[6],
                'fibra'         => $r[7],
                'estado'        => 1,
            ];
        }
        return $out;
    }
}
