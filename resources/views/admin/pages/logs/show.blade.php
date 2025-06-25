@extends('admin.layout.master')

@section('pageTitle')
    {{ $data->type_name . ' ' . admin($data->model_type_name) }}
@endsection

@section('styles')
    <link href="{{ asset('/adminAssets/plugins/custom/datatables/datatables.bundle.' . direction('.') . 'css') }}"
          rel="stylesheet" type="text/css"/>
@endsection

@section('header_links')
    @php
        $breadcrumbs = [
            ['title' => admin('Home'), 'route' => route('admin.home')],
            null,
            ['title' => admin('Logs Management'), 'route' => route('admin.logs.index')],
            null,
            ['title' => $data->type_name . ' ' . admin($data->model_type_name), 'route' => route('admin.logs.view', $data->id)],
        ];
    @endphp

    @foreach($breadcrumbs as $breadcrumb)
        <div class="menu-item menu-here-bg menu-lg-down-accordion me-0 me-lg-2"
             data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
             data-kt-menu-placement="bottom-start">
            @if($breadcrumb)
                <a href="{{ $breadcrumb['route'] }}" class="menu-link">
                    <span class="menu-title">{{ $breadcrumb['title'] }}</span>
                    <span class="menu-arrow d-lg-none"></span>
                </a>
            @else
                <span class="bullet bg-gray-500 w-5px h-2px"></span>
            @endif
        </div>
    @endforeach
@endsection

@section('content')
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="card">
                    <div class="card-header border-0 pt-6">
                        <div class="card-title">
                            <span class="card-icon">
                                <i class="ki-duotone ki-technology fs-2x text-primary">
                                    @for ($i = 1; $i <= 9; $i++)
                                        <span class="path{{ $i }}"></span>
                                    @endfor
                                </i>
                            </span>
                            <h3 class="card-label">
                                {{ $data->type_name . ' ' . admin($data->model_type_name) }}
                            </h3>
                        </div>
                    </div>

                    <div class="card-body">
                        @php
                            use Illuminate\Support\Str;

                            $before = json_decode($data->data_before, true) ?? [];
                            $current = json_decode($data->data_current, true) ?? [];
                            $allKeys = array_unique(array_merge(array_keys($before), array_keys($current)));
                            $arrayKeys = ['display_phone_codes','display_countries', 'display_categories'];

                            function renderLogValue($value)
                            {
                                if (is_array($value) || is_object($value)) {
                                    return ['html' => '-', 'linkText' => ''];
                                }

                                if (!is_string($value)) {
                                    return ['html' => e($value ?? '-'), 'linkText' => ''];
                                }

                                if (!filter_var($value, FILTER_VALIDATE_URL)) {
                                    return ['html' => e($value ?? '-'), 'linkText' => ''];
                                }

                                $parsed = parse_url($value);
                                $path = $parsed['path'] ?? '';
                                $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                $visiblePath = Str::after($path, '/uploads');
                                $linkText = $visiblePath ? '/uploads' . $visiblePath : $value;
                                $background = match (true) {
                                    in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']) => '#e3f2fd', // light blue
                                    in_array($extension, ['mp4', 'webm', 'ogg']) => '#e8f5e9', // light green
                                    in_array($extension, ['mp3', 'wav']) => '#fce4ec', // light pink
                                    default => '#eeeeee', // light gray
                                };

                                $html = "<a href=\"" . asset($linkText) . "\"
                                    target=\"_blank\"
                                    style=\"padding:4px 8px; display:inline-block; background-color: $background; border-radius:4px;\">
                                    " . e($linkText) . "</a>";

                                return ['html' => $html, 'linkText' => $linkText];
                            }
                        @endphp

                        <div class="table-responsive">
                            <table id="kt_table" class="table table-row-bordered gy-5 gs-7">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ admin('Before') }}</th>
                                    <th>{{ admin('Current') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($allKeys as $key)
                                    @php
                                        $isArrayKey = in_array($key, $arrayKeys);

                                        $beforeValue = $before[$key] ?? null;
                                        $currentValue = $current[$key] ?? null;

                                        if ($isArrayKey && is_array($beforeValue)) {
                                            $beforeLinks = collect($beforeValue)->map(fn($v) => renderLogValue($v));
                                            $beforeOutput = $beforeLinks->map(fn($r) => "<span class='badge badge-info m-1'>{$r['html']}</span>")->implode('');
                                            $beforeLinkTexts = $beforeLinks->pluck('linkText')->toArray();
                                        } else {
                                            $beforeRender = renderLogValue($beforeValue);
                                            $beforeOutput = $beforeRender['html'];
                                            $beforeLinkTexts = $beforeRender['linkText'];
                                        }

                                        if ($isArrayKey && is_array($currentValue)) {
                                            $currentLinks = collect($currentValue)->map(fn($v) => renderLogValue($v));
                                            $currentOutput = $currentLinks->map(fn($r) => "<span class='badge badge-info m-1'>{$r['html']}</span>")->implode('');
                                            $currentLinkTexts = $currentLinks->pluck('linkText')->toArray();
                                        } else {
                                            $currentRender = renderLogValue($currentValue);
                                            $currentOutput = $currentRender['html'];
                                            $currentLinkTexts = $currentRender['linkText'];
                                        }

                                        // 🌟 Smart Comparison:
                                        if (
                                            (is_string($beforeValue) && filter_var($beforeValue, FILTER_VALIDATE_URL)) &&
                                            (is_string($currentValue) && filter_var($currentValue, FILTER_VALIDATE_URL))
                                        ) {
                                            // If both are URLs, compare linkText
                                            $isChanged = $beforeLinkTexts !== $currentLinkTexts;
                                        } else {
                                            // Fallback to default comparison (raw value)
                                            $isChanged = $beforeValue != $currentValue;
                                        }
                                    @endphp

                                    <tr>
                                        <th>{!! $key !!}</th>
                                        <td style="{{ $isChanged ? 'background-color: red; color: white;' : '' }}">
                                            {!! $beforeOutput !!}
                                        </td>
                                        <td style="{{ $isChanged ? 'background-color: green; color: white;' : '' }}">
                                            {!! $currentOutput !!}
                                        </td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div> <!-- /.card-body -->
                </div> <!-- /.card -->
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('/adminAssets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
@endsection
