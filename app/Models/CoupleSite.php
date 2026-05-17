<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CoupleSiteStatus;
use App\Enums\CoupleSiteType;
use App\Models\Concerns\HasEncryptedRouteKey;
use Database\Factories\CoupleSiteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Override;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $plan_id
 * @property int|null $theme_id
 * @property CoupleSiteType $type
 * @property string $title
 * @property array<int, string>|null $people_names
 * @property Carbon|null $main_date
 * @property string|null $message
 * @property string $slug
 * @property CoupleSiteStatus $status
 * @property string|null $public_url
 * @property string|null $music_url
 * @property Carbon|null $published_at
 * @property Carbon|null $expires_at
 * @property-read User $user
 * @property-read Plan|null $plan
 * @property-read Theme|null $theme
 * @property-read Collection<int, CoupleSitePhoto> $photos
 * @property-read CoupleSitePhoto|null $coverPhoto
 */
#[Fillable([
    'user_id',
    'plan_id',
    'theme_id',
    'type',
    'title',
    'people_names',
    'main_date',
    'message',
    'slug',
    'status',
    'public_url',
    'music_url',
    'published_at',
    'expires_at',
])]
final class CoupleSite extends Model
{
    use HasEncryptedRouteKey;

    /** @use HasFactory<CoupleSiteFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Plan, $this>
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * @return BelongsTo<Theme, $this>
     */
    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    /**
     * @return HasMany<CoupleSitePhoto, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(CoupleSitePhoto::class)->orderBy('sort_order');
    }

    /**
     * @return HasOne<CoupleSitePhoto, $this>
     */
    public function coverPhoto(): HasOne
    {
        return $this->hasOne(CoupleSitePhoto::class)->where('is_cover', true)->oldest('sort_order');
    }

    /**
     * @return HasMany<Payment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * @return MorphMany<File, $this>
     */
    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function publicLink(): string
    {
        return $this->public_url ?: url('/p/'.$this->slug);
    }

    public function isPubliclyVisible(): bool
    {
        return $this->status === CoupleSiteStatus::Active
            && ($this->expires_at === null || $this->expires_at->isFuture());
    }

    public function coverImageUrl(): string
    {
        // Procurar em CoupleSitePhoto (tabela legada)
        $cover = $this->coverPhoto ?: $this->photos->first();
        if ($cover instanceof CoupleSitePhoto) {
            return Storage::disk($cover->disk)->temporaryUrl(
                $cover->path,
                now()->addHours(24)
            );
        }

        // Procurar em File (tabela nova polymorphic)
        $backgroundFile = $this->files()
            ->where('file_path', 'like', '%couple-sites/background%')
            ->latest()
            ->first();

        if ($backgroundFile instanceof File) {
            return $backgroundFile->url();
        }

        return 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1400&q=80';
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'type' => CoupleSiteType::class,
            'status' => CoupleSiteStatus::class,
            'people_names' => 'array',
            'main_date' => 'date',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }
}
