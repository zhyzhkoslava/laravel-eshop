<?php

namespace App\Livewire\Admin\Product;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
#[title('Products')]
class ProductIndexComponent extends Component
{
    use WithPagination;

    public function deleteProduct(Product $product)
    {
        try {
            $image = $product->image;
            $gallery = $product->gallery;

            DB::beginTransaction();

            DB::table('product_filters')
                ->where('product_id', $product->id)
                ->delete();

            $product->delete();
            DB::commit();

            if ($image) {
                $relativePath = str_replace('uploads/', '', $product->image);
                Storage::disk('public_uploads')->delete($relativePath);
            }

            if ($gallery) {
                $relativePath = str_replace('uploads/', '', $product->gallery);
                Storage::disk('public_uploads')->delete($relativePath);
            }

            $this->js("toastr.success", "Product deleted!");
            return;
        } catch (\Exception $e)
        {
            DB::rollBack();
            Log::error($e->getMessage());
            $this->js("toastr.error", "Error deleting product!");
        }

    }

    public function render()
    {
        $products = Product::query()
            ->with('category')
            ->orderBy('id','DESC')
            ->paginate();

        return view('livewire.admin.product.product-index-component', compact('products'));
    }
}
