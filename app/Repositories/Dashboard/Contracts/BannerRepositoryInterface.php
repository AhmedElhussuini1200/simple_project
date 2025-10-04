<?php

namespace App\Repositories\Dashboard\Contracts;

interface BannerRepositoryInterface
{
    public function index($data);
    public function updateSort($data);
    public function store($data);
    public function update($data, $banner);
    public function destroy($banner);
}
