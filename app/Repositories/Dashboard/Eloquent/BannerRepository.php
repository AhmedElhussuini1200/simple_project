<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\Banner;
use App\Repositories\Dashboard\Contracts\BannerRepositoryInterface;

class BannerRepository implements BannerRepositoryInterface
{
    public function index($data)
    {
        $PER_PAGE = 32;
        $banner = Banner::orderBy('sort', 'ASC')->paginate($PER_PAGE);
        $total = Banner::count();
        return [$banner, $total];
    }

    public function updateSort($data)
    {
        foreach ($data->ids as $index => $id) {
            Banner::where('id', $id)->update(['sort' => $index + 1]);
        }
    }

    public function store($data)
    {
        return Banner::create($data);
    }

    public function update($data, $banner)
    {
        $banner->update($data);
        return $banner;
    }
    public function destroy($banner)
    {
        $banner->delete();
        return response()->json(['message' => 'Banner deleted successfully.']);
    }
}
