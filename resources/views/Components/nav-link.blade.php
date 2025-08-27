@props(['active' => false, 'type' => 'a'])

@php
    $classes = ($active ? 'bg-gray-950/50 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white');
@endphp

<?php if ($type == 'a') : ?>
    <a 
   class="{{ $active ? 'bg-gray-950/50 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white'}} rounded-md  px-3 py-2 text-sm font-medium text-white"
   aria-current="{{ $active ? 'page' : 'false'}}"
   {{ $attributes }}
    >
        {{ $slot }}
    </a>
<?php else : ?>
    <button
   class="{{ $active ? 'bg-gray-950/50 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white'}} rounded-md  px-3 py-2 text-sm font-medium text-white"
   aria-current="{{ $active ? 'page' : 'false'}}"
   {{ $attributes }}
    >
        {{ $slot }}
    </button>

<?php endif ?>

