<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

final readonly class FileService
{
    /**
     * @throws Throwable
     */
    public function upload(
        UploadedFile $file,
        ?int $userId,
        Model $fileable,
        string $collection = File::COLLECTION_DEFAULT,
        int $sortOrder = 0,
        bool $isCover = false,
    ): File {
        throw_if(! $file->isValid() || $file->getSize() === 0, RuntimeException::class, 'Arquivo enviado é inválido ou está vazio.');

        /** @var int|string $rawKey */
        $rawKey = $fileable->getKey();
        $directory = $collection.'/'.$rawKey;
        $disk = $this->disk();

        try {
            $filePath = $file->store($directory, ['disk' => $disk]);

            throw_if($filePath === false, RuntimeException::class, 'Falha ao enviar o arquivo para o disco.');
            throw_unless(Storage::disk($disk)->exists($filePath), RuntimeException::class, 'Arquivo não encontrado no disco após o envio.');

            if ($isCover) {
                $fileable->morphMany(File::class, 'fileable')
                    ->where('collection', $collection)
                    ->update(['is_cover' => false]);
            }

            return File::query()->create([
                'user_id' => $userId,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'disk' => $disk,
                'fileable_type' => $fileable::class,
                'fileable_id' => $fileable->getKey(),
                'collection' => $collection,
                'sort_order' => $sortOrder,
                'is_cover' => $isCover,
            ]);
        } catch (Throwable $throwable) {
            Log::channel('daily')->error('[ERRO] falha ao enviar arquivo', [
                'exception' => $throwable,
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'file_name' => $file->getClientOriginalName(),
                'collection' => $collection,
                'disk' => $disk,
                'fileable_type' => $fileable::class,
                'fileable_id' => $fileable->getKey(),
            ]);

            throw $throwable;
        }
    }

    private function disk(): string
    {
        $configured = config('filesystems.default');

        return is_string($configured) ? $configured : 'public';
    }
}
