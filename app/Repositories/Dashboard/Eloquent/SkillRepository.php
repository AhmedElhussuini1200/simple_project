<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\Skill;
use App\Repositories\Dashboard\Contracts\SkillRepositoryInterface;

class SkillRepository implements SkillRepositoryInterface
{
    public function index($data)
    {
        return getModelData(new Skill());
    }

    public function store($data)
    {
        return Skill::create($data);
    }

    public function update($data, $skill)
    {
        $skill->update($data);
    }

    public function destroy($data, $skill)
    {
        if ($data->ajax()) {
            abort_if(
                $skill->users->isNotEmpty() || $skill->missions->isNotEmpty(),
                '404',
                __('This skill cannot be deleted because it is linked to existing users or missions.')
            );
            $skill->delete();
        }
    }

    public function deleteSelected($data)
    {
        $skills = Skill::whereIn('id', $data['selected_items_ids'])->with('users', 'missions')->get();
        abort_if($skills->contains(function ($skill) {
            return $skill->users->isNotEmpty() || $skill->missions->isNotEmpty();
        }), '404', __('This skill cannot be deleted because it is linked to existing users or missions.'));
        return $skills->each->delete();
    }
}