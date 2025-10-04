<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\FaqRepositoryInterface;
use Illuminate\Http\Request;

class FaqService
{
    protected $faqRepository;

    public function __construct(FaqRepositoryInterface $faqRepository)
    {
        $this->faqRepository = $faqRepository;
    }



      public function index($request)
    {
        if ($request->ajax()) {
            return response()->json($this->faqRepository->index($request));
        }

        return view('dashboard.faqs.index');
    }



    public function store($data)
    {
        return $this->faqRepository->store($data);
    }


 public function update($data, $faq)
{
    return $this->faqRepository->update($data, $faq);
}


     public function destroy($data, $faq)
    {
        return $this->faqRepository->destroy($data, $faq);
    }
      public function deleteSelected($data)
    {
        return $this->faqRepository->deleteSelected($data);
    }
      public function restoreSelected($data)
    {
        return $this->faqRepository->restoreSelected($data);
    }
     public function restore($data, $faq)
    {
        return $this->faqRepository->restore($data, $faq);
    }

}
