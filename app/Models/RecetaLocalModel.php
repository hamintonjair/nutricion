<?php

namespace App\Models;

use CodeIgniter\Model;

class RecetaLocalModel extends Model
{
    protected $table = 'recetas_catalogo';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'titulo',
        'categoria',
        'tipo_dieta',
        'objetivo',
        'calorias',
        'proteinas',
        'carbohidratos',
        'grasas',
        'tiempo_min',
        'porciones',
        'ingredientes',
        'preparacion',
        'alergenos',
        'apto_condiciones',
        'imagen_url',
        'imagen_crudo_url',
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
                CREATE TABLE IF NOT EXISTS `recetas_catalogo` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `titulo` VARCHAR(180) NOT NULL,
                    `categoria` VARCHAR(40) NOT NULL DEFAULT 'Almuerzo',
                    `tipo_dieta` VARCHAR(40) NOT NULL DEFAULT 'omnívora',
                    `objetivo` VARCHAR(40) NOT NULL DEFAULT 'mantener salud',
                    `calorias` INT(11) NOT NULL DEFAULT 0,
                    `proteinas` DECIMAL(6,1) NOT NULL DEFAULT 0,
                    `carbohidratos` DECIMAL(6,1) NOT NULL DEFAULT 0,
                    `grasas` DECIMAL(6,1) NOT NULL DEFAULT 0,
                    `tiempo_min` INT(11) NOT NULL DEFAULT 20,
                    `porciones` INT(11) NOT NULL DEFAULT 1,
                    `ingredientes` TEXT NOT NULL,
                    `preparacion` TEXT NOT NULL,
                    `alergenos` VARCHAR(200) NULL DEFAULT '',
                    `apto_condiciones` VARCHAR(200) NULL DEFAULT 'diabetes,hipertension,asma',
                    `imagen_url` LONGTEXT NULL,
                    `imagen_crudo_url` LONGTEXT NULL,
                    `estado` TINYINT(1) NOT NULL DEFAULT 1,
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ");

            // Asegurar columna imagen_crudo_url en tablas ya creadas
            $colCrudo = $db->query("SHOW COLUMNS FROM `recetas_catalogo` LIKE 'imagen_crudo_url'")->getResultArray();
            if (empty($colCrudo)) {
                $db->query("ALTER TABLE `recetas_catalogo` ADD COLUMN `imagen_crudo_url` LONGTEXT NULL AFTER `imagen_url`");
            }

