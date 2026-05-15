<x-layout :title="__('Redefinir senha')" layout="auth">
    <div class="mx-auto flex min-h-[calc(100vh-72px)] w-full max-w-md items-center px-margin-mobile py-12 md:py-0">
        <livewire:auth.reset-password :token="request()->route('token')" :email="request()->string('email')" />
    </div>
</x-layout>
