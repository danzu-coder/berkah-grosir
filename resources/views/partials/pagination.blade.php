<p>
    @if ($rows->previousPageUrl())
        <a href="{{ $rows->previousPageUrl() }}">Sebelumnya</a>
    @endif
    @if ($rows->nextPageUrl())
        <a href="{{ $rows->nextPageUrl() }}">Berikutnya</a>
    @endif
</p>
