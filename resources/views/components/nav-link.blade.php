@props(['active'=>false])

<a class=" {{ $active ? 'bg-[#f6f1ea] text-black': 'text-[#50473f] hover:bg-gray-100 transition hover:text-[#1f1b18]' }} "
    aria-current="{{ $active ? 'page':'false'}}"
    {{ $attributes }}>
    {{$slot}}
</a>