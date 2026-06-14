<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'source' => ['nullable', 'string', 'max:40'],
        ]);

        NewsletterSubscriber::firstOrCreate(
            ['email' => $data['email']],
            ['source' => $data['source'] ?? 'footer']
        );

        return back()->with('newsletter_success', 'Email tersimpan. Newsletter database bisa dilihat di dashboard.');
    }
}
