<x-mylayouts.layout-for-app0>


    hello

    <div class="row">



        @foreach ($product_data as $data)
        <div class="col-md-4">
            <img style="width: 200px; height: 200px" src="{{ $data->getImage() }}" alt="">
            <p>{{ $data->product_title }}</p>

            <p>
                @if ($data->hasDiscounts())
                <del class="text-danger">${{ $data->getStockPrice() }}</del>
                @endif

                ${{ $data->getPrice() }}

                @if ($data->hasDiscounts())
                {{ $data->getDiscountPercent() }}% off
                @endif
            </p>

            <p><a href="{{ $data->getDetailsLink($data->id) }}">View</a></p>
        </div>
        @endforeach





    </div>

</x-mylayouts.layout-for-app0>