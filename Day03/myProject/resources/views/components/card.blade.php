<div class="col">
    <div class="card product-card h-100 shadow-sm">
        <img src="{{ $product->image }}"
             class="card-img-top"
             alt="{{ $product->name }}">
        <div class="card-body d-flex flex-column">
            <div class="mb-2">
                <span class="badge bg-primary">
                    {{ $product->category }}
                </span>
            </div>
            <h5 class="card-title">{{ $product->name }}</h5>
            <p class="card-text text-muted small flex-grow-1">
                {{ $product->description }}
            </p>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="h5 text-success mb-0">
                    ${{ number_format($product->price, 2) }}
                </span>
                <button class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-cart-plus"></i> Add to Cart
                </button>
            </div>
        </div>
    </div>
</div>
