@component('mail::message')
# ¡Bienvenido, {{ $user->name }}!

Gracias por registrarte en Digital Menu. Ya puedes crear tu primer restaurante y compartir tu menú digital con tus clientes.

<x-mail::button :url="config('app.url') . 'home'">
Ir a mi panel
</x-mail::button>

El equipo de Digital Menu
@endcomponent