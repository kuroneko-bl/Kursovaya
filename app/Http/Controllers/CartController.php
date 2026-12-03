<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        return view('cart.index', $this->cartViewData($request));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        if ($request->user()->is_admin) {
            return redirect()->route('catalog.index')
                ->withErrors(['cart' => 'Администратор не может оформлять заказы. Войдите как обычный пользователь.']);
        }

        abort_unless($product->is_active && $product->stock > 0, 404);

        $validated = $request->validate([
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:99'],
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);
        $cart = $request->session()->get('cart', []);
        $newQuantity = (int) ($cart[$product->id] ?? 0) + $quantity;

        if ($newQuantity > $product->stock) {
            return back()->withErrors([
                'cart' => 'В наличии только '.$product->stock.' шт. этого товара.',
            ]);
        }

        $cart[$product->id] = $newQuantity;
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Товар добавлен в корзину.');
    }

    public function remove(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        unset($cart[$product->id]);

        $request->session()->put('cart', $cart);

        return back()->with('success', 'Товар удалён из корзины.');
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        if ($request->user()->is_admin) {
            return redirect()->route('catalog.index')
                ->withErrors(['cart' => 'Администратор не может оформлять заказы.']);
        }

        $cartData = $this->cartViewData($request);

        if ($cartData['items'] === []) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Добавьте товары перед оформлением заказа.']);
        }

        return view('cart.checkout', $cartData);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        if ($request->user()->is_admin) {
            return redirect()->route('catalog.index')
                ->withErrors(['cart' => 'Администратор не может оформлять заказы.']);
        }

        $validated = $request->validate([
            'delivery_method' => ['required', 'in:pickup,delivery'],
            'delivery_address' => ['required_if:delivery_method,delivery', 'nullable', 'string', 'max:255'],
            'payment_method' => ['required', 'in:cash_on_delivery,card_on_delivery'],
            'comment' => ['nullable', 'string', 'max:500'],
        ], [
            'delivery_address.required_if' => 'Укажите адрес доставки.',
        ]);

        $cart = $request->session()->get('cart', []);

        if ($cart === []) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Корзина пуста.']);
        }

        try {
            $order = DB::transaction(function () use ($request, $validated, $cart): Order {
                $products = Product::query()
                    ->whereIn('id', array_keys($cart))
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $total = 0.0;
                $lines = [];

                foreach ($cart as $productId => $quantity) {
                    $product = $products->get((int) $productId);
                    $quantity = (int) $quantity;

                    if (! $product || $quantity < 1 || $product->stock < $quantity) {
                        throw ValidationException::withMessages([
                            'cart' => 'Остатки изменились. Проверьте количество товаров в корзине.',
                        ]);
                    }

                    $lineTotal = round((float) $product->price * $quantity, 2);
                    $total += $lineTotal;

                    $lines[] = [$product, $quantity, $lineTotal];
                }

                if ($lines === []) {
                    throw ValidationException::withMessages([
                        'cart' => 'Корзина пуста.',
                    ]);
                }

                $order = Order::query()->create([
                    'user_id' => $request->user()->id,
                    'number' => 'GS-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                    'status' => Order::STATUS_NEW,
                    'delivery_method' => $validated['delivery_method'],
                    'delivery_address' => $validated['delivery_address'] ?? null,
                    'payment_method' => $validated['payment_method'],
                    'comment' => $validated['comment'] ?? null,
                    'total' => round($total, 2),
                ]);

                foreach ($lines as [$product, $quantity, $lineTotal]) {
                    OrderItem::query()->create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'unit_price' => $product->price,
                        'quantity' => $quantity,
                        'line_total' => $lineTotal,
                    ]);

                    $product->decrement('stock', $quantity);
                }

                return $order;
            });
        } catch (QueryException $exception) {
            report($exception);

            return back()->withErrors([
                'cart' => 'Не удалось сохранить заказ. Повторите попытку.',
            ]);
        }

        $request->session()->forget('cart');

        return redirect()->route('orders.index')
            ->with('success', 'Заказ '.$order->number.' оформлен.');
    }

    private function cartViewData(Request $request): array
    {
        $cart = $request->session()->get('cart', []);

        $products = Product::query()
            ->whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0.0;

        foreach ($cart as $productId => $quantity) {
            $product = $products->get((int) $productId);
            $quantity = min((int) $quantity, (int) ($product?->stock ?? 0));

            if (! $product || $quantity < 1) {
                continue;
            }

            $lineTotal = round((float) $product->price * $quantity, 2);

            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'lineTotal' => $lineTotal,
            ];

            $total += $lineTotal;
        }

        return [
            'items' => $items,
            'total' => round($total, 2),
        ];
    }
}
