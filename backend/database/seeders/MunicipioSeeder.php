<?php

namespace Database\Seeders;

use App\Models\Municipio;
use Illuminate\Database\Seeder;

/**
 * PROVISIONAL: solo los 45 municipios de la Región de Murcia, para poder probar
 * el registro. T13 carga el listado oficial de toda España.
 */
class MunicipioSeeder extends Seeder
{
    private const array REGION_DE_MURCIA = [
        'Abanilla', 'Abarán', 'Águilas', 'Albudeite', 'Alcantarilla', 'Aledo',
        'Alguazas', 'Alhama de Murcia', 'Archena', 'Beniel', 'Blanca', 'Bullas',
        'Calasparra', 'Campos del Río', 'Caravaca de la Cruz', 'Cartagena',
        'Cehegín', 'Ceutí', 'Cieza', 'Fortuna', 'Fuente Álamo de Murcia',
        'Jumilla', 'La Unión', 'Las Torres de Cotillas', 'Librilla', 'Lorca',
        'Lorquí', 'Los Alcázares', 'Mazarrón', 'Molina de Segura', 'Moratalla',
        'Mula', 'Murcia', 'Ojós', 'Pliego', 'Puerto Lumbreras', 'Ricote',
        'San Javier', 'San Pedro del Pinatar', 'Santomera', 'Torre-Pacheco',
        'Totana', 'Ulea', 'Villanueva del Río Segura', 'Yecla',
    ];

    public function run(): void
    {
        foreach (self::REGION_DE_MURCIA as $nombre) {
            Municipio::firstOrCreate(['nombre' => $nombre, 'provincia' => 'Murcia']);
        }
    }
}
