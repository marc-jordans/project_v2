<x-mylayouts.layout-for-app0>


    hello

    <div class="row">



        <div class="col-md-4">
            <img style="width: 200px; height: 200px" src="{{ $data->getImage() }}" alt="">
            <p>{{ $data->product_title }}</p>
            <p>${{ $data->getPrice() }}</p>
            <p><a href="#">View</a></p>



            <form action="form-group" method="POST">
                @csrf
                @method('POST')

                <input type="number" name="cart_quantity" value="1">
                <button type="submit">Add to cart</button>
                <input type="hidden" name="product_id" value="{{ $data->product_id }}">

            </form>


        </div>





    </div>

</x-mylayouts.layout-for-app0>
