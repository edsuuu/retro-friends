@props(['name'])

{{-- O desenho vem de public/images/icons.svg. Ícone novo entra lá primeiro, com o nome do Material Symbols. --}}
<svg {{ $attributes->class('icon') }} aria-hidden="true"><use href="/images/icons.svg#{{ $name }}" /></svg>
