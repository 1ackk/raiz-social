<?php

namespace Database\Seeders;

use App\Enums\ListingFormat;
use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\Municipality;
use App\Models\Plant;
use App\Models\PlantType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Datos de demostración: usuarios, «Mi jardín» y listings, con fotos reales.
 *
 * Solo para desarrollo y para la demo: las cuentas usan una contraseña pública.
 * Autores y licencias de las fotos, en database/data/ATRIBUCIONES.md.
 */
class DemoSeeder extends Seeder
{
    /** @var array<string, array{name: string, municipality: string, role?: string}> */
    private const array USERS = [
        'lucia' => ['name' => 'Lucía Martínez', 'municipality' => 'Murcia'],
        'pablo' => ['name' => 'Pablo Ruiz', 'municipality' => 'Molina de Segura'],
        'carmen' => ['name' => 'Carmen Navarro', 'municipality' => 'Cartagena'],
        'diego' => ['name' => 'Diego Herrera', 'municipality' => 'Madrid'],
        'marta' => ['name' => 'Marta Soler', 'municipality' => 'València'],
        'andrea' => ['name' => 'Andrea Vidal', 'municipality' => 'Sevilla', 'role' => 'moderator'],
    ];

    /**
     * Plantas de «Mi jardín»: dueño, nombre, especie y foto.
     *
     * @var list<array{string, string, string, string}>
     */
    private const array PLANTS = [
        ['lucia', 'Monsi', 'Monstera deliciosa', 'monstera'],
        ['lucia', 'La del salón', 'Epipremnum aureum', 'epipremnum'],
        ['pablo', 'Menta de la cocina', 'Mentha spicata', 'mentha'],
        ['pablo', 'Girasol de la terraza', 'Helianthus annuus', 'helianthus'],
        ['carmen', 'Rosita', 'Echeveria elegans', 'echeveria'],
        ['carmen', 'Lavanda del balcón', 'Lavandula angustifolia', 'lavandula'],
        ['diego', 'Geranio de la abuela', 'Pelargonium hortorum', 'pelargonium'],
        ['diego', 'Poto colgante', 'Epipremnum aureum', 'epipremnum'],
        ['marta', 'Hortensia azul', 'Hydrangea macrophylla', 'hydrangea'],
        ['marta', 'Cazamoscas', 'Drosera capensis', 'drosera'],
    ];

