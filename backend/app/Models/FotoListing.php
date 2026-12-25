<?php

namespace App\Models;

use Database\Factories\FotoListingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int $listing_id
 * @property string $ruta
 */
#[Fillable(['ruta'])]
class FotoListing extends Model
{
    /** @use HasFactory<FotoListingFactory> */
    use HasFactory;

    protected $table = 'fotos_listing';

    public function url(): string
    {
        return Storage::disk('public')->url($this->ruta);
    }
}
