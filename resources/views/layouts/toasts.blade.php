<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:1090">
    @foreach (['success' => ['success', 'check-circle'], 'error' => ['danger', 'x-circle']] as $cle => [$couleur, $icone])
        @if (session($cle))
            <div class="toast text-bg-{{ $couleur }} border-0" role="alert">
                <div class="d-flex"><div class="toast-body"><i class="bi bi-{{ $icone }} me-2"></i>{{ session($cle) }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>
            </div>
        @endif
    @endforeach
</div>
