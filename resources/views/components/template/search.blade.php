<div class="product_sidebar">
    <div class="single_sedebar">
        <form action="{{ route('store.index') }}" method="GET">
            <input type="text" name="search" placeholder="Search keyword">

            <div class="row">
                <div class="col-md-4">
                    <input type="submit" name="search-btn">
                </div>
            </div>

            <i class="ti-search"></i>
        </form>
    </div>