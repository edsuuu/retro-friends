<?php

declare(strict_types=1);

namespace App\Services\CoupleSites;

use App\Enums\CoupleSiteStatus;
use App\Enums\CoupleSiteType;
use App\Models\CoupleSite;
use App\Models\User;
use App\Services\CoupleSites\DTO\CreateCoupleSiteData;
use App\Services\CoupleSites\DTO\UpdateCoupleSiteData;
use Illuminate\Support\Str;

final class CoupleSiteService
{
    public function create(User $user, CreateCoupleSiteData $data): CoupleSite
    {
        return CoupleSite::query()->create([
            'user_id' => $user->id,
            'type' => $data->type,
            'title' => $data->title,
            'people_names' => $this->cleanPeopleNames($data->peopleNames),
            'main_date' => $data->mainDate,
            'message' => $this->cleanMessage($data->message),
            'slug' => $this->uniqueSlug($user, $data->slug ?: $data->title),
            'status' => CoupleSiteStatus::Draft,
            'music_url' => $data->musicUrl,
            'content' => $data->content,
        ]);
    }

    public function update(CoupleSite $site, UpdateCoupleSiteData $data): CoupleSite
    {
        $attributes = array_filter([
            'type' => $data->type,
            'title' => $data->title,
        ], static fn (CoupleSiteType|string|null $value): bool => ! is_null($value));

        // O editor manda os três sempre: vazio quer dizer que o cliente apagou.
        $attributes['main_date'] = $data->mainDate;
        $attributes['message'] = $this->cleanMessage($data->message);
        $attributes['music_url'] = $data->musicUrl;

        if (! is_null($data->content)) {
            $attributes['content'] = $data->content;
        }

        if (! is_null($data->peopleNames)) {
            $attributes['people_names'] = $this->cleanPeopleNames($data->peopleNames);
        }

        if (! is_null($data->slug) && $data->slug !== $site->slug) {
            $attributes['slug'] = $this->uniqueSlug($site->user, $data->slug, $site);
            $attributes['public_url'] = CoupleSite::publicUrlFor($site->user_id, $attributes['slug']);
        }

        $site->update($attributes);

        return $site->refresh();
    }

    /**
     * Troca só o endereço, sem passar pelo DTO inteiro do editor — o checkout mexe nisso e
     * mais nada. O public_url acompanha, senão o link salvo aponta para o slug antigo.
     */
    public function updateSlug(CoupleSite $site, string $slug): CoupleSite
    {
        $updated = $this->uniqueSlug($site->user, $slug, $site);

        if ($updated !== $site->slug) {
            $site->update([
                'slug' => $updated,
                'public_url' => CoupleSite::publicUrlFor($site->user_id, $updated),
            ]);
        }

        return $site->refresh();
    }

    /**
     * A colisão é só dentro do mesmo dono: o id dele já abre a URL, então o sufixo numérico
     * resolve apenas duas páginas do mesmo usuário com o mesmo nome.
     */
    public function uniqueSlug(User $user, string $value, ?CoupleSite $ignore = null): string
    {
        $base = $this->normalizeSlug($value);
        $slug = $base;
        $count = 2;
        $ignoreKey = $ignore?->getKey();

        while (CoupleSite::query()
            ->where('user_id', $user->id)
            ->where('slug', $slug)
            ->unless(is_null($ignoreKey), fn ($query) => $query->whereKeyNot($ignoreKey))
            ->exists()
        ) {
            $slug = $base.'-'.$count;
            $count++;
        }

        return $slug;
    }

    /**
     * O endereço que o usuário pediu, sem o desempate numérico.
     */
    public function normalizeSlug(string $value): string
    {
        return Str::slug($value) ?: 'memoria';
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
        return is_null($message) ? null : mb_trim($message);
    }
}
