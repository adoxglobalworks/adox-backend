<?php

namespace App\Http\Controllers;

use App\Traits\UploadAble;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BaseController extends Controller
{
    use UploadAble;
    use AuthorizesRequests;

    public function seoInfo($title, $subTitle, $metaDescription = null, $metaTitle = null, $metaKeyWords = null)
    {
        return view()->share(compact('title', 'subTitle', 'metaDescription', 'metaTitle', 'metaKeyWords'));
    }
}
