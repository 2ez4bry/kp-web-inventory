@forelse ($rekapBahan as $row)
    <tr data-search="{{ strtolower($row['name']) }}">
        <td>
            <div class="td-bold">{{ $row['name'] }}</div>
            <div class="td-muted">{{ $row['category'] }}</div>
        </td>
        <td class="td-muted">{{ $row['unit'] }}</td>
        <td class="text-success td-bold">+{{ $row['total_in'] }}</td>
        <td class="text-danger td-bold">-{{ $row['total_out'] }}</td>
        <td class="td-bold">{{ $row['current_stock'] }}</td>
        <td>
            @if ($row['status'] === 'habis')
                <span class="text-danger td-bold">Habis</span>
            @elseif ($row['status'] === 'menipis')
                <span style="color: #B7791F; font-weight: 600;">Menipis</span>
            @else
                <span class="text-success td-bold">Tersedia</span>
            @endif
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" style="text-align: center; color: #8C827A; padding: 24px;">
            Belum ada data bahan baku.
        </td>
    </tr>
@endforelse
