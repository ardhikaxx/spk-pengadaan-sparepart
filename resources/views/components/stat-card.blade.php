@props([
    'label',
    'value',
    'icon' => 'box',
    'color' => '',
    'meta' => '',
    'trend' => '',
    'trendType' => 'up',
    'id' => null
])

<div class="stat-card" @if($id) id="{{ $id }}" @endif>
    <div class="stat-top">
        <span class="stat-label">{{ $label }}</span>
        <div class="stat-icon {{ $color }}">
            <i data-lucide="{{ $icon }}" style="width:18px;height:18px;"></i>
        </div>
    </div>
    <div class="stat-value">{{ $value }}</div>
    @if($meta || $trend)
        <div class="stat-meta">
            @if($trend)
                <span class="{{ $trendType === 'up' ? 'trend-up' : 'trend-down' }}">{{ $trend }}</span>
            @endif
            <span>{{ $meta }}</span>
        </div>
    @endif
</div>
