<?php

declare(strict_types=1);

namespace App\Enums;

enum CoupleSiteType: string
{
    case Couple = 'couple';
    case Friendship = 'friendship';
    case Retrospective = 'retrospective';
    case Birthday = 'birthday';

    public function label(): string
    {
        return match ($this) {
            self::Couple => 'Casal',
            self::Friendship => 'Amizade',
            self::Retrospective => 'Retrospectiva',
            self::Birthday => 'Aniversário',
        };
    }

    public function publicTemplate(): string
    {
        return 'components.public.templates.'.$this->value;
    }

    public function fallbackImage(): string
    {
        return match ($this) {
            self::Couple => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1400&q=80',
            self::Friendship => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1400&q=80',
            self::Retrospective => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1400&q=80',
            self::Birthday => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1400&q=80',
        };
    }

    public function heroSubtitle(): string
    {
        return match ($this) {
            self::Couple => 'Uma página para guardar a história de vocês dois.',
            self::Friendship => 'Uma página para a turma que atravessou os anos junto.',
            self::Retrospective => 'Um recorte do período que vale registrar.',
            self::Birthday => 'Uma página para celebrar quem faz aniversário.',
        };
    }

    public function defaultMessage(): string
    {
        return match ($this) {
            self::Couple => 'Uma página feita para guardar a história de vocês com a presença que ela merece.',
            self::Friendship => 'Fotos, viagens e cenas pequenas que viraram referência entre vocês.',
            self::Retrospective => 'Uma linha do tempo para revisitar o que mudou, o que ficou e o que ainda vale carregar.',
            self::Birthday => 'Um lugar para registrar mensagens, fotos e a energia desse dia.',
        };
    }

    public function galleryEyebrow(): string
    {
        return match ($this) {
            self::Couple => 'Galeria do casal',
            self::Friendship => 'Álbum da turma',
            self::Retrospective => 'Arquivo do período',
            self::Birthday => 'Álbum de aniversário',
        };
    }

    public function galleryTitle(): string
    {
        return match ($this) {
            self::Couple => 'Momentos que ficaram',
            self::Friendship => 'Cenas que viraram história',
            self::Retrospective => 'O período em imagens',
            self::Birthday => 'A vida em fotos',
        };
    }

    public function counterEyebrow(): string
    {
        return match ($this) {
            self::Couple => 'Tempo de história',
            self::Friendship => 'Tempo de amizade',
            self::Retrospective => 'Período registrado',
            self::Birthday => 'Tempo de vida',
        };
    }

    public function counterPrefix(): string
    {
        return match ($this) {
            self::Couple, self::Friendship => 'Desde',
            self::Retrospective => 'A partir de',
            self::Birthday => 'Nasceu em',
        };
    }

    public function timelineEyebrow(): string
    {
        return match ($this) {
            self::Couple => 'Linha do tempo',
            self::Friendship => 'Como tudo aconteceu',
            self::Retrospective => 'O ano em capítulos',
            self::Birthday => 'A trajetória',
        };
    }

    public function timelineTitle(): string
    {
        return match ($this) {
            self::Couple => 'Capítulos da história',
            self::Friendship => 'Do primeiro encontro até agora',
            self::Retrospective => 'O que marcou o período',
            self::Birthday => 'Capítulos de uma vida',
        };
    }

    public function musicTitle(): string
    {
        return match ($this) {
            self::Couple => 'A música de vocês',
            self::Friendship => 'A trilha da turma',
            self::Retrospective => 'A trilha do período',
            self::Birthday => 'A música do dia',
        };
    }

    /**
     * @return array<int, array{date: string, title: string, body: string, icon: string}>
     */
    public function timelineItems(string $mainDate): array
    {
        return match ($this) {
            self::Couple => [
                ['date' => $mainDate, 'title' => 'O começo', 'body' => 'O dia que marcou o início e ganhou um lugar permanente na memória.', 'icon' => 'favorite'],
                ['date' => 'O caminho', 'title' => 'O que veio depois', 'body' => 'Fotos, mensagens e detalhes que contam o percurso até aqui.', 'icon' => 'auto_stories'],
                ['date' => 'Hoje', 'title' => 'Uma página para compartilhar', 'body' => 'Um endereço público e um QR Code para levar essa lembrança adiante.', 'icon' => 'qr_code_2'],
            ],
            self::Friendship => [
                ['date' => $mainDate, 'title' => 'O primeiro rolê', 'body' => 'O encontro que deu origem a todas as histórias que vieram depois.', 'icon' => 'group'],
                ['date' => 'Os anos no meio', 'title' => 'As histórias que ficaram', 'body' => 'Viagens, aniversários e aquelas piadas que ninguém de fora entende.', 'icon' => 'photo_library'],
                ['date' => 'Agora', 'title' => 'Uma página para a turma', 'body' => 'Um link e um QR Code para mandar no grupo e reunir todo mundo.', 'icon' => 'qr_code_2'],
            ],
            self::Retrospective => [
                ['date' => $mainDate, 'title' => 'Começo do período', 'body' => 'O ponto de partida e as expectativas registradas no início.', 'icon' => 'flag'],
                ['date' => 'No meio do caminho', 'title' => 'O que mudou', 'body' => 'As decisões, viradas e aprendizados que definiram o período.', 'icon' => 'trending_up'],
                ['date' => 'Fechamento', 'title' => 'O que fica', 'body' => 'O balanço final, pronto para revisitar quando fizer sentido.', 'icon' => 'qr_code_2'],
            ],
            self::Birthday => [
                ['date' => $mainDate, 'title' => 'O dia que tudo começou', 'body' => 'A data que virou motivo de comemoração todos os anos.', 'icon' => 'cake'],
                ['date' => 'O caminho até aqui', 'title' => 'Cada ano deixou algo', 'body' => 'Conquistas, mudanças e as pessoas que apareceram no percurso.', 'icon' => 'auto_stories'],
                ['date' => 'Hoje', 'title' => 'Mensagens em um só lugar', 'body' => 'Um link e um QR Code para reunir os recados de quem quer comemorar.', 'icon' => 'qr_code_2'],
            ],
        };
    }
}
