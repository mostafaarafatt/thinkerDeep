<?php

namespace App\Services;

use App\Models\Cart;
use Illuminate\Session\SessionManager;
use Illuminate\Support\Facades\Auth;

class CartService
{
    protected $session;
    protected $cart;

    public function __construct(SessionManager $session)
    {
        $this->session = $session;

        $this->session->block(5); // @phpstan-ignore-line

        $this->cart = $this->getCart();
    }

    protected function getCart()
    {
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())
                ->where('merged_at', null)
                ->first();

            $sessionCartId = $this->session->get('cart_id');
            if ($sessionCartId) {
                $sessionCart = Cart::find($sessionCartId);

                if ($sessionCart) {
                    if (!$cart) {
                        $sessionCart->update(['user_id' => Auth::id()]);
                        $this->session->forget('cart_id');
                        return $sessionCart;
                    }
                }

                $this->mergeCarts($sessionCart, $cart);
                $this->session->forget('cart_id');
            }

            if (!$cart) {
                $cart = Cart::create(['user_id' => Auth::id()]);
            }

            return $cart;
        }

        $cartId = $this->session->get('cart_id');
        if ($cartId) {
            $cart = Cart::find($cartId);
            if ($cart) {
                return $cart;
            }
        }

        $cart = Cart::create(['session_id' => $this->session->getId()]);
        $this->session->put('cart_id', $cart->id);
        return $cart;
    }

    protected function mergeCarts(Cart $sessionCart, Cart $userCart)
    {
        foreach ($sessionCart->items()->get() as $item){

            $existingItem = $userCart->items()->where('product_id', $item->product_id)
                ->where('options', json_encode($item->options))->first();

            if ($existingItem){
                $existingItem->update(['quantity' => $existingItem->quantity + $item->quantity]);
            } else {
                $userCart->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'options' => $item->options,
                ]);
            }
        }

        $sessionCart->update(['merged_at' => now()]);
    }
}
