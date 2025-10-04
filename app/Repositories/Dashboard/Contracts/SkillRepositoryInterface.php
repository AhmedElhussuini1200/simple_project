<?php

namespace App\Repositories\Dashboard\Contracts;

interface SkillRepositoryInterface
{
    public function index($data);
    public function store($data);
    public function update($data, $skill);
    public function destroy($data, $skill);
    public function deleteSelected($data);
}