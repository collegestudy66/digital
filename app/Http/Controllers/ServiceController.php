<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PpcService;

class ServiceController extends Controller
{
    public function index()
    {
        return view('frontnd.service.web-development');
    }

    public function brand_managment()
    {
        return view('frontnd.service.brand-managment');
    }
    public function graphic_design()
    {
        return view('frontnd.service.graphic-design');
    }

    public function seo_services()
    {
        return view('frontnd.service.seo-services');
    }
    public function social_services()
    {
        return view('frontnd.service.social-modeia-services');
    }

    public function ppc_services()
    {
        return view('frontnd.service.ppc-service');
    }

    public function meta_ads()
    {
        return view('frontnd.service.meta-ads');
    }
    public function website_analysis()
    {
        return view('frontnd.service.website-analysis');
    }

    public function ppc_userdetails(Request $request)
    {
        // dd($Requ)
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'website' => 'nullable',
            'description' => 'nullable'
        ]);

        PpcService::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'website' => $request->website,
            'description' => $request->description,
        ]);
        notify()->success('Your Enquiry Submitted Successfully Team Will Connect ASAP!');
        return redirect('/service/ppc_services');
    }
}
