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
        'imagen_url',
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
                    `imagen_url` LONGTEXT NULL,
                    `estado` TINYINT(1) NOT NULL DEFAULT 1,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ");

            $colImg = $db->query("SHOW COLUMNS FROM `alimentos_catalogo` LIKE 'imagen_url'")->getResultArray();
            if (empty($colImg)) {
                $db->query("ALTER TABLE `alimentos_catalogo` ADD COLUMN `imagen_url` LONGTEXT NULL AFTER `fibra`");
            }

            $existentes = $db->table('alimentos_catalogo')->select('id, nombre, categoria, imagen_url')->get()->getResultArray();
            $nombresMap = [];
            foreach ($existentes as $row) {
                $nombresMap[mb_strtolower(trim((string) $row['nombre']))] = true;
                if (empty($row['imagen_url'])) {
                    $db->table('alimentos_catalogo')->where('id', $row['id'])->update([
                        'imagen_url' => self::imagenPorDefecto((string) $row['nombre'], (string) $row['categoria']),
                    ]);
                }
            }
            $nuevos = [];
            foreach ($this->alimentosIniciales() as $al) {
                $k = mb_strtolower(trim((string) $al['nombre']));
                if (!isset($nombresMap[$k])) {
                    $al['imagen_url'] = self::imagenPorDefecto((string) $al['nombre'], (string) $al['categoria']);
                    $nuevos[] = $al;
                }
            }
            if (!empty($nuevos)) {
                $db->table('alimentos_catalogo')->insertBatch($nuevos);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error asegurando alimentos_catalogo: ' . $e->getMessage());
        }
    }

    public static function imagenPorDefecto(string $nombre, string $categoria): string
    {
        $n = mb_strtolower($nombre);
        if (str_contains($n, 'pollo') || str_contains($n, 'pavo')) return 'https://images.unsplash.com/photo-1604503468506-a8da13d82791?w=500&q=80';
        if (str_contains($n, 'huevo') || str_contains($n, 'clara')) return 'https://images.unsplash.com/photo-1506976785307-8732e854ad03?w=500&q=80';
        if (str_contains($n, 'salmón') || str_contains($n, 'salmon') || str_contains($n, 'trucha') || str_contains($n, 'mojarra') || str_contains($n, 'tilapia') || str_contains($n, 'róbalo') || str_contains($n, 'atún')) return 'https://images.unsplash.com/photo-1510130387422-82bed34b37e9?w=500&q=80';
        if (str_contains($n, 'res') || str_contains($n, 'carne') || str_contains($n, 'sobrebarriga') || str_contains($n, 'hígado')) return 'https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?w=500&q=80';
        if (str_contains($n, 'aguacate')) return 'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?w=500&q=80';
        if (str_contains($n, 'brócoli')) return 'https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?w=500&q=80';
        if (str_contains($n, 'espinaca') || str_contains($n, 'lechuga')) return 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?w=500&q=80';
        if (str_contains($n, 'banano') || str_contains($n, 'plátano')) return 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?w=500&q=80';
        if (str_contains($n, 'manzana')) return 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?w=500&q=80';
        if (str_contains($n, 'fresa') || str_contains($n, 'mora') || str_contains($n, 'arándano')) return 'https://images.unsplash.com/photo-1464965911861-746a04b4bca6?w=500&q=80';
        if (str_contains($n, 'mango')) return 'https://images.unsplash.com/photo-1553279768-865429fa0078?w=500&q=80';
        if (str_contains($n, 'piña')) return 'https://images.unsplash.com/photo-1550258987-190a2d41a8ba?w=500&q=80';
        if (str_contains($n, 'papa') || str_contains($n, 'yuca') || str_contains($n, 'ñame') || str_contains($n, 'arracacha') || str_contains($n, 'batata')) return 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=500&q=80';
        if (str_contains($n, 'queso') || str_contains($n, 'cuajada') || str_contains($n, 'suero')) return 'https://images.unsplash.com/photo-1486297678162-eb2a19b0a32d?w=500&q=80';
        if (str_contains($n, 'yogur') || str_contains($n, 'leche') || str_contains($n, 'bebida')) return 'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=500&q=80';
        if (str_contains($n, 'almendra') || str_contains($n, 'nuez') || str_contains($n, 'nueces') || str_contains($n, 'maní') || str_contains($n, 'chía')) return 'https://images.unsplash.com/photo-1508061253366-f7da158b6d46?w=500&q=80';
        if (str_contains($n, 'avena') || str_contains($n, 'arroz') || str_contains($n, 'quinua') || str_contains($n, 'arepa') || str_contains($n, 'pan') || str_contains($n, 'pasta')) return 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=500&q=80';
        if (str_contains($n, 'lenteja') || str_contains($n, 'frijol') || str_contains($n, 'fríjol') || str_contains($n, 'garbanzo') || str_contains($n, 'arveja')) return 'https://images.unsplash.com/photo-1515543904379-3d757afe72e4?w=500&q=80';

        $cat = mb_strtolower($categoria);
        if (str_contains($cat, 'fruta')) return 'https://images.unsplash.com/photo-1619566636858-adf3ef46400b?w=500&q=80';
        if (str_contains($cat, 'grasa')) return 'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?w=500&q=80';
        return 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=500&q=80';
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
            // Alimentos colombianos adicionales (valores reales por 100 g)
            ['Trucha arcoíris (cocida)', 'Proteínas', 100, 168, 23.8, 0.0, 7.2, 0.0],
            ['Mojarra roja (horneada)', 'Proteínas', 100, 134, 25.5, 0.0, 3.1, 0.0],
            ['Róbalo fresco', 'Proteínas', 100, 124, 23.6, 0.0, 2.6, 0.0],
            ['Carne desmechada magra', 'Proteínas', 100, 195, 29.0, 0.0, 8.0, 0.0],
            ['Sobrebarriga magra cocida', 'Proteínas', 100, 210, 26.5, 0.0, 11.0, 0.0],
            ['Hígado de res cocido', 'Proteínas', 100, 175, 26.5, 5.1, 4.7, 0.0],
            ['Cuajada fresca', 'Lácteos', 100, 158, 13.5, 3.2, 10.2, 0.0],
            ['Queso campesino', 'Lácteos', 100, 264, 17.5, 2.5, 20.5, 0.0],
            ['Suero costeño bajo en grasa', 'Lácteos', 100, 115, 5.5, 4.2, 8.5, 0.0],
            ['Arepa de choclo', 'Carbohidratos', 100, 205, 5.4, 36.8, 4.2, 3.1],
            ['Envuelto de mazorca', 'Carbohidratos', 100, 185, 4.6, 35.0, 3.1, 2.8],
            ['Plátano verde cocido', 'Carbohidratos', 100, 116, 0.8, 31.1, 0.2, 2.3],
            ['Papa sabanera cocida', 'Carbohidratos', 100, 86, 1.9, 20.0, 0.1, 1.8],
            ['Arracacha cocida', 'Carbohidratos', 100, 98, 1.0, 23.4, 0.2, 2.1],
            ['Ñame cocido', 'Carbohidratos', 100, 116, 1.5, 27.5, 0.1, 3.9],
            ['Mazorca tierna desgranada', 'Carbohidratos', 100, 86, 3.3, 19.0, 1.2, 2.0],
            ['Chontaduro cocido', 'Grasas Saludables', 100, 196, 2.8, 29.0, 7.6, 3.8],
            ['Frijol cargamanto cocido', 'Legumbres', 100, 132, 8.9, 23.7, 0.5, 6.8],
            ['Fríjol guandú cocido', 'Legumbres', 100, 121, 6.8, 23.2, 0.4, 6.7],
            ['Arveja verde cocida', 'Legumbres', 100, 84, 5.4, 15.6, 0.2, 5.5],
            ['Lulo (naranjilla)', 'Frutas', 100, 25, 0.6, 5.9, 0.2, 1.1],
            ['Maracuyá (pulpa)', 'Frutas', 100, 97, 2.2, 23.4, 0.7, 10.4],
            ['Guayaba rosada', 'Frutas', 100, 68, 2.6, 14.3, 1.0, 5.4],
            ['Guanábana', 'Frutas', 100, 66, 1.0, 16.8, 0.3, 3.3],
            ['Mora de Castilla', 'Frutas', 100, 43, 1.4, 9.6, 0.5, 5.3],
            ['Uchuva', 'Frutas', 100, 53, 1.9, 11.2, 0.7, 2.0],
            ['Pitahaya amarilla', 'Frutas', 100, 54, 1.1, 13.0, 0.4, 3.0],
            ['Feijoa', 'Frutas', 100, 55, 0.7, 13.0, 0.4, 6.4],
            ['Agua de coco natural', 'Frutas', 100, 19, 0.7, 3.7, 0.2, 1.1],
            ['Habichuela cocida', 'Verduras', 100, 35, 1.9, 7.9, 0.3, 3.2],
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
