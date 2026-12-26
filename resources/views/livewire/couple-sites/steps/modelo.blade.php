<fieldset>
    <legend class="field-label">Tipo da página</legend>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(10rem,1fr))] gap-2">
        @foreach ($types as $typeOption)
            <x-form.choice type="radio" name="type" value="{{ $typeOption->value }}" wire:model.live="type" :label="$typeOption->label()" />
        @endforeach
    </div>

    <p class="field-help">O tipo muda os textos prontos e as ilustrações da página.</p>
    <x-ui.input-error for="type" />
</fieldset>

@foreach ($templateGroups as $group)
    <fieldset wire:key="modelos-{{ $group['type'] }}">
        <legend class="field-label">Modelos de {{ mb_strtolower($group['label']) }}</legend>

        <div class="grid grid-cols-[repeat(auto-fit,minmax(10rem,1fr))] gap-2">
            @foreach ($group['templates'] as $template => $name)
                <x-form.choice
                    type="radio"
                    name="template"
                    value="{{ $group['type'] }}.{{ $template }}"
                    wire:click="setText('template', '{{ $group['type'] }}.{{ $template }}')"
                    :checked="$this->previewSite->templateComponent() === 'public.templates.'.$group['type'].'.'.$template"
                    :label="$name"
                />
            @endforeach
        </div>
    </fieldset>
@endforeach
