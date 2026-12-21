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
                    `estado` TINYINT(1) NOT NULL DEFAULT 1,
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ");

            $count = (int) $db->table('recetas_catalogo')->countAllResults();
            if ($count === 0) {
                $db->table('recetas_catalogo')->insertBatch($this->recetasIniciales());
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error asegurando recetas_catalogo: ' . $e->getMessage());
        }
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
                'preparacion' => "1. Arma el bowl con base de arroz y frijoles calientes.\n2. Coloca encima el pollo en tiras, pico de gallo y aguacate.",
                'alergenos' => '', 'apto_condiciones' => 'hipertension,asma', 'estado' => 1,
            ],
        ];
    }
}
