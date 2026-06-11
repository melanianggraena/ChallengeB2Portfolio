<div class="card border-0 shadow-sm rounded-4 h-100">
    @if(isset($title))
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h5 class="fw-bold">{{ $title }}</h5>
    </div>
    @endif
    <div class="card-body">
        {{ $slot }}
    </div>
    @if(isset($footer))
    <div class="card-footer bg-white border-0 pb-4">
        {{ $footer }}
    </div>
    @endif
</div>