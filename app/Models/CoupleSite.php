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
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Carbon;
use Override;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $plan_id
 * @property CoupleSiteType $type
 * @property string $title
 * @property array<int, string>|null $people_names
 * @property Carbon|null $main_date
 * @property string|null $message
 * @property string $slug
 * @property CoupleSiteStatus $status
 * @property string|null $music_url
 * @property Carbon|null $published_at
 * @property Carbon|null $expires_at
 * @property-read User $user
 * @property-read Plan|null $plan
 * @property-read Collection<int, File> $photos
 * @property-read File|null $coverPhoto
 * @property-read File|null $backgroundImage
 */
#[Fillable([
    'user_id',
    'plan_id',
    'type',
    'title',
    'people_names',
    'main_date',
    'message',
    'slug',
    'status',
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
     * @return MorphMany<File, $this>
     */
    public function photos(): MorphMany
    {
        return $this->files()
            ->where('collection', File::COLLECTION_GALLERY)
            ->orderBy('sort_order');
    }

    /**
     * @return MorphOne<File, $this>
     */
    public function coverPhoto(): MorphOne
    {
        return $this->morphOne(File::class, 'fileable')
            ->where('collection', File::COLLECTION_GALLERY)
            ->where('is_cover', true)
            ->oldest('sort_order');
    }

    /**
     * @return MorphOne<File, $this>
     */
    public function backgroundImage(): MorphOne
    {
        return $this->morphOne(File::class, 'fileable')
            ->where('collection', File::COLLECTION_BACKGROUND)
            ->latestOfMany();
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
        return route('public-sites.show', $this->slug);
    }

    public function isPubliclyVisible(): bool
    {
        return $this->status === CoupleSiteStatus::Active
            && ($this->expires_at === null || $this->expires_at->isFuture());
    }

    public function peopleLabel(): string
    {
        return implode(', ', $this->people_names ?? []) ?: $this->title;
    }

    public function daysSinceMainDate(): int
    {
        if (is_null($this->main_date)) {
            return 0;
        }

        return abs((int) $this->main_date->diffInDays(now()));
    }

    public function yearsSinceMainDate(): int
    {
        if (is_null($this->main_date)) {
            return 0;
        }

        return abs((int) $this->main_date->diffInYears(now()));
    }

    public function monthsSinceMainDate(): int
    {
        if (is_null($this->main_date)) {
            return 0;
        }

        return abs((int) $this->main_date->diffInMonths(now()));
    }

    public function coverImageUrl(): string
    {
        $image = $this->backgroundImage ?: ($this->coverPhoto ?: $this->photos->first());

        if ($image instanceof File) {
            return $image->url();
        }

        return $this->type->fallbackImage();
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
