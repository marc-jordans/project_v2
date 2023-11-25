<div class="container">
    <div class="card">
        <div class="card-body">

            <div class="card-title">
                <h2>View Products with discounts</h2>
            </div>

            @php($count = 1)
            @foreach ($product_data as $data)
            <div class="card my-3 p-3 border border-1">
                <h5>#{{ $count }}</h5>

                <div class="d-flex p-3">
                    <div>
                        <img style="width: 70px; height: 80px" src="{{ $data->getImage() }}" alt="image">
                    </div>
                    <div>
                        <span>{{ $data->product_title }}</span>
                        <br>
                        <span>${{ $data->product_price }} </span>
                        <br>
                        <a class="btn btn-primary btn-sm"
                            href="{{ route('admin.product-discounts.edit', ['product_discount' => $data->id]) }}">Assign
                            Discounts</a>
                    </div>
                </div>

                @if(!$data->discounts->isEmpty())
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Title</th>
                                <th>Percent</th>
                                <th>Start Date</th>
                                <th>Expiry Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php($discount_count = 1)
                            @foreach ($data->discounts as $discount)

                            <tr>
                                <td>{{ $discount_count }}</td>
                                <td>{{ $discount->discount_title }}</td>
                                <td>{{ $discount->discount_percent }}%</td>
                                <td>{{ CustomHelper::formatDateToReadable($discount->pivot->discount_start_date) }}</td>
                                <td>{{ Customhelper::formatDateToReadable($discount->pivot->discount_expiry_date) }}
                                </td>
                                <td>

                                    <form
                                        action="{{ route('admin.product-discounts.destroy', ['product_discount' => $discount->pivot->id]) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                    </form>




                                </td>
                            </tr>
                            @endforeach




                        </tbody>
                    </table>
                </div>

                @endif

            </div>
            @php($count++)

            @endforeach




        </div>
        {{-- End Card Body --}}
    </div>
    {{-- End Card --}}
</div>
{{-- End Container --}}