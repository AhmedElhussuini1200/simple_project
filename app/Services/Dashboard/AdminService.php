<?php

namespace App\Services\Dashboard;

use App\Models\Role;
use App\Repositories\Dashboard\Contracts\AdminRepositoryInterface;
use App\Models\Admin;
use App\Models\City;
use App\Models\Company;
use App\Models\ContractType;
use App\Models\Municipality;
use App\Models\District;
use App\Models\Neighborhood;
use App\Models\Sector;
use App\Http\Requests\Dashboard\StoreAdminRequest;


class AdminService
{
    protected $adminRepository;

    public function __construct(AdminRepositoryInterface $adminRepository)
    {
        $this->adminRepository = $adminRepository;
    }

    public function index($data)
    {
        if ($data->ajax()) {
            $query = $this->adminRepository->index($data);
            return response()->json($query);
        }

        $roles = Role::all();
        $cities = City::all();
        $admins = Admin::with('company')->get();
$types = [
        'admin'      => 'مدير',
        'consultant' => 'استشاري',
        'contractor' => 'مقاول',
    ];
        return view('dashboard.admins.index', compact('cities', 'admins', 'roles','types'));
    }

    public function create()
    {
    $cities = City::with('municipalities.districts.neighborhoods.sectors')->get();
        $companies = Company::all();
        $contractTypes = ContractType::all();
        // $municipalities = Municipality::all();
        // $districts = District::all();
        // $neighborhoods = Neighborhood::all();
        // $sectors = Sector::all();
        $managers = Admin::all();
        $roles = Role::all();

        return view('dashboard.admins.create', compact(
            'cities',
            'companies',
            'contractTypes',
            'managers',
            'roles'
        ));
    }

  // Service
public function store(StoreAdminRequest $request)
{
    $data = $request->validated();

    if ($request->hasFile('stamp')) {
        $data['stamp'] = uploadImageToDirectory($request->file('stamp'), 'Admins');
    }

    return $this->adminRepository->store($data);
}


    public function edit($admin)
    {
        $cities = City::all();
        $companies = Company::all();
        $contractTypes = ContractType::all();
        $municipalities = Municipality::all();
        $districts = District::all();
        $neighborhoods = Neighborhood::all();
        $sectors = Sector::all();
        $managers = Admin::all();
        $roles = Role::all();
        $types = ['admin', 'consultant', 'contractor'];

        return view('dashboard.admins.edit', compact(
            'admin',
            'cities',
            'companies',
            'contractTypes',
            'municipalities',
            'districts',
            'neighborhoods',
            'sectors',
            'managers',
            'roles',
            'types'
        ));
    }

    public function update($data, $admin)
    {
        $updateData = $data;

        // معالجة الباسورد
        if (empty($updateData['password'])) {
            unset($updateData['password']);
        }

        if (!empty($data['stamp']) && $data['stamp'] instanceof \Illuminate\Http\UploadedFile) {
            // لو فيه صورة قديمة نحذفها
            if (!empty($admin->stamp) && file_exists(storage_path('app/public/Images/Admins/' . $admin->stamp))) {
                unlink(storage_path('app/public/Images/Admins/' . $admin->stamp));
            }

            $updateData['stamp'] = uploadImageToDirectory($data['stamp'], 'Admins');
        } else {
            // لو مفيش صورة جديدة، نخلي القديم زي ما هو
            unset($updateData['stamp']);
        }

        return $this->adminRepository->update($updateData, $admin);
    }

    public function destroy($data, $admin)
    {
        if ($data->ajax()) {
            return $this->adminRepository->destroy($data, $admin);
        }
    }

    public function deleteSelected($data)
    {
        abort_if(in_array(1, $data['selected_items_ids']), 404, "The main account cannot be deleted!");
        $this->adminRepository->deleteSelected($data);
        return response(["selected admins deleted successfully"]);
    }

    public function restoreSelected($data)
    {
        $this->adminRepository->restoreSelected($data);
        return response(["selected admins restored successfully"]);
    }
}
