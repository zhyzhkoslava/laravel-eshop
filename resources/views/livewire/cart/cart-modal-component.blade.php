<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCart" aria-labelledby="offcanvasCartLabel" wire:ignore.self>
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasCartLabel">Cart</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        @if($cart = \App\Helpers\Cart\Cart::getCart())
            <div class="table-responsive">
                <table class="table offcanvasCart-table">
                    <tbody>

                    @foreach($cart as $product_id => $product_item)
                        <tr wire:key="{{$product_id}}">
                            <td class="product-img-td"><a href="{{route('product', $product_item['slug'])}}"><img
                                        src="{{asset($product_item['image'])}}" alt=""></a>
                            </td>
                            <td><a href="{{route('product', $product_item['slug'])}}">{{$product_item['title']}}</a></td>
                            <td>${{$product_item['price']}}</td>
                            <td>&times;{{$product_item['qty']}}</td>
                            <td>
                                <button class="btn btn-danger" wire:click="removeFromCart({{ $product_id }})"
                                        wire:loading.attr="disabled" wire:target="removeFromCart">
                                    <i class="fa-regular fa-circle-xmark"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach

                    </tbody>
                    <tfoot>
                    <tr>
                        <td colspan="4" class="text-end">Total:</td>
                        <td>${{\App\Helpers\Cart\Cart::getCartTotalSum()}}</td>
                    </tr>
                    </tfoot>
                </table>
            </div>

            <div class="text-end mt-3">
                <a wire:navigate href="{{ route('cart') }}" class="btn btn-outline-warning">Cart</a>
                <a wire:navigate href="{{ route('checkout') }}" class="btn btn-outline-secondary">Checkout</a>
            </div>
        @else
            <p>Cart is empty...</p>
        @endif

    </div>
</div>

