@include('moonshine::fields.image')

@if($element->isUnavailable($item))
    <x-moonshine::form.hint class="text-pink">
        Изображение недоступно. Загрузите исправный файл.
    </x-moonshine::form.hint>
@endif
