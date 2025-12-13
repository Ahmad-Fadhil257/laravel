@foreach ($categories as $category)
    <h5 class="mb-3 mt-4 text-secondary fw-semibold">{{ $category->name }}</h5>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 g-4">
        @foreach ($category->product as $product)
            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column text-center">
                        {{-- Nama produk --}}
                        <h6 class="card-title fw-semibold mb-2" style="min-height: 2.5rem;">
                            {{ $product->name }}
                        </h6>

                        {{-- Harga --}}
                        <p class="card-text text-primary fw-bold mb-3">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        {{-- Tombol Add --}}
                        <div class="mt-auto">
                            <input type="hidden" class="id-product" value="{{ $product->id }}" data-price="{{ $product->price }}">
                            <button class="btn btn-sm btn-outline-primary w-100 btn-add">
                                <i class="bi bi-cart-plus me-1"></i> Tambah
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <br>
@endforeach
