<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Enums\CoupleSiteType;
use App\Models\SiteContent;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Throwable;

/**
 * @property-read Schema $form
 */
final class SiteContentPage extends Page
{
    /** @var array<string, mixed>|null */
    public ?array $data = [];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static ?string $navigationLabel = 'Conteúdo do site';

    protected static ?string $title = 'Conteúdo do site';

    protected static ?string $slug = 'conteudo-do-site';

    protected ?string $subheading = 'O que você salvar aqui aparece no site na hora. Campo em branco volta ao texto padrão.';

    public function mount(): void
    {
        $this->fillForm();
    }

    public static function canAccess(): bool
    {
        $user = Auth::user();

        return $user instanceof User && $user->hasRole('Administrador');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Tabs::make('content')->persistTabInQueryString('aba')->tabs([
                Tab::make('Página inicial')->schema($this->landingFields()),
                Tab::make('Rodapé e contato')->schema($this->footerFields()),
                Tab::make('Textos por tipo de página')->schema($this->typeFields()),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Salvar conteúdo')->submit('save'),
                        Action::make('view')->label('Abrir o site')->color('gray')->url(route('home'), shouldOpenInNewTab: true),
                    ])->sticky(),
                ]),
        ]);
    }

    /**
     * @throws Throwable
     */
    public function save(): void
    {
        /** @var array<string, mixed> $content */
        $content = $this->form->getState();

        SiteContent::store($content);

        $this->fillForm();

        Notification::make()->title('Conteúdo salvo.')->success()->send();
    }

    private function fillForm(): void
    {
        $this->form->fill([
            'landing' => SiteContent::value('landing'),
            'footer' => SiteContent::value('footer'),
            'types' => SiteContent::value('types'),
        ]);
    }

    /**
     * @return array<int, Section>
     */
    private function landingFields(): array
    {
        return [
            Section::make('Chamada')->schema([
                $this->line('landing.hero.title', 'Título'),
                $this->paragraph('landing.hero.text', 'Texto'),
                $this->line('landing.hero.primary', 'Botão principal', 40),
                $this->line('landing.hero.secondary', 'Botão que leva aos modelos', 40),
            ]),
            Section::make('Modelos')->collapsed()->schema([
                $this->line('landing.models.title', 'Título'),
                $this->paragraph('landing.models.text', 'Texto'),
            ]),
            Section::make('Passos')->collapsed()->schema([
                $this->line('landing.steps.title', 'Título'),
                $this->paragraph('landing.steps.text', 'Texto'),
                Repeater::make('landing.steps.items')->label('Passos')->addActionLabel('Adicionar passo')->minItems(1)->maxItems(6)
                    ->schema([
                        TextInput::make('title')->label('Título')->required()->maxLength(120),
                        Textarea::make('text')->label('Texto')->required()->maxLength(500),
                    ]),
            ]),
            Section::make('Planos')->collapsed()->description('Nome, preço e benefícios de cada plano ficam no menu Planos.')->schema([
                $this->line('landing.plans.title', 'Título'),
                $this->paragraph('landing.plans.text', 'Texto'),
                $this->line('landing.plans.badge', 'Selo do plano em destaque', 24),
            ]),
            Section::make('Perguntas')->collapsed()->schema([
                $this->line('landing.faq.title', 'Título'),
                Repeater::make('landing.faq.items')->label('Perguntas')->addActionLabel('Adicionar pergunta')->minItems(1)->maxItems(20)
                    ->schema([
                        TextInput::make('question')->label('Pergunta')->required()->maxLength(160),
                        Textarea::make('answer')->label('Resposta')->required()->maxLength(1000),
                    ]),
            ]),
            Section::make('Chamada final')->collapsed()->schema([
                $this->line('landing.closing.title', 'Título'),
                $this->paragraph('landing.closing.text', 'Texto'),
                $this->line('landing.closing.button', 'Botão', 40),
            ]),
        ];
    }

    /**
     * @return array<int, Section>
     */
    private function footerFields(): array
    {
        return [
            Section::make('Rodapé')->schema([
                $this->line('footer.text', 'Frase'),
                Repeater::make('footer.links')->label('Links')->addActionLabel('Adicionar link')->maxItems(6)->columns(2)
                    ->helperText('Link sem endereço não aparece no site.')
                    ->schema([
                        TextInput::make('label')->label('Rótulo')->required()->maxLength(40),
                        $this->address('url'),
                    ]),
            ]),
            Section::make('Suporte')->schema([
                $this->address('footer.support')
                    ->label('Endereço do suporte')
                    ->helperText('Abre no botão "Falar com o suporte" da tela de conta bloqueada. Aceita https:// ou mailto:.'),
            ]),
        ];
    }

    /**
     * @return array<int, Section>
     */
    private function typeFields(): array
    {
        return array_map(function (CoupleSiteType $type): Section {
            $path = 'types.'.$type->value.'.';

            return Section::make($type->label())
                ->description('Aparece nas páginas deste tipo, inclusive nas publicadas, enquanto o cliente não escreve o texto dele.')
                ->collapsed()
                ->columns(2)
                ->schema([
                    $this->line($path.'section_title', 'Título da página'),
                    $this->line($path.'eyebrow', 'Apresentação'),
                    $this->line($path.'people', 'No lugar dos nomes'),
                    $this->line($path.'music', 'Rótulo da música'),
                    $this->paragraph($path.'message', 'Mensagem')->columnSpanFull(),
                    $this->line($path.'counter_eyebrow', 'Contador'),
                    $this->line($path.'gallery_eyebrow', 'Galeria, linha de cima'),
                    $this->line($path.'gallery_title', 'Galeria, título'),
                    $this->line($path.'timeline_eyebrow', 'Linha do tempo, linha de cima'),
                    $this->line($path.'timeline_title', 'Linha do tempo, título'),
                    // Quantidade fixa: o texto que o cliente escreveu fica preso à posição do capítulo.
                    Repeater::make($path.'timeline')->label('Capítulos')->addable(false)->deletable(false)->reorderable(false)->columnSpanFull()->columns(2)
                        ->schema([
                            TextInput::make('date')->label('Data ou período')->placeholder('Usa a data principal da página')->maxLength(60),
                            TextInput::make('title')->label('Título')->required()->maxLength(120),
                            Textarea::make('body')->label('Texto')->required()->maxLength(500)->columnSpanFull(),
                            Hidden::make('icon'),
                        ]),
                ]);
        }, CoupleSiteType::cases());
    }

    private function line(string $path, string $label, int $limit = 120): TextInput
    {
        return TextInput::make($path)->label($label)->maxLength($limit)->placeholder($this->default($path));
    }

    private function paragraph(string $path, string $label): Textarea
    {
        return Textarea::make($path)->label($label)->maxLength(500)->autosize()->placeholder($this->default($path));
    }

    /**
     * Só https, http e mailto: um "javascript:" aqui rodaria no navegador de quem visita o site.
     */
    private function address(string $path): TextInput
    {
        return TextInput::make($path)
            ->label('Endereço')
            ->placeholder('https://')
            ->maxLength(255)
            ->regex('/^(https?:\/\/[^\s\/]+\.[^\s]+|mailto:[^\s@]+@[^\s@]+\.[^\s@]+)$/i')
            ->validationMessages(['regex' => 'Use um endereço completo, com https:// ou mailto: no começo.']);
    }

    private function default(string $path): ?string
    {
        $default = config('site_content.'.$path);

        return is_string($default) ? $default : null;
    }
}
