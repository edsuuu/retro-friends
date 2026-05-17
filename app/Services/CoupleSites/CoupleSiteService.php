<?php

declare(strict_types=1);

namespace App\Services\CoupleSites;

use App\DTOs\CoupleSites\CreateCoupleSiteData;
use App\DTOs\CoupleSites\UpdateCoupleSiteData;
use App\Enums\CoupleSiteStatus;
use App\Models\CoupleSite;
use App\Models\User;
use Illuminate\Support\Str;

final class CoupleSiteService
{
    public function create(User $user, CreateCoupleSiteData $data): CoupleSite
    {
        return CoupleSite::query()->create([
            'user_id' => $user->id,
            'theme_id' => $data->themeId,
            'type' => $data->type,
            'title' => $data->title,
            'people_names' => $this->cleanPeopleNames($data->peopleNames),
            'main_date' => $data->mainDate,
            'message' => $this->cleanMessage($data->message),
            'slug' => $this->uniqueSlug($data->slug ?: $data->title),
            'status' => CoupleSiteStatus::Draft,
            'music_url' => $data->musicUrl,
        ]);
    }

    public function update(CoupleSite $site, UpdateCoupleSiteData $data): CoupleSite
    {
        $attributes = [];

        foreach ([
            'type' => $data->type,
            'title' => $data->title,
            'main_date' => $data->mainDate,
            'message' => $this->cleanMessage($data->message),
            'theme_id' => $data->themeId,
            'music_url' => $data->musicUrl,
        ] as $key => $value) {
            if ($value !== null) {
                $attributes[$key] = $value;
            }
        }

        if ($data->peopleNames !== null) {
            $attributes['people_names'] = $this->cleanPeopleNames($data->peopleNames);
        }

        if ($data->slug !== null && $data->slug !== $site->slug) {
            $attributes['slug'] = $this->uniqueSlug($data->slug, $site);
            $attributes['public_url'] = url('/p/'.$attributes['slug']);
        }

        $site->update($attributes);

        return $site->refresh();
    }

    public function uniqueSlug(string $value, ?CoupleSite $ignore = null): string
    {
        $base = Str::slug($value) ?: 'memoria';
        $slug = $base;
        $count = 2;
        $ignoreKey = $ignore?->getKey();

        while (CoupleSite::query()
            ->where('slug', $slug)
            ->when($ignoreKey !== null, fn ($query) => $query->whereKeyNot($ignoreKey))
            ->exists()
        ) {
            $slug = $base.'-'.$count;
            $count++;
        }

        return $slug;
    }

    /**
     * @param  array<int, string>  $names
     * @return array<int, string>
     */
    private function cleanPeopleNames(array $names): array
    {
        return array_values(array_filter(array_map(
            mb_trim(...),
            $names,
        )));
    }

    private function cleanMessage(?string $message): ?string
    {
        return $message === null ? null : mb_trim($message);
    }
}
