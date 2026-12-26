{{-- Campo com erro que mora em outra etapa: sem isto o salvar falharia calado. --}}
@foreach ($fieldSteps as $field => $fieldStep)
    @if ($fieldStep !== $step && $errors->has($field))
        <x-ui.notice tone="danger" wire:key="falta-{{ $field }}">
            {{ $errors->first($field) }}
            <button type="button" wire:click="goToStep('{{ $fieldStep }}')" class="text-link">Ir para {{ $stepNames[$fieldStep] }}</button>
        </x-ui.notice>
    @endif
@endforeach

<x-form.input
    id="slug"
    label="Endereço da página"
    wire="slug"
    live
    required
    maxlength="120"
    autocapitalize="none"
    spellcheck="false"
    :placeholder="$this->placeholders['slug']"
    :help_text="'Sua página vai ficar em '.$this->publicUrlPreview"
/>

<x-form.input id="music_url" label="Link da música" wire="music_url" type="url" inputmode="url" maxlength="255" placeholder="https://open.spotify.com/..." />

@if ($isPublished)
    <x-ui.notice tone="success">
        A página está no ar{{ $site->plan ? ' com o plano '.$site->plan->name : '' }}. O que você salvar aparece para quem abrir o link.
    </x-ui.notice>
@else
    <fieldset>
        <legend class="field-label">Plano</legend>

        <div class="space-y-2">
            @foreach ($this->plans as $plan)
                <x-form.choice
                    type="radio"
                    name="plan"
                    wire:key="plano-{{ $plan->id }}"
                    value="{{ $plan->id }}"
                    wire:click="choosePlan({{ $plan->id }})"
                    :checked="$site->plan_id === $plan->id"
                    :label="$plan->name.', '.$plan->formattedPrice()"
                    :description="implode(' · ', $plan->displayFeatures())"
                />
            @endforeach
        </div>

        <p class="field-help">Pagamento único. A página vai para o ar quando ele é confirmado.</p>
        <x-ui.input-error for="plan" />
    </fieldset>

    <x-ui.button type="submit" target="save" class="w-full">Salvar e ir ao pagamento</x-ui.button>
@endif
