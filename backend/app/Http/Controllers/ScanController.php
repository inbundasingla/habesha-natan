<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\ProcessProductRestockAction;
use App\Actions\ProcessProductSaleAction;
use App\Http\Requests\RestockProductRequest;
use App\Http\Requests\SellProductRequest;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScanController extends Controller
{
    public function __construct(
        private readonly ProcessProductSaleAction $processSale,
        private readonly ProcessProductRestockAction $processRestock,
    ) {}

    public function index(Request $request): View
    {
        $product = null;

        if ($request->query('p')) {
            $product = Product::find((int) $request->query('p'));
        } elseif ($request->query('ean')) {
            $product = Product::where('ean', $request->query('ean'))->first();
        }

        return view('scan.index', ['product' => $product]);
    }

    public function sellForm(Product $product): View
    {
        return view('scan.sell', ['product' => $product]);
    }

    public function sell(SellProductRequest $request, Product $product): RedirectResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            abort(403);
        }
        $quantity = (int) $request->validated('quantity');
        $adminOverride = $user->isAdmin() && $quantity > $product->stock_quantity;
        $result = $this->processSale->execute(
            $product,
            $user,
            $quantity,
            $adminOverride,
        );

        $msg = $result['type'] === 'adjustment'
            ? "Admin override: recorded {$result['quantity']} unit(s) as adjustment. Stock: {$result['new_stock']}"
            : "Sold {$result['quantity']} unit(s). Stock: {$result['new_stock']}";

        return redirect()
            ->route('scan.index')
            ->with('success', $msg);
    }

    public function restockForm(Product $product): View
    {
        return view('scan.restock', ['product' => $product]);
    }

    public function restock(RestockProductRequest $request, Product $product): RedirectResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            abort(403);
        }
        $result = $this->processRestock->execute(
            $product,
            $user,
            (int) $request->validated('quantity'),
        );

        return redirect()
            ->route('scan.index')
            ->with('success', "Restocked {$result['quantity']} unit(s). Stock: {$result['new_stock']}");
    }
}
