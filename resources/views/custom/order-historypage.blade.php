<x-mylayouts.layout-for-app>

    <table class="table">
        <thead>
            <tr>
                <th>Firstname</th>
                <th>Lastname</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>



            <tr>
                <td>John</td>
                <td>Doe</td>
                <td>john@example.com</td>
            </tr>


        </tbody>
        <div class="container">
            <div class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ( $orders as $data )
                        <tr>
                            <td>{{ $data->id }}</td>
                            <td>{{ $data->created_at }}</td>
                            <td>${{ $data->order_total }}</td>
                            <td>
                                <a class="btn btn-primary"
                                    href="{{ route('orders.show', ['id' => $data->id]) }}">Details</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>



</x-mylayouts.layout-for-app>