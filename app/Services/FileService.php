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
use Throwable;

final readonly class FileService
{
    public function upload(UploadedFile $file, ?int $userId, Model $fileable, string $path = '', ?string $disk = null): File
    {
        $configurado = config('filesystems.default', 'public');
        $disk ??= is_string($configurado) ? $configurado : 'public';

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

            // A checagem é só uma confirmação: em disco que nega HEAD (S3 sem permissão) ela
            // falha sozinha, e derrubar o upload por causa disso seria pior que seguir.
            try {
                throw_unless(Storage::disk($disk)->exists($filePath), RuntimeException::class, 'Arquivo não foi encontrado no disco após upload: '.$filePath);
            } catch (Throwable $throwable) {
                Log::channel('daily')->warning('[WARN] não foi possível confirmar o arquivo no disco', [
                    'exception' => $throwable,
                    'message' => $throwable->getMessage(),
                    'disk' => $disk,
                    'path' => $filePath,
                ]);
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
            ]);
        } catch (Exception $exception) {
            Log::channel('daily')->error('[ERRO] falha ao fazer upload do arquivo', [
                'exception' => $exception,
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'directory' => $directory,
                'disk' => $disk,
                'fileable_type' => $fileable::class,
                'fileable_id' => $fileable->getKey(),
            ]);

            throw $exception;
        }
    }
}
