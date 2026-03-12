<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\JobLevel;
use App\Models\Karyawan;
use App\Models\ClassModel;
use App\Models\JobPosition;
use App\Models\Organization;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeListController extends Controller
{
    public function index(Request $request)
    {
        return view('employee_list.index');
    }

    public function data()
    {
        $karyawans = Karyawan::with([
                'employmentInfo',
                'employmentInfo.organization',
                'employmentInfo.jobPosition',
                'employmentInfo.jobLevel',
            ])
            ->get()
            ->map(function ($k) {
                $e = $k->employmentInfo;

                return [
                    'id'            => $k->id,
                    'name'          => $k->name,
                    'employee_id'   => $e->employee_id ?? '-',
                    'organization'  => $e->organization->name ?? '-',
                    'job_position'  => $e->jobPosition->name ?? '-',
                    'job_level'     => $e->jobLevel->name ?? '-',
                    'email'         => $k->email ?? '-',
                    'image'         => $k->image_url ?? '',
                ];
            });

        return response()->json($karyawans);
    }


    public function create()
    {
        return view('employee_list.create', [
            'organizations' => Organization::all(),
            'job_positions'     => JobPosition::all(),
            'job_levels'        => JobLevel::all(),
            'grades'        => Grade::all(),
            'karyawans'     => Karyawan::all(), // untuk dropdown manager
            'classes'     => ClassModel::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // PERSONAL
            'name' => 'required|string',
            'email' => 'nullable|email|unique:karyawans,email',
            'phone_number' => 'nullable|string|unique:karyawans,phone_number',
            'nik' => 'nullable|digits:16|unique:karyawans,nik',
            'place_of_birth' => 'nullable|string',
            'birthdate' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'marital_status' => 'nullable|string',
            'blood_type' => 'nullable|string',
            'religion' => 'nullable|string',
            'passport_number' => 'nullable|string',
            'passport_expiry_date' => 'nullable|date',
            'postal_code' => 'nullable|string|max:10',
            'citizen_address' => 'nullable|string',
            'residential_address' => 'nullable|string',

            // EMPLOYMENT
            'employee_id' => 'nullable|string|max:50|unique:employment_infos,employee_id',
            'employment_status' => 'nullable|string',
            'join_date' => 'nullable|date',
            'organization_id' => 'nullable|exists:organizations,id',
            'job_position_id' => 'nullable|exists:job_positions,id',
            'job_level_id' => 'nullable|exists:job_levels,id',
            'class_id' => 'nullable|exists:class_models,id',
            'manager_id' => 'nullable|exists:karyawans,id',
            'approval_line_id' => 'nullable|exists:karyawans,id',

            // PAYROLL
            'basic_salary' => 'nullable|numeric',
            'salary_type' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'account_number' => 'nullable|regex:/^[0-9]+$/|max:30',
            'holder_name' => 'nullable|string',
        ]);


        // Jika same_address aktif → copy data
        if ($request->same_address === 'on') {
            $validated['residential_address'] = $validated['citizen_address'];
        }

        try {

            DB::beginTransaction();

            // Buat data Karyawan (parent)
            $karyawan = Karyawan::create([
                'name' => $validated['name'],
                'email' => $validated['email'] ?? null,
                'phone_number' => $validated['phone_number'] ?? null,
                'nik' => $validated['nik'] ?? null,
                'place_of_birth' => $validated['place_of_birth'] ?? null,
                'birthdate' => $validated['birthdate'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'marital_status' => $validated['marital_status'] ?? null,
                'blood_type' => $validated['blood_type'] ?? null,
                'religion' => $validated['religion'] ?? null,
                'passport_number' => $validated['passport_number'] ?? null,
                'passport_expiry_date' => $validated['passport_expiry_date'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                'citizen_address' => $validated['citizen_address'] ?? null,
                'residential_address' => $validated['residential_address'] ?? null,
            ]);

            // Employment relation
            $karyawan->employmentInfo()->create([
                'employee_id' => $validated['employee_id'] ?? null,
                'employment_status' => $validated['employment_status'] ?? null,
                'join_date' => $validated['join_date'] ?? null,
                'organization_id' => $validated['organization_id'] ?? null,
                'job_position_id' => $validated['job_position_id'] ?? null,
                'job_level_id' => $validated['job_level_id'] ?? null,
                'class_id' => $validated['class_id'] ?? null,
                'manager_id' => $validated['manager_id'] ?? null,
                'approval_line_id' => $validated['approval_line_id'] ?? null,
            ]);

            // Payroll relation
            $karyawan->payrollInfo()->create([
                'basic_salary' => $validated['basic_salary'] ?? null,
                'salary_type' => $validated['salary_type'] ?? null,
                'bank_name' => $validated['bank_name'] ?? null,
                'account_number' => $validated['account_number'] ?? null,
                'holder_name' => $validated['holder_name'] ?? null,
            ]);

            DB::commit();

            logActivity(
                'Created a new employee',
                $karyawan,
                [
                    'employee_id' => $karyawan->id,
                    'name'        => $karyawan->name,
                    'email'       => $karyawan->email,
                    'created_by'  => auth()->user()->name ?? '-'
                ]
            );


            return redirect()
                ->route('employee_list.index')
                ->with('success', 'Employee created successfully.');

        } catch (\Throwable $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to create employee: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $karyawan = Karyawan::with(['employmentInfo', 'payrollInfo'])->findOrFail($id);

        return view('employee_list.personal-detail', compact('karyawan'));
    }

    public function updatePersonal(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        // ==========================
        // VALIDATION
        // ==========================
        $validated = $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'phone_number'    => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]*$/'],
            'email'           => ['required', 'email', 'max:255', 'unique:karyawans,email,' . $id],
            'place_of_birth'  => ['nullable', 'string', 'max:255'],
            'birthdate'       => ['nullable', 'date', 'before:tomorrow'],
            'gender'          => ['nullable', 'in:Male,Female,Other'],
            'marital_status'  => ['nullable', 'string', 'max:255'],
            'blood_type'      => ['nullable', 'string', 'max:3'],
            'religion'        => ['nullable', 'string', 'max:100'],
        ]);

        // ==========================
        // DATA CLEANING & NORMALIZATION
        // ==========================
        foreach ($validated as $key => $val) {
            if (is_string($val)) {
                $validated[$key] = trim($val);
            }
        }

        if (isset($validated['email'])) {
            $validated['email'] = strtolower($validated['email']);
        }

        if (!empty($validated['birthdate'])) {
            $validated['birthdate'] = \Carbon\Carbon::parse($validated['birthdate'])->format('Y-m-d');
        }

        // ==========================
        // DETECT CHANGES (Untuk log)
        // ==========================
        $originalData = $karyawan->only([
            'name',
            'phone_number',
            'email',
            'place_of_birth',
            'birthdate',
            'gender',
            'marital_status',
            'blood_type',
            'religion'
        ]);

        $changes = [];
        foreach ($validated as $key => $newValue) {
            $oldValue = $originalData[$key] ?? null;

            if ($oldValue != $newValue) {
                $changes[$key] = [
                    'old' => $oldValue,
                    'new' => $newValue
                ];
            }
        }

        // ==========================
        // UPDATE DATA
        // ==========================
        $karyawan->fill($validated);
        $karyawan->save();

        // ==========================
        // LOG ACTIVITY
        // ==========================
        if (!empty($changes)) {
            logActivity(
                'Updated personal employee data',
                $karyawan,
                [
                    'employee_id' => $karyawan->employmentInfo->employee_id,
                    'name'        => $karyawan->name,
                    'changed_by'  => auth()->user()->name ?? 'system',
                    'changes'     => $changes, // Catat perubahan field
                ]
            );
        } else {
            logActivity(
                'Update personal employee data attempted but no changes found',
                $karyawan,
                [
                    'employee_id' => $karyawan->employmentInfo->employee_id,
                    'name'        => $karyawan->name,
                    'changed_by'  => auth()->user()->name ?? 'system',
                ]
            );
        }

        // ==========================
        // REDIRECT
        // ==========================
        return redirect()
            ->route('employee_list.personal-detail', $id)
            ->with('success', 'Personal data updated successfully.');
    }

    public function updateIdentity(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        // =============== VALIDATION ===============
        $validated = $request->validate([
            'nik'                   => ['nullable', 'digits:16', 'unique:karyawans,nik,' . $id],
            'passport_number'       => ['nullable', 'string', 'max:255'],
            'passport_expiry_date'  => ['nullable', 'date'],
            'postal_code'           => ['nullable', 'string', 'max:10'],
            'citizen_address'       => ['nullable', 'string'],
            'residential_address'   => ['nullable', 'string'],
        ]);

        // =============== SAME ADDRESS HANDLING ===============
        // Jika checkbox dicentang → residential_address ikut citizen_address
        if ($request->has('same_address')) {
            $validated['residential_address'] = $validated['citizen_address'];
        }

        // Normalize date
        if (!empty($validated['passport_expiry_date'])) {
            $validated['passport_expiry_date'] = \Carbon\Carbon::parse($validated['passport_expiry_date'])->format('Y-m-d');
        }

        // Detect original data
        $original = $karyawan->only([
            'nik', 'passport_number', 'passport_expiry_date',
            'postal_code', 'citizen_address', 'residential_address'
        ]);

        $changes = [];
        foreach ($validated as $key => $val) {
            if ($original[$key] != $val) {
                $changes[$key] = [
                    'old' => $original[$key],
                    'new' => $val
                ];
            }
        }

        // Update model
        $karyawan->update($validated);

        // Log activity
        if (!empty($changes)) {
            logActivity('Updated employee identity & address', $karyawan, [
                'employee_id' => $karyawan->employmentInfo->employee_id,
                'name'        => $karyawan->name,
                'changed_by'  => auth()->user()->name ?? 'system',
                'changes'     => $changes
            ]);
        }

        return redirect()
            ->route('employee_list.personal-detail', $id)
            ->with('success', 'Identity & Address updated successfully.');
    }

    public function showEmployment($id)
    {
        $karyawan = Karyawan::with(['employmentInfo', 'payrollInfo'])->findOrFail($id);
        $organizations = Organization::all();
        $jobpositions = JobPosition::all();
        $joblevels = JobLevel::all();
        $classes = ClassModel::all();
        $karyawans = Karyawan::all();

        return view('employee_list.employment-detail', compact('karyawan', 'organizations', 'jobpositions', 'joblevels', 'classes', 'karyawans'));
    }


    public function updateEmployment(Request $request, $id)
    {
        // Ambil data karyawan + employmentInfo
        $karyawan = Karyawan::with('employmentInfo')->findOrFail($id);

        // Employment record wajib ada
        $employment = $karyawan->employmentInfo;

        if (!$employment) {
            return back()->withErrors(['employment' => 'Employment record not found.']);
        }

        // =============== VALIDATION ===============
        $validated = $request->validate([
            'employee_id'        => ['required', 'string', 'max:50'],
            'organization_id'    => ['required', 'exists:organizations,id'],
            'job_position_id'    => ['required', 'exists:job_positions,id'],
            'job_level_id'       => ['required', 'exists:job_levels,id'],
            'employment_status'  => ['required', 'in:Permanent,Contract,Probation,Intern'],
            'join_date'          => ['required', 'date'],
            'class_id'           => ['required', 'exists:class_models,id'],
            'approval_line_id'   => ['required', 'exists:karyawans,id'],
            'manager_id'         => ['required', 'exists:karyawans,id'],
        ]);

        // Normalize date
        $validated['join_date'] = \Carbon\Carbon::parse($validated['join_date'])->format('Y-m-d');

        // =============== CHANGE DETECTION ===============
        $original = $employment->only([
            'employee_id', 'organization_id', 'job_position_id',
            'job_level_id', 'employment_status', 'join_date',
            'class_id', 'approval_line_id', 'manager_id'
        ]);

        $changes = [];
        foreach ($validated as $key => $val) {
            if ((string) $original[$key] !== (string) $val) {
                $changes[$key] = [
                    'old' => $original[$key],
                    'new' => $val,
                ];
            }
        }

        // =============== UPDATE DATA ===============
        $employment->update($validated);

        // =============== ACTIVITY LOG ===============
        if (!empty($changes)) {
            logActivity('Updated employment information', $karyawan, [
                'employee_id' => $employment->employee_id,
                'changed_by'  => auth()->user()->name ?? 'system',
                'changes'     => $changes
            ]);
        }

        return redirect()
            ->route('employee_list.employment-detail', $id)
            ->with('success', 'Employment information updated successfully.');
    }


    public function showPayroll($id)
    {
        $karyawan = Karyawan::with(['employmentInfo', 'payrollInfo'])->findOrFail($id);

        return view('employee_list.payroll-detail', compact('karyawan'));
    }

    public function updateBankInfo(Request $request, $id)
    {
        // Ambil data karyawan + payrollInfo
        $karyawan = Karyawan::with('payrollInfo')->findOrFail($id);

        // Payroll record wajib ada
        $payroll = $karyawan->payrollInfo;

        if (!$payroll) {
            return back()->withErrors(['payroll' => 'Payroll record not found.']);
        }

        // =============== VALIDATION ===============
        $validated = $request->validate([
            'bank_name'        => ['required', 'string'],
            'account_number'        => ['required', 'string'],
            'holder_name'        => ['required', 'string'],
        ]);

        // =============== CHANGE DETECTION ===============
        $original = $payroll->only([
            'bank_name', 'account_number', 'holder_name'
        ]);

        $changes = [];
        foreach ($validated as $key => $val) {
            if ((string) $original[$key] !== (string) $val) {
                $changes[$key] = [
                    'old' => $original[$key],
                    'new' => $val,
                ];
            }
        }

        // =============== UPDATE DATA ===============
        $payroll->update($validated);

        // =============== ACTIVITY LOG ===============
        if (!empty($changes)) {
            logActivity('Updated bank information', $karyawan, [
                'bank_name' => $payroll->bank_name,
                'changed_by'  => auth()->user()->name ?? 'system',
                'changes'     => $changes
            ]);
        }

        return redirect()
            ->route('employee_list.payroll-detail', $id)
            ->with('success', 'Bank information updated successfully.');
    }

}
