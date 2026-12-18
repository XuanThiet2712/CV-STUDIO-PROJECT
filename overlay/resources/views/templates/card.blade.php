<div class="col-6 col-lg-4">
    <a class="tpl text-decoration-none" href="{{ route('templates.show', $template) }}">
        @include('templates.sheet', ['style' => $template->style])
        <div class="d-flex justify-content-between gap-3 mt-3">
            <span class="fw-semibold tpl-name">{{ $template->name }}</span>
            <span class="text-secondary text-nowrap">{{ $template->priceLabel() }}</span>
        </div>
        <p class="small text-secondary mb-0">{{ $template->description }}</p>
    </a>
</div>
