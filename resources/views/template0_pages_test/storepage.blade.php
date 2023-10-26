<x-mylayouts.layout-for-app0>


    hello

    <div class="row">



        @foreach ($product_data as $data)
        <div class="col-md-4">
            <img style="width: 200px; height: 200px"
                src="{{ asset('storage/' . $data->product_image_path . $data->product_image) }}" alt="">
            <p>{{ $data->product_title }}</p>
            <p>${{ $data->product_price }}</p>
            <p><a href="#">View</a></p>
        </div>
        @endforeach





    </div>

</x-mylayouts.layout-for-app0>
