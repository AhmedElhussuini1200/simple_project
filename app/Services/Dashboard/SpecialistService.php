<?php
namespace App\Services\Dashboard;
use App\Repositories\Dashboard\Contracts\SpecialistRepositoryInterface;
use App\Models\Specialist;
use App\Http\Resources\SpecialistResource; 
use App\Models\Field;
use Illuminate\Http\Request;
class SpecialistService
{
    protected $specialistRepository;
    
  public function __construct(SpecialistRepositoryInterface $specialistRepository)
{
    $this->specialistRepository = $specialistRepository;
}
    
public function index(Request $request)
{
    if ($request->ajax()) {
        return $this->specialistRepository->index($request);
    }

    $fields = Field::all();
    return view('dashboard.specialities.index', compact('fields'));
}


public function filterByField(Request $request){

    return $this->specialistRepository->filterByField($request);}

    
public function store(array $data)
{
    return $this->specialistRepository->store($data);
}
 
    public function update($data, $specialist)
    {
      $this->specialistRepository->update($data, $specialist);

    }
    
    public function destroy($data, $specialist)
    {
        return $this->specialistRepository->destroy($data, $specialist);
    }
    
    public function deleteSelected($data)
    {
        return $this->specialistRepository->deleteSelected($data);
    }
    
    public function restoreSelected($data)
    {
        return $this->specialistRepository->restoreSelected($data);
    }
    
    public function restore($data, $specialist)
    {
        return $this->specialistRepository->restore($data, $specialist);
    }
   
}