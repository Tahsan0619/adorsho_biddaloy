@extends('layouts.public')
@section('title', 'About Us')
@section('content')
{{-- Hero --}}
<section class="bg-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold">About Us</h1>
        <p class="text-blue-200 mt-2">Learn about our institution for excellence</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Story</h2>
                <div class="prose max-w-none text-gray-600">
                    {!! $settings->about_text ?? '<p>Our institution has been a beacon of knowledge and excellence. We strive to provide quality education that nurtures the intellectual, physical, and moral development of our students.</p><p>With experienced faculty, modern facilities, and a supportive learning environment, we prepare students for the challenges of tomorrow while instilling values that will guide them throughout life.</p>' !!}
                </div>
                <div class="mt-6 grid grid-cols-2 gap-4">
                    <div class="bg-blue-50 rounded-lg p-4 text-center"><p class="text-2xl font-bold text-blue-900">{{ $settings->established_year ?? '2000' }}</p><p class="text-xs text-gray-500">Established</p></div>
                    <div class="bg-blue-50 rounded-lg p-4 text-center"><p class="text-2xl font-bold text-blue-900">{{ $settings->eiin_number ?? '' }}</p><p class="text-xs text-gray-500">EIIN Number</p></div>
                </div>
            </div>
            <div>
                @if($settings->about_image ?? false)
                <img src="{{ asset('storage/' . $settings->about_image) }}" class="rounded-2xl shadow-lg w-full" alt="">
                @else
                <div class="bg-gray-100 rounded-2xl p-12 text-center aspect-video flex items-center justify-center">
                    <div>
                        <svg class="w-24 h-24 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <p class="text-gray-400 mt-4">School Building</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Mission & Vision --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white rounded-xl border p-8">
                <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Our Mission</h3>
                <p class="text-gray-600">{{ $settings->mission ?? 'To provide accessible, quality education that empowers students to achieve academic excellence and become responsible citizens contributing positively to society.' }}</p>
            </div>
            <div class="bg-white rounded-xl border p-8">
                <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Our Vision</h3>
                <p class="text-gray-600">{{ $settings->vision ?? 'To be a leading educational institution recognized for academic excellence, innovative teaching, and producing future leaders who are globally competitive and locally relevant.' }}</p>
            </div>
        </div>
    </div>
</section>

{{-- Principal Message --}}
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Message from the Principal</h2>
        <div class="bg-gray-50 rounded-2xl p-8 border">
            @if($settings->principal_photo ?? false)
            <img src="{{ asset('storage/' . $settings->principal_photo) }}" class="w-24 h-24 mx-auto rounded-full object-cover mb-4" alt="">
            @else
            <div class="w-24 h-24 mx-auto rounded-full bg-blue-100 flex items-center justify-center mb-4"><span class="text-3xl font-bold text-blue-600">P</span></div>
            @endif
            <p class="text-gray-600 italic leading-relaxed">{{ $settings->principal_message ?? '"We believe every child has the potential to achieve greatness. Our commitment is to nurture that potential through quality education, moral values, and a supportive environment."' }}</p>
            <p class="font-semibold text-gray-900 mt-4">{{ $settings->principal_name ?? 'Principal' }}</p>
        </div>
    </div>
</section>
@endsection
