<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\CoupleSitePhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Override;

/**
 * @property int $id
 * @property int $couple_site_id
 * @property string $path
 * @property string $disk
 * @property string|null $caption
 * @property int $sort_order
 * @property bool $is_cover
 * @property-read CoupleSite $coupleSite
 */
#[Fillable(['couple_site_id', 'path', 'disk', 'caption', 'sort_order', 'is_cover'])]
final class CoupleSitePhoto extends Model
{
    /** @use HasFactory<CoupleSitePhotoFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<CoupleSite, $this>
     */
    public function coupleSite(): BelongsTo
    {
        return $this->belongsTo(CoupleSite::class);
    }

    public function url(): string
    {
        return Storage::disk($this->disk)->temporaryUrl(
            $this->path,
            now()->addHours(24)
        );
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'is_cover' => 'boolean',
        ];
    }
}
