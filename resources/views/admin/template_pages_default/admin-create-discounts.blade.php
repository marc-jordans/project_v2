<x-mylayouts.layout-for-app0>



    <div class="container">
        {{-- Start Row --}}
        <div class="row">
            {{-- Left Column --}}
            <div class="col-md-4">
                <div class="card p-3 my-5">
                    <div class="mycontent">
                        <h2>Create Discounts</h2>
                    </div>

                    <hr>

                    <form action="{{ route('admin.discounts.store') }}" method="POST">
                        @csrf
                        @method('POST')

                        <div class="form-group">
                            <label for="discount_title">Discount Title:</label>
                            <input type="text" class="form-control" id="discount_title" name="discount_title" required>
                        </div>
                        <div class="form-group">
                            <label for="discount_percent">Discount Percent:</label>
                            <input type="number" min="0" max="95" class="form-control" id="discount_percent"
                                name="discount_percent" value="0" required>
                        </div>


                        <p>Is discount active?</p>
                        <div class="form-group">
                            <div class="form-check-inline">
                                <label class="form-check-label">
                                    <input type="radio" class="form-check-input" value="1" name="discount_is_active"
                                        checked>Yes
                                </label>
                            </div>
                            <div class="form-check-inline">
                                <label class="form-check-label">
                                    <input type="radio" class="form-check-input" value="0" name="discount_is_active">No
                                </label>
                            </div>
                        </div>



                        <button type="submit" class="btn btn-primary">Save</button>
                        <a class="btn btn-danger" href="{{ route('admin.discounts.index') }}">Cancel</a>
                    </form>



                </div>
            </div>
            {{-- Right Column --}}
            {{-- Scroll source: https://www.geeksforgeeks.org/making-a-div-vertically-scrollable-using-css/ --}}

            {{-- End Right Column --}}
            <div class="col-md-8">
                <div class="card p-3 my-5">
                    <div class="jumbotron">
                        <h1>Create Discounts</h1>
                        <p>Bootstrap is the most popular HTML, CSS...</p>
                    </div>
                </div>

            </div>
        </div>
        {{-- End Row --}}
    </div>



    <div class="container">
        <div class="card p-3 my-5">
            <div style="
                               height: 375px;
        overflow-x: hidden;
        overflow-y: auto;" class="mycontent">
                <h2>View discounts</h2>
                <hr>
                <div class="table-responsive">

                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Title</th>
                                <th>Percent</th>
                                <th>Active?</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @php($count = 1)
                            @foreach ($discount_data as $data)
                            <tr>
                                <td>{{ $count }}</td>
                                <td>{{ $data->discount_title }}</td>
                                <td>{{ $data->discount_percent }}%</td>
                                <td>YES (Test)</td>
                                <td>
                                    <a class="btn btn-success btn-sm"
                                        href="{{ route('admin.discounts.edit', ['discount' => $data->id]) }}">Edit</a>
                                </td>
                            </tr>
                            @php($count++)
                            @endforeach





                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>







</x-mylayouts.layout-for-app0>
