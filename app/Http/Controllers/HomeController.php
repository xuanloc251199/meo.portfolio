<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Project;
use App\Models\ResumeEntry;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Tool;

class HomeController extends Controller
{
    /** Trang chủ cũ, nay ở /classic. */
    public function index()
    {
        return response()->view('home', $this->portfolioData())->header('X-Robots-Tag', 'noindex');
    }

    /** Giao diện "Sân khấu" — dùng chung dữ liệu với trang chủ. */
    public function stage()
    {
        return view('stage.index', $this->portfolioData());
    }

    /** Trang chủ, giao diện "Glow" — dựng theo bố cục trang nhoclucyfer.topfolio.net. */
    public function glow()
    {
        // Khách chưa chọn ngôn ngữ thì xem tiếng Việt.
        if (! session()->has('locale')) {
            app()->setLocale('vi');
        }

        $me = collect(config('glow'))->map(fn ($v) => is_array($v) && isset($v['vi']) ? ($v[app()->getLocale()] ?? $v['vi']) : $v)->all();
        $data = $this->portfolioData();
        $ids = config('glow.featured', []);
        $featured = $data['projects']->whereIn('id', $ids)->sortBy(fn ($p) => array_search($p->id, $ids))->values();

        // Dự án tiêu biểu đứng đầu thư mục để làm ảnh bìa.
        $folders = $data['projects']->groupBy('type')
            ->map(fn ($items) => $items->sortBy(fn ($p) => $featured->contains('id', $p->id) ? 0 : 1)->values());

        // Chưa chọn thì lấy xen kẽ từng loại để không dồn vào một mảng.
        if ($featured->isEmpty()) {
            $featured = collect(range(0, 5))
                ->flatMap(fn (int $i) => $folders->map(fn ($items) => $items->get($i))->filter()->values())
                ->take(6);
        }

        return view('glow.index', $data + ['folders' => $folders->take(4), 'featured' => $featured, 'me' => $me]);
    }

    private function portfolioData(): array
    {
        return [
            'projects' => Project::with('tags')->orderBy('sort_order')->get(),
            'tools' => Tool::orderBy('sort_order')->get(),
            'services' => Service::with('tags')->orderBy('sort_order')->get(),
            'education' => ResumeEntry::where('type', ResumeEntry::TYPE_EDUCATION)->orderBy('sort_order')->get(),
            'experience' => ResumeEntry::where('type', ResumeEntry::TYPE_EXPERIENCE)->orderBy('sort_order')->get(),
            'achievements' => Achievement::orderBy('sort_order')->get(),
            'settings' => Setting::all()->mapWithKeys(fn (Setting $setting) => [
                $setting->key => app()->getLocale() === 'vi' && filled($setting->value_vi)
                    ? $setting->value_vi
                    : $setting->value,
            ]),
        ];
    }
}
