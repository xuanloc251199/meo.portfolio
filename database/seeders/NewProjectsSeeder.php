<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Thêm dự án mới, gỡ dự án không dùng nữa và sửa lỗi ở các dự án cũ.
 * Chạy lại nhiều lần được: dự án đã có thì bỏ qua, lỗi cũ chỉ sửa khi giá trị sai vẫn còn.
 * Ảnh bìa nằm ở storage/app/public/works, không theo git, nên phải chép riêng khi đưa lên host.
 */
class NewProjectsSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->fixOldProjects();
            $this->addNewProjects();
            $this->removeProjects();
            $this->setCompletedDates();
        });
    }

    private function fixOldProjects(): void
    {
        // [ảnh, cột, giá trị sai, giá trị đúng]
        $fixes = [
            ['works/moc-dieu-logo.png', 'title_vi', 'Mộc Điêu', 'Mộc Diệu'],
            ['works/moc-dieu-logo.png', 'description_vi', 'Logo Mộc Điêu', 'Logo Mộc Diệu'],
            ['works/nem-gia-si.png', 'title_vi', 'NEM GIÁ KHO', 'NỆM GIÁ KHO'],
            ['works/nem-gia-si.png', 'description_vi', 'Poster Shopee Nem Giá Kho', 'Poster Shopee Nệm Giá Kho'],
            ['works/thuy-tu.jpg', 'title_vi', 'TVC - Thúy Tú Homestay', 'TVC - Thủy Tú Homestay'],
            ['works/thuy-tu.jpg', 'description_vi', 'TVC - Thúy Tú Homestay.', 'TVC - Thủy Tú Homestay.'],
            ['works/thuy-tu-foody.png', 'title_vi', 'Foody - Thúy Tú Homestay', 'Foody - Thủy Tú Homestay'],
            ['works/thuy-tu-foody.png', 'description_vi', 'Chụp món ăn - Thúy Tú Homestay', 'Chụp món ăn - Thủy Tú Homestay'],
            ['works/thuy-tu-mau.png', 'description_vi', 'Chụp ảnh mẫu ngoại cảnh - Thúy Tú Homestay.', 'Chụp ảnh mẫu ngoại cảnh - Thủy Tú Homestay.'],
            ['works/trai-hoa-quy.jpg', 'title_vi', 'Trại Hoa Quỳ', 'Trại Hòa Quý'],
            ['works/trai-hoa-quy.jpg', 'description_vi', 'Hội trại Phượng Hoàng Quỳ - Ngũ Hành Sơn', 'Hội trại phường Hòa Quý - Ngũ Hành Sơn'],
            ['works/zlightprofile.png', 'description', 'FM Style Video Fashion.', 'Company profile of Zlight Agency.'],
            // Link này mở ra bảng giá Thu Lộc Thọ, không phải poster VM.
            ['works/avt.png', 'link', 'https://drive.google.com/drive/u/2/folders/1T_Q_OywJOAPBPojaf307DAtUvcGCHo4X', null],
        ];

        // Bản đã thêm trước khi Speakify có tên miền.
        $fixes[] = ['works/speakify.jpg', 'link', null, 'https://speakify.com.vn/'];

        foreach ($fixes as [$image, $column, $wrong, $right]) {
            Project::where('image', $image)->where($column, $wrong)->update([$column => $right]);
        }
    }

    private function setCompletedDates(): void
    {
        // Ngày sửa cuối của file gốc trên Drive hoặc trong máy. Ngày đã sửa trong trang quản trị được giữ nguyên.
        $dates = [
            'works/koaniva.jpg' => '2026-12-23',
            'works/deutsch-mit-ananas.jpg' => '2026-12-16',
            'works/bs-huynh-dac-vu.jpg' => '2026-11-27',
            'works/mira-family.jpg' => '2026-11-23',
            'works/ngan-hang-mo-newlife.jpg' => '2026-11-03',
            'works/bvpct-mri.jpg' => '2026-10-15',
            'works/bvpct-brochure.jpg' => '2026-08-03',
            'works/bvpct-vtv3.jpg' => '2026-07-13',
            'works/bvpct-cme-kinh-vi-phau.jpg' => '2026-07-10',
            'works/dat-viet.jpg' => '2026-05-12',
            'works/speakify.jpg' => '2026-05-06',
            'works/bvpct-an-pham.jpg' => '2026-04-22',
            'works/bvpct-social.jpg' => '2026-04-21',
            'works/bvpct-toan-canh.jpg' => '2026-04-04',
            'works/bvpct-le-cong-bo-aaci.jpg' => '2026-04-03',
            'works/bvpct-hanh-trinh-aaci.jpg' => '2026-04-02',
            'works/bvpct-tvc-quang-ngai.jpg' => '2026-03-13',
            'works/bvpct-khai-truong.jpg' => '2026-02-13',
            'works/bvpct-year-end-party.jpg' => '2026-01-31',
            'works/hon-tuong-dat-viet.jpg' => '2026-01-10',
            'works/bvpct-du-lich-y-te.jpg' => '2025-12-17',
            'works/bvpct-hoi-thao.jpg' => '2025-11-05',
            'works/bvpct-recap-premier.jpg' => '2025-05-29',
            'works/bv-phan-chau-trinh.jpg' => '2025-05-23',
            'works/bvpct-premier-clinic.jpg' => '2025-05-20',
            'works/fuji-logo.png' => '2025-01-22',
            'works/nem-gia-si.png' => '2024-12-16',
            'works/GHG.png' => '2024-12-14',
            'works/the-next-gen.png' => '2024-10-30',
            'works/moc-dieu-logo.png' => '2024-09-17',
            'works/wedding-invitation.png' => '2024-09-13',
            'works/menu-mia-viet.png' => '2024-09-12',
            'works/tiktok-video.png' => '2024-09-04',
            'works/yt-cover-2.png' => '2024-08-26',
            'works/yen-coffee.png' => '2024-08-06',
            'works/trai-hoa-quy.jpg' => '2024-07-31',
            'works/short-tvc-wonder-gym.png' => '2024-06-09',
            'works/backdrop-ht.png' => '2024-05-27',
            'works/post.png' => '2024-04-10',
            'works/thuy-tu.jpg' => '2024-04-08',
            'works/linda-market.png' => '2024-03-23',
            'works/thuy-tu-foody.png' => '2024-03-21',
            'works/thuy-tu-mau.png' => '2024-03-20',
            'works/Computer-Science-Logo.png' => '2024-03-07',
            'works/tnc.png' => '2023-12-25',
            'works/menu-thu-loc-tho.png' => '2023-12-25',
            'works/khai-truong-tan-thanh-quan.png' => '2023-12-14',
            'works/avatar-OYV.png' => '2023-11-23',
            'works/zlightprofile.png' => '2023-10-11',
            'works/kim-nhu.png' => '2023-09-17',
            'works/fm.PNG' => '2023-05-31',
            'works/bun-cha-quat.png' => '2022-10-15',
            'works/avt.png' => '2022-10-15', // ước đoán, không còn file gốc
            'works/logodh.png' => '2022-03-02',
        ];

        foreach ($dates as $image => $date) {
            Project::where('image', $image)->whereNull('completed_at')->update(['completed_at' => $date]);
        }
    }

    private function removeProjects(): void
    {
        // Abogo và website portfolio này.
        Project::whereIn('image', ['works/abogo.jpg', 'img/demo/mockup.webp'])->delete();
    }

    private function addNewProjects(): void
    {
        $projects = [
            ['image' => 'works/koaniva.jpg', 'type' => 'web', 'title' => 'Koaniva', 'title_vi' => null, 'description' => 'Booking website for villas, hotels, resorts and tours across Vietnam, in Vietnamese and English.', 'description_vi' => 'Website đặt villa, khách sạn, resort và tour trên khắp Việt Nam, có tiếng Việt và tiếng Anh.', 'link' => 'https://koaniva.com', 'tags' => ['Web Development', 'UI/UX Design']],
            ['image' => 'works/deutsch-mit-ananas.jpg', 'type' => 'web', 'title' => 'Deutsch Mit Ananas', 'title_vi' => null, 'description' => 'German learning website with vocabulary, grammar, shadowing practice and a word rain game.', 'description_vi' => 'Website học tiếng Đức với từ vựng, ngữ pháp, luyện shadowing và game Mưa Từ Vựng.', 'link' => 'https://ananasdeutsch.com', 'tags' => ['Web Development', 'UI/UX Design']],
            ['image' => 'works/speakify.jpg', 'type' => 'web', 'title' => 'Speakify - IELTS Speaking', 'title_vi' => 'Speakify - Luyện nói IELTS', 'description' => 'IELTS Speaking practice website with automatic scoring, online classes and an admin area.', 'description_vi' => 'Website luyện nói IELTS có chấm điểm tự động, lớp học trực tuyến và trang quản trị.', 'link' => 'https://speakify.com.vn/', 'tags' => ['Web Development', 'UI/UX Design']],
            ['image' => 'works/mira-family.jpg', 'type' => 'design', 'title' => 'Mira Family Brand Identity', 'title_vi' => 'Nhận diện thương hiệu Mira Family', 'description' => 'Logo and brand guideline for a healthcare brand.', 'description_vi' => 'Logo và bộ quy chuẩn thương hiệu trong lĩnh vực chăm sóc sức khỏe.', 'link' => null, 'tags' => ['Brand Identity', 'Logo', '2D Design']],
            // Chưa có link công khai phù hợp.
            ['image' => 'works/dat-viet.jpg', 'type' => 'design', 'title' => 'Dat Viet Brand Identity', 'title_vi' => 'Nhận diện thương hiệu Đất Việt', 'description' => 'Logo, packaging and stationery for a traditional rice cake brand.', 'description_vi' => 'Logo, bao bì và ấn phẩm văn phòng cho thương hiệu bánh chưng, bánh dày.', 'link' => null, 'tags' => ['Brand Identity', 'Logo', 'Products']],
            ['image' => 'works/bs-huynh-dac-vu.jpg', 'type' => 'design', 'title' => 'Dr. Huynh Dac Vu', 'title_vi' => 'BS.CKI Huỳnh Đắc Vũ', 'description' => 'Logo and bilingual Vietnamese - Khmer publications for an orthopaedic surgeon.', 'description_vi' => 'Logo và ấn phẩm song ngữ Việt - Khmer cho bác sĩ cơ xương khớp.', 'link' => null, 'tags' => ['Brand Identity', 'Poster', '2D Design']],
            ['image' => 'works/hon-tuong-dat-viet.jpg', 'type' => 'video', 'title' => 'Hon Tuong Dat Viet', 'title_vi' => 'Hồn Tuồng Đất Việt', 'description' => 'Documentary on Tuong, Vietnamese classical theatre, with Vietnamese and English subtitles.', 'description_vi' => 'Phim tài liệu về nghệ thuật Tuồng, phụ đề Việt - Anh.', 'link' => 'https://drive.google.com/file/d/1pFcqxafCeDQNRrcJwbqZhRsiLAJKhmB2/view', 'tags' => ['Video', 'Media']],
            ['image' => 'works/ngan-hang-mo-newlife.jpg', 'type' => 'video', 'title' => 'Inside Newlife Tissue Bank', 'title_vi' => 'Bên trong Ngân hàng mô Newlife', 'description' => 'One-minute vertical video on how a tissue bank processes and checks its samples.', 'description_vi' => 'Video dọc một phút về quy trình xử lý và kiểm soát mẫu của ngân hàng mô.', 'link' => null, 'tags' => ['Video', 'Social Media']],
            ['image' => 'works/bv-phan-chau-trinh.jpg', 'type' => 'video', 'title' => 'TVC - Phan Chau Trinh Hospital', 'title_vi' => 'TVC - Bệnh viện Đại học Y khoa Phan Châu Trinh', 'description' => 'TVC for Phan Chau Trinh Medical University Hospital.', 'description_vi' => 'TVC giới thiệu Bệnh viện Đại học Y khoa Phan Châu Trinh.', 'link' => 'https://drive.google.com/file/d/1IRLxBNn7ufC8LzfXT67bGa-gGPh3cjaS/view', 'tags' => ['TVC', 'Video']],
            // Bệnh viện Đại học Y khoa Phan Châu Trinh. Chỉ gắn link từng file, không gắn link thư mục:
            // thư mục cha có tài liệu nội bộ.
            ['image' => 'works/bvpct-brochure.jpg', 'type' => 'design', 'title' => 'PCTU Hospital Brochure 2026', 'title_vi' => 'Brochure BV Phan Châu Trinh 2026', 'description' => '36-page Vietnamese - English A5 brochure introducing the hospital.', 'description_vi' => 'Brochure A5 song ngữ Việt - Anh, 36 trang, giới thiệu bệnh viện.', 'link' => 'https://drive.google.com/file/d/1-kdpVHEZl0RMf_8QIVGsWSlENb3P4Qx8/view', 'tags' => ['2D Design', 'Company Profile']],
            ['image' => 'works/bvpct-an-pham.jpg', 'type' => 'design', 'title' => 'PCTU Hospital Print & Signage', 'title_vi' => 'Ấn phẩm & bảng biển BV Phan Châu Trinh', 'description' => 'Billboards, standees, flyers and wayfinding for the hospital.', 'description_vi' => 'Billboard, standee, tờ rơi và bảng chỉ dẫn của bệnh viện.', 'link' => 'https://drive.google.com/file/d/1SZh7xukn4DwVeWdC42gfMEyqBXa5PIyA/view', 'tags' => ['2D Design', 'Outdoor']],
            ['image' => 'works/bvpct-hoi-thao.jpg', 'type' => 'design', 'title' => 'PCTU Health Seminar Posters', 'title_vi' => 'Poster hội thảo BV Phan Châu Trinh', 'description' => 'Posters for health seminars and professional training on maternity, digestion and neurosurgery.', 'description_vi' => 'Bộ poster hội thảo sức khỏe và chuyên môn: thai sản, tiêu hóa, ngoại thần kinh.', 'link' => 'https://drive.google.com/file/d/1e45ErSS7Wvh7my1flUqARmkrWKNDlEug/view', 'tags' => ['Poster', 'Event Identity', '2D Design']],
            ['image' => 'works/bvpct-social.jpg', 'type' => 'design', 'title' => 'PCTU Hospital Social Posts', 'title_vi' => 'Bài đăng mạng xã hội BV Phan Châu Trinh', 'description' => 'Social posts on emergency care, health insurance and offers.', 'description_vi' => 'Bài đăng về cấp cứu, bảo hiểm y tế và chương trình ưu đãi.', 'link' => 'https://drive.google.com/file/d/1Azu0_9TFqC3Cwal16jIWpIC12Eprilmg/view', 'tags' => ['Social Post', '2D Design']],
            ['image' => 'works/bvpct-premier-clinic.jpg', 'type' => 'design', 'title' => 'Premier Clinic Launch', 'title_vi' => 'Lễ ra mắt Premier Clinic', 'description' => 'Event cover, post and standee for the opening of the international clinic.', 'description_vi' => 'Ảnh bìa sự kiện, bài đăng và standee cho lễ ra mắt khu khám quốc tế.', 'link' => 'https://drive.google.com/file/d/1VEP-70Is8PjNwc0Rg9tlFUsTbCilLbsk/view', 'tags' => ['Event Identity', '2D Design']],
            ['image' => 'works/bvpct-year-end-party.jpg', 'type' => 'design', 'title' => 'PCTU Year End Party 2025', 'title_vi' => 'Year End Party 2025 - Phan Châu Trinh', 'description' => 'LED key visual for the year end party of the hospital and university.', 'description_vi' => 'Key visual màn hình LED cho tiệc cuối năm của viện - trường.', 'link' => 'https://drive.google.com/file/d/1vqvbwX6lmP3VNLcGol9f6G5NbEgz54yP/view', 'tags' => ['Event Identity', 'Event']],
            ['image' => 'works/bvpct-toan-canh.jpg', 'type' => 'photography', 'title' => 'PCTU Hospital Architecture', 'title_vi' => 'Toàn cảnh BV Phan Châu Trinh', 'description' => 'Aerial and architectural photos of the hospital.', 'description_vi' => 'Ảnh flycam và kiến trúc của bệnh viện.', 'link' => 'https://drive.google.com/file/d/1fy_EaDKt_ULvCWYBhAuD2qRo3DBDnKro/view', 'tags' => ['Photography', 'Landscape']],
            ['image' => 'works/bvpct-le-cong-bo-aaci.jpg', 'type' => 'photography', 'title' => 'AACI Accreditation Ceremony', 'title_vi' => 'Lễ công bố chứng nhận AACI', 'description' => 'Event photos of the ceremony announcing the hospital\'s AACI accreditation.', 'description_vi' => 'Ảnh sự kiện công bố bệnh viện đạt chứng nhận kiểm định quốc tế AACI.', 'link' => 'https://drive.google.com/file/d/18oLdTHX4tCU0Oe7KCgiWfZaEI7yRq1t9/view', 'tags' => ['Photography', 'Event']],
            ['image' => 'works/bvpct-khai-truong.jpg', 'type' => 'photography', 'title' => 'Tissue Bank & Digital Library Opening', 'title_vi' => 'Khai trương Ngân hàng mô & Thư viện số', 'description' => 'Event photos of the opening ceremony.', 'description_vi' => 'Ảnh sự kiện lễ khai trương Ngân hàng mô và Thư viện số.', 'link' => 'https://drive.google.com/file/d/1YTTpxHm3w8EB9JFKaG0qRV7yFRnB2nF1/view', 'tags' => ['Photography', 'Event']],
            ['image' => 'works/bvpct-hanh-trinh-aaci.jpg', 'type' => 'video', 'title' => 'The Road to AACI', 'title_vi' => 'Hành trình AACI', 'description' => 'Four-minute film on how the hospital reached AACI accreditation.', 'description_vi' => 'Phim 4 phút về hành trình bệnh viện đạt chứng nhận AACI.', 'link' => 'https://drive.google.com/file/d/1k9Mrr907aa6qK2rGn7svxIr-ApCbDB5W/view', 'tags' => ['Video', 'Media']],
            ['image' => 'works/bvpct-tvc-quang-ngai.jpg', 'type' => 'video', 'title' => 'PCTU Hospital TVC - Quang Ngai', 'title_vi' => 'TVC BV Phan Châu Trinh - Quảng Ngãi', 'description' => '45-second TVC for the Quang Ngai market.', 'description_vi' => 'TVC 45 giây cho thị trường Quảng Ngãi.', 'link' => 'https://drive.google.com/file/d/1Cytj--RVQ0qDy0C_QcJbt7dQVQJB9EEj/view', 'tags' => ['TVC', 'Video']],
            ['image' => 'works/bvpct-mri.jpg', 'type' => 'video', 'title' => 'MRI Introduction - English Version', 'title_vi' => 'Giới thiệu MRI - bản tiếng Anh', 'description' => 'Presenter-led introduction to the MRI service, with bilingual subtitles.', 'description_vi' => 'Video có người dẫn giới thiệu dịch vụ MRI, phụ đề song ngữ.', 'link' => 'https://drive.google.com/file/d/1k5Ni7jBJqqJ93-8JN0FVCGRTQqeEqPKE/view', 'tags' => ['Video', 'Media']],
            ['image' => 'works/bvpct-du-lich-y-te.jpg', 'type' => 'video', 'title' => 'Medical Tourism', 'title_vi' => 'Du lịch y tế', 'description' => 'One-minute video on combining a holiday with a health check, with bilingual subtitles.', 'description_vi' => 'Video 1 phút về nghỉ dưỡng kết hợp khám sức khỏe, phụ đề song ngữ.', 'link' => 'https://drive.google.com/file/d/1eHJtHUWcZ9zw75vh4wNonJxXwjhgPrfO/view', 'tags' => ['Video', 'Social Media']],
            ['image' => 'works/bvpct-cme-kinh-vi-phau.jpg', 'type' => 'video', 'title' => 'Surgical Microscope CME Recap', 'title_vi' => 'Recap CME Kính vi phẫu', 'description' => 'Recap of a scientific workshop on the ZEISS KINEVO 900 S microscope.', 'description_vi' => 'Recap hội thảo khoa học về kính vi phẫu ZEISS KINEVO 900 S.', 'link' => 'https://drive.google.com/file/d/11j60AfFlKtV5qiUqGNIgPs9D9Emjx3TI/view', 'tags' => ['Recap', 'Workshop', 'Video']],
            ['image' => 'works/bvpct-recap-premier.jpg', 'type' => 'video', 'title' => 'Premier Clinic Opening Recap', 'title_vi' => 'Recap khai trương Premier Clinic', 'description' => 'Recap of the international clinic opening.', 'description_vi' => 'Recap lễ khai trương khu khám quốc tế.', 'link' => 'https://drive.google.com/file/d/1SCpR459pFGSSY3BvGnYvjNf4dK0Oolt_/view', 'tags' => ['Recap', 'Event', 'Video']],
            ['image' => 'works/bvpct-vtv3.jpg', 'type' => 'video', 'title' => 'PCTU Hospital on VTV3', 'title_vi' => 'BV Phan Châu Trinh trên VTV3', 'description' => 'Three-minute film about the hospital, broadcast on VTV3.', 'description_vi' => 'Phim 3 phút giới thiệu bệnh viện, phát trên VTV3.', 'link' => 'https://drive.google.com/file/d/1_7GS2oxDDrX4IfunPU9I_SgibjLNL2an/view', 'tags' => ['Video', 'Media']],
        ];

        $order = (int) Project::max('sort_order');

        foreach ($projects as $data) {
            if (Project::where('image', $data['image'])->exists()) {
                continue;
            }

            $tags = $data['tags'];
            unset($data['tags']);
            $order++;

            $project = Project::create($data + ['size' => '1200x1200', 'opposite' => $order % 2 === 0, 'sort_order' => $order]);
            $project->tags()->sync(collect($tags)->map(fn ($name) => Tag::firstOrCreate(['name' => $name])->id));
        }
    }
}
