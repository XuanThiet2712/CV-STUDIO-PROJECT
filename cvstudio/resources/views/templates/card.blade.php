<div class="col-md-4">
    <a class="card h-100 text-decoration-none lift" href="{{ route('templates.show', $template) }}">
        <div class="preview {{ $template->style }}"><div class="paper"><b></b><i></i><i></i><i></i><b></b><i></i><i></i></div></div>
        <div class="card-body">
            <div class="d-flex justify-content-between gap-2">
                <h2 class="h6 fw-bold mb-1">{{ $template->name }}</h2>
                <span class="text-primary fw-semibold text-nowrap">{{ $template->priceLabel() }}</span>
            </div>
            <p class="text-secondary small mb-0">{{ $template->description }}</p>
        </div>
    </a>
</div>
