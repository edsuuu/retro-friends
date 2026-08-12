<x-layout title="Checkout" layout="checkout">
    <livewire:payments.checkout :site="request()->route('site')" :plan="request()->route('plano')" />
</x-layout>
