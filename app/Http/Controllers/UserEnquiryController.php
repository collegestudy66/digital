<?php

namespace App\Http\Controllers;

use App\Models\UserEnquiry;
use App\Models\WebsiteAnalysis;
use Illuminate\Http\Request;

class UserEnquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());die;
        // $request->validate([
        //     'name'         => 'required',
        //     'email'        => 'required|email',
        //     'phone'        => 'required|min:9|max:15',
        //     'website_link' => 'nullable|url',
        // ]);

        UserEnquiry::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'website_link' => $request->website_link,
            // 'subject'      => $request->subject,
            'message'      => $request->message,
        ]);

        notify()->success('⚡️ Your Enquiry Submitted Successfully Team Will Connect ASAP!');
        return redirect('/');
    }

    public function budge_save(Request $request)
    {
        UserEnquiry::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'budget'  => $request->budget,
            'message' => $request->message,
        ]);

        notify()->success('⚡️ Your Enquiry Submitted Successfully Team Will Connect ASAP!');
        return redirect('/');
    }

    // for web development enquiry:
    public function web_enquiry(Request $request)
    {
        // dd($request->all());die;
        UserEnquiry::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'budget'  => 0,
            'message' => $request->message,
        ]);

        notify()->success('Your Enquiry Submitted Successfully Team Will Connect ASAP!');
        return redirect('/service');
    }

    //  for brand enquiry:
    public function brand_enquiry(Request $request)
    {
        // dd($request->all());die;
        UserEnquiry::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'website_link' => $request->website_link,
            'budget'       => 0,
            'message'      => $request->message,
        ]);

        notify()->success('Your Enquiry Submitted Successfully Team Will Connect ASAP!');
        return redirect('/service/brand');
    }

    public function graphic_enquiry(Request $request)
    {
        // dd($request->all());die;
        UserEnquiry::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'website_link' => $request->website_link,
            'message'      => $request->message,
        ]);

        notify()->success('Your Enquiry Submitted Successfully Team Will Connect ASAP!');
        return redirect('/service/graphic');
    }

    // social media services:
    public function seo_media_services(Request $request)
    {
        // dd($request->all());die;
        UserEnquiry::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'website_link' => null,
            'message'      => $request->message,
        ]);

        notify()->success('Your Enquiry Submitted Successfully Team Will Connect ASAP!');
        return redirect('/service/social_services');
    }

    //  Meta Enquiry:
    public function meta_enquiry(Request $request)
    {
        // dd($request->all());
        // die;
        UserEnquiry::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'website_link' => $request->website_link,
            'message'      => $request->message,
        ]);

        notify()->success('Your Enquiry Submitted Successfully Team Will Connect ASAP!');
        return redirect('/service/meta_ads');
    }

    // Website Analysis.
    public function website_analysis(Request $request)
    {

        // dd($request->all());
        WebsiteAnalysis::create([
            'goal'         => $request->goal,
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'company'      => $request->company,
            'website'      => $request->website,
            'target'       => $request->target,
            'service'      => $request->service,
            'form_title' => $request->form_title,
            'message'      => $request->message,
        ]);

        notify()->success('Your Enquiry Submitted Successfully Team Will Connect ASAP!');
        return redirect('/service/website_analysis');
    }

    /**
     * Display the specified resource.
     */
    public function show(UserEnquiry $userEnquiry)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UserEnquiry $userEnquiry)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, UserEnquiry $userEnquiry)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UserEnquiry $userEnquiry)
    {
        //
    }
}
