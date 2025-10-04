<?php

namespace App\Repositories\Dashboard\Contracts;

interface InterestRepositoryInterface
{
    public function index($data);
    public function store($data);
    public function update($data, $interest);
    public function destroy($data, $interest);
    public function deleteSelected($data);
}
