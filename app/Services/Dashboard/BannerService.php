<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\BannerRepositoryInterface;

class BannerService
{
    protected $bannerRepository;

    public function __construct(BannerRepositoryInterface $bannerRepository)
    {
        $this->bannerRepository = $bannerRepository;
    }

    public function index($data)
    {
        if ($data->ajax()) {
            [$banner, $total] = $this->bannerRepository->index($data);
            return response(['banners' => $banner, 'total' => $total]);
        }
        return view('dashboard.banners.index');
    }

    public function updateSort($data)
    {
        return $this->bannerRepository->updateSort($data);
    }

    public function store($data)
    {
        $data['image'] = uploadImageToDirectory($data['image'], 'Banners');
        return $this->bannerRepository->store($data);
    }

    public function update($data, $banner)
    {
        if (isset($data['image'])) {

            $data['image'] = updateModelImage($banner, $data['image'], 'Banners');
        }
        return $this->bannerRepository->update($data, $banner);
    }
    public function destroy($banner)
    {
        deleteImageFromDirectory($banner->image, 'Banners');
        $this->bannerRepository->destroy($banner);
    }
}
