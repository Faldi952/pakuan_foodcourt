@if($paginator->hasPages())
<nav class="list-pagination" aria-label="Halaman daftar">
    <span>{{ $paginator->firstItem() }} - {{ $paginator->lastItem() }} dari {{ $paginator->total() }}</span>
    <div>
        @if($paginator->onFirstPage())<button type="button" class="btn btn-outline" disabled>Sebelumnya</button>@else<a class="btn btn-outline" href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a>@endif
        @if($paginator->hasMorePages())<a class="btn btn-outline" href="{{ $paginator->nextPageUrl() }}">Berikutnya</a>@else<button type="button" class="btn btn-outline" disabled>Berikutnya</button>@endif
    </div>
</nav>
@endif