    /**
     * Listings, del más reciente al más antiguo: se publican con dos días de diferencia.
     *
     * Dueño, tipo de planta, especie, foto, ofrece o busca, formato y descripción.
     *
     * @var list<array{string, string, string, string, ListingType, ListingFormat, string}>
     */
    private const array LISTINGS = [
        ['lucia', 'Plantas de hoja', 'Monstera deliciosa', 'monstera', ListingType::Offer, ListingFormat::Cutting, 'Esqueje con dos hojas y raíces de unos 5 cm, enraizado en agua. Lo entrego en Murcia capital.'],
        ['pablo', 'Aromáticas', 'Mentha spicata', 'mentha', ListingType::Offer, ListingFormat::Plant, 'Hierbabuena en maceta de 12 cm. Crece mucho y tengo de sobra.'],
        ['carmen', 'Cactus y suculentas', 'Echeveria elegans', 'echeveria', ListingType::Offer, ListingFormat::Cutting, 'Hijuelos de mi echeveria, ya con raíz. Necesitan mucha luz y poco riego.'],
        ['marta', 'Huerto y frutales', 'Fragaria vesca', 'fragaria', ListingType::Wanted, ListingFormat::Plant, 'Busco un par de plantas de fresa para el balcón. Puedo cambiarlas por esquejes de hortensia.'],
        ['diego', 'Plantas de flor', 'Pelargonium hortorum', 'pelargonium', ListingType::Offer, ListingFormat::Cutting, 'Esquejes de geranio rosa. Agarran muy bien en tierra, sin hormonas.'],
        ['lucia', 'Cactus y suculentas', 'Sedum morganianum', 'sedum', ListingType::Wanted, ListingFormat::Cutting, 'Busco unos tallos de cola de burro para empezar una maceta colgante.'],
        ['marta', 'Árboles y arbustos', 'Hydrangea macrophylla', 'hydrangea', ListingType::Offer, ListingFormat::Cutting, 'Esquejes de hortensia azul. En tierra ácida mantiene el color.'],
        ['pablo', 'Huerto y frutales', 'Solanum lycopersicum', 'solanum', ListingType::Offer, ListingFormat::Seed, 'Semillas de tomate de mi huerto, de la última cosecha. Van unas 20 por sobre.'],
        ['carmen', 'Aromáticas', 'Lavandula angustifolia', 'lavandula', ListingType::Offer, ListingFormat::Cutting, 'Esquejes de lavanda con unas semanas en sustrato. Aguanta bien el sol.'],
        ['diego', 'Acuáticas', 'Nelumbo nucifera', 'nelumbo', ListingType::Wanted, ListingFormat::Seed, 'Busco semillas de loto para un estanque pequeño.'],
        ['marta', 'Otras', 'Drosera capensis', 'drosera', ListingType::Offer, ListingFormat::Seed, 'Semillas de drosera, una planta carnívora fácil para empezar. Riego con agua destilada.'],
        ['lucia', 'Acuáticas', 'Cyperus alternifolius', 'cyperus', ListingType::Offer, ListingFormat::Cutting, 'Paragüitas para estanque o maceta con plato de agua. Se reproduce solo con poner la cabeza en agua.'],
        ['pablo', 'Plantas de flor', 'Helianthus annuus', 'helianthus', ListingType::Offer, ListingFormat::Seed, 'Semillas de girasol recogidas en verano. Se siembran a partir de abril.'],
        ['carmen', 'Árboles y arbustos', 'Hibiscus rosa-sinensis', 'hibiscus', ListingType::Wanted, ListingFormat::Cutting, 'Busco un esqueje de hibisco rojo. Me da igual el tamaño.'],
        ['pablo', 'Otras', 'Tillandsia usneoides', 'tillandsia', ListingType::Wanted, ListingFormat::Plant, 'Busco un manojo de clavel del aire para colgarlo en el baño.'],
        ['diego', 'Plantas de hoja', 'Epipremnum aureum', 'epipremnum', ListingType::Offer, ListingFormat::Cutting, 'Esquejes de poto con raíz. Aguanta casi todo.'],
    ];

    public function run(): void
    {
        $this->call(DatabaseSeeder::class);

        // Si ya están cargados, no hace nada: así se puede repetir sin duplicarlos
        if (User::where('email', 'lucia@example.com')->exists()) {
            return;
        }

        DB::transaction(function () {
            $users = [];

            foreach (self::USERS as $key => $data) {
                $users[$key] = User::factory()->create([
                    'name' => $data['name'],
                    'email' => "{$key}@example.com",
                    'municipality_id' => Municipality::where('name', $data['municipality'])->firstOrFail()->id,
                    'role' => $data['role'] ?? 'user',
                ]);
            }

            foreach (self::PLANTS as [$owner, $name, $species, $photo]) {
                Plant::factory()->for($users[$owner])->create([
                    'name' => $name,
                    'species' => $species,
                    'photo' => $this->photo($photo, "plants/demo-{$owner}-{$photo}.webp"),
                ]);
            }

            foreach (self::LISTINGS as $i => [$owner, $plantType, $species, $photo, $type, $format, $description]) {
                $listing = Listing::factory()->for($users[$owner])->create([
                    'plant_type_id' => PlantType::where('name', $plantType)->firstOrFail()->id,
                    'species' => $species,
                    'type' => $type,
                    'format' => $format,
                    'description' => $description,
                    // El más antiguo ya no está disponible
                    'status' => $i === array_key_last(self::LISTINGS) ? ListingStatus::Withdrawn : ListingStatus::Active,
                    'created_at' => now()->subDays($i * 2),
                ]);

                ListingPhoto::factory()->create([
                    'listing_id' => $listing->id,
                    'path' => $this->photo($photo, "listings/demo-{$photo}.webp"),
                ]);
            }
        });
    }

    /**
     * Copia una foto a la carpeta pública y devuelve su ruta.
     */
    private function photo(string $name, string $path): string
    {
        Storage::disk('public')->put($path, File::get(database_path("data/demo/{$name}.webp")));

        return $path;
    }
}
