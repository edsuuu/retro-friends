<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Imagens de apoio
    |--------------------------------------------------------------------------
    |
    | Ilustrações próprias, uma lista por tipo de página: aparecem enquanto o cliente não enviou a
    | foto dele. Os textos padrão ficam em config/site_content.php e são editáveis no painel.
    |
    */

    'photos' => [
        'couple' => [
            '/images/album/praia.svg',
            '/images/placeholders/casal-cafe.svg',
            '/images/placeholders/casal-casa.svg',
            '/images/placeholders/casal-estrelas.svg',
        ],
        'friendship' => [
            '/images/album/estrada.svg',
            '/images/placeholders/amizade-fogueira.svg',
            '/images/placeholders/amizade-pizza.svg',
            '/images/placeholders/amizade-show.svg',
        ],
        'birthday' => [
            '/images/album/bolo.svg',
            '/images/placeholders/aniversario-baloes.svg',
            '/images/placeholders/aniversario-presentes.svg',
            '/images/placeholders/aniversario-vitrola.svg',
        ],
        'retrospective' => [
            '/images/placeholders/retrospectiva-caixa.svg',
            '/images/placeholders/retrospectiva-calendario.svg',
            '/images/placeholders/retrospectiva-montanha.svg',
            '/images/placeholders/retrospectiva-trem.svg',
        ],
    ],

    /**
     * Última rede de segurança quando a página não tem foto nem imagem de apoio do tipo.
     */
    'placeholder_photo' => env('PUBLIC_SITE_PLACEHOLDER_PHOTO', '/images/album/praia.svg'),

    'templates' => [
        'couple' => ['classico' => 'Clássico', 'editorial' => 'Editorial', 'polaroid' => 'Polaroid'],
        'friendship' => ['classico' => 'Clássico', 'mural' => 'Mural', 'fita' => 'Fita'],
        'birthday' => ['classico' => 'Clássico', 'confete' => 'Confete', 'convite' => 'Convite'],
        'retrospective' => ['classico' => 'Clássico', 'relatorio' => 'Relatório', 'capsula' => 'Cápsula'],
    ],

];
