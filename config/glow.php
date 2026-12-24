<?php

// Nội dung riêng của trang chủ. Mục có 'vi' và 'en' hiện theo ngôn ngữ đang chọn. Dự án, dịch vụ, thành tích và công cụ lấy từ admin.
return [
    'name' => 'Lộc Xuân',
    'mark' => ['LX', 'XUÂN'],
    'role' => 'Graphic Designer',
    'city' => ['vi' => 'TP. Hồ Chí Minh', 'en' => 'Ho Chi Minh City'],
    'coords' => '10.7769° N / 106.7009° E',
    'status' => ['vi' => 'Đang nhận dự án', 'en' => 'Open for projects'],
    'email' => 'nhoclucyfer@gmail.com',
    'phone' => '0356 890 897',
    'phone_tel' => '0356890897',
    'zalo' => 'https://zalo.me/0356890897',
    // Để trống thì nút Behance tự ẩn.
    'behance' => '',
    'intro' => [
        'vi' => 'Graphic Designer làm nhận diện, ấn phẩm, hình ảnh và video cho thương hiệu, từ bản phác đầu tiên đến file bàn giao.',
        'en' => 'Graphic designer making identities, print, images and video for brands, from the first sketch to the final files.',
    ],
    // ID 6 dự án tiêu biểu theo thứ tự hiển thị. Để trống thì tự lấy xen kẽ từng loại.
    'featured' => [29, 2, 17, 16, 19, 31],
    // Tên khách hàng / dự án chạy ngang, rút từ danh sách dự án trong admin.
    'partners' => ['Fuji Asia Cuisine', 'Mộc Điêu', 'Loan Market', 'Mía Việt', 'Yên Coffee & Tea', 'Wonder Gym', 'Zlight Agency', 'Linda Market'],
];
