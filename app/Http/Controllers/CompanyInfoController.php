<?php

namespace App\Http\Controllers;

use App\Models\TaxInfo;
use App\Models\CompanyInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CompanyInfoController extends Controller
{

    public function provinces()
    {
        $response = Http::withOptions(['verify' => false])
            ->get('https://lokaid.gilangpratama.id/states');

        return $response->json();
    }

    public function cities($provinceCode)
    {
        $response = Http::withOptions(['verify' => false])
            ->get("https://lokaid.gilangpratama.id/states/{$provinceCode}/cities");

        return $response->json();
    }


    public function index(Request $request)
    {
        $companyInfo = CompanyInfo::first();
        $taxInfo = TaxInfo::first();

        $industries = json_decode(file_get_contents(public_path('assets/json/industries.json')), true);

        return view('company_info.index', compact('companyInfo', 'industries', 'taxInfo'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'required|string|max:255',
            'phone'        => 'nullable|string|max:255',
            'email'        => 'nullable|email|max:255',
            'address'      => 'nullable|string',

            // ID & name (hidden via TomSelect)
            'province'     => 'nullable|string|max:255', // this is province_id
            'province_name'=> 'nullable|string|max:255',

            'city'         => 'nullable|string|max:255', // city_id
            'city_name'    => 'nullable|string|max:255',

            'industry'     => 'nullable|string|max:255',
            'company_size' => 'nullable|string|max:255',
        ]);

        $company = CompanyInfo::create([
            'company_name'  => $data['company_name'],
            'phone'         => $data['phone'],
            'email'         => $data['email'],
            'address'       => $data['address'],

            'province_id'   => $data['province'],
            'province_name' => $data['province_name'],

            'city_id'       => $data['city'],
            'city_name'     => $data['city_name'],

            'industry'      => $data['industry'],
            'company_size'  => $data['company_size'],
        ]);

        logActivity('Created a new company info', $company, [
            'company_name' => $company->company_name,
            'phone'        => $company->phone,
            'email'        => $company->email,
            'address'        => $company->address,
            'province_name'        => $company->province_name,
            'city_name'        => $company->city_name,
            'industry'        => $company->industry,
            'company_size'        => $company->company_size,
        ]);

        return back()->with('success', 'Company info added successfully.');
    }


    public function update(Request $request, $id)
    {
        $company = CompanyInfo::findOrFail($id);

        $data = $request->validate([
            'company_name'  => 'required|string|max:255',
            'phone'         => 'nullable|string|max:255',
            'email'         => 'nullable|email|max:255',
            'address'       => 'nullable|string',

            'province'      => 'nullable|string|max:255',
            'province_name' => 'nullable|string|max:255',

            'city'          => 'nullable|string|max:255',
            'city_name'     => 'nullable|string|max:255',

            'industry'      => 'nullable|string|max:255',
            'company_size'  => 'nullable|string|max:255',
        ]);

        $oldData = $company->only(['company_name', 'phone', 'email', 'address', 'province_name', 'city_name', 'industry', 'company_size']);

        $company->update([
            'company_name'  => $data['company_name'],
            'phone'         => $data['phone'],
            'email'         => $data['email'],
            'address'       => $data['address'],

            'province_id'   => $data['province'],
            'province_name' => $data['province_name'],

            'city_id'       => $data['city'],
            'city_name'     => $data['city_name'],

            'industry'      => $data['industry'],
            'company_size'  => $data['company_size'],
        ]);

        logActivity('Company info updated', $company, [
            'old' => $oldData,
            'new' => $company->only(['company_name', 'phone', 'email', 'address', 'province_name', 'city_name', 'industry', 'company_size']),
        ]);

        return back()->with('success', 'Company info updated successfully.');
    }


    public function uploadLogo(Request $request)
    {
        $request->validate([
            'company_logo' => 'required|image|mimes:png,jpg,jpeg,svg|max:2048',
        ]);

        // ambil data info company pertama
        $company = CompanyInfo::first();

        if (!$company) {
            $company = CompanyInfo::create([]);
        }

        // data lama (untuk log)
        $oldData = [
            'company_logo' => $company->company_logo,
        ];

        // hapus logo lama jika ada
        if ($company->company_logo && file_exists(public_path('uploads/company/' . $company->company_logo))) {
            unlink(public_path('uploads/company/' . $company->company_logo));
        }

        // nama file asli (as requested)
        $originalName = $request->file('company_logo')->getClientOriginalName();

        // simpan file dengan nama unik
        $filename = time() . '_' . $originalName;
        $request->company_logo->move(public_path('uploads/company'), $filename);

        // update database
        $company->update([
            'company_logo' => $filename
        ]);

        // log activity
        logActivity('Company logo updated', $company, [
            'old' => $oldData,
            'new' => [
                'company_logo' => $filename,
                'uploaded_original_name' => $originalName,
            ],
        ]);

        return back()->with('success', 'Company logo updated successfully.');
    }

    public function storeTaxInfo(Request $request)
    {
        $request->validate([
            'npwp_old' => 'nullable|string|max:20',
            'npwp_new' => 'nullable|string|max:20',
            'taxable_date' => 'nullable|date',
            'tax_person_name' => 'nullable|string|max:255',
            'tax_person_npwp_old' => 'nullable|string|max:20',
            'tax_person_npwp_new' => 'nullable|string|max:20',
        ]);

        $taxInfo = TaxInfo::create([
            'npwp_old' => $request->npwp_old,
            'npwp_new' => $request->npwp_new,
            'taxable_date' => $request->taxable_date,
            'tax_person_name' => $request->tax_person_name,
            'tax_person_npwp_old' => $request->tax_person_npwp_old,
            'tax_person_npwp_new' => $request->tax_person_npwp_new,
        ]);

        // 🔥 LOG ACTIVITY (CREATE)
        logActivity(
            'Tax info created',
            $taxInfo,
            [
                'new' => $taxInfo->only([
                    'npwp_old', 'npwp_new', 'taxable_date',
                    'tax_person_name', 'tax_person_npwp_old', 'tax_person_npwp_new'
                ]),
            ]
        );

        return back()->with('success', 'Tax info saved successfully.');
    }



    public function updateTaxInfo(Request $request, $id)
    {
        $request->validate([
            'npwp_old' => 'nullable|string|max:20',
            'npwp_new' => 'nullable|string|max:20',
            'taxable_date' => 'nullable|date',
            'tax_person_name' => 'nullable|string|max:255',
            'tax_person_npwp_old' => 'nullable|string|max:20',
            'tax_person_npwp_new' => 'nullable|string|max:20',
        ]);

        $taxInfo = TaxInfo::findOrFail($id);

        // Simpan data lama untuk log
        $oldData = $taxInfo->only([
            'npwp_old', 'npwp_new', 'taxable_date',
            'tax_person_name', 'tax_person_npwp_old', 'tax_person_npwp_new'
        ]);

        // Update
        $taxInfo->update([
            'npwp_old' => $request->npwp_old,
            'npwp_new' => $request->npwp_new,
            'taxable_date' => $request->taxable_date,
            'tax_person_name' => $request->tax_person_name,
            'tax_person_npwp_old' => $request->tax_person_npwp_old,
            'tax_person_npwp_new' => $request->tax_person_npwp_new,
        ]);

        // 🔥 LOG ACTIVITY (UPDATE) dengan old/new
        logActivity(
            'Tax info updated',
            $taxInfo,
            [
                'old' => $oldData,
                'new' => $taxInfo->only([
                    'npwp_old', 'npwp_new', 'taxable_date',
                    'tax_person_name', 'tax_person_npwp_old', 'tax_person_npwp_new'
                ]),
            ]
        );

        return back()->with('success', 'Tax info updated successfully.');
    }


}
