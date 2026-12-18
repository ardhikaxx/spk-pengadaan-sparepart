@props([
    'id',
    'title',
    'size' => ''
])

<div class="modal-backdrop" id="{{ $id }}">
    <div class="modal-dialog {{ $size === 'lg' ? 'modal-lg' : '' }}">
        <div class="modal-header">
            <h3 class="modal-title">{{ $title }}</h3>
            <button type="button" class="modal-close" data-modal-close>&times;</button>
        </div>
        <div class="modal-body">
            {{ $slot }}
        </div>
        @isset($footer)
            <div class="modal-footer">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