            $existentes = $db->table('recetas_catalogo')->select('id, titulo, categoria, ingredientes, imagen_url, imagen_crudo_url')->get()->getResultArray();
            $titulosMap = [];
            foreach ($existentes as $row) {
                $titulosMap[mb_strtolower(trim((string) $row['titulo']))] = true;
                // Poblar fotos reales por defecto si están vacías (sin sobrescribir fotos subidas por el admin)
                $upd = [];
                $defs = self::imagenesPorDefecto((string) $row['titulo'], (string) $row['categoria'], (string) ($row['ingredientes'] ?? ''));
                if (empty($row['imagen_url'])) {
                    $upd['imagen_url'] = $defs['preparado'];
                }
                if (empty($row['imagen_crudo_url'])) {
                    $upd['imagen_crudo_url'] = $defs['crudo'];
                }
                if (!empty($upd)) {
                    $db->table('recetas_catalogo')->where('id', $row['id'])->update($upd);
                }
            }
            $nuevas = [];
            foreach ($this->recetasIniciales() as $rec) {
                $k = mb_strtolower(trim((string) $rec['titulo']));
                if (!isset($titulosMap[$k])) {
                    $defs = self::imagenesPorDefecto((string) $rec['titulo'], (string) $rec['categoria'], (string) ($rec['ingredientes'] ?? ''));
                    $rec['imagen_url'] = $defs['preparado'];
                    $rec['imagen_crudo_url'] = $defs['crudo'];
                    $nuevas[] = $rec;
                }
            }
            if (!empty($nuevas)) {
                $db->table('recetas_catalogo')->insertBatch($nuevas);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error asegurando recetas_catalogo: ' . $e->getMessage());
        }
    }

    public static function imagenesPorDefecto(string $titulo, string $categoria, string $ingredientes = ''): array
    {
        $txt = mb_strtolower($titulo . ' ' . $ingredientes);

        // 1. Foto del plato preparado
        if (str_contains($txt, 'salmón') || str_contains($txt, 'salmon')) {
            $prep = 'https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1510130387422-82bed34b37e9?w=700&q=80';
        } elseif (str_contains($txt, 'trucha') || str_contains($txt, 'mojarra') || str_contains($txt, 'tilapia')) {
            $prep = 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1510130387422-82bed34b37e9?w=700&q=80';
        } elseif (str_contains($txt, 'atún') || str_contains($txt, 'atun')) {
            $prep = 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=700&q=80';
        } elseif (str_contains($txt, 'ajiaco') || str_contains($txt, 'sancocho') || str_contains($txt, 'caldo') || str_contains($txt, 'changua') || str_contains($txt, 'sopa')) {
            $prep = 'https://images.unsplash.com/photo-1547592180-85f173990554?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=700&q=80';
        } elseif (str_contains($txt, 'crema de ahuyama')) {
            $prep = 'https://images.unsplash.com/photo-1476718406336-bb5a9690ee2a?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=700&q=80';
        } elseif (str_contains($txt, 'arroz con pollo')) {
            $prep = 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1604503468506-a8da13d82791?w=700&q=80';
        } elseif (str_contains($txt, 'curry')) {
            $prep = 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1604503468506-a8da13d82791?w=700&q=80';
        } elseif (str_contains($txt, 'pasta')) {
            $prep = 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?w=700&q=80';
        } elseif (str_contains($txt, 'wrap')) {
            $prep = 'https://images.unsplash.com/photo-1626700051175-6818013e1d4f?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?w=700&q=80';
        } elseif (str_contains($txt, 'pollo') || str_contains($txt, 'pavo')) {
            $prep = 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1604503468506-a8da13d82791?w=700&q=80';
        } elseif (str_contains($txt, 'res') || str_contains($txt, 'carne') || str_contains($txt, 'posta') || str_contains($txt, 'sobrebarriga') || str_contains($txt, 'bandeja')) {
            $prep = 'https://images.unsplash.com/photo-1544025162-d76694265947?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?w=700&q=80';
        } elseif (str_contains($txt, 'lenteja') || str_contains($txt, 'frijol') || str_contains($txt, 'calentado') || str_contains($txt, 'cazuela')) {
            $prep = 'https://images.unsplash.com/photo-1543339308-43e59d6b73a6?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1515543904379-3d757afe72e4?w=700&q=80';
        } elseif (str_contains($txt, 'tofu') || str_contains($txt, 'quinua') || str_contains($txt, 'ceviche')) {
            $prep = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=700&q=80';
        } elseif (str_contains($txt, 'omelette') || str_contains($txt, 'tortilla española')) {
            $prep = 'https://images.unsplash.com/photo-1510693206972-df098062cb71?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1506976785307-8732e854ad03?w=700&q=80';
        } elseif (str_contains($txt, 'tostada')) {
            $prep = 'https://images.unsplash.com/photo-1541519227354-08fa5d50c44d?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?w=700&q=80';
        } elseif (str_contains($txt, 'arepa') || str_contains($txt, 'huevo') || str_contains($txt, 'perico')) {
            $prep = 'https://images.unsplash.com/photo-1525351484163-7529414344d8?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1506976785307-8732e854ad03?w=700&q=80';
        } elseif (str_contains($txt, 'avena')) {
            $prep = 'https://images.unsplash.com/photo-1517673132405-a56a62b18caf?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=700&q=80';
        } elseif (str_contains($txt, 'yogur') || str_contains($txt, 'sorbete')) {
            $prep = 'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1464965911861-746a04b4bca6?w=700&q=80';
        } elseif (str_contains($txt, 'batido verde')) {
            $prep = 'https://images.unsplash.com/photo-1610970881699-44a5587cabec?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?w=700&q=80';
        } elseif (str_contains($txt, 'batido')) {
            $prep = 'https://images.unsplash.com/photo-1553530666-ba11a7da3888?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?w=700&q=80';
        } elseif (str_contains($txt, 'hummus')) {
            $prep = 'https://images.unsplash.com/photo-1577805947697-89e18249d767?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1515543904379-3d757afe72e4?w=700&q=80';
        } elseif (str_contains($txt, 'manzana')) {
            $prep = 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1508061253366-f7da158b6d46?w=700&q=80';
        } elseif (str_contains($txt, 'salpicón') || str_contains($txt, 'salpicon')) {
            $prep = 'https://images.unsplash.com/photo-1490474418585-ba9bad8fd0ea?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1619566636858-adf3ef46400b?w=700&q=80';
        } elseif (str_contains($txt, 'chía') || str_contains($txt, 'mango')) {
            $prep = 'https://images.unsplash.com/photo-1511690743698-d9d85f2fbf38?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1553279768-865429fa0078?w=700&q=80';
        } else {
            $prep = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&q=80';
            $crudo = 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=700&q=80';
        }

        return ['preparado' => $prep, 'crudo' => $crudo];
    }

    public function buscarPorIngrediente(string $q): array
    {
        $q = trim($q);
        $builder = $this->where('estado', 1);
        if ($q !== '') {
            $builder->groupStart()
                ->like('titulo', $q)
                ->orLike('ingredientes', $q)
                ->orLike('categoria', $q)
                ->orLike('tipo_dieta', $q)
                ->groupEnd();
        }
        return $builder->orderBy('id', 'ASC')->findAll();
    }

    public function recomendarPorPerfil(array $perfil): array
    {
        $todas = $this->where('estado', 1)->findAll();
        $alergia = strtolower(trim((string) ($perfil['alergias'] ?? '')));
        $intol = strtolower(trim((string) ($perfil['intolerancias'] ?? '')));
        $dieta = strtolower(trim((string) ($perfil['tipo_dieta'] ?? '')));
        $objetivo = strtolower(trim((string) ($perfil['objetivo_salud'] ?? '')));

        $filtradas = [];
        foreach ($todas as $r) {
            $alergenos = strtolower((string) ($r['alergenos'] ?? ''));
            $ing = strtolower((string) ($r['ingredientes'] ?? ''));

            if ($alergia !== '' && $alergia !== 'otro' && (str_contains($alergenos, $alergia) || str_contains($ing, $alergia))) {
                continue;
            }
            if ($intol !== '' && $intol !== 'otro' && (str_contains($alergenos, $intol) || str_contains($ing, $intol))) {
                continue;
            }
            if ($dieta === 'vegana' && strtolower((string) $r['tipo_dieta']) !== 'vegana') {
                continue;
            }
            if ($dieta === 'vegetariana' && !in_array(strtolower((string) $r['tipo_dieta']), ['vegetariana', 'vegana'], true)) {
                continue;
            }
            if ($dieta === 'cetogenica' && strtolower((string) $r['tipo_dieta']) !== 'cetogenica') {
                continue;
            }

            $score = 0;
            if ($objetivo !== '' && strtolower((string) $r['objetivo']) === $objetivo) {
                $score += 3;
            }
            $r['_score'] = $score;
            $filtradas[] = $r;
        }

        if (empty($filtradas)) {
            $filtradas = array_slice($todas, 0, 12);
        } else {
            usort($filtradas, static fn($a, $b) => ($b['_score'] ?? 0) <=> ($a['_score'] ?? 0));
        }
        return $filtradas;
    }

    private function recetasIniciales(): array
    {
        return [
            [
                'titulo' => 'Arepa de Avena con Huevos Revueltos y Aguacate',
                'categoria' => 'Desayuno', 'tipo_dieta' => 'vegetariana', 'objetivo' => 'mantener salud',
                'calorias' => 420, 'proteinas' => 22, 'carbohidratos' => 38, 'grasas' => 19, 'tiempo_min' => 15, 'porciones' => 1,
                'ingredientes' => "60 g de avena en hojuelas\n2 huevos frescos\n1/4 de aguacate maduro\n1 tomate pequeño picado\n1 pizca de sal marina y pimienta",
                'preparacion' => "1. Hidrata la avena con agua tibia 5 minutos, forma una arepa y ásala 4 min por lado.\n2. Revuelve los huevos con tomate picado en sartén antiadherente.\n3. Sirve con láminas de aguacate fresco.",
                'alergenos' => 'huevo', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Bowl de Avena Proteica con Banano, Chía y Canela',
                'categoria' => 'Desayuno', 'tipo_dieta' => 'vegana', 'objetivo' => 'aumentar musculo',
                'calorias' => 460, 'proteinas' => 18, 'carbohidratos' => 68, 'grasas' => 12, 'tiempo_min' => 10, 'porciones' => 1,
                'ingredientes' => "70 g de avena en hojuelas\n250 ml de bebida vegetal de almendras o soya\n1 banano maduro en rodajas\n1 cucharada de semillas de chía\n1 cucharada de mantequilla de maní\nCanela al gusto",
                'preparacion' => "1. Cocina la avena con la bebida vegetal y canela por 5 minutos.\n2. Sirve en un bowl y agrega el banano, chía y mantequilla de maní.",
                'alergenos' => 'mani', 'apto_condiciones' => 'hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Omelette de Claras, Espinaca y Champiñones',
                'categoria' => 'Desayuno', 'tipo_dieta' => 'cetogenica', 'objetivo' => 'bajar peso',
                'calorias' => 260, 'proteinas' => 28, 'carbohidratos' => 6, 'grasas' => 13, 'tiempo_min' => 12, 'porciones' => 1,
                'ingredientes' => "1 huevo entero + 4 claras\n1 taza de espinaca fresca\n60 g de champiñones laminados\n1 cucharadita de aceite de oliva\nOrégano y pimienta",
                'preparacion' => "1. Saltea los champiñones y la espinaca en aceite de oliva 3 minutos.\n2. Bate el huevo con las claras, vierte sobre los vegetales y cocina tapado 4 minutos.",
                'alergenos' => 'huevo', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Yogur Griego con Frutos Rojos y Nueces',
                'categoria' => 'Desayuno', 'tipo_dieta' => 'vegetariana', 'objetivo' => 'bajar peso',
                'calorias' => 310, 'proteinas' => 20, 'carbohidratos' => 26, 'grasas' => 14, 'tiempo_min' => 5, 'porciones' => 1,
                'ingredientes' => "180 g de yogur griego natural sin azúcar\n80 g de fresas y arándanos\n20 g de nueces picadas\n1 cucharadita de semillas de linaza",
                'preparacion' => "1. Sirve el yogur griego frío en un vaso o bowl.\n2. Añade los frutos rojos lavados, nueces y linaza encima.",
                'alergenos' => 'lactosa,frutos secos', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Tostadas Integrales con Aguacate y Huevo Pochado',
                'categoria' => 'Desayuno', 'tipo_dieta' => 'vegetariana', 'objetivo' => 'mantener salud',
                'calorias' => 390, 'proteinas' => 17, 'carbohidratos' => 36, 'grasas' => 20, 'tiempo_min' => 12, 'porciones' => 1,
                'ingredientes' => "2 rebanadas de pan 100% integral\n1/2 aguacate triturado con limón\n2 huevos pochados\nSemillas de ajonjolí y pimienta negra",
                'preparacion' => "1. Tuesta el pan integral.\n2. Unta el aguacate con gotas de limón.\n3. Coloca encima los huevos pochados y espolvorea ajonjolí.",
                'alergenos' => 'gluten,huevo', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Batido Verde Detox con Piña, Espinaca y Jengibre',
                'categoria' => 'Desayuno', 'tipo_dieta' => 'vegana', 'objetivo' => 'bajar peso',
                'calorias' => 165, 'proteinas' => 4, 'carbohidratos' => 36, 'grasas' => 1, 'tiempo_min' => 5, 'porciones' => 1,
                'ingredientes' => "1 taza de espinaca fresca\n1 rodaja de piña natural\n1/2 pepino cohombro\n1 trocito de jengibre fresco\n250 ml de agua fría y jugo de 1/2 limón",
                'preparacion' => "1. Lava todos los ingredientes y licúa a alta velocidad hasta obtener una textura homogénea.\n2. Sirve de inmediato sin colar para aprovechar la fibra.",
                'alergenos' => '', 'apto_condiciones' => 'hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Pechuga de Pollo a la Plancha con Quinua y Brócoli',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'aumentar musculo',
                'calorias' => 520, 'proteinas' => 48, 'carbohidratos' => 45, 'grasas' => 14, 'tiempo_min' => 25, 'porciones' => 1,
                'ingredientes' => "180 g de pechuga de pollo\n80 g de quinua cocida\n150 g de brócoli al vapor\n1 cucharada de aceite de oliva\nAjo, cúrcuma y limón",
                'preparacion' => "1. Marina el pollo con ajo, cúrcuma y limón y ásalo 5 min por lado.\n2. Sirve acompañado de quinua cocida y brócoli al vapor con aceite de oliva.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Salmón al Horno con Espárragos y Puré de Coliflor',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'cetogenica', 'objetivo' => 'bajar peso',
                'calorias' => 470, 'proteinas' => 38, 'carbohidratos' => 12, 'grasas' => 30, 'tiempo_min' => 25, 'porciones' => 1,
                'ingredientes' => "160 g de filete de salmón\n120 g de espárragos frescos\n200 g de coliflor cocida\n1 cucharada de aceite de oliva\nEneldo, limón y pimienta",
                'preparacion' => "1. Hornea el salmón y los espárragos a 190°C durante 15 minutos con limón y eneldo.\n2. Procesa la coliflor cocida con aceite de oliva y pimienta hasta formar puré.",
                'alergenos' => 'pescado', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Bowl de Lentejas Guisadas con Arroz Integral y Aguacate',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'vegana', 'objetivo' => 'mantener salud',
                'calorias' => 510, 'proteinas' => 22, 'carbohidratos' => 74, 'grasas' => 14, 'tiempo_min' => 30, 'porciones' => 1,
                'ingredientes' => "1 taza de lentejas cocidas\n1/2 taza de arroz integral cocido\n1/4 de aguacate\nZanahoria, tomate, cebolla y cilantro\n1 cucharadita de aceite de oliva",
                'preparacion' => "1. Sofríe cebolla, tomate y zanahoria rallada y agrega las lentejas cocidas.\n2. Sirve con arroz integral, cilantro fresco y aguacate.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Ensalada Mediterránea de Atún, Garbanzos y Pepino',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'bajar peso',
                'calorias' => 410, 'proteinas' => 34, 'carbohidratos' => 34, 'grasas' => 14, 'tiempo_min' => 10, 'porciones' => 1,
                'ingredientes' => "1 lata de atún en agua escurrido\n1/2 taza de garbanzos cocidos\nPepino, tomate cherry y cebolla morada\nLechuga crespa\n1 cucharada de aceite de oliva y limón",
                'preparacion' => "1. Mezcla la lechuga, pepino, tomate cherry y garbanzos en un bowl.\n2. Agrega el atún y aliña con aceite de oliva, limón y orégano.",
                'alergenos' => 'pescado', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Lomo de Res Magro con Batata Asada y Ensalada Verde',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'aumentar musculo',
                'calorias' => 580, 'proteinas' => 46, 'carbohidratos' => 52, 'grasas' => 19, 'tiempo_min' => 30, 'porciones' => 1,
                'ingredientes' => "180 g de lomo de res magro\n200 g de batata (camote) en cubos\nMix de hojas verdes y tomate\n1 cucharada de aceite de oliva y romero",
                'preparacion' => "1. Hornea la batata con romero y aceite de oliva 20 min a 200°C.\n2. Sella la carne a la plancha al término deseado y sirve con ensalada fresca.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Tofu Salteado con Vegetales al Wok y Arroz Basmati',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'vegana', 'objetivo' => 'aumentar musculo',
                'calorias' => 480, 'proteinas' => 26, 'carbohidratos' => 56, 'grasas' => 16, 'tiempo_min' => 20, 'porciones' => 1,
                'ingredientes' => "160 g de tofu firme en cubos\nPimentón, brócoli, zanahoria y calabacín\n100 g de arroz basmati cocido\n1 cucharada de salsa tamari baja en sodio\nAjo y jengibre",
                'preparacion' => "1. Dora el tofu en sartén antiadherente.\n2. Saltea los vegetales con ajo y jengibre, integra el tofu y la salsa tamari.\n3. Sirve sobre arroz basmati.",
                'alergenos' => 'soya', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Filete de Tilapia al Ajillo con Plátano Asado y Ensalada',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'mantener salud',
                'calorias' => 445, 'proteinas' => 38, 'carbohidratos' => 46, 'grasas' => 11, 'tiempo_min' => 25, 'porciones' => 1,
                'ingredientes' => "180 g de filete de tilapia\n1/2 plátano maduro asado al horno\nEnsalada de repollo morado, zanahoria y cilantro\nAjo, limón y aceite de oliva",
                'preparacion' => "1. Asa el plátano en horno o airfryer 18 minutos.\n2. Cocina la tilapia a la plancha con ajo y limón 4 min por lado.\n3. Acompaña con ensalada crujiente.",
                'alergenos' => 'pescado', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Pasta Integral con Pollo, Espinaca y Tomate Natural',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'aumentar musculo',
                'calorias' => 560, 'proteinas' => 42, 'carbohidratos' => 66, 'grasas' => 13, 'tiempo_min' => 20, 'porciones' => 1,
                'ingredientes' => "90 g de pasta integral (peso en seco)\n140 g de pechuga de pollo en tiras\n1 taza de espinaca\n150 g de salsa de tomate natural casera\nAlbahaca y ajo",
                'preparacion' => "1. Cocina la pasta al dente.\n2. Saltea el pollo con ajo, agrega la salsa de tomate natural y la espinaca.\n3. Mezcla todo y decora con albahaca.",
                'alergenos' => 'gluten', 'apto_condiciones' => 'hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Pollo al Curry con Leche de Coco y Coliflor',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'cetogenica', 'objetivo' => 'bajar peso',
                'calorias' => 490, 'proteinas' => 40, 'carbohidratos' => 11, 'grasas' => 31, 'tiempo_min' => 25, 'porciones' => 1,
                'ingredientes' => "180 g de pollo en cubos\n100 ml de leche de coco sin azúcar\n150 g de arroz de coliflor\n1 cucharadita de curry y cúrcuma\nCilantro fresco",
                'preparacion' => "1. Dora el pollo con curry y cúrcuma.\n2. Añade leche de coco y cocina a fuego bajo 10 minutos.\n3. Sirve sobre coliflor rallada salteada.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Crema de Ahuyama (Calabaza) con Pechuga Desmechada',
                'categoria' => 'Cena', 'tipo_dieta' => 'omnívora', 'objetivo' => 'bajar peso',
                'calorias' => 330, 'proteinas' => 32, 'carbohidratos' => 28, 'grasas' => 9, 'tiempo_min' => 25, 'porciones' => 1,
                'ingredientes' => "250 g de ahuyama en cubos\n120 g de pechuga de pollo desmechada\nCebolla, ajo y jengibre\n1 cucharadita de semillas de calabaza",
                'preparacion' => "1. Hierve la ahuyama con cebolla y ajo 15 minutos y licúa hasta obtener crema.\n2. Sirve caliente con el pollo desmechado y semillas encima.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Wrap Integral de Pavo, Aguacate y Lechuga',
                'categoria' => 'Cena', 'tipo_dieta' => 'omnívora', 'objetivo' => 'mantener salud',
                'calorias' => 370, 'proteinas' => 28, 'carbohidratos' => 32, 'grasas' => 14, 'tiempo_min' => 10, 'porciones' => 1,
                'ingredientes' => "1 tortilla integral grande\n110 g de pechuga de pavo a la plancha\n1/4 de aguacate\nLechuga, tomate y mostaza Dijon",
                'preparacion' => "1. Calienta ligeramente la tortilla integral.\n2. Rellena con pavo, aguacate, vegetales y mostaza.\n3. Enrolla firme y parte por la mitad.",
                'alergenos' => 'gluten', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Calabacín Relleno de Atún y Vegetales al Horno',
                'categoria' => 'Cena', 'tipo_dieta' => 'cetogenica', 'objetivo' => 'bajar peso',
                'calorias' => 295, 'proteinas' => 30, 'carbohidratos' => 10, 'grasas' => 14, 'tiempo_min' => 25, 'porciones' => 1,
                'ingredientes' => "1 calabacín grande partido a la mitad\n1 lata de atún en agua\nTomate picado, cebolla y pimentón\n1 cucharada de aceite de oliva y orégano",
                'preparacion' => "1. Ahueca el calabacín y saltea la pulpa con tomate, cebolla y atún.\n2. Rellena las mitades y hornea 15 min a 180°C.",
                'alergenos' => 'pescado', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Ensalada Tibia de Quinua, Garbanzos Rostizados y Espinaca',
                'categoria' => 'Cena', 'tipo_dieta' => 'vegana', 'objetivo' => 'bajar peso',
                'calorias' => 380, 'proteinas' => 16, 'carbohidratos' => 52, 'grasas' => 12, 'tiempo_min' => 20, 'porciones' => 1,
                'ingredientes' => "1/2 taza de quinua cocida\n1/2 taza de garbanzos tostados con paprika\n2 tazas de espinaca baby\nTomate cherry y vinagreta de limón y oliva",
                'preparacion' => "1. Tuesta los garbanzos 12 minutos en airfryer u horno con paprika.\n2. Combina con quinua tibia, espinaca y aderezo de oliva y limón.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Tortilla Española Saludable de Espinaca y Papa al Horno',
                'categoria' => 'Cena', 'tipo_dieta' => 'vegetariana', 'objetivo' => 'mantener salud',
                'calorias' => 360, 'proteinas' => 21, 'carbohidratos' => 30, 'grasas' => 17, 'tiempo_min' => 20, 'porciones' => 1,
                'ingredientes' => "3 huevos\n1 papa mediana en láminas finas\n1 taza de espinaca\nCebolla y 1 cucharadita de aceite de oliva",
                'preparacion' => "1. Cocina las láminas de papa al vapor o microondas 5 min.\n2. Mezcla con huevos batidos y espinaca y cuaja en sartén antiadherente a fuego bajo.",
                'alergenos' => 'huevo', 'apto_condiciones' => 'hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Pechuga de Pavo con Ensalada de Aguacate y Pepino',
                'categoria' => 'Cena', 'tipo_dieta' => 'cetogenica', 'objetivo' => 'bajar peso',
                'calorias' => 340, 'proteinas' => 36, 'carbohidratos' => 8, 'grasas' => 18, 'tiempo_min' => 15, 'porciones' => 1,
                'ingredientes' => "150 g de pechuga de pavo\n1/2 aguacate en cubos\n1/2 pepino en rodajas\nCilantro, limón y aceite de oliva",
                'preparacion' => "1. Asa la pechuga de pavo con finas hierbas.\n2. Acompaña con ensalada fresca de aguacate, pepino y limón.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Sopa de Verduras con Garbanzos y Cilantro',
                'categoria' => 'Cena', 'tipo_dieta' => 'vegana', 'objetivo' => 'bajar peso',
                'calorias' => 270, 'proteinas' => 12, 'carbohidratos' => 44, 'grasas' => 5, 'tiempo_min' => 25, 'porciones' => 1,
                'ingredientes' => "1/2 taza de garbanzos cocidos\nZanahoria, apio, habichuela y calabacín\nCaldo de vegetales natural bajo en sodio\nCilantro fresco",
                'preparacion' => "1. Cocina los vegetales picados en caldo durante 15 minutos.\n2. Incorpora los garbanzos y sirve con cilantro picado.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Manzana Verde con Mantequilla de Almendras y Canela',
                'categoria' => 'Snack', 'tipo_dieta' => 'vegana', 'objetivo' => 'mantener salud',
                'calorias' => 210, 'proteinas' => 5, 'carbohidratos' => 26, 'grasas' => 10, 'tiempo_min' => 3, 'porciones' => 1,
                'ingredientes' => "1 manzana verde en gajos\n1 cucharada de mantequilla de almendras natural\nCanela en polvo",
                'preparacion' => "1. Corta la manzana en gajos.\n2. Sirve con mantequilla de almendras y espolvorea canela.",
                'alergenos' => 'frutos secos', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Hummus Casero con Bastones de Zanahoria y Apio',
                'categoria' => 'Snack', 'tipo_dieta' => 'vegana', 'objetivo' => 'bajar peso',
                'calorias' => 195, 'proteinas' => 8, 'carbohidratos' => 22, 'grasas' => 8, 'tiempo_min' => 10, 'porciones' => 1,
                'ingredientes' => "80 g de garbanzos cocidos\n1 cucharadita de tahini o aceite de oliva\nJugo de limón y ajo\n1 zanahoria y 2 tallos de apio en bastones",
                'preparacion' => "1. Procesa los garbanzos con oliva, limón y ajo hasta obtener crema suave.\n2. Acompaña con bastones crujientes de zanahoria y apio.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Batido Post-Entreno de Proteína, Avena y Cacao',
                'categoria' => 'Snack', 'tipo_dieta' => 'vegetariana', 'objetivo' => 'aumentar musculo',
                'calorias' => 340, 'proteinas' => 30, 'carbohidratos' => 38, 'grasas' => 7, 'tiempo_min' => 5, 'porciones' => 1,
                'ingredientes' => "1 scoop de proteína whey o vegetal\n30 g de avena\n1/2 banano congelado\n1 cucharadita de cacao puro sin azúcar\n250 ml de agua o bebida vegetal",
                'preparacion' => "1. Licúa todos los ingredientes con hielo por 30 segundos y consume después de entrenar.",
                'alergenos' => '', 'apto_condiciones' => 'hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Pudding de Chía con Mango y Coco',
                'categoria' => 'Snack', 'tipo_dieta' => 'vegana', 'objetivo' => 'mantener salud',
                'calorias' => 235, 'proteinas' => 7, 'carbohidratos' => 28, 'grasas' => 11, 'tiempo_min' => 10, 'porciones' => 1,
                'ingredientes' => "3 cucharadas de semillas de chía\n200 ml de bebida de coco sin azúcar\n80 g de mango en cubos\nEsencia de vainilla",
                'preparacion' => "1. Mezcla la chía con la bebida de coco y vainilla y refrigera mínimo 2 horas.\n2. Corona con mango fresco picado.",
                'alergenos' => '', 'apto_condiciones' => 'hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Rollitos de Pepino con Queso Fresco y Hierbabuena',
                'categoria' => 'Snack', 'tipo_dieta' => 'cetogenica', 'objetivo' => 'bajar peso',
                'calorias' => 150, 'proteinas' => 11, 'carbohidratos' => 5, 'grasas' => 9, 'tiempo_min' => 8, 'porciones' => 1,
                'ingredientes' => "1 pepino en láminas largas\n70 g de queso fresco bajo en sal\nHojas de hierbabuena y pimienta",
                'preparacion' => "1. Coloca una porción de queso fresco y hierbabuena en cada lámina de pepino y enrolla.",
                'alergenos' => 'lactosa', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Huevos Cocidos con Guacamole Rápido',
                'categoria' => 'Snack', 'tipo_dieta' => 'cetogenica', 'objetivo' => 'aumentar musculo',
                'calorias' => 240, 'proteinas' => 14, 'carbohidratos' => 5, 'grasas' => 18, 'tiempo_min' => 10, 'porciones' => 1,
                'ingredientes' => "2 huevos duros\n1/3 de aguacate maduro\nLimón, cilantro y sal marina",
                'preparacion' => "1. Parte los huevos cocidos por la mitad.\n2. Machaca el aguacate con limón y cilantro y sirve encima.",
                'alergenos' => 'huevo', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Ceviche Saludable de Champiñones y Mango',
                'categoria' => 'Cena', 'tipo_dieta' => 'vegana', 'objetivo' => 'bajar peso',
                'calorias' => 220, 'proteinas' => 8, 'carbohidratos' => 30, 'grasas' => 8, 'tiempo_min' => 15, 'porciones' => 1,
                'ingredientes' => "180 g de champiñones laminados\n80 g de mango pintón en cubos\nCebolla morada, cilantro y jugo de 2 limones\n1/4 de aguacate",
                'preparacion' => "1. Marina los champiñones con jugo de limón y cebolla morada por 10 minutos.\n2. Integra el mango, cilantro y aguacate antes de servir.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Bowl Colombiano Fit: Pollo, Frijol, Arroz y Ensalada',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'aumentar musculo',
                'calorias' => 610, 'proteinas' => 45, 'carbohidratos' => 68, 'grasas' => 16, 'tiempo_min' => 25, 'porciones' => 1,
                'ingredientes' => "160 g de pechuga de pollo asada\n1/2 taza de frijoles rojos cocidos\n1/2 taza de arroz blanco o integral\n1/4 de aguacate y pico de gallo fresco",
                'preparacion' => "1. Sazona la pechuga de pollo con ajo, comino, pimienta y una pizca de sal y ásala a la plancha 5 minutos por cada lado.\n2. Calienta los frijoles rojos previamente cocidos con un poco de hogao natural.\n3. Sirve en un bowl una base de arroz cocido y frijoles calientes.\n4. Corta el pollo en tiras y colócalo encima junto con pico de gallo (tomate, cebolla, cilantro y limón) y láminas de aguacate.",
                'alergenos' => '', 'apto_condiciones' => 'hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Huevos Pericos Colombianos con Arepa de Maíz Asada',
                'categoria' => 'Desayuno', 'tipo_dieta' => 'vegetariana', 'objetivo' => 'mantener salud',
                'calorias' => 385, 'proteinas' => 19, 'carbohidratos' => 42, 'grasas' => 15, 'tiempo_min' => 12, 'porciones' => 1,
                'ingredientes' => "2 huevos campesinos\n1 tomate chonto maduro picado finamente\n2 tallos de cebolla larga picada\n1 arepa mediana de maíz blanco sin mantequilla\n1 cucharadita de aceite de oliva\nSal marina al gusto",
                'preparacion' => "1. Asa la arepa en parrilla o sartén antiadherente durante 4 minutos por cada lado hasta que dore.\n2. En una sartén con aceite de oliva, sofríe la cebolla larga y el tomate chonto a fuego medio durante 4 minutos hasta formar un hogao jugoso.\n3. Bate ligeramente los huevos con una pizca de sal, agrégalos al hogao y revuelve suavemente con espátula hasta que queden cremosos.\n4. Sirve inmediatamente acompañados de la arepa caliente.",
                'alergenos' => 'huevo', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Calentado Paisa Saludable de Frijoles, Arroz Integral y Huevo',
                'categoria' => 'Desayuno', 'tipo_dieta' => 'vegetariana', 'objetivo' => 'aumentar musculo',
                'calorias' => 475, 'proteinas' => 23, 'carbohidratos' => 62, 'grasas' => 14, 'tiempo_min' => 15, 'porciones' => 1,
                'ingredientes' => "1/2 taza de frijoles cargamanto cocidos\n1/2 taza de arroz integral cocido\n2 huevos (a la plancha o revueltos)\n2 cucharadas de hogao casero natural\n1/4 de aguacate Hass\nCilantro fresco picado",
                'preparacion' => "1. Calienta el hogao en una sartén antiadherente a fuego medio.\n2. Incorpora los frijoles cocidos y el arroz integral, mezclando bien por 5 minutos para que absorban el sabor del hogao.\n3. En otra sartén, prepara los huevos a la plancha con mínima grasa.\n4. Sirve el calentado caliente, corona con los huevos, cilantro fresco picado y tajadas de aguacate.",
                'alergenos' => 'huevo', 'apto_condiciones' => 'hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Caldo de Costilla Desgrasado con Papa y Cilantro',
                'categoria' => 'Desayuno', 'tipo_dieta' => 'omnívora', 'objetivo' => 'mantener salud',
                'calorias' => 340, 'proteinas' => 26, 'carbohidratos' => 34, 'grasas' => 10, 'tiempo_min' => 45, 'porciones' => 1,
                'ingredientes' => "150 g de costilla de res magra (sin grasa visible)\n2 papas sabaneras peladas y partidas en mitades\n2 tallos de cebolla larga entera\n2 dientes de ajo machacados\n1 manojo de cilantro fresco picado\n700 ml de agua y sal baja en sodio",
                'preparacion' => "1. Cocina la costilla magra en olla a presión con agua, ajo y cebolla larga durante 25 minutos.\n2. Retira del fuego, deja enfriar ligeramente y retira con cuchara cualquier capa de grasa superficial.\n3. Agrega las papas sabaneras y cocina a fuego medio 15 minutos hasta que estén blandas.\n4. Sirve bien caliente espolvoreando abundante cilantro fresco y cebolla picada.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Changua Bogotana Ligera con Huevo Pochado y Calado Integral',
                'categoria' => 'Desayuno', 'tipo_dieta' => 'vegetariana', 'objetivo' => 'bajar peso',
                'calorias' => 310, 'proteinas' => 18, 'carbohidratos' => 32, 'grasas' => 11, 'tiempo_min' => 15, 'porciones' => 1,
                'ingredientes' => "200 ml de leche descremada o deslactosada\n200 ml de agua\n2 huevos frescos\n2 tallos de cebolla larga picada\nCilantro fresco al gusto\n1 tostada o calado integral\nPizca de sal",
                'preparacion' => "1. Lleva a hervor suave el agua junto con la cebolla larga y una pizca de sal durante 4 minutos.\n2. Agrega la leche descremada y mantén a fuego bajo sin dejar que se derrame.\n3. Casca los huevos suavemente dentro del caldo y cocina tapado 4 minutos hasta que las claras estén firmes y las yemas tiernas.\n4. Sirve con cilantro fresco picado y acompaña con el calado integral.",
                'alergenos' => 'lactosa,huevo,gluten', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Arepa de Choclo Saludable con Queso Cuajada Fresca',
                'categoria' => 'Desayuno', 'tipo_dieta' => 'vegetariana', 'objetivo' => 'mantener salud',
                'calorias' => 355, 'proteinas' => 16, 'carbohidratos' => 48, 'grasas' => 11, 'tiempo_min' => 20, 'porciones' => 1,
                'ingredientes' => "120 g de mazorca tierna desgranada\n1 huevo\n2 cucharadas de harina de avena\n70 g de cuajada fresca baja en sal\n1 pizca de sal marina",
                'preparacion' => "1. Licúa los granos de mazorca con el huevo, la harina de avena y la pizca de sal hasta obtener una mezcla espesa.\n2. Vierte la mezcla en una sartén antiadherente caliente formando una arepa mediana.\n3. Cocina tapada a fuego bajo 5 minutos por cada lado hasta dorar.\n4. Sirve caliente con láminas de cuajada fresca encima.",
                'alergenos' => 'lactosa,huevo', 'apto_condiciones' => 'hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Ajiaco Santafereño Saludable (Versión Ligera)',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'mantener salud',
                'calorias' => 485, 'proteinas' => 38, 'carbohidratos' => 56, 'grasas' => 11, 'tiempo_min' => 40, 'porciones' => 1,
                'ingredientes' => "160 g de pechuga de pollo sin piel\n1 papa criolla, 1 papa pastusa y 1/2 papa sabanera en rodajas\n1 trozo pequeño de mazorca tierna\n1 rama de guascas frescas\n1/4 de aguacate y 1 cucharadita de alcaparras\nCebolla larga y ajo",
                'preparacion' => "1. Cocina la pechuga de pollo en 800 ml de agua con cebolla larga y ajo durante 20 minutos; retira y desmecha el pollo.\n2. En el mismo caldo añade la mazorca y las papas pastusa y sabanera; cocina 15 minutos.\n3. Agrega la papa criolla y las guascas, dejando hervir 12 minutos más hasta que el caldo espese naturalmente.\n4. Sirve con el pollo desmechado, alcaparras y aguacate (sin crema de leche pesada).",
                'alergenos' => '', 'apto_condiciones' => 'hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Sancocho de Pollo Criollo Desgrasado con Yuca y Plátano',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'aumentar musculo',
                'calorias' => 530, 'proteinas' => 40, 'carbohidratos' => 64, 'grasas' => 12, 'tiempo_min' => 45, 'porciones' => 1,
                'ingredientes' => "180 g de pollo criollo o pechuga sin piel\n80 g de yuca pelada\n1/3 de plátano verde partido con la mano\n1 papa mediana y 1 trozo de mazorca\nCebolla larga, cilantro, ajo y comino\n1/4 de aguacate para acompañar",
                'preparacion' => "1. Hierve el agua con cebolla larga, ajo, comino y el plátano verde durante 15 minutos.\n2. Incorpora el pollo sin piel y la mazorca y cocina 15 minutos adicionales.\n3. Agrega la yuca y la papa y deja cocinar 15 minutos más hasta que todos los tubérculos estén suaves.\n4. Sirve caliente con abundante cilantro fresco y aguacate al lado.",
                'alergenos' => '', 'apto_condiciones' => 'hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Bandeja Paisa Fit (Alta en Proteína y Baja en Grasa)',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'aumentar musculo',
                'calorias' => 640, 'proteinas' => 48, 'carbohidratos' => 66, 'grasas' => 20, 'tiempo_min' => 30, 'porciones' => 1,
                'ingredientes' => "140 g de carne molida magra (95% magra) o lomo picado\n1/2 taza de frijoles cargamanto cocidos\n1/2 taza de arroz integral cocido\n1 huevo a la plancha\n1/4 de plátano maduro asado en airfryer\n1/4 de aguacate Hass y 1 arepa pequeña de maíz",
                'preparacion' => "1. Cocina la carne magra en sartén con cebolla, tomate, ajo y comino hasta dorar.\n2. Asa el plátano maduro en horno o airfryer a 190°C por 12 minutos sin aceite.\n3. Calienta los frijoles, el arroz integral y asa la arepa pequeña.\n4. Emplata todos los componentes con el huevo a la plancha y el aguacate fresco.",
                'alergenos' => 'huevo', 'apto_condiciones' => 'asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Mojarra Roja al Horno Estilo Caribe con Patacón Fit',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'bajar peso',
                'calorias' => 465, 'proteinas' => 42, 'carbohidratos' => 44, 'grasas' => 13, 'tiempo_min' => 35, 'porciones' => 1,
                'ingredientes' => "1 mojarra roja mediana limpia (220 g)\n1/2 plátano verde para patacón al horno\nJugo de 1 limón, 2 dientes de ajo, comino y pimienta\nEnsalada de tomate, cebolla morada, pepino y cilantro\n1 cucharadita de aceite de oliva",
                'preparacion' => "1. Haz cortes diagonales en la mojarra y marínala con ajo, limón, comino y aceite de oliva por 15 minutos.\n2. Hornea o lleva a la airfryer a 200°C durante 20-25 minutos hasta que quede dorada y crujiente.\n3. Cocina el plátano verde al vapor 10 min, aplástalo formando un patacón y tuéstalo en horno 8 min.\n4. Sirve con ensalada fresca costeña y rodajas de limón.",
                'alergenos' => 'pescado', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Trucha a la Plancha del Eje Cafetero con Papa Criolla Asada',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'mantener salud',
                'calorias' => 495, 'proteinas' => 41, 'carbohidratos' => 38, 'grasas' => 19, 'tiempo_min' => 25, 'porciones' => 1,
                'ingredientes' => "1 filete de trucha arcoíris (200 g)\n150 g de papa criolla lavada con cáscara\n1 cucharada de aceite de oliva, ajo y perejil\nEnsalada de lechuga, aguacate y tomate cherry\nJugo de limón",
                'preparacion' => "1. Parte las papas criollas a la mitad, mézclalas con gotas de aceite de oliva y romero, y hornea 20 min a 200°C.\n2. Sazona la trucha con ajo, perejil y limón; cocínala a la plancha 4 minutos por lado empezando por la piel.\n3. Sirve la trucha dorada junto a las papas criollas y la ensalada fresca.",
                'alergenos' => 'pescado', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Sudado de Pollo Criollo con Papa, Yuca y Ensalada',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'mantener salud',
                'calorias' => 490, 'proteinas' => 39, 'carbohidratos' => 54, 'grasas' => 12, 'tiempo_min' => 35, 'porciones' => 1,
                'ingredientes' => "180 g de contramuslo o pechuga de pollo sin piel\n1 papa pastusa y 60 g de yuca\n2 tomates maduros rallados, 1/2 cebolla y 1/2 pimentón\nAjo, achiote natural (color) y cilantro\nEnsalada verde de acompañamiento",
                'preparacion' => "1. Prepara un guiso salteando cebolla, pimentón, ajo y tomate rallado con achiote natural durante 5 minutos.\n2. Añade el pollo sin piel y sella 3 minutos para que tome sabor.\n3. Incorpora la papa, la yuca y 1 taza de agua; tapa y cocina a fuego medio 25 minutos.\n4. Termina con cilantro picado y sirve con ensalada verde.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Posta Cartagenera Ligera con Arroz Integral de Coco',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'aumentar musculo',
                'calorias' => 565, 'proteinas' => 42, 'carbohidratos' => 58, 'grasas' => 17, 'tiempo_min' => 45, 'porciones' => 1,
                'ingredientes' => "170 g de punta de anca magra o muchacho de res\n1/2 taza de arroz integral cocido en leche de coco light\n1 cucharadita de panela rallada, ajo, cebolla y pimienta\n1/2 taza de caldo de res bajo en sodio\nEnsalada de repollo y zanahoria",
                'preparacion' => "1. Sella la carne en olla a presión con ajo, cebolla y pimienta hasta dorar por fuera.\n2. Añade el caldo, una pizca de panela y cocina 30 minutos hasta que quede tierna y con salsa oscura natural.\n3. Cocina el arroz integral usando mitad agua y mitad leche de coco light.\n4. Tajada la carne, baña con su salsa ligera y acompaña con arroz y ensalada.",
                'alergenos' => '', 'apto_condiciones' => 'asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Cazuela de Frijoles Colombiana Saludable (Vegetariana)',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'vegana', 'objetivo' => 'mantener salud',
                'calorias' => 470, 'proteinas' => 19, 'carbohidratos' => 72, 'grasas' => 12, 'tiempo_min' => 35, 'porciones' => 1,
                'ingredientes' => "1 taza de frijoles cargamanto cocidos con su caldo\n60 g de plátano maduro en cubitos asado\n1/4 de aguacate en cubos\n2 cucharadas de hogao natural\n2 cucharadas de maíz tierno y cilantro fresco",
                'preparacion' => "1. Cocina los frijoles previamente remojados con zanahoria rallada y hogao hasta lograr caldo espeso.\n2. Asa los cubitos de plátano maduro en horno o airfryer 10 minutos.\n3. Sirve los frijoles bien calientes en cazuela y corona con el plátano asado, maíz tierno, aguacate y cilantro.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Arroz con Pollo Colombiano Saludable y Verduras',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'aumentar musculo',
                'calorias' => 540, 'proteinas' => 40, 'carbohidratos' => 66, 'grasas' => 12, 'tiempo_min' => 35, 'porciones' => 1,
                'ingredientes' => "150 g de pechuga de pollo cocida y desmechada\n80 g de arroz integral o parbolizado\nZanahoria en cubos, arveja verde, habichuela y pimentón rojo\nCebolla, ajo, cúrcuma o achiote natural\n1 cucharada de aceite de oliva",
                'preparacion' => "1. Sofríe la cebolla, ajo y pimentón con aceite de oliva y cúrcuma.\n2. Agrega el arroz, las verduras y 2 tazas del caldo donde se cocinó el pollo.\n3. Cocina a fuego bajo tapado 20 minutos hasta que el grano abra.\n4. Mezcla suavemente el pollo desmechado, deja reposar 5 minutos y sirve.",
                'alergenos' => '', 'apto_condiciones' => 'hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Sobrebarriga en Salsa Criolla Natural con Papa al Vapor',
                'categoria' => 'Almuerzo', 'tipo_dieta' => 'omnívora', 'objetivo' => 'aumentar musculo',
                'calorias' => 520, 'proteinas' => 44, 'carbohidratos' => 42, 'grasas' => 19, 'tiempo_min' => 50, 'porciones' => 1,
                'ingredientes' => "170 g de sobrebarriga delgada magra\n2 papas medianas cocidas al vapor\n2 tomates maduros, cebolla larga, ajo y comino\nEnsalada de lechuga, pepino y aguacate",
                'preparacion' => "1. Cocina la sobrebarriga en olla a presión con ajo, laurel y cebolla durante 35 minutos hasta ablandar.\n2. Prepara una salsa criolla licuando tomate, cebolla larga y un toque de caldo, y redúcela 8 minutos al fuego.\n3. Baña la carne con la salsa criolla y acompaña con papas al vapor y ensalada.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Patacón al Horno con Carne Desmechada y Hogao',
                'categoria' => 'Cena', 'tipo_dieta' => 'omnívora', 'objetivo' => 'mantener salud',
                'calorias' => 430, 'proteinas' => 34, 'carbohidratos' => 46, 'grasas' => 12, 'tiempo_min' => 30, 'porciones' => 1,
                'ingredientes' => "1/2 plátano verde\n130 g de carne de res magra desmechada\n3 cucharadas de hogao natural\n1/4 de aguacate en cubos\nCilantro fresco",
                'preparacion' => "1. Hierve el plátano verde 12 minutos, aplástalo formando una base firme y llévalo al horno o airfryer 10 min a 200°C hasta dorar.\n2. Mezcla la carne desmechada con el hogao caliente por 5 minutos.\n3. Sirve la carne sobre el patacón crujiente y termina con aguacate y cilantro.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Tostón de Plátano Verde con Atún, Aguacate y Limón',
                'categoria' => 'Cena', 'tipo_dieta' => 'omnívora', 'objetivo' => 'bajar peso',
                'calorias' => 365, 'proteinas' => 30, 'carbohidratos' => 38, 'grasas' => 10, 'tiempo_min' => 20, 'porciones' => 1,
                'ingredientes' => "1/2 plátano verde para tostones al horno\n1 lata de atún en agua escurrido\n1/4 de aguacate picado\nCebolla morada, tomate, cilantro y jugo de limón",
                'preparacion' => "1. Cocina el plátano verde al vapor, aplasta en 2 tostones y tuéstalos en horno/airfryer 10 minutos.\n2. Mezcla el atún con aguacate, cebolla morada, tomate, cilantro y limón.\n3. Corona los tostones con la ensalada de atún y sirve al instante.",
                'alergenos' => 'pescado', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Sopa de Guandú Ligera con Vegetales',
                'categoria' => 'Cena', 'tipo_dieta' => 'vegana', 'objetivo' => 'bajar peso',
                'calorias' => 320, 'proteinas' => 15, 'carbohidratos' => 54, 'grasas' => 5, 'tiempo_min' => 40, 'porciones' => 1,
                'ingredientes' => "1 taza de fríjol guandú cocido\n60 g de ñame en cubos\n60 g de ahuyama en cubos\nCebolla, ajo, ají dulce y cilantro\nCaldo vegetal bajo en sodio",
                'preparacion' => "1. Cocina el guandú previamente remojado hasta que esté tierno.\n2. Añade el ñame, la ahuyama, ají dulce, cebolla y ajo, y cocina 20 minutos hasta que el caldo tome cuerpo.\n3. Sirve caliente con cilantro fresco picado.",
                'alergenos' => '', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Salpicón de Frutas Colombianas Fit (Sin Azúcar Añadida)',
                'categoria' => 'Snack', 'tipo_dieta' => 'vegana', 'objetivo' => 'bajar peso',
                'calorias' => 165, 'proteinas' => 3, 'carbohidratos' => 38, 'grasas' => 1, 'tiempo_min' => 10, 'porciones' => 1,
                'ingredientes' => "Papaya, piña, mango, sandía y banano picados en cubos pequeños (220 g total)\n100 ml de jugo natural de naranja o sandía\nHojas frescas de hierbabuena",
                'preparacion' => "1. Pica todas las frutas frescas en cubos uniformes y colócalas en un vaso o bowl frío.\n2. Vierte el jugo natural recién exprimido (sin gaseosa ni azúcar refinada).\n3. Decora con hojas de hierbabuena y sirve bien frío.",
                'alergenos' => '', 'apto_condiciones' => 'hipertension,asma', 'estado' => 1,
            ],
            [
                'titulo' => 'Sorbete de Lulo o Maracuyá Proteico con Yogur Griego',
                'categoria' => 'Snack', 'tipo_dieta' => 'vegetariana', 'objetivo' => 'mantener salud',
                'calorias' => 190, 'proteinas' => 14, 'carbohidratos' => 24, 'grasas' => 4, 'tiempo_min' => 5, 'porciones' => 1,
                'ingredientes' => "150 g de yogur griego natural sin azúcar\n2 lulos maduros (o pulpa de 1 maracuyá)\n100 ml de agua fría y hielo\nHojas de stevia natural o canela al gusto",
                'preparacion' => "1. Licúa la pulpa de lulo (o maracuyá) con agua y cuela las semillas si lo prefieres.\n2. Agrega el yogur griego y hielo y licúa 20 segundos hasta lograr textura cremosa tipo sorbete.\n3. Sirve frío de inmediato.",
                'alergenos' => 'lactosa', 'apto_condiciones' => 'diabetes,hipertension,asma', 'estado' => 1,
            ],
        ];
    }
}
