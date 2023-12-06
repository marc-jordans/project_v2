<x-mylayouts.layout-for-app0>

    <section class="ftco-section ftco-cart">
        <div class="container">
            <div class="row">
                <div class="col-md-12 ftco-animate">
                    <div class="cart-list">
                        <table class="table">
                            <thead class="thead-primary">
                                <tr class="text-center">
                                    <th>&nbsp;</th>
                                    <th>&nbsp;</th>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>


                                @foreach ($cart_data as $data)

                                <tr class="text-center">
                                    <td class="product-remove">

                                        <form class="form-group"
                                            action="{{ route('cart.destroy', ['id' => $data->pivot->id]) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-default" type="submit"><span
                                                    class="ion-ios-close"></span></button>
                                            <input type="hidden" name="cart_id" value="{{ $data->pivot->id }}">

                                        </form>


                                        {{-- <a href="#"><span class="ion-ios-close"></span></a> --}}
                                    </td>

                                    <td class="image-prod">
                                        <div class="img" style="background-image:url('{{ $data->getImage() }}');"></div>
                                    </td>

                                    <td class="product-name">
                                        <h3>{{ $data->product_title }}</h3>
                                    </td>

                                    <td class="price">${{ $data->getPrice() }}</td>

                                    <td class="quantity">
                                        <div class="input-group mb-3">
                                            <input type="text" name="quantity"
                                                class="quantity form-control input-number"
                                                value="{{ $data->pivot->cart_quantity }}" min="1" max="100">
                                        </div>
                                    </td>

                                    <td class="total">${{ $data->getCartQuantityPrice() }}</td>
                                </tr><!-- END TR-->

                                @endforeach


                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col col-lg-5 col-md-6 mt-5 cart-wrap ftco-animate">
                    <div class="cart-total mb-3">
                        <h3>Cart Totals</h3>
                        <p class="d-flex">
                            <span>Subtotal</span>
                            <span>${{ $cart_data->getSubTotal() }}</span>
                        </p>
                        <p class="d-flex">
                            <span>Delivery</span>
                            <span>$0.00</span>
                        </p>
                        <p class="d-flex">
                            <span>Discount</span>
                            <span>$3.00</span>
                        </p>
                        <hr>
                        <p class="d-flex total-price">
                            <span>Total</span>
                            <span>${{ $cart_data->getSubTotal() }}</span>
                        </p>
                    </div>
                    <p class="text-center"><a href="{{ route('checkout.index')}}"
                            class="btn btn-primary py-3 px-4">Proceed to
                            Checkout</a></p>
                </div>
            </div>
        </div>
    </section>

</x-mylayouts.layout-for-app0>