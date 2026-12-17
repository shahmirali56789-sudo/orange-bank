<?php

namespace App\Http\Controllers;

use App\Models\BankCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CardController extends Controller
{
    public function index()
    {
        $cards = auth()->user()->cards()->get();
        return view('customer.cards.index', compact('cards'));
    }

    // Nayi card generate karo
    public function store(Request $request)
    {
        $user = auth()->user();
        $account = $user->primaryAccount;

        if (!$account) {
            return back()->withErrors(['card' => 'No bank account found!']);
        }

        // Ek user max 2 cards rakh sakta hai (limit)
        if ($user->cards()->count() >= 2) {
            return back()->withErrors(['card' => 'Maximum 2 cards allowed.']);
        }

        $cvv = str_pad(random_int(100, 999), 3, '0', STR_PAD_LEFT);

        BankCard::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'card_number_masked' => BankCard::generateCardNumber(),
            'cardholder_name' => strtoupper($user->full_name),
            'expiry_month' => '12',
            'expiry_year' => now()->addYears(5)->format('Y'),
            'cvv_hash' => Hash::make($cvv),
            'card_type' => $request->input('card_type', 'debit'),
            'network' => 'visa',
            'daily_limit' => 5000,
        ]);

        return back()->with('success', '🎉 New card generated! CVV: ' . $cvv . ' (save it!)');
    }

    // Card freeze/unfreeze karo
    public function toggleFreeze($id)
    {
        $card = BankCard::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $card->update(['is_frozen' => !$card->is_frozen]);

        return back()->with('success', $card->is_frozen ? '❄️ Card frozen' : '✅ Card unfrozen');
    }
}