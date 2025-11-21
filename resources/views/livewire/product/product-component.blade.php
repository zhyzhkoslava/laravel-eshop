<div>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="breadcrumbs">
                    <ul>
                        <li><a wire:navigate href="{{ route('home') }}">Home</a></li>
                        @foreach($breadcrumbs as $breadcrumb_slug => $breadcrumb_title)
                            <li><a href="{{ route('category', $breadcrumb_slug) }}" wire:navigate>{{ $breadcrumb_title }}</a></li>
                        @endforeach
                        <li><span>{{ $product->title }}</span></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-5 col-lg-4 mb-3">
                <div class="bg-white h-100">
                    <div id="carouselExampleFade" class="carousel carousel-dark slide carousel-fade">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="{{asset($product->getImage())}}" class="d-block w-100" alt="...">
                            </div>
                            @foreach($product->gallery as $key => $gallery)
                                <div class="carousel-item">
                                    <img src="{{asset($gallery)}}" class="d-block w-100" alt="...">
                                </div>
                            @endforeach
                        </div>
                        @if($product->gallery)
                            <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carouselExampleFade" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button"
                                    data-bs-target="#carouselExampleFade" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        @else

                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-7 col-lg-8 mb-3">
                <div class="bg-white product-content p-3 h-100">
                    <h1 class="section-title h3"><span>{{ $product->title }}</span></h1>

                    <div class="product-price">
                        @if($product->old_price)
                            <small>${{$product->old_price}}</small>
                        @endif
                        ${{$product->price}}
                    </div>

                    <p>{{$product->excerpt}}</p>

                    <div class="product-add2cart">
                        <div class="input-group">
                            <input type="number" class="form-control" value="{{$qty}}" min="1" wire:model="qty">
                            <button class="btn btn-warning"
                                    wire:click="add2Cart({{$product->id}}, true)"
                                    wire:loading.attr="disabled">
                                <i class="fas fa-shopping-cart"></i>
                                <span>Add to cart</span>
                                <div wire:loading wire:target="add2Cart({{$product->id}})">
                                    <div class="spinner-grow spinner-grow-sm" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </button>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-lg-4 mb-2">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fa-solid fa-shield-halved"></i> Guarantee
                                    </h5>
                                    <ul class="list-unstyled">
                                        <li>Guarantee 1 year</li>
                                        <li>14 day returning</li>
                                        <li>Quality Guaranteed</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 mb-2">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fa-solid fa-truck-fast"></i> Delivery</h5>
                                    <ul class="list-unstyled">
                                        <li>Delivery</li>
                                        <li>Mail</li>
                                        <li>Takeaway</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 mb-2">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fa-regular fa-credit-card"></i> Check Out</h5>
                                    <ul class="list-unstyled">
                                        <li>Cash</li>
                                        <li>Card</li>
                                        <li>VISA/MasterCard</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <div class="product-content-details bg-white p-4">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="description-tab" data-bs-toggle="tab"
                                    data-bs-target="#description-tab-pane" type="button" role="tab"
                                    aria-controls="description-tab-pane" aria-selected="true">Description</button>
                        </li>
                        @if($attributes->isNotEmpty())
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="features-tab" data-bs-toggle="tab"
                                    data-bs-target="#features-tab-pane" type="button" role="tab"
                                    aria-controls="features-tab-pane" aria-selected="false">Features</button>
                        </li>
                        @endif
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="description-tab-pane" role="tabpanel"
                             aria-labelledby="description-tab" tabindex="0">
                            {!! $product->content !!}
                        </div>
                        @if($attributes->isNotEmpty())
                        <div class="tab-pane fade" id="features-tab-pane" role="tabpanel"
                             aria-labelledby="features-tab" tabindex="0">
                            <table class="table">
                                <tbody>
                                @foreach($attributes as $attribute)
                                    <tr>
                                        <th scope="row">{{$attribute->filter_groups_title}}</th>
                                        <td>{{$attribute->filters_title}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="new-products">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="section-title">
                        <span>Related Products</span>
                    </h2>
                </div>
            </div>

            <div class="owl-carousel owl-theme owl-carousel-full" wire:ignore>
                @foreach($related_products as $product)
                    <div wire:key="{{$product->id}}">
                        @include('includes.product-card')
                    </div>
                @endforeach
            </div>

        </div>
    </section>

</div>

@script
<script>
    $(function () {

        $(".owl-carousel-full").owlCarousel({
            margin: 20,
            responsive: {
                0: {
                    items: 1
                },
                500: {
                    items: 2
                },
                700: {
                    items: 3
                },
                1000: {
                    items: 4
                }
            }
        });

    });
</script>
@endscript
