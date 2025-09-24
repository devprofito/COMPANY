<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth; // ← add this
use Illuminate\Http\Request;
use App\Models\CompanyManage;


class CompanyController extends Controller
{
    public function create()
    {
        return view('companyform');
    }
    public function inser_company_data(Request $request)
{

    $validated = $request->validate([
        'companyname' => 'required|string|max:255',
        'address'     => 'required|string',
        'industry'    => 'required|string',
    ]);
    $company = new CompanyManage;
    $company->companyname = $request->input('companyname');
    $company->user_id = Auth::user()->id;
    $company->address = $request->input('address');
    $company->industry = $request->input('industry');
    $company->status = 'active';
    $company->save();



   
    return redirect()->route('dashboard')->with('status', 'Company inserted successfully!');
}

public function showdata()
    {
       // $companies = CompanyManage::all();
       $a = 0;
        $a += 1;
        $companies =CompanyManage::where('user_id', auth()->id())->orderBy('id', 'desc')->get();
        return view('dashboard', compact('companies'));
    }

    public function edit($id)
    {
        $companies = CompanyManage::find($id);
        return view('company_edit', compact('companies'));
    }
    public function update_company(Request $request, $id)
    {

        $companies = CompanyManage::where('id', $id)->where('user_id', Auth::id())->first();
                        if (!$companies) {
                            return redirect('dashboard')->route('dashboard')
                                             ->with('status', 'Company not found or permission denied!');
                        }
      //  $companies = CompanyManage::find($id);
        $companies->companyname = $request->input('companyname');
        $companies->user_id = Auth::user()->id;
        $companies->address = $request->input('address');
        $companies->industry = $request->input('industry');
        $companies->status = $request->input('status');
        $companies->update();
       
        return redirect()->route('dashboard')->with('status', 'Company Updated Successfully!');
     
    }
    public function company_Status($id)
{
   
    $company = CompanyManage::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->first();

if (!$company) {
    return redirect()->route('dashboard')
                     ->with('status', 'Company not found or permission denied!');
}


    // Toggle active/inactive
    $company->status = $company->status === 'active' ? 'inactive' : 'active';
    $company->save();

    return redirect()->route('dashboard')->with('status', 'Company status updated successfully!');
}
}
