<x-mylayouts.layout-for-app>

    <body>

        <!-- breadcrumb part start-->
        <section class="breadcrumb_part single_product_breadcrumb">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb_iner">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb part end-->

        <!--================Single Product Area =================-->
        <div class="product_image_area">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="product_img_slide owl-carousel">
                            <div class="single_product_img">
                                <img src="{{ $data->getImage() }}" alt="#" class="img-fluid">
                            </div>
                            <div class="single_product_img">
                                <img src="{{ $data->getImage() }}" alt="#" class="img-fluid">
                            </div>
                            <div class="single_product_img">
                                <img src="{{ $data->getImage() }}" alt="#" class="img-fluid">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="single_product_text text-center">
                            <h3>{{ $data->product_title }}<br></h3>
                            <p>{{ $data->product_short_description }}</p>


                            <form class="form-group" action="{{ route('cart.store') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="card_area">
                                    <div class="product_count_area">
                                        <p>Quantity</p>
                                        <div class="product_count d-inline-block">
                                            <span class="product_count_item inumber-decrement"> <i
                                                    class="ti-minus"></i></span>
                                            <input class="product_count_item input-number" type="text" value="1" min="0"
                                                max="10">
                                            <span class="product_count_item number-increment"> <i
                                                    class="ti-plus"></i></span>
                                        </div>
                                        <p>${{ $data->getPrice() }}</p>
                                    </div>
                                    <div class="add_to_cart">
                                        <a href="#" class="btn_3" type="submit">add to cart</a>
                                        <button class="btn btn-black py-3 px-5" type="submit">Add to cart</button>
                                        <input type="hidden" name="product_id" value="{{ $data->id }}">
                                    </div>
                            </form>



                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </body>

</x-mylayouts.layout-for-app>
