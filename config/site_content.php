<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Conteúdo do site
|--------------------------------------------------------------------------
|
| Texto padrão de tudo o que o Administrador edita em /admin, na página "Conteúdo do site". O que
| ele salva fica na tabela site_contents e vence o que está aqui; campo em branco volta para cá.
| Chave nova entra aqui e no formulário de App\Filament\Pages\SiteContentPage.
|
*/

return [

    'landing' => [
        'hero' => [
            'title' => 'Guarde momentos especiais em uma página pública, linda e fácil de compartilhar',
            'text' => 'Crie uma experiência emocional com fotos, textos, datas importantes, contador de tempo, tema visual e QR Code para casais, amizades, aniversários e retrospectivas.',
            'primary' => 'Criar minha página',
            'secondary' => 'Ver exemplos',
        ],
        'models' => [
            'title' => 'Exemplos de uso',
            'text' => 'Um produto flexível para ocasiões do ano todo.',
        ],
        'steps' => [
            'title' => 'Como funciona',
            'text' => 'Três passos simples para publicar uma memória premium.',
            'items' => [
                ['title' => 'Escolha o tema', 'text' => 'Selecione uma identidade visual que combine com casal, amizade, retrospectiva ou data sazonal.'],
                ['title' => 'Conte a história', 'text' => 'Adicione nomes, data principal, mensagem, fotos, música e um slug personalizado.'],
                ['title' => 'Compartilhe', 'text' => 'Revise a prévia, pague o plano e envie o link ou QR Code para quem importa.'],
            ],
        ],
        'plans' => [
            'title' => 'Planos e preços',
            'text' => 'Escolha a duração e o limite de fotos ideal para sua história.',
            'badge' => 'Recomendado',
        ],
        'faq' => [
            'title' => 'Perguntas frequentes',
            'items' => [
                ['question' => 'Por quanto tempo minha página fica no ar?', 'answer' => 'Depende do plano escolhido. Planos com duração definida exibem data de expiração; planos vitalícios ficam sem expiração programada.'],
                ['question' => 'Posso editar depois de pagar?', 'answer' => 'Sim. O cliente pode voltar ao painel, editar conteúdo, trocar fotos e pré-visualizar antes de compartilhar novamente.'],
                ['question' => 'A página tem QR Code?', 'answer' => 'Sim. Cada página publicada gera link público e QR Code para convites, presentes e redes sociais.'],
            ],
        ],
        'closing' => [
            'title' => 'Crie uma lembrança pronta para emocionar',
            'text' => 'Uma página personalizada leva poucos minutos para montar e pode virar presente, surpresa ou retrospectiva do ano.',
            'button' => 'Criar minha página agora',
        ],
    ],

    'footer' => [
        'text' => 'Memórias especiais, páginas únicas.',
        // Link sem endereço não aparece no site.
        'links' => [
            ['label' => 'Privacidade', 'url' => null],
            ['label' => 'Termos', 'url' => null],
            ['label' => 'Contato', 'url' => null],
        ],
        // Botão "Falar com o suporte" da tela de conta bloqueada. Sem endereço, o botão não aparece.
        'support' => null,
    ],

    /**
     * Cada tipo tem a própria voz: é o que aparece na página antes de o cliente escrever o dele.
     */
    'types' => [

        'couple' => [
            'eyebrow' => 'Nossa história',
            'section_title' => 'Nosso caminho',
            'counter_eyebrow' => 'Tempo juntos',
            'gallery_eyebrow' => 'Galeria de afetos',
            'gallery_title' => 'Momentos eternizados',
            'timeline_eyebrow' => 'Linha do tempo',
            'timeline_title' => 'Capítulos do casal',
            'message' => 'Uma página feita para guardar a história de vocês com a presença que ela merece.',
            'people' => 'Os nomes de vocês',
            'music' => 'Nossa música',
            'timeline' => [
                ['date' => null, 'title' => 'O primeiro encontro', 'body' => 'O dia que começou tudo e ganhou lugar permanente na memória.', 'icon' => 'favorite'],
                ['date' => 'No caminho', 'title' => 'A vida a dois', 'body' => 'Viagens, mudanças, rotinas boas e as pequenas conquistas de quem escolhe ficar.', 'icon' => 'home'],
                ['date' => 'Hoje', 'title' => 'De hoje em diante', 'body' => 'Uma página para revisitar sempre que der vontade de lembrar como chegaram até aqui.', 'icon' => 'all_inclusive'],
            ],
        ],

        'friendship' => [
            'eyebrow' => 'A turma',
            'section_title' => 'Nossa amizade',
            'counter_eyebrow' => 'Tempo de amizade',
            'gallery_eyebrow' => 'Álbum da turma',
            'gallery_title' => 'Perrengues e risadas',
            'timeline_eyebrow' => 'Nossa história',
            'timeline_title' => 'Capítulos da turma',
            'message' => 'Fotos, viagens e cenas pequenas que viraram referência entre a gente.',
            'people' => 'Os nomes da turma',
            'music' => 'A música da turma',
            'timeline' => [
                ['date' => null, 'title' => 'Como a turma se formou', 'body' => 'A escola, o trabalho, o show, o acaso: onde tudo isso começou.', 'icon' => 'group'],
                ['date' => 'Os rolês', 'title' => 'Viagens e perrengues', 'body' => 'As histórias que só quem estava lá entende, e que rendem até hoje.', 'icon' => 'travel_explore'],
                ['date' => 'Hoje', 'title' => 'Amizade que ficou', 'body' => 'Menos encontros, mesma turma. Um lugar para guardar o que foi construído.', 'icon' => 'diversity_3'],
            ],
        ],

        'birthday' => [
            'eyebrow' => 'Aniversário',
            'section_title' => 'Dia de festa',
            'counter_eyebrow' => 'A contagem',
            'gallery_eyebrow' => 'Álbum do aniversário',
            'gallery_title' => 'Momentos da festa',
            'timeline_eyebrow' => 'A trajetória',
            'timeline_title' => 'Capítulos de vida',
            'message' => 'Um lugar para registrar mensagens, fotos e a energia desse dia.',
            'people' => 'Nome do aniversariante',
            'music' => 'A música da festa',
            'timeline' => [
                ['date' => null, 'title' => 'O começo de tudo', 'body' => 'O dia que entrou para o calendário de todo mundo que ama essa pessoa.', 'icon' => 'cake'],
                ['date' => 'Ao longo do caminho', 'title' => 'Conquistas', 'body' => 'O que foi construído, aprendido e comemorado até aqui.', 'icon' => 'emoji_events'],
                ['date' => 'Hoje', 'title' => 'A festa', 'body' => 'Mensagens, fotos e o registro de mais um ano para contar histórias.', 'icon' => 'celebration'],
            ],
        ],

        'retrospective' => [
            'eyebrow' => 'Retrospectiva',
            'section_title' => 'O ano em revisão',
            'counter_eyebrow' => 'O período',
            'gallery_eyebrow' => 'O ano em imagens',
            'gallery_title' => 'O que ficou registrado',
            'timeline_eyebrow' => 'Mês a mês',
            'timeline_title' => 'Capítulos do ano',
            'message' => 'Uma linha do tempo para revisitar o que mudou, o que ficou e o que ainda vale carregar.',
            'people' => 'Quem viveu isso',
            'music' => 'A trilha do ano',
            'timeline' => [
                ['date' => null, 'title' => 'Como o ano começou', 'body' => 'As expectativas, os planos e o ponto de partida.', 'icon' => 'flag'],
                ['date' => 'No meio do caminho', 'title' => 'O que mudou', 'body' => 'As viradas, os aprendizados e o que saiu diferente do combinado.', 'icon' => 'trending_up'],
                ['date' => 'Fechamento', 'title' => 'O que fica', 'body' => 'O saldo do período e o que vale levar para o próximo capítulo.', 'icon' => 'inventory_2'],
            ],
        ],

    ],

];
