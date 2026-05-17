<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\File;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

final readonly class FileService
{
    public function upload(UploadedFile $file, ?int $userId, Model $fileable, string $path = '', string $disk = 's3'): File
    {
        /** @var int|string $rawKey */
        $rawKey = $fileable->getKey();
        $key = (string) $rawKey;
        $directory = $path !== '' && $path !== '0' ? sprintf('%s/%s', $path, $key) : $key;

        try {
            // Validar arquivo
            throw_unless($file->isValid(), RuntimeException::class, 'Arquivo enviado é inválido');

            throw_if($file->getSize() === 0, RuntimeException::class, 'Arquivo está vazio');

            // Tentar fazer upload
            $filePath = $file->storePublicly($directory, ['disk' => $disk]);

            throw_if(empty($filePath), RuntimeException::class, 'Falha ao fazer upload: caminho vazio retornado');

            // Validar se arquivo foi realmente salvo
            throw_unless(Storage::disk($disk)->exists($filePath), RuntimeException::class, 'Arquivo não foi encontrado no disco após upload: '.$filePath);

            return File::query()->create([
                'user_id' => $userId,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'disk' => $disk,
                'fileable_type' => $fileable::class,
                'fileable_id' => $fileable->getKey(),
            ]);
        } catch (Exception $exception) {
            Log::error('Erro ao fazer upload de arquivo', [
                'exception' => $exception,
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'directory' => $directory,
                'disk' => $disk,
                'fileable_type' => $fileable::class,
                'fileable_id' => $fileable->getKey(),
                'trace' => $exception->getTraceAsString(),
            ]);

            throw $exception;
        }
    }
}
