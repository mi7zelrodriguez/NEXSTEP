@extends('cliente.layout')

@section('client-content')
    <div class="account-header">
        <h1 class="section-headline">Favoritos</h1>
    </div>

    @if($wishlist->count() > 0)
        <div class="wishlist-grid">
            @foreach($wishlist as $item)
                @if($item->producto)
                <div class="product-card wishlist-item">
                    <div class="card-img-wrapper" style="height: 250px;">
                        <img src="{{ Str::startsWith($item->producto->imagen, 'http') ? $item->producto->imagen : asset('img/'.$item->producto->imagen) }}" class="card-img">
                        
                        <button onclick="removeFromWishlist('{{ $item->producto->id }}', this)" class="btn-remove-wish">✕</button>
                    </div>
                    <div class="card-info">
                        <h3 class="card-title" style="font-size: 1rem;">{{ $item->producto->nombre }}</h3>
                        <div class="card-price" style="font-size: 1.1rem;">$ {{ number_format($item->producto->precio, 2) }}</div>
                        <a href="{{ route('producto.show', $item->producto->id) }}" class="btn-black" style="width:100%; text-align:center; padding: 10px; font-size: 12px; margin-top: 10px;">VER PRODUCTO</a>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 40px;">
            <div style="font-size: 40px; margin-bottom: 20px;">💔</div>
            <h3>Tu lista de deseos está vacía</h3>
            <a href="{{ route('catalogo') }}" class="btn-black" style="margin-top: 20px;">Explorar Productos</a>
        </div>
    @endif

    <script>
        function removeFromWishlist(id, btn) {
            if(!confirm('¿Eliminar de favoritos?')) return;
            
            fetch("{{ route('cliente.wishlist.toggle') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'removed') {
                    btn.closest('.wishlist-item').remove();
                }
            });
        }
    </script>
@endsection