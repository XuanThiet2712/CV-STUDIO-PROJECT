<ol class="steps list-unstyled mb-0" aria-label="Các bước mua hàng">
    @foreach (['Giỏ hàng', 'Thanh toán', 'Xác nhận'] as $i => $label)
        <li class="{{ $i + 1 < $step ? 'done' : ($i + 1 === $step ? 'on' : '') }}" @if ($i + 1 === $step) aria-current="step" @endif>
            <span class="dot">{{ $i + 1 < $step ? '✓' : $i + 1 }}</span> {{ $label }}
        </li>
        @unless ($loop->last)<li class="line" aria-hidden="true"></li>@endunless
    @endforeach
</ol>
