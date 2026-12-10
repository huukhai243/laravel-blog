<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    // Hiển thị trang chủ
    public function index()
    {
        $siteName = 'Blog MH31';
        $slogan = 'Chia sẻ kiến thức lập trình web với Laravel';
        $features = [
            'Quản lý bài viết theo danh mục',
            'Tìm kiếm và lọc bài viết',
            'Đăng nhập và phân quyền người dùng',
            'Cung cấp API trả về dữ liệu JSON',
        ];

        return view('home', compact('siteName', 'slogan', 'features'));
    }
}
