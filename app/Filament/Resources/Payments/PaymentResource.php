<?php

declare(strict_types=1);

namespace App\Filament\Resources\Payments;

use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Filament\Resources\Payments\Pages\ManagePayments;
use App\Models\Payment;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

final class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static ?string $navigationLabel = 'Pagamentos';

    protected static ?string $modelLabel = 'pagamento';

    protected static ?string $pluralModelLabel = 'pagamentos';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('user_id')->label('Cliente')->relationship('user', 'email')->required()->searchable(),
            Select::make('couple_site_id')->label('Página')->relationship('coupleSite', 'title')->required()->searchable(),
            Select::make('plan_id')->label('Plano')->relationship('plan', 'name')->required()->searchable(),
            Select::make('gateway')->label('Gateway')->options(self::enumOptions(PaymentGateway::cases()))->required(),
            Select::make('status')->label('Status')->options(self::enumOptions(PaymentStatus::cases()))->required(),
            TextInput::make('amount_cents')->label('Valor em centavos')->numeric()->required(),
            TextInput::make('external_payment_id')->label('ID externo')->maxLength(255),
            TextInput::make('checkout_url')->label('Checkout URL')->url()->maxLength(255),
            TextInput::make('payment_method')->label('Método')->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('gateway')->label('Gateway')->formatStateUsing(fn (PaymentGateway $state): string => $state->label()),
                TextColumn::make('amount_cents')->label('Valor')->formatStateUsing(fn (int $state): string => 'R$ '.number_format($state / 100, 2, ',', '.'))->sortable(),
                TextColumn::make('status')->label('Status')->badge()->formatStateUsing(fn (PaymentStatus $state): string => $state->label()),
                TextColumn::make('payment_method')->label('Método')->badge(),
                TextColumn::make('user.email')->label('Cliente')->searchable(),
                TextColumn::make('coupleSite.title')->label('Página')->searchable(),
                TextColumn::make('external_payment_id')->label('ID externo')->searchable()->copyable(),
            ])
            ->filters([
                SelectFilter::make('gateway')->label('Gateway')->options(self::enumOptions(PaymentGateway::cases())),
                SelectFilter::make('status')->label('Status')->options(self::enumOptions(PaymentStatus::cases())),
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
            'index' => ManagePayments::route('/'),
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
