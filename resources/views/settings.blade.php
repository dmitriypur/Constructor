<x-moonshine::form
    action="{{ route('settings.store') }}"
    method="POST"
    :errors="$errors"
>
    <div class="form-flex-col">
        <x-moonshine::form.input-wrapper
            name="email"
            label="E-mail"
        >
            <x-moonshine::form.input
                id="email"
                type="email"
                name="email"
                @class(['form-invalid' => $errors->has('name')])
                placeholder="E-mail"
                value="{{ old('email', auth()->user()
                                ->{config('moonshine.auth.fields.name', 'name')}) }}"
            />
        </x-moonshine::form.input-wrapper>
    </div>

    <div class="my-4"></div>

    <x-slot:button type="submit">
        {{ trans('moonshine::ui.save') }}
    </x-slot:button>
</x-moonshine::form>

