<select
    {{ $element->attributes()->merge(['class' => "{$element->relation()} dpur-select text-black dark:text-white bg-white dark:bg-darkblue block appearance-none w-full border border-gray-200 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:border-gray-500"]) }}
    id="{{ $element->id() }}"
    name="{{ $element->name() }}"
    {{ $element->isRequired() ? "required" : "" }}
>
    @if($element->isNullable())
        <option @selected(!$element->formViewValue($item)) value="">-</option>
    @endif

    @foreach($element->values() as $optionValue => $option)
        <option @selected($element->isSelected($item, $optionValue)) @if(is_array($option)) data-side="{{ $option['side'] }}"
                @endif value="{{ $optionValue }}">
            {{ $option['label'] ?? $option }}
        </option>
    @endforeach
</select>
