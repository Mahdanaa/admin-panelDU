@section('content')
    <p>Selamat Datang di dashboard</p>
    <div>
        @php
            $categoriesCount = \App\Models\Category::count();
            $productsCount = \App\Models\Product::count();
        @endphp
        Jumlah Kategori :{{ $categoriesCount }}
        <br>
        Jumlah Produk: {{ $productsCount }}
    </div>
@stop
