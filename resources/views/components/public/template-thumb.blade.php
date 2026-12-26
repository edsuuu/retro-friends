{{-- Miniatura viva de um modelo: a página de verdade, parada, fora do teclado e do leitor de tela.
     ponytail: desenha a página inteira e corta; com dezenas de modelos numa tela, trocar por foto. --}}
@props(['site'])

<div inert aria-hidden="true" {{ $attributes->class('template-thumb') }}>
    <x-public.template-preview :site="$site" />
</div>
