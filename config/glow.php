<?php

// Nội dung riêng của trang chủ. Mục có 'vi' và 'en' hiện theo ngôn ngữ đang chọn. Dự án, dịch vụ, thành tích và công cụ lấy từ admin.
return [
    'name' => 'Mai Xuân Lộc',
    'mark' => ['Mewnity', 'Media'],
    'role' => 'Freelance Media, Event & Developer',
    'city' => ['vi' => 'Đà Nẵng', 'en' => 'Da Nang'],
    'coords' => '16.0° N / 108.3° E',
    'status' => ['vi' => 'Đang nhận dự án', 'en' => 'Open for projects'],
    'email' => 'maixuanloc0101@gmail.com',
    'phone' => '0967 544 253',
    'phone_tel' => '+84967544253',
    'zalo' => 'https://zalo.me/0967544253',
    // Để trống thì nút Behance tự ẩn.
    'behance' => '',
    'intro' => [
        'vi' => 'Freelancer thiết kế, chụp ảnh, dựng video và điều phối sự kiện tại Đà Nẵng.',
        'en' => 'Freelancer in design, photography, video editing and event coordination, based in Da Nang.',
    ],
    // ID 6 dự án tiêu biểu, trang tự xếp mới trước. Để trống thì tự lấy xen kẽ từng loại.
    'featured' => [29, 2, 32, 39, 19, 33],
    // Ảnh hiện khi rê chuột vào dịch vụ: ID dịch vụ => loại dự án, riêng 'event' là dự án có tag Event.
    'service_types' => [1 => 'photography', 2 => 'design', 3 => 'video', 4 => 'web', 5 => 'event'],
    // Bảng giá quay chụp. Sửa giá hoặc nội dung thì sửa cả hai ngôn ngữ.
    'pricing' => [
        'vi' => [
            'packages' => [
                ['name' => 'Gói 1', 'price' => '5.500.000', 'items' => [
                    '01 photographer + 01 videographer.',
                    'Thời gian tác nghiệp 4 tiếng.',
                    'Bàn giao toàn bộ file gốc hình ảnh và video.',
                    'Chỉnh màu hình ảnh.',
                    'Dựng 01 clip recap dài 1–2 phút.',
                ]],
                ['name' => 'Gói 2', 'price' => '6.500.000', 'items' => [
                    '01 photographer + 01 videographer.',
                    'Tác nghiệp xuyên suốt 5 tiếng đến khi bế mạc.',
                    'Không giới hạn số lượng ảnh chụp.',
                    'Bàn giao toàn bộ file gốc hình ảnh và video.',
                    'Chỉnh màu toàn bộ ảnh đạt chất lượng.',
                    'Dựng 01 clip recap dài 2–3 phút, lồng nhạc, logo và hiệu ứng theo nhận diện doanh nghiệp.',
                    'Hỗ trợ chỉnh sửa video 02 lần.',
                ]],
                ['name' => 'Gói 3', 'price' => '9.500.000', 'items' => [
                    '01 photographer + 01 videographer.',
                    'Tác nghiệp cả ngày, tối đa 8 tiếng.',
                    'Không giới hạn số lượng ảnh chụp.',
                    'Bàn giao toàn bộ file gốc hình ảnh và video.',
                    'Chỉnh màu toàn bộ ảnh đạt chất lượng.',
                    'Dựng 01 clip recap dài 3–5 phút, lồng nhạc, logo và hiệu ứng theo nhận diện doanh nghiệp.',
                    'Dựng thêm 02 clip dọc ngắn cho mạng xã hội.',
                    'Hỗ trợ chỉnh sửa video 03 lần.',
                ]],
            ],
            'singles' => [
                ['name' => 'Chụp ảnh', 'text' => '01 photographer, bàn giao toàn bộ file gốc và chỉnh màu hình ảnh.', 'rates' => ['4 tiếng' => '2.500.000', '5 tiếng' => '3.000.000', 'Cả ngày, tối đa 8 tiếng' => '4.500.000']],
                ['name' => 'Quay video', 'text' => '01 videographer, bàn giao toàn bộ file gốc và dựng 01 clip recap dài 1–2 phút.', 'rates' => ['4 tiếng' => '3.500.000', '5 tiếng' => '4.200.000', 'Cả ngày, tối đa 8 tiếng' => '6.000.000']],
            ],
            'delivery' => ['Hình ảnh' => '1–2 ngày', 'Video recap' => '3–5 ngày', 'Bàn giao qua' => 'Google Drive'],
            'note' => 'Tất cả báo giá trên đã bao gồm VAT, chi phí thiết bị và di chuyển tại Đà Nẵng.',
        ],
        'en' => [
            'packages' => [
                ['name' => 'Package 1', 'price' => '5,500,000', 'items' => [
                    '1 photographer + 1 videographer.',
                    '4 hours of coverage.',
                    'All original photo and video files.',
                    'Colour-corrected photos.',
                    'One edited recap clip, 1–2 minutes.',
                ]],
                ['name' => 'Package 2', 'price' => '6,500,000', 'items' => [
                    '1 photographer + 1 videographer.',
                    '5 hours of continuous coverage, until the event closes.',
                    'No limit on the number of photos taken.',
                    'All original photo and video files.',
                    'Colour correction on every photo that meets quality.',
                    'One edited recap clip, 2–3 minutes, with music, logo and effects that follow your brand identity.',
                    '2 rounds of video revisions.',
                ]],
                ['name' => 'Package 3', 'price' => '9,500,000', 'items' => [
                    '1 photographer + 1 videographer.',
                    'Full-day coverage, up to 8 hours.',
                    'No limit on the number of photos taken.',
                    'All original photo and video files.',
                    'Colour correction on every photo that meets quality.',
                    'One edited recap clip, 3–5 minutes, with music, logo and effects that follow your brand identity.',
                    '2 extra short vertical clips for social media.',
                    '3 rounds of video revisions.',
                ]],
            ],
            'singles' => [
                ['name' => 'Photography only', 'text' => '1 photographer, all original files and colour-corrected photos.', 'rates' => ['4 hours' => '2,500,000', '5 hours' => '3,000,000', 'Full day, up to 8 hours' => '4,500,000']],
                ['name' => 'Video only', 'text' => '1 videographer, all original files and one edited recap clip, 1–2 minutes.', 'rates' => ['4 hours' => '3,500,000', '5 hours' => '4,200,000', 'Full day, up to 8 hours' => '6,000,000']],
            ],
            'delivery' => ['Photos' => '1–2 days', 'Recap video' => '3–5 days', 'Delivered via' => 'Google Drive'],
            'note' => 'All prices include VAT, equipment and travel within Da Nang.',
        ],
    ],
    // Tên khách hàng / dự án chạy ngang, rút từ danh sách dự án trong admin.
    'partners' => ['Fuji Asia Cuisine', 'Mộc Diệu', 'Loan Market', 'Mía Việt', 'Yên Coffee & Tea', 'Wonder Gym', 'Zlight Agency', 'Linda Market'],
];
