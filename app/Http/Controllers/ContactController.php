<?php
namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Store Form Data
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        Contact::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'company'       => $request->company,
            'website_url'   => $request->website_url,
            'service'       => $request->service,
            'description'   => $request->description,
            'hear_about_us' => $request->hear_about_us,
        ]);

        notify()->success('⚡️ Your Enquiry Submitted Successfully Team Will Connect ASAP!');
        return redirect('/service/brand');
    }
}
