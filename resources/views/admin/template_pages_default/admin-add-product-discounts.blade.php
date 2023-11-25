<x-mylayouts.layout-for-app0>



    <div class="container my-5">
        <div class="card">

            <div class="card-body">
                <div class="card-title">
                    <h2>Add discount to products</h2>
                </div>


                <form action="{{ route('admin.product-discounts.store') }}" method="POST">
                    @csrf
                    @method('POST')

                    <div class="form-group">
                        <label for="product_id">Select product:</label>
                        <select class="form-control" id="product_id" name="product_id">
                            <option value="0">All products</option>
                            @foreach ($all_products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="discount_id">Select discounts:</label>
                        <select class="form-control" id="discount_id" name="discount_id">
                            <option value="0">Select Option</option>
                            @foreach ($all_discounts as $discount)
                            <option value="{{ $discount->id }}">{{ $discount->discount_title }} - {{
                                $discount->discount_percent }}%</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="group_id">Select Group:</label>
                        <select class="form-control" id="group_id" name="group_id">
                            @foreach ($all_groups as $group)
                            <option value="{{ $group->id }}">{{ $group->group_title }}</option>
                            @endforeach
                        </select>
                    </div>



                    <div class="form-group">
                        <label for="discount_start_date">Start Date:</label>
                        <input type="date" class="form-control" id="discount_start_date" name="discount_start_date">
                    </div>
                    <div class="form-group">
                        <label for="discount_expiry_date">Expiry Date:</label>
                        <input type="date" class="form-control" id="discount_expiry_date" name="discount_expiry_date">
                    </div>


                    <div class="form-group">
                        <label for="assign_or_delete">Select discounts:</label>
                        <select class="form-control" id="assign_or_delete" name="assign_or_delete">
                            <option value="1">Assign discount</option>
                            <option value="0">Remove discount</option>
                        </select>
                    </div>



                    <div class="form-group">

                        <button class="btn btn-primary">Assign Discount</button>
                        <a class="btn btn-danger" href="{{ route('admin.product-discounts.index') }}">Cancel</a>

                    </div>
                </form>

            </div>
            {{-- End Card Body --}}
        </div>
        {{-- End Card --}}
    </div>
    {{-- End Container --}}





    @include('admin.template_pages_default.products-with-discounts')





</x-mylayouts.layout-for-app0>