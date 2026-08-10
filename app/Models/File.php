<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\FileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Override;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $file_name
 * @property string $file_path
 * @property string|null $mime_type
 * @property int|null $file_size
 * @property string $disk
 * @property string|null $fileable_type
 * @property int|null $fileable_id
 * @property string $collection
 * @property string|null $caption
 * @property int $sort_order
 * @property bool $is_cover
 * @property-read User|null $user
 * @property-read Model|null $fileable
 */
#[Fillable([
    'user_id',
    'file_name',
    'file_path',
    'mime_type',
    'file_size',
    'disk',
    'fileable_type',
    'fileable_id',
    'collection',
    'caption',
    'sort_order',
    'is_cover',
])]
final class File extends Model
{
    /** @use HasFactory<FileFactory> */
    use HasFactory;

    use SoftDeletes;

    public const string COLLECTION_DEFAULT = 'default';

    public const string COLLECTION_GALLERY = 'gallery';

    public const string COLLECTION_BACKGROUND = 'background';

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return MorphTo<Model, $this> */
    public function fileable(): MorphTo
    {
        return $this->morphTo();
    }

    public function url(): string
    {
        $disk = Storage::disk($this->disk);

        if (! $disk->providesTemporaryUrls()) {
            return $disk->url($this->file_path);
        }

        return $disk->temporaryUrl($this->file_path, now()->addHours(24));
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'is_cover' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
