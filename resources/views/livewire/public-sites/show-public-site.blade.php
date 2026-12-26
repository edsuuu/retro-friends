@section('title', $site->title)
@section('description', $description)

@if ($cover)
    @section('image', $cover)
@endif

<main>
    <x-public.template-preview :site="$site" />
</main>
