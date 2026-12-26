<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Tiêu đề (EN)')
                    ->required(),
                TextInput::make('title_vi')
                    ->label('Tiêu đề (VI)')
                    ->helperText('Bỏ trống sẽ dùng bản tiếng Anh.'),
                Select::make('type')
                    ->label('Loại dự án')
                    ->options(\App\Models\Project::TYPE_LABELS)
                    ->default('design')
                    ->required(),
                FileUpload::make('image')
                    ->label('Ảnh đại diện')
                    ->image()
                    ->disk('public')
                    ->directory('works')
                    ->required(),
                FileUpload::make('images')
                    ->label('Album ảnh (thiết kế / photo)')
                    ->helperText('Upload nhiều ảnh; bấm vào card trên trang chủ sẽ mở album này. Kéo thả để đổi thứ tự.')
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->disk('public')
                    ->directory('works/albums')
                    ->columnSpanFull(),
                TextInput::make('size')
                    ->helperText('Kích thước ảnh gốc cho lightbox, ví dụ 1400x1400')
                    ->required()
                    ->default('1400x1400'),
                Select::make('tags')
                    ->relationship('tags', 'name', fn ($query) => $query->orderBy('type')->orderBy('name'))
                    ->getOptionLabelFromRecordUsing(fn ($record) => "[{$record->type_label}] {$record->name}")
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('Mô tả (EN)')
                    ->columnSpanFull(),
                Textarea::make('description_vi')
                    ->label('Mô tả (VI)')
                    ->helperText('Bỏ trống sẽ dùng bản tiếng Anh.')
                    ->columnSpanFull(),
                TextInput::make('link'),
                Toggle::make('opposite')
                    ->label('Opposite (đảo màu chữ trên nền card)')
                    ->required(),
                DatePicker::make('completed_at')
                    ->label('Ngày hoàn thành')
                    ->helperText('Trang chủ xếp dự án từ mới đến cũ theo ngày này. Bỏ trống thì dự án nằm cuối.')
                    ->default(now()),
                TextInput::make('sort_order')
                    ->helperText('Chỉ dùng khi hai dự án trùng ngày.')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
