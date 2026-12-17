<?php

namespace App\Http\Controllers;

use App\Models\SavingsGoal;
use Illuminate\Http\Request;

class SavingsGoalController extends Controller
{
    public function index()
    {
        $goals = SavingsGoal::where('user_id', auth()->id())->get();
        return view('customer.savings.index', compact('goals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'target_amount' => 'required|numeric|min:1',
        ]);

        SavingsGoal::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'target_amount' => $request->target_amount,
        ]);

        return back()->with('success', 'Savings Goal Created! 🎯');
    }

    // Demo function: Goal me $100 add karne ke liye
    public function addFunds($id)
    {
        $goal = SavingsGoal::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        
        $goal->current_amount += 100; // Demo ke liye fixed $100 add kar rahe hain
        
        if ($goal->current_amount >= $goal->target_amount) {
            $goal->status = 'completed';
        }
        
        $goal->save();
        return back()->with('success', 'Added $100 to your goal! 🚀');
    }
}