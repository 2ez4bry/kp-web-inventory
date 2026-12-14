@if (count($topIngredients) > 0)
    <div class="history-list">
        @foreach ($topIngredients as $index => $top)
            @php
                $isMasuk = $rankType === 'in';
                $sign = $isMasuk ? '+' : '-';
                $colorClass = $isMasuk ? 'text-success' : 'text-danger';
                $boxClass = $isMasuk ? 'incoming' : 'outgoing';
                $aksiLabel = $isMasuk ? 'masuk' : 'keluar';
            @endphp
            <div class="history-item">
                <div class="history-left">
                    <div class="history-icon-box {{ $boxClass }}" style="font-weight: 700; font-size: 13px;">
                        #{{ $index + 1 }}
                    </div>
                    <div>
                        <div class="history-title">{{ $top['name'] }}</div>
                        <div class="history-meta">{{ $top['count'] }}x transaksi {{ $aksiLabel }}</div>
                    </div>
                </div>
                <div style="text-align: right;">
                    @if ($rankBy === 'frequency')
                        <div class="history-qty {{ $colorClass }}">{{ $top['count'] }}x {{ $aksiLabel }}</div>
                        <div class="td-muted" style="font-size: 12px;">Total: {{ $sign }}{{ $top['qty'] }} {{ $top['unit'] }}</div>
                    @else
                        <div class="history-qty {{ $colorClass }}">{{ $sign }}{{ $top['qty'] }} {{ $top['unit'] }}</div>
                        <div class="td-muted" style="font-size: 12px;">{{ $top['count'] }}x {{ $aksiLabel }}</div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@else
    <div style="text-align: center; color: #8C827A; padding: 16px 0; font-size: 14px;">
        Belum ada barang {{ $rankType === 'in' ? 'masuk' : 'keluar' }} pada periode ini.
    </div>
@endif
