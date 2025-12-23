@props(['active' => false, 'type'=>'link'])

@if($type === 'button')
 <button class="{{ $active ? 'bg-gray-950/50 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }} block rounded-md px-3 py-2 text-base font-medium" {{ $attributes }}>{{ $slot }}</button>
@else
 <a class="{{ $active ? 'bg-gray-950/50 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }} block rounded-md px-3 py-2 text-base font-medium" {{ $attributes }}>{{ $slot }}</a>
@endif
