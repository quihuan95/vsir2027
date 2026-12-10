<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Header main navigation
    |--------------------------------------------------------------------------
    |
    | route: tên route Laravel (link nội bộ — dùng nếu không có url).
    | url: URL tuyệt đối (link ngoài — ưu tiên hơn route; nên mở tab mới).
    | active: tuỳ chọn — mảng pattern tên route cho request()->routeIs(...) (OR).
    |        Dùng * cho nhánh con: about.* khớp about.organizing-committee, không khớp route trang cha nếu trang cha không tồn tại.
    | children: mục cha không cần route — chỉ dùng để hiển thị dropdown; route nằm ở từng phần tử con.
    |
    */
    'header' => [
        [
            'route' => 'home',
            'label_vi' => 'Trang chủ',
            'label_en' => 'Home',
        ],
        [
            'label_vi' => 'VSIR 2027',
            'label_en' => 'VSIR 2027',
            'children' => [
                ['route' => 'about.organizing-committee', 'label_vi' => 'Ban tổ chức', 'label_en' => 'Organizing Committee'],
                ['route' => 'about.quy-nhon', 'label_vi' => 'Về Quy Nhơn', 'label_en' => 'About Quy Nhon'],
            ],
            'active' => ['about', 'about.*'],
        ],
        [
            'route' => 'schedule',
            'label_vi' => 'CHƯƠNG TRÌNH',
            'label_en' => 'Program',
            'active' => ['schedule', 'schedule.*'],
        ],
        [
            'route' => 'faculty',
            'label_vi' => 'CHỦ TOẠ - BÁO CÁO VIÊN',
            'label_en' => 'Chairs & Speakers',
            'active' => ['faculty', 'faculty.*'],
        ],
        ['route' => 'abstract', 'label_vi' => 'Báo cáo tóm tắt', 'label_en' => 'Abstract Submission', 'active' => ['abstract', 'registration.abstract-submission*']],
        ['route' => 'registration', 'label_vi' => 'Đăng ký', 'label_en' => 'Registration', 'active' => ['registration', 'registration.delegate-registration', 'registration.international-registration', 'registration.closed']],
        [
            'label_vi' => 'Nhà tài trợ', 'label_en' => 'Sponsors',
            'children' => [
                ['route' => 'sponsor.invitation', 'label_vi' => 'Thư mời tài trợ', 'label_en' => 'Sponsorship Invitation'],
                ['route' => 'sponsor', 'label_vi' => 'Nhà tài trợ', 'label_en' => 'Sponsors'],
            ],
            'active' => ['sponsor', 'sponsor.*'],
        ],
        [
            'label_vi' => 'Hậu cần', 'label_en' => 'Travel Support',
            'children' => [
                ['route' => 'travel-support.accommodation', 'label_vi' => 'Lưu trú', 'label_en' => 'Accommodation'],
                ['route' => 'travel-support.transportation', 'label_vi' => 'Di chuyển', 'label_en' => 'Transportation'],
                ['route' => 'travel-support.vietnam-visa', 'label_vi' => 'Visa', 'label_en' => 'Vietnam Visa'],
            ],
            'active' => ['travel-support', 'travel-support.*'],
        ],
        ['route' => 'galleries', 'label_vi' => 'Thư viện ảnh', 'label_en' => 'Galleries'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Footer navigation (liên kết chữ — thường chỉ tiếng Anh như template gốc)
    |--------------------------------------------------------------------------
    */
    'footer' => [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'about', 'label' => 'VSIR 2027'],
        ['route' => 'schedule', 'label' => 'Program'],
        ['route' => 'faculty', 'label' => 'Faculty'],
        ['route' => 'registration', 'label' => 'Registration'],
        ['route' => 'travel-support', 'label' => 'Travel Support'],
        ['route' => 'sponsor', 'label' => 'Sponsor'],
        ['route' => 'blog', 'label' => 'Blog'],
        ['route' => 'contact', 'label' => 'Contact'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Logo đối tác (carousel footer)
    |--------------------------------------------------------------------------
    */
    'footer_partners' => [
        ['href' => '#', 'img' => 'img/partner-logo/logo-1.png'],
        ['href' => '#', 'img' => 'img/partner-logo/logo-2.png'],
        ['href' => '#', 'img' => 'img/partner-logo/logo-3.png'],
        ['href' => '#', 'img' => 'img/partner-logo/logo-4.png'],
        ['href' => '#', 'img' => 'img/partner-logo/logo-5.png'],
        ['href' => '#', 'img' => 'img/partner-logo/logo-6.png'],
    ],
];
