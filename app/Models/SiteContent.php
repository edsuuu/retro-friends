<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\SiteContentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Override;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Throwable;

/**
 * Texto do site trocado no painel. Só guarda o que difere do padrão de config/site_content.php.
 *
 * @property int $id
 * @property string $key
 * @property mixed $value
 */
#[Fillable(['key', 'value'])]
final class SiteContent extends Model implements AuditableContract
{
    use Auditable;

    /** @use HasFactory<SiteContentFactory> */
    use HasFactory;

    private const string CACHE_KEY = 'site_content';

    /**
     * Valor salvo ou, na falta dele, o padrão. Aceita campo ("landing.hero.title") e grupo ("landing").
     */
    public static function value(string $key): mixed
    {
        /** @var array<string, mixed> $saved */
        $saved = Cache::memo()->rememberForever(self::CACHE_KEY, fn (): array => self::query()->get()->pluck('value', 'key')->all());

        $content = config()->array('site_content');

        foreach ($saved as $savedKey => $value) {
            Arr::set($content, $savedKey, $value);
        }

        return data_get($content, $key);
    }

    /**
     * Campo em branco ou igual ao padrão não ocupa linha: ele segue o config, inclusive quando o
     * texto do config mudar.
     *
     * @param  array<string, mixed>  $content
     *
     * @throws Throwable
     */
    public static function store(array $content): void
    {
        DB::transaction(function () use ($content): void {
            $saved = self::query()->get()->keyBy('key');

            foreach (self::fields(config()->array('site_content')) as $key => $default) {
                $value = data_get($content, $key);

                if (blank($value) || $value === $default) {
                    $saved->get($key)?->delete();

                    continue;
                }

                self::query()->updateOrCreate(['key' => $key], ['value' => $value]);
            }
        });
    }

    #[Override]
    protected static function booted(): void
    {
        $forget = fn () => DB::afterCommit(fn () => Cache::memo()->forget(self::CACHE_KEY));

        self::saved($forget);
        self::deleted($forget);
    }

    /**
     * Um campo por linha da tabela. Lista (passos, perguntas, links) é um campo só.
     *
     * @param  array<array-key, mixed>  $tree
     * @return array<string, mixed>
     */
    private static function fields(array $tree, string $prefix = ''): array
    {
        $fields = [];

        foreach ($tree as $key => $value) {
            if (is_array($value) && ! array_is_list($value)) {
                $fields += self::fields($value, $prefix.$key.'.');

                continue;
            }

            $fields[$prefix.$key] = $value;
        }

        return $fields;
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return ['value' => 'json'];
    }
}
