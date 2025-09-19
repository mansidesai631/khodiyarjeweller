<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed.'], 422);
        }

        // Example: just send mail (configure your mail settings)
        // Mail::to('your@email.com')->send(new ContactMail($data));
    
        return response()->json(['message' => 'Thank you for contacting us!']);
    }
}
