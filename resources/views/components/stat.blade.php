@props(['label', 'value', 'color' => '#0C3E72', 'icon' => 'target'])
<div class="card stat"><div class="ib" style="background:{{ $color }}"><i data-feather="{{ $icon }}"></i></div><div><b>{{ $value }}</b><span>{{ $label }}</span></div></div>
