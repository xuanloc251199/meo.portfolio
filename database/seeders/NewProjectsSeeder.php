<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Thêm 10 dự án mới và sửa lỗi ở các dự án cũ.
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

        foreach ($fixes as [$image, $column, $wrong, $right]) {
            Project::where('image', $image)->where($column, $wrong)->update([$column => $right]);
        }
    }

    private function addNewProjects(): void
    {
        $projects = [
            ['image' => 'works/koaniva.jpg', 'type' => 'web', 'title' => 'Koaniva', 'title_vi' => null, 'description' => 'Booking website for villas, hotels, resorts and tours across Vietnam, in Vietnamese and English.', 'description_vi' => 'Website đặt villa, khách sạn, resort và tour trên khắp Việt Nam, có tiếng Việt và tiếng Anh.', 'link' => 'https://koaniva.com', 'tags' => ['Web Development', 'UI/UX Design']],
            ['image' => 'works/deutsch-mit-ananas.jpg', 'type' => 'web', 'title' => 'Deutsch Mit Ananas', 'title_vi' => null, 'description' => 'German learning website with vocabulary, grammar, shadowing practice and a word rain game.', 'description_vi' => 'Website học tiếng Đức với từ vựng, ngữ pháp, luyện shadowing và game Mưa Từ Vựng.', 'link' => 'https://ananasdeutsch.com', 'tags' => ['Web Development', 'UI/UX Design']],
            ['image' => 'works/abogo.jpg', 'type' => 'web', 'title' => 'Abogo - Website & App', 'title_vi' => 'Abogo - Website & ứng dụng', 'description' => 'Website and mobile app for booking villas, resorts, apartments and hotels.', 'description_vi' => 'Website và ứng dụng di động đặt villa, resort, căn hộ và khách sạn.', 'link' => 'https://abogo.com', 'tags' => ['Web Development', 'App Development', 'UI/UX Design']],
            ['image' => 'works/speakify.jpg', 'type' => 'web', 'title' => 'Speakify - IELTS Speaking', 'title_vi' => 'Speakify - Luyện nói IELTS', 'description' => 'IELTS Speaking practice website with automatic scoring, online classes and an admin area.', 'description_vi' => 'Website luyện nói IELTS có chấm điểm tự động, lớp học trực tuyến và trang quản trị.', 'link' => null, 'tags' => ['Web Development', 'UI/UX Design']],
            ['image' => 'works/mira-family.jpg', 'type' => 'design', 'title' => 'Mira Family Brand Identity', 'title_vi' => 'Nhận diện thương hiệu Mira Family', 'description' => 'Logo and brand guideline for a healthcare brand.', 'description_vi' => 'Logo và bộ quy chuẩn thương hiệu trong lĩnh vực chăm sóc sức khỏe.', 'link' => null, 'tags' => ['Brand Identity', 'Logo', '2D Design']],
            // Chưa có link công khai phù hợp.
            ['image' => 'works/dat-viet.jpg', 'type' => 'design', 'title' => 'Dat Viet Brand Identity', 'title_vi' => 'Nhận diện thương hiệu Đất Việt', 'description' => 'Logo, packaging and stationery for a traditional rice cake brand.', 'description_vi' => 'Logo, bao bì và ấn phẩm văn phòng cho thương hiệu bánh chưng, bánh dày.', 'link' => null, 'tags' => ['Brand Identity', 'Logo', 'Products']],
            ['image' => 'works/bs-huynh-dac-vu.jpg', 'type' => 'design', 'title' => 'Dr. Huynh Dac Vu', 'title_vi' => 'BS.CKI Huỳnh Đắc Vũ', 'description' => 'Logo and bilingual Vietnamese - Khmer publications for an orthopaedic surgeon.', 'description_vi' => 'Logo và ấn phẩm song ngữ Việt - Khmer cho bác sĩ cơ xương khớp.', 'link' => null, 'tags' => ['Brand Identity', 'Poster', '2D Design']],
            ['image' => 'works/hon-tuong-dat-viet.jpg', 'type' => 'video', 'title' => 'Hon Tuong Dat Viet', 'title_vi' => 'Hồn Tuồng Đất Việt', 'description' => 'Documentary on Tuong, Vietnamese classical theatre, with Vietnamese and English subtitles.', 'description_vi' => 'Phim tài liệu về nghệ thuật Tuồng, phụ đề Việt - Anh.', 'link' => 'https://drive.google.com/file/d/1pFcqxafCeDQNRrcJwbqZhRsiLAJKhmB2/view', 'tags' => ['Video', 'Media']],
            ['image' => 'works/ngan-hang-mo-newlife.jpg', 'type' => 'video', 'title' => 'Inside Newlife Tissue Bank', 'title_vi' => 'Bên trong Ngân hàng mô Newlife', 'description' => 'One-minute vertical video on how a tissue bank processes and checks its samples.', 'description_vi' => 'Video dọc một phút về quy trình xử lý và kiểm soát mẫu của ngân hàng mô.', 'link' => null, 'tags' => ['Video', 'Social Media']],
            ['image' => 'works/bv-phan-chau-trinh.jpg', 'type' => 'video', 'title' => 'TVC - Phan Chau Trinh Hospital', 'title_vi' => 'TVC - Bệnh viện Đại học Y khoa Phan Châu Trinh', 'description' => 'TVC for Phan Chau Trinh Medical University Hospital.', 'description_vi' => 'TVC giới thiệu Bệnh viện Đại học Y khoa Phan Châu Trinh.', 'link' => 'https://drive.google.com/file/d/1IRLxBNn7ufC8LzfXT67bGa-gGPh3cjaS/view', 'tags' => ['TVC', 'Video']],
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
