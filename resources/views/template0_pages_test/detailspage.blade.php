<x-mylayouts.layout-for-app0>


    <h1>Details Page</h1>

    <div class="row">



        <div class="col-md-4">
            <img style="width: 200px; height: 200px" src="{{ $data->getImage() }}" alt="">
            <p>{{ $data->product_title }}</p>
            <p>${{ $data->getPrice() }}</p>
            <p>{{ $data->product_short_description }}</p>
            <p><a href="#">View</a></p>



            <form class="form-group" action="{{ route('cart.store') }}" method="POST">
                @csrf
                @method('PUT')

                <input type="number" name="cart_quantity" value="1">
                <button type="submit">Add to cart</button>
                <input type="hidden" name="product_id" value="{{ $data->id }}">

            </form>


        </div>





    </div>

</x-mylayouts.layout-for-app0>