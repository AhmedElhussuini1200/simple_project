<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\User;
use App\Models\Document;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\UserService;
use App\Http\Requests\Dashboard\UpdateApprovedRequest;

class UserController extends Controller
{
    protected $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }
    public function index(Request $request)
    {
        $this->authorize('view_users');
        return $this->service->index($request);
    }
    public function show(Request $request, User $user)
    {
        $this->authorize('view_users');
        if ($request->ajax()) {
            $query = $this->service->reviews($request, $user);
            return response()->json($query);
        }
        return view('dashboard.users.show', $this->service->show($user));
    }
    public function certificatesAjax(Request $request, User $user)
    {
        return response($this->service->certificatesAjax($user));
    }
    public function experiencesAjax(Request $request, User $user)
    {

        return response($this->service->experiencesAjax($user));
    }
    public function licensesAjax(Request $request, User $user)
    {
        return response($this->service->licensesAjax($user));
    }
    public function portfoliosAjax(Request $request, User $user)
    {
        return response($this->service->portfoliosAjax($user));
    }
    public function interestsAjax(Request $request, User $user)
    {
        return response($this->service->interestsAjax($user));
    }
    public function reportsAjax(Request $request, User $user)
    {
        return response($this->service->reportsAjax($user));
    }

    public function offersReportsAjax(Request $request, User $user)
    {
        return $this->service->offerReportsAjax($user);
    }
    public function chats(Request $request, User $user)
    {
        return response($this->service->chats($request,$user));
    }
    public function chat(Request $request, User $user, User $userRecieve)
    {
        return response($this->service->chat($user, $userRecieve));
    }
    public function approve(Request $request, User $user, Document $document)
    {
        // $this->authorize('approve_users');
        if ($this->service->approve($request, $user, $document)) {
            return redirect()->back();
        }
    }
    public function status(Request $request, User $user)
    {
        $this->authorize('upadate_status_users');
        return response($this->service->status($user));
    }
    public function isValid(Request $request, User $user)
    {
        $this->authorize('is_valid_users');
        $this->service->isValid($request, $user);
        return response(['successful']);
    }
}
