@props(['href', 'active' => false])

<a href="{{ $href }}" {{ $attributes->class(['nav-link', 'bg-brand-800 text-white' => $active]) }}>{{ $slot }}</a>