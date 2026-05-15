<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ThemeCategory;
use Database\Factories\ThemeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

/**
 * @property int $id
 * @property string $name
 * @property ThemeCategory $category
 * @property string $layout_key
 * @property string|null $preview_image
 * @property array<string, mixed>|null $tokens
 * @property bool $is_active
 * @property-read Collection<int, CoupleSite> $coupleSites
 */
#[Fillable(['name', 'category', 'layout_key', 'preview_image', 'tokens', 'is_active'])]
final class Theme extends Model
{
    /** @use HasFactory<ThemeFactory> */
    use HasFactory;

    /**
     * @return HasMany<CoupleSite, $this>
     */
    public function coupleSites(): HasMany
    {
        return $this->hasMany(CoupleSite::class);
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'category' => ThemeCategory::class,
            'tokens' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
