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
        $featured = $data['projects']->whereIn('id', $ids)->values();

        $folders = $data['projects']->groupBy('type')->sortKeysUsing(
            fn ($a, $b) => array_search($a, array_keys(Project::TYPE_LABELS)) <=> array_search($b, array_keys(Project::TYPE_LABELS))
        );

        // Chưa chọn thì lấy xen kẽ từng loại để không dồn vào một mảng.
        if ($featured->isEmpty()) {
            $featured = collect(range(0, 5))
                ->flatMap(fn (int $i) => $folders->map(fn ($items) => $items->get($i))->filter()->values())
                ->take(6);
        }

        // Mỗi dịch vụ một ảnh đúng loại, ưu tiên dự án tiêu biểu.
        $pool = $featured->concat($data['projects'])->unique('id');
        $serviceShots = collect(config('glow.service_types', []))->map(fn (string $type) => $pool->first(
            fn ($p) => $type === 'event' ? $p->tags->contains('name', 'Event') : $p->type === $type
        )?->image_url);

        return view('glow.index', $data + ['serviceShots' => $serviceShots, 'folders' => $folders->take(4), 'featured' => $featured, 'me' => $me]);
    }

    private function portfolioData(): array
    {
        return [
            'projects' => Project::with('tags')->newestFirst()->get(),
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
