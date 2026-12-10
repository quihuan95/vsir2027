<?php

return [

    'registration_deadline' => env('REGISTRATION_DEADLINE', '2027-04-18 23:59:59'),

    'early_deadline' => env('REGISTRATION_EARLY_DEADLINE', '2027-03-20'),

    'standard_start' => env('REGISTRATION_STANDARD_START', '2027-03-21'),

    'refund_deadline' => env('REGISTRATION_REFUND_DEADLINE', '2027-04-05 23:59:59'),

    'guest_code_prefix' => env('REGISTRATION_CODE_PREFIX', 'VSIR27-R'),

    'galadinner_fee' => (int) env('REGISTRATION_GALADINNER_FEE', 1_000_000),

    'online_transaction_fee_percent' => (int) env('REGISTRATION_ONLINE_FEE_PERCENT', 6),

    'event' => [
        'name_vi' => 'Hội nghị Khoa học Điện quang Can thiệp Việt Nam lần thứ 14 (VSIR2027)',
        'name_en' => '14th Congress of Vietnamese Society of Interventional Radiology (VSIR2027)',
        'dates' => '17 - 18/04/2027',
        'venue' => 'Anya Premium Quy Nhơn',
        'email' => 'info@vsir.vn',
        'phone' => '+84 772 649 011',
    ],

    'fees' => [
        'vsir_member' => [
            'label_vi' => 'Bác sĩ (thành viên VSIR)',
            'label_en' => 'Physician (VSIR member)',
            'early' => 2_500_000,
            'standard' => 2_500_000,
            'fee_waiver' => false,
        ],
        'physician' => [
            'label_vi' => 'Bác sĩ (không phải thành viên VSIR)',
            'label_en' => 'Physician (non-member)',
            'early' => 3_000_000,
            'standard' => 3_000_000,
            'fee_waiver' => false,
        ],
        'allied_health' => [
            'label_vi' => 'Nhân viên hỗ trợ y tế (kỹ thuật viên, điều dưỡng)',
            'label_en' => 'Allied health professional',
            'early' => 1_500_000,
            'standard' => 1_500_000,
            'fee_waiver' => false,
        ],
        'poster_oral_speaker' => [
            'label_vi' => 'Báo cáo viên Poster, Oral',
            'label_en' => 'Poster or oral presenter',
            'early' => 0,
            'standard' => 0,
            'fee_waiver' => true,
        ],
    ],

    'email' => [
        'endpoint' => env('REGISTRATION_EMAIL_ENDPOINT', 'https://hoabinhclub.com/api/email/service'),
        'sending_server' => (int) env('REGISTRATION_EMAIL_SENDING_SERVER', 13),
        'from_email' => env('REGISTRATION_FROM_EMAIL', 'info@vsir.vn'),
        'from_name' => env('REGISTRATION_FROM_NAME', 'VSIR 2027'),
        'reply_to' => env('REGISTRATION_REPLY_TO', 'info@vsir.vn'),
        'cc' => [
            ['info@vsir.vn', 'VSIR 2027'],
            [env('REGISTRATION_EMAIL_CC', 'dh.qt2@hoabinh-group.com'), 'Hoa Binh Group'],
        ],
        'bcc' => [
            [env('REGISTRATION_EMAIL_BCC', 'minhphamquang028@gmail.com')],
        ],
        'use_api' => env('REGISTRATION_EMAIL_USE_API', false),
    ],

    'bank_transfer' => [
        'account_name' => env('REGISTRATION_BANK_ACCOUNT_NAME', 'Công ty TNHH đầu tư thương mại và du lịch Quốc tế Hòa Bình'),
        'account_short_name' => env('REGISTRATION_BANK_ACCOUNT_SHORT_NAME'),
        'account_number' => env('REGISTRATION_BANK_ACCOUNT_NUMBER', '8528051414755'),
        'bank_name' => env('REGISTRATION_BANK_NAME', 'MB Bank'),
        'bank_address' => env('REGISTRATION_BANK_ADDRESS'),
        'bank_code' => env('REGISTRATION_BANK_CODE', '01311006'),
        'swift' => env('REGISTRATION_BANK_SWIFT', 'MSCBVNVX'),
        'qr_image' => env('REGISTRATION_BANK_QR_IMAGE', null),
        'content_template' => '{fullname} – {guest_code} | Đóng phí VSIR2027',
    ],

    'titles' => [
        'domestic' => [
            'GS.TS.' => 'GS.TS.',
            'PGS.TS.' => 'PGS.TS.',
            'TS.' => 'TS.',
            'BSCKI.' => 'BSCKI.',
            'BSCKII.' => 'BSCKII.',
            'BS.' => 'BS.',
            'ĐD.' => 'ĐD.',
            'KTV.' => 'KTV.',
            'other' => 'Khác',
        ],
        'international' => [
            'Prof.' => 'Prof.',
            'Dr.' => 'Dr.',
            'MSc.' => 'MSc.',
            'BSc.' => 'BSc.',
            'Mr.' => 'Mr.',
            'Ms.' => 'Ms.',
            'Technician' => 'Technician',
            'Nurse' => 'Nurse',
            'other' => 'Other',
        ],
    ],

    'dietary_options' => [
        'domestic' => [
            'Không có' => 'Không có',
            'Ăn chay' => 'Ăn chay',
            'other' => 'Khác',
        ],
        'international' => [
            'None' => 'None',
            'Halal' => 'Halal',
            'Vegetarian' => 'Vegetarian',
            'other' => 'Other',
        ],
    ],

    'upload' => [
        'max_kb' => (int) env('REGISTRATION_UPLOAD_MAX_KB', 10240),
        'mimes' => ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'],
    ],

];
