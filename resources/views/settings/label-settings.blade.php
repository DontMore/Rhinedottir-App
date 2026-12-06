@extends('layout.main')
@section('title', 'Label Settings')
@section('container')

<div class="max-w-5xl mx-auto py-8">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Label Settings</h1>
        <p class="mt-1 text-sm text-gray-600">Configure paper size, margins, and label layout for printing.</p>
    </div>

    <form action="{{ route('settings.label.update') }}" method="POST" class="space-y-6">
        @csrf
        
        <!-- Paper Size Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Paper Size
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Preset Selector -->
                <div class="md:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Quick Preset</label>
                    <select id="preset-select" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        <option value="">-- Select Preset --</option>
                        @foreach($presets as $name => $size)
                            <option value="{{ $name }}" 
                                @if($setting->paper_width == $size['width'] && $setting->paper_height == $size['height']) selected @endif>
                                {{ $name }} ({{ $size['width'] }} x {{ $size['height'] }} mm)
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Width -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Width (mm)</label>
                    <input type="number" name="paper_width" value="{{ $setting->paper_width }}" 
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                           min="10" max="500" required>
                </div>

                <!-- Height -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Height (mm)</label>
                    <input type="number" name="paper_height" value="{{ $setting->paper_height }}" 
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                           min="10" max="500" required>
                </div>

                <!-- Orientation -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Orientation</label>
                    <select name="orientation" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        <option value="landscape" @if($setting->orientation == 'landscape') selected @endif>Landscape</option>
                        <option value="portrait" @if($setting->orientation == 'portrait') selected @endif>Portrait</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Margins Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                </svg>
                Margins (mm)
            </h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Top</label>
                    <input type="number" name="margin_top" value="{{ $setting->margin_top }}" step="0.5"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bottom</label>
                    <input type="number" name="margin_bottom" value="{{ $setting->margin_bottom }}" step="0.5"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Left</label>
                    <input type="number" name="margin_left" value="{{ $setting->margin_left }}" step="0.5"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Right</label>
                    <input type="number" name="margin_right" value="{{ $setting->margin_right }}" step="0.5"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
            </div>
        </div>

        <!-- Layout Section (for A4 multi-label) -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                Layout (for A4 Multi-Label)
            </h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Labels per Row</label>
                    <input type="number" name="labels_per_row" value="{{ $setting->labels_per_row }}" min="1" max="10"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Labels per Column</label>
                    <input type="number" name="labels_per_column" value="{{ $setting->labels_per_column }}" min="1" max="10"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gap Horizontal (mm)</label>
                    <input type="number" name="gap_horizontal" value="{{ $setting->gap_horizontal }}" step="0.5"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gap Vertical (mm)</label>
                    <input type="number" name="gap_vertical" value="{{ $setting->gap_vertical }}" step="0.5"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
            </div>
        </div>

        <!-- Display Options -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                Display Options
            </h2>
            
            <div class="space-y-3">
                <label class="flex items-center">
                    <input type="checkbox" name="show_border" @if($setting->show_border) checked @endif
                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Show Label Border</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="show_qr" @if($setting->show_qr) checked @endif
                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Show QR Code</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="show_logo" @if($setting->show_logo) checked @endif
                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Show Logo</span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">QR Code Size (px)</label>
                    <input type="number" name="qr_size" value="{{ $setting->qr_size }}" min="50" max="300"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Font Size (pt)</label>
                    <input type="number" name="font_size" value="{{ $setting->font_size }}" min="6" max="24"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between">
            <a href="{{ route('settings.label.preview') }}" target="_blank"
               class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                Preview Label
            </a>
            
            <div class="flex gap-3">
                <button type="submit"
                        class="inline-flex items-center px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
                    <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save Settings
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
// Auto-update width/height when preset is selected
document.getElementById('preset-select').addEventListener('change', function() {
    const preset = this.value;
    if (preset && preset !== 'Custom') {
        // Parse preset name to get dimensions
        const match = preset.match(/(\d+)x(\d+)/);
        if (match) {
            document.querySelector('[name="paper_width"]').value = match[1];
            document.querySelector('[name="paper_height"]').value = match[2];
        }
    }
});
</script>
@endpush

@endsection