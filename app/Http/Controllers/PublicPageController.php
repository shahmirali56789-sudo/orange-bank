<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class PublicPageController extends Controller
{
    public function features()
    {
        return view('public.features');
    }

    public function cards()
    {
        return view('public.cards');
    }

    public function security()
    {
        return view('public.security');
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function storeContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|min:10',
        ]);

        Contact::create($data);

        return back()->with('success', '✅ Message sent successfully! We will reply within 24 hours.');
    }
}