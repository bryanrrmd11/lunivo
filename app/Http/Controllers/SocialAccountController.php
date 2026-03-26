<?php

namespace App\Http\Controllers;

use App\Models\SocialAccount;
use Illuminate\Http\Request;

class SocialAccountController extends Controller
{
    public function index()
    {
        $accounts = SocialAccount::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('social-accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('social-accounts.create');
    }

    public function store(Request $request)
    {
        //
    }

    public function show(SocialAccount $socialAccount)
    {
        //
    }

    public function edit(SocialAccount $socialAccount)
    {
        //
    }

    public function update(Request $request, SocialAccount $socialAccount)
    {
        //
    }

    public function destroy(SocialAccount $socialAccount)
    {
        //
    }
}