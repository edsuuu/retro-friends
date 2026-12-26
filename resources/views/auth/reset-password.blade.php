<x-layout :title="__('Redefinir senha')" layout="auth">
    <x-auth.shell>
        <livewire:auth.reset-password :token="request()->route('token')" :email="request()->string('email')" />
    </x-auth.shell>
</x-layout>
