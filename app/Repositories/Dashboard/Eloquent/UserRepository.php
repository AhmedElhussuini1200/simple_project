<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\Rate;
use App\Models\User;
use App\Models\Offer;
use App\Models\Message;
use App\Models\OfferReport;
use App\Models\ProfessionalReport;
use Illuminate\Support\Facades\DB;
use App\Traits\UserNotificationTrait;
use App\Repositories\Dashboard\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    use UserNotificationTrait;

    public function index($data)
    {
        $query = User::query();
        if ($data->search["value"]) {
            $query->where(function ($query) use ($data) {
                $query
                    ->where(\DB::raw("CONCAT(first_name, ' ', last_name)"), 'LIKE', "%{$data->search["value"]}%")
                    ->orWhere('phone', 'LIKE', "%" . $data->search["value"] . "%")
                    ->orWhere('email', 'LIKE', "%" . $data->search["value"] . "%")->orWhere('created_at', 'LIKE', "%" . $data->search["value"] . "%");
            });
        }
        if ($data->columns[4]['search']['value']) {
            $query->where('status', $data->columns[4]['search']['value']);
        }
        return $query;
    }
    public function show($user)
    {
        $user->load('field', 'city', 'interests', 'reviews')->loadCount(['offers as offer_accepted_count' => function ($q) {
            $q->whereHas('status', function ($q2) {
                $q2->where('name_en', 'Accepted');
            });
        }, 'offers as offer_canceld_count' => function ($q) {
            $q->whereHas('status', function ($q2) {
                $q2->where('name_en', 'canceld');
            });
        }, 'missions as delivered_count' => function ($q) {
            $q->whereHas('lastStatue.status', function ($q2) {
                $q2->where('name_en', 'Delivered');
            });
        }, 'missions as canceled_count' => function ($q) {
            $q->whereHas('lastStatue.status', function ($q2) {
                $q2->where('name_en', 'canceld');
            });
        }, 'missions']);
        return $user;
    }

    public function reviews($request, $user)
    {
        $query = getModelData(new Rate(), andsFilters: [['profissionalist_id', '=', $user->id]], relations: ['userOwner' => ['id', 'first_name', 'last_name'], 'mission' => function ($q) {
            $q->withTrashed()->select('id', 'description');
        }]);
        return $query;
    }
    public function approve($request, $user, $document)
    {
        abort_if($document->user_id !== $user->id, 403);
        if ($request->input('action') === 'approve') {
            $document->update(['is_review' => true]);
            $this->notifyCompleteAccountProfile($user);
            return $user;
        } else {
            $document->update(['reason' => $request->input("reason")]);
            $this->notifyAccountProfileRejected($user, $reason = $request->input("reason"));
        }
        return $user;
    }
    public function certificatesAjax($user)
    {
        $certificates = $user->certificates()->with('files')->paginate(30); // paginate 6 items per page
        $total    = $user->certificates()->count();
        return ['certificates' => $certificates, 'total' => $total];
    }
    public function experiencesAjax($user)
    {
        $experiences = $user->experiences()->paginate(30); // paginate 6 items per page
        $total    = $user->experiences()->count();
        return ['experiences' => $experiences, 'total' => $total];
    }
    public function licensesAjax($user)
    {
        $licenses = $user->licenses()->with('files')->paginate(30); // paginate 6 items per page
        $total    = $user->licenses()->count();
        return ['licenses' => $licenses, 'total' => $total];
    }
    public function portfoliosAjax($user)
    {
        $portfolios = $user->portfolios()->with('files')->paginate(30); // paginate 6 items per page
        $total      = $user->portfolios()->count();
        return ['portfolios' => $portfolios, 'total' => $total];
    }

    public function interestsAjax($user)
    {
        $interests = $user->interests()->paginate(30); // paginate 6 items per page
        $total      = $user->interests()->count();
        return ['interests' => $interests, 'total' => $total];
    }
    public function reportsAjax($user)
    {
        $query = getModelData(new ProfessionalReport(), andsFilters: [['provider_id', '=', $user->id]], relations: ['report' => ['id', 'name_ar', 'name_en'], 'user' => ['id', 'first_name', 'last_name']]);
        return $query;
    }
    public function offerReportsAjax($user)
    {
        $query = OfferReport::whereHas('offer', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with(['report', 'user', 'offer.mission']);
        return $query;
    }

    public function chats($request, $user)
    {
        $search = trim(request('search', ''));
        $messages = Message::with(['sender', 'receiver', 'attachments'])
            ->whereNull('mission_id')
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                    ->orWhere('receiver_id', $user->id);
            })
            ->orderByDesc('created_at')
            ->get()
            ->unique(function ($message) {
                $ids = [$message->sender_id, $message->receiver_id];
                sort($ids); // fix 12-6 vs 6-12
                $key = implode($ids);

                return $key;
            })
            ->values()
            ->map(function ($m) use ($user) {
                // اختر الطرف الآخر
                $other = $m->sender_id == $user->id ? $m->receiver : $m->sender;
                // بدّل علاقة sender لتشير للطرف الآخر
                $m->setRelation('sender', $other);     // ✅ هذا الصحيح
                // (اختياري) حدّث الـ sender_id ليطابق الطرف الآخر
                $m->setAttribute('sender_id', $other->id);

                return $m;
            });
        if ($search !== '') {
            $q = mb_strtolower($search);
            $messages = $messages->filter(function ($m) use ($q) {
                return str_contains(mb_strtolower($m->sender->full_name ?? ''), $q)
                    || str_contains(mb_strtolower($m->sender->email ?? ''), $q);
            })->values();
        }
        return $messages;
    }

    public function chat($user, $userRecieve)
    {
        $messages = Message::with(['sender', 'receiver', 'attachments'])
            ->whereNull('mission_id')
            ->where(function ($q) use ($user, $userRecieve) {
                $q->where(function ($q2) use ($user, $userRecieve) {
                    $q2->where('sender_id', $user->id)
                        ->where('receiver_id', $userRecieve->id);
                })->orWhere(function ($q2) use ($user, $userRecieve) {
                    $q2->where('sender_id', $userRecieve->id)
                        ->where('receiver_id', $user->id);
                });
            })->orderBy('created_at', 'asc')
            ->get();
        return ['received_name' => $userRecieve->full_name, 'messages' => $messages];
    }

    public function status($user)
    {
        $user->update([
            'status' => $user->status === 1 ? 2 : 1
        ]);
        return $user;
    }
    public function isValid($request, $user)
    {
        $user->update([
            'is_valid' => $request->is_valid
        ]);
        return $user;
    }
}