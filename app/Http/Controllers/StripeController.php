<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\MOdels\Paiment;
use Auth;

class StripeController extends Controller
{
    public function checkout()
    {
        return view('checkout');
    }

    public function createCheckoutSession(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        $paiment=new paiment;

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Produit Test',
                    ],
                    'unit_amount' => 1000, // 100 USD
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('checkout.success'),
            'cancel_url' => route('checkout.cancel'),
        ]);

        if (!Auth::check()) {
    return redirect()->route('login');
}
        $paiment = new Paiment();
        $paiment->name =  $request->name;
       $paiment->email = $request->email;
        $paiment->numcard="4242 4242 4242 4242";
        $paiment->datecard="12 / 26";
       $paiment->cvccard="123";
       $paiment->montant="100.00";
      $paiment->date = now()->format('Y-m-d');
$paiment->heure = now()->format('H:i:s');
       
       $paiment->save();



        return redirect($session->url);
    }

    public function success()
    {
        return 'Paiement réussi';
    }

    public function cancel()
    {
        return 'Paiement annulé';
    }
    public function getPaiment(){
        $paiment=paiment::all();
        return view('/paiment',['data'=>$paiment]);
    }
}


