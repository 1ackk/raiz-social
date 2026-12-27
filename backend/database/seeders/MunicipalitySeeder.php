<?php

namespace Database\Seeders;

use App\Models\Municipality;
use Illuminate\Database\Seeder;

/**
 * PROVISIONAL: solo los 45 municipios de la Región de Murcia, para poder probar
 * el registro. T13 carga el listado oficial de toda España.
 */
class MunicipalitySeeder extends Seeder
{
    private const array REGION_OF_MURCIA = [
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
        foreach (self::REGION_OF_MURCIA as $name) {
            Municipality::firstOrCreate(['name' => $name, 'province' => 'Murcia']);
        }
    }
}
