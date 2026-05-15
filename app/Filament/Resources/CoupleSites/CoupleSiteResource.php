<?php

declare(strict_types=1);

namespace App\Filament\Resources\CoupleSites;

use App\Enums\CoupleSiteStatus;
use App\Enums\CoupleSiteType;
use App\Filament\Resources\CoupleSites\Pages\ManageCoupleSites;
use App\Models\CoupleSite;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

final class CoupleSiteResource extends Resource
{
    protected static ?string $model = CoupleSite::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $navigationLabel = 'Páginas';

    protected static ?string $modelLabel = 'página';

    protected static ?string $pluralModelLabel = 'páginas';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('user_id')->label('Dono')->relationship('user', 'email')->required()->searchable(),
            Select::make('plan_id')->label('Plano')->relationship('plan', 'name')->searchable(),
            Select::make('theme_id')->label('Tema')->relationship('theme', 'name')->searchable(),
            Select::make('type')->label('Tipo')->options(self::enumOptions(CoupleSiteType::cases()))->required(),
            Select::make('status')->label('Status')->options(self::enumOptions(CoupleSiteStatus::cases()))->required(),
            TextInput::make('title')->label('Título')->required()->maxLength(120),
            TagsInput::make('people_names')->label('Nomes'),
            DatePicker::make('main_date')->label('Data principal'),
            Textarea::make('message')->label('Mensagem')->columnSpanFull(),
            TextInput::make('slug')->label('Slug')->required()->maxLength(120),
            TextInput::make('music_url')->label('Música/link')->url(),
            DatePicker::make('expires_at')->label('Expiração'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Título')->searchable()->sortable(),
                TextColumn::make('type')->label('Tipo')->formatStateUsing(fn (CoupleSiteType $state): string => $state->label())->sortable(),
                TextColumn::make('user.email')->label('Dono')->searchable(),
                TextColumn::make('status')->label('Status')->badge()->formatStateUsing(fn (CoupleSiteStatus $state): string => $state->label()),
                TextColumn::make('expires_at')->label('Expiração')->date('d/m/Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(self::enumOptions(CoupleSiteStatus::cases())),
                SelectFilter::make('type')->label('Tipo')->options(self::enumOptions(CoupleSiteType::cases())),
            ])
            ->recordActions([
                Action::make('view_public')
                    ->label('Visualizar')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (CoupleSite $record): string => $record->publicLink())
                    ->openUrlInNewTab(),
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
            'index' => ManageCoupleSites::route('/'),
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
