<?php

declare(strict_types=1);

namespace App\Services\Media;

use App\Models\CoupleSite;
use App\Models\CoupleSitePhoto;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use Throwable;

final class CoupleSitePhotoService
{
    /**
     * @throws Throwable
     */
    public function store(CoupleSite $site, UploadedFile $file, int $sortOrder = 0, bool $isCover = false): CoupleSitePhoto
    {
        if ($isCover) {
            $site->photos()->update(['is_cover' => false]);
        }

        $configuredDisk = config('filesystems.default', 'public');
        $disk = is_string($configuredDisk) ? $configuredDisk : 'public';
        $path = $file->store('couple-sites/'.$site->id, ['disk' => $disk]);
        throw_if($path === false, RuntimeException::class, 'Não foi possível salvar a foto enviada.');

        return $site->photos()->create([
            'path' => $path,
            'disk' => $disk,
            'sort_order' => $sortOrder,
            'is_cover' => $isCover,
        ]);
    }
}
