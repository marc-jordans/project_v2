<x-mylayouts.layout-for-app0>


    hello

    <div class="row">



        @foreach ($cart_data as $data)
        <div class="col-md-12">
            <img style="width: 200px; height: 200px" src="{{ $data->getImage() }}" alt="">
            <p>{{ $data->product_title }}</p>
            <p>${{ $data->getPrice() }}</p>
            <p>${{ CustomHelper::formatPrice($data->getCartQuantityPrice()) }}</p>
            <p><a href="{{ $data->getDetailsLink($data->id) }}">View</a></p>
            <p><input type="text" name="cart_quantity" value="{{ $data->pivot->cart_quantity }}"></p>

            <form class="form-group" action="{{ route('cart.destroy', ['id' => $data->pivot->id]) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Remove from cart</button>
                <input type="hidden" name="cart_id" value="{{ $data->pivot->id }}">

            </form>

        </div>
        @endforeach

    </div>

</x-mylayouts.layout-for-app0>
