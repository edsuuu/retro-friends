<?php

declare(strict_types=1);

namespace App\Filament\Resources\Tickets;

use App\Enums\TicketStatus;
use App\Filament\Resources\Tickets\Pages\ManageTickets;
use App\Models\Ticket;
use App\Models\User;
use App\Services\Tickets\TicketService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

final class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLifebuoy;

    protected static ?string $navigationLabel = 'Chamados';

    protected static ?string $modelLabel = 'chamado';

    protected static ?string $pluralModelLabel = 'chamados';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('subject')->label('Assunto')->searchable()->wrap(),
                TextColumn::make('user.email')->label('Cliente')->searchable(),
                TextColumn::make('status')->label('Status')->badge()
                    ->formatStateUsing(fn (TicketStatus $state): string => $state->label()),
                TextColumn::make('messages_count')->counts('messages')->label('Mensagens'),
                TextColumn::make('updated_at')->label('Última atividade')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('status')->label('Status')->options(self::statusOptions()),
            ])
            ->recordActions([
                Action::make('conversation')
                    ->label('Conversa')
                    ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->modalHeading(fn (Ticket $record): string => $record->subject)
                    ->modalSubmitActionLabel('Responder')
                    ->modalContent(fn (Ticket $record): View => view('filament.tickets.conversation', [
                        'messages' => $record->messages()->with('user')->get(),
                    ]))
                    ->schema([
                        Textarea::make('body')->label('Sua resposta')->rows(5)->required()->maxLength(5000),
                    ])
                    ->visible(fn (Ticket $record): bool => ! $record->isClosed())
                    ->action(function (Ticket $record, array $data, TicketService $ticketService): void {
                        $admin = Auth::user();
                        $body = $data['body'] ?? null;

                        if (! $admin instanceof User || ! is_string($body)) {
                            return;
                        }

                        $ticketService->reply($record, $admin, $body);
                    }),
                Action::make('close')
                    ->label('Fechar')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->requiresConfirmation()
                    ->modalDescription('O cliente recebe um e-mail avisando que o chamado foi encerrado e não poderá mais responder.')
                    ->visible(fn (Ticket $record): bool => ! $record->isClosed())
                    ->action(fn (Ticket $record, TicketService $ticketService): Ticket => $ticketService->close($record)),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTickets::route('/'),
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function statusOptions(): array
    {
        $options = [];

        foreach (TicketStatus::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
