<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\File;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<File>
 */
final class FileFactory extends Factory
{
    protected $model = File::class;

    public function definition(): array
    {
        return [
            'file_name' => $this->faker->word().'.jpg',
            'file_path' => 'uploads/'.$this->faker->uuid().'.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => $this->faker->numberBetween(1024, 5242880),
            'disk' => 's3',
            'collection' => File::COLLECTION_DEFAULT,
            'sort_order' => 0,
            'is_cover' => false,
        ];
    }

    public function gallery(int $sortOrder = 0, bool $isCover = false): self
    {
        return $this->state([
            'collection' => File::COLLECTION_GALLERY,
            'sort_order' => $sortOrder,
            'is_cover' => $isCover,
        ]);
    }
}
