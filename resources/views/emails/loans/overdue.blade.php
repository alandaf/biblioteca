@component('mail::message')
@php
    $greeting = \App\Models\SiteSetting::where('key', 'email_greeting')->value('value') ?? 'Estimado/a';
@endphp
# {{ $greeting }} {{ $loan->reader->name }},

Te escribimos desde la **Biblioteca Institucional** para recordarte que el plazo de devolución del siguiente libro ha vencido:

**Libro:** {{ $loan->book->title }}
**Fecha de vencimiento:** {{ \Carbon\Carbon::parse($loan->due_date)->format('d/m/Y') }}

Es fundamental devolver el ejemplar a la brevedad para que otros compañeros puedan hacer uso de él.

@component('mail::button', ['url' => config('app.url')])
Ver mi perfil
@endcomponent

Si ya devolviste el libro, por favor ignora este mensaje.

Atentamente,<br>
**Equipo de Biblioteca**
@endcomponent
