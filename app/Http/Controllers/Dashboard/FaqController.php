<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\storeFaqRequest;
use App\Http\Requests\Dashboard\UpdateFaqRequest;
use App\Models\Faqs;
use App\Services\Dashboard\FaqService;
use Illuminate\Http\Request;





class FaqController extends Controller
{
    protected $service;
    public function __construct(FaqService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // dd('welcome controller ');
        $this->authorize('view_faqs');
        return $this->service->index($request);
    }

    public function store(storeFaqRequest $request)
    {

        $this->authorize('create_faqs');
        $this->service->store($request->validated());
    }

    /**
     * Display the specified resource.
     */
    public function update(UpdateFaqRequest $request, Faqs $faq)
    {
        $this->authorize('update_faqs');
        $this->service->update($request->validated(), $faq);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_faqs');
        return $this->service->deleteSelected($request);
    }


    public function destroy(Request $request, Faqs $faq)
    {
        $this->authorize('delete_faqs');
        $this->service->destroy($request, $faq);
    }
    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_faqs');

        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, Faqs $faq)
    {
        $this->authorize('delete_faqs');
        return $this->service->restore($request, $faq);
    }
}
