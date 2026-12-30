<?php

namespace Database\Seeders;

use App\Models\InvasiveSpecies;
use Illuminate\Database\Seeder;

/**
 * Las 48 plantas del Catálogo español de especies exóticas invasoras (RD 630/2013)
 * prohibidas en la Península, según la tabla del Ministerio (MITECO) del 12/11/2026.
 * Un nombre sin especie es el género entero.
 *
 * Las 26 que solo se prohíben en Canarias o Baleares no se cargan, porque algunas
 * son autóctonas aquí (el madroño, el tojo). Cómo añadirlas por región está en
 * docs/modelo_er_raizsocial.md, apartado 9.
 */
class InvasiveSpeciesSeeder extends Seeder
{
    /** @var array<string, array{common: list<string>, synonyms?: list<string>, exceptions?: list<string>}> */
    private const array FLORA = [
        'Acacia dealbata' => ['common' => ['Mimosa', 'acacia', 'acacia francesa']],
        'Acacia melanoxylon' => ['common' => ['Acacia negra']],
        'Agave americana' => ['common' => ['Pitera común']],
        'Ailanthus altissima' => ['common' => ['Ailanto', 'árbol del cielo', 'zumaque falso']],
        'Alternanthera philoxeroides' => ['common' => ['Lagunilla', 'hierba del lagarto', 'huiro verde']],
        'Ambrosia artemisiifolia' => ['common' => ['Ambrosia']],
        'Araujia sericifera' => ['common' => ['Planta cruel', 'miraguano']],
        'Asparagus asparagoides' => ['common' => ['Esparraguera africana']],
        'Axonopus fissifolius' => ['common' => ['Gramalote']],
        'Azolla' => ['common' => []],
        'Baccharis halimifolia' => ['common' => ['Bácaris', 'chilca', 'chilca de hoja de orzaga', 'carqueja']],
        'Buddleja davidii' => ['common' => ['Budleya', 'baileya', 'arbusto de las mariposas']],
        'Cabomba caroliniana' => ['common' => ['Ortiga acuática']],
        'Carpobrotus acinaciformis' => ['common' => ['Hierba del cuchillo', 'uña de gato', 'uña de león']],
        'Carpobrotus edulis' => ['common' => ['Hierba del cuchillo', 'uña de gato', 'uña de león']],
        'Cenchrus setaceus' => ['common' => ['Plumero', 'rabogato', 'pasto de elefante'], 'synonyms' => ['Pennisetum setaceum', 'Pennisetum setaceus']],
        'Cortaderia' => ['common' => ['Hierba de la pampa', 'carrizo de la pampa']],
        'Crassula helmsii' => ['common' => []],
        'Cylindropuntia' => ['common' => [], 'synonyms' => ['Austrocylindropuntia']],
        'Egeria densa' => ['common' => ['Broza del Brasil', 'Egeria'], 'synonyms' => ['Elodea densa']],
        'Elodea canadensis' => ['common' => ['Broza del Canadá', 'peste de agua']],
        'Elodea nuttallii' => ['common' => ['Broza del Canadá', 'peste de agua']],
        'Fallopia baldschuanica' => ['common' => ['Viña del Tíbet'], 'synonyms' => ['Reynoutria baldschuanica']],
        'Hedychium gardnerianum' => ['common' => ['Jengibre blanco']],
        'Helianthus tuberosus' => ['common' => ['Pataca', 'tupinambo']],
        'Heracleum mantegazzianum' => ['common' => ['Perejil gigante']],
        'Hydrocharis' => ['common' => ['Cuchara', 'trébol de agua', 'lenteja de agua'], 'exceptions' => ['Hydrocharis morsus-ranae']],
        'Hydrocotyle ranunculoides' => ['common' => ['Redondita de agua']],
        'Ludwigia' => ['common' => ['Duraznillo de agua'], 'exceptions' => ['Ludwigia palustris']],
        'Myoporum laetum' => ['common' => ['Mioporo', 'siempreverde', 'gandul']],
        'Myriophyllum aquaticum' => ['common' => []],
        'Nymphaea mexicana' => ['common' => ['Lirio amarillo']],
        'Opuntia dillenii' => ['common' => ['Tunera india']],
        'Opuntia maxima' => ['common' => ['Tunera común']],
        'Opuntia stricta' => ['common' => ['Chumbera']],
        'Oxalis pes-caprae' => ['common' => ['Agrio', 'agrios', 'vinagrera', 'vinagreras']],
        'Paspalum notatum' => ['common' => ['Alpargata', 'cambute', 'cañamazo', 'grama dulce', 'gramilla blanca', 'hierba de Bahia', 'pasto Bahia', 'pasto horqueta']],
        'Paspalum vaginatum' => ['common' => []],
        'Pistia stratiotes' => ['common' => ['Lechuga de agua']],
        'Pontederia crassipes' => ['common' => ['Jacinto de agua', 'camalote'], 'synonyms' => ['Eichhornia crassipes']],
        'Reynoutria japonica' => ['common' => ['Hierba nudosa japonesa'], 'synonyms' => ['Fallopia japonica']],
        'Salvinia' => ['common' => []],
        'Senecio inaequidens' => ['common' => ['Senecio del Cabo']],
        'Spartina alterniflora' => ['common' => ['Borraza']],
        'Spartina densiflora' => ['common' => ['Espartillo']],
        'Spartina patens' => ['common' => []],
        'Stenotaphrum secundatum' => ['common' => ['Hierba de San Agustín', 'falso-kikuyu', 'grama americana', 'grama de costa', 'grama San Augustín', 'gramón', 'lastón', 'pasto San Agustín']],
        'Tradescantia fluminensis' => ['common' => ['Amor de hombre', 'oreja de gato']],
    ];

    public function run(): void
    {
        foreach (self::FLORA as $name => $data) {
            InvasiveSpecies::updateOrCreate(['scientific_name' => $name], [
                'synonyms' => $data['synonyms'] ?? [],
                'common_names' => $data['common'],
                'exceptions' => $data['exceptions'] ?? [],
            ]);
        }
    }
}
