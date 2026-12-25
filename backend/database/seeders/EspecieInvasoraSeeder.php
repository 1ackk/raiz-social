<?php

namespace Database\Seeders;

use App\Models\EspecieInvasora;
use Illuminate\Database\Seeder;

/**
 * PROVISIONAL: la flora del catálogo (RD 630/2013) que se aplica en la Península,
 * según la lista del Ministerio (MITECO). Un nombre sin especie es el género entero.
 *
 * Faltan las especies que solo se prohíben en Canarias o Baleares, porque algunas
 * son autóctonas aquí (el madroño, el tojo) y hay que mirar el municipio. T13 la
 * revisa con el BOE y la completa.
 */
class EspecieInvasoraSeeder extends Seeder
{
    /** @var array<string, array{comunes: list<string>, sinonimos?: list<string>, excepciones?: list<string>}> */
    private const array FLORA = [
        'Acacia dealbata' => ['comunes' => ['Mimosa', 'acacia', 'acacia francesa']],
        'Acacia melanoxylon' => ['comunes' => ['Acacia negra']],
        'Agave americana' => ['comunes' => ['Pitera común']],
        'Ailanthus altissima' => ['comunes' => ['Ailanto', 'árbol del cielo', 'zumaque falso']],
        'Alternanthera philoxeroides' => ['comunes' => ['Lagunilla', 'hierba del lagarto', 'huiro verde']],
        'Ambrosia artemisiifolia' => ['comunes' => ['Ambrosia']],
        'Araujia sericifera' => ['comunes' => ['Planta cruel', 'miraguano']],
        'Asparagus asparagoides' => ['comunes' => ['Esparraguera africana']],
        'Axonopus fissifolius' => ['comunes' => ['Gramalote']],
        'Azolla' => ['comunes' => []],
        'Baccharis halimifolia' => ['comunes' => ['Bácaris', 'chilca', 'chilca de hoja de orzaga', 'carqueja']],
        'Buddleja davidii' => ['comunes' => ['Budleya', 'baileya', 'arbusto de las mariposas']],
        'Cabomba caroliniana' => ['comunes' => ['Ortiga acuática']],
        'Carpobrotus acinaciformis' => ['comunes' => ['Hierba del cuchillo', 'uña de gato', 'uña de león']],
        'Carpobrotus edulis' => ['comunes' => ['Hierba del cuchillo', 'uña de gato', 'uña de león']],
        'Cenchrus setaceus' => ['comunes' => ['Plumero', 'rabogato', 'pasto de elefante'], 'sinonimos' => ['Pennisetum setaceum', 'Pennisetum setaceus']],
        'Cortaderia' => ['comunes' => ['Hierba de la pampa', 'carrizo de la pampa']],
        'Crassula helmsii' => ['comunes' => []],
        'Cylindropuntia' => ['comunes' => [], 'sinonimos' => ['Austrocylindropuntia']],
        'Egeria densa' => ['comunes' => ['Elodea densa']],
        'Elodea canadensis' => ['comunes' => ['Broza del Canadá', 'peste de agua']],
        'Elodea nuttallii' => ['comunes' => ['Broza del Canadá', 'peste de agua']],
        'Fallopia baldschuanica' => ['comunes' => ['Viña del Tíbet'], 'sinonimos' => ['Reynoutria baldschuanica']],
        'Hedychium gardnerianum' => ['comunes' => ['Jengibre blanco']],
        'Helianthus tuberosus' => ['comunes' => ['Pataca', 'tupinabo']],
        'Heracleum mantegazzianum' => ['comunes' => ['Perejil gigante']],
        'Hydrocharis' => ['comunes' => ['Cuchara', 'trébol de agua', 'lenteja de agua'], 'excepciones' => ['Hydrocharis morsus-ranae']],
        'Hydrocotyle ranunculoides' => ['comunes' => ['Redondita de agua']],
        'Ludwigia' => ['comunes' => ['Duraznillo de agua'], 'excepciones' => ['Ludwigia palustris']],
        'Myoporum laetum' => ['comunes' => ['Mioporo', 'siempreverde', 'gandul']],
        'Myriophyllum aquaticum' => ['comunes' => []],
        'Nymphaea mexicana' => ['comunes' => ['Lirio amarillo']],
        'Opuntia dillenii' => ['comunes' => ['Tunera india']],
        'Opuntia maxima' => ['comunes' => ['Tunera común']],
        'Opuntia stricta' => ['comunes' => ['Chumbera']],
        'Oxalis pes-caprae' => ['comunes' => ['Agrio', 'agrios', 'vinagrera', 'vinagreras']],
        'Paspalum notatum' => ['comunes' => ['Alpargata', 'cambute', 'cañamazo', 'grama dulce', 'gramilla blanca', 'hierba de Bahia', 'pasto Bahia', 'pasto horqueta']],
        'Paspalum vaginatum' => ['comunes' => []],
        'Pistia stratiotes' => ['comunes' => ['Lechuga de agua']],
        'Pontederia crassipes' => ['comunes' => ['Jacinto de agua', 'camalote'], 'sinonimos' => ['Eichhornia crassipes']],
        'Reynoutria japonica' => ['comunes' => ['Hierba nudosa japonesa'], 'sinonimos' => ['Fallopia japonica']],
        'Salvinia' => ['comunes' => []],
        'Senecio inaequidens' => ['comunes' => ['Senecio del Cabo']],
        'Spartina alterniflora' => ['comunes' => ['Borraza']],
        'Spartina densiflora' => ['comunes' => ['Espartillo']],
        'Spartina patens' => ['comunes' => []],
        'Stenotaphrum secundatum' => ['comunes' => ['Hierba de San Agustín', 'falso-kikuyu', 'grama americana', 'grama de costa', 'grama San Augustín', 'gramón', 'lastón', 'pasto San Agustín']],
        'Tradescantia fluminensis' => ['comunes' => ['Amor de hombre', 'oreja de gato']],
    ];

    public function run(): void
    {
        foreach (self::FLORA as $nombre => $datos) {
            EspecieInvasora::updateOrCreate(['nombre_cientifico' => $nombre], [
                'sinonimos' => $datos['sinonimos'] ?? [],
                'nombres_comunes' => $datos['comunes'],
                'excepciones' => $datos['excepciones'] ?? [],
            ]);
        }
    }
}
