@props(['variant' => 'primary', 'label', 'type' => 'button'])
<button type="{{ $type }}" class="btn btn-{{ $variant }} rounded-pill px-4 shadow-sm">
    {{ $label }}
</button>
