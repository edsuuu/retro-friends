<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

readonly class FileService
{
    public function upload(UploadedFile $file, ?int $userId, Model $fileable, string $path = '', string $disk = 's3'): File
    {
        $directory = $path ? "$path/{$fileable->getKey()}" : $fileable->getKey();

        try {
            // Validar arquivo
            if (!$file->isValid()) {
                throw new \RuntimeException('Arquivo enviado é inválido');
            }

            if ($file->getSize() === 0) {
                throw new \RuntimeException('Arquivo está vazio');
            }

            // Tentar fazer upload
            $filePath = $file->storePublicly($directory, ['disk' => $disk]);

            if (empty($filePath)) {
                throw new \RuntimeException('Falha ao fazer upload: caminho vazio retornado');
            }

            // Validar se arquivo foi realmente salvo
            if (!Storage::disk($disk)->exists($filePath)) {
                throw new \RuntimeException("Arquivo não foi encontrado no disco após upload: {$filePath}");
            }

            return File::query()->create([
                'user_id' => $userId,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'disk' => $disk,
                'fileable_type' => $fileable::class,
                'fileable_id' => $fileable->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao fazer upload de arquivo', [
                'exception' => $e,
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'directory' => $directory,
                'disk' => $disk,
                'fileable_type' => $fileable::class,
                'fileable_id' => $fileable->id,
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }
}
