@props([
    'rows' => [],
    'keyWidth' => 'w-40',
])

<table {{ $attributes->merge(['class' => 'table table-bordered align-middle mb-0 small']) }}>
    <tbody>
        @foreach ($rows as $rowLabel => $rowValue)
            <tr>
                <th class="text-muted {{ $keyWidth }}" style="background-color: var(--surface-2);">{{ $rowLabel }}</th>
                <td>{{ $rowValue }}</td>
            </tr>
        @endforeach
        {{ $slot }}
    </tbody>
</table>
