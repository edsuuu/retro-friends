<?php

declare(strict_types=1);

namespace App\Filament\Resources\Themes;

use App\Enums\ThemeCategory;
use App\Filament\Resources\Themes\Pages\ManageThemes;
use App\Models\Theme;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

final class ThemeResource extends Resource
{
    protected static ?string $model = Theme::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static ?string $navigationLabel = 'Temas';

    protected static ?string $modelLabel = 'tema';

    protected static ?string $pluralModelLabel = 'temas';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nome')->required()->maxLength(120),
            Select::make('category')->label('Categoria')->options(self::enumOptions(ThemeCategory::cases()))->required(),
            TextInput::make('layout_key')->label('Layout key')->required()->maxLength(80),
            TextInput::make('preview_image')->label('URL do preview')->url()->maxLength(255),
            FileUpload::make('preview_upload')->label('Upload de preview')->image()->dehydrated(false),
            KeyValue::make('tokens')->label('Tokens visuais'),
            Toggle::make('is_active')->label('Ativo')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('preview_image')->label('Preview')->square(),
                TextColumn::make('name')->label('Nome')->searchable()->sortable(),
                TextColumn::make('category')->label('Categoria')->formatStateUsing(fn (ThemeCategory $state): string => $state->label()),
                TextColumn::make('layout_key')->label('Layout'),
                IconColumn::make('is_active')->label('Ativo')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageThemes::route('/'),
        ];
    }

    /**
     * @param  array<int, BackedEnum>  $cases
     * @return array<string, string>
     */
    private static function enumOptions(array $cases): array
    {
        $options = [];

        foreach ($cases as $case) {
            $label = method_exists($case, 'label') ? $case->label() : (string) $case->value;
            $options[(string) $case->value] = is_string($label) ? $label : (string) $case->value;
        }

        return $options;
    }
}
