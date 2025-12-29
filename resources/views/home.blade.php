@extends('layouts.app')

@section('title','SB Group — Creating a Future of Excellence')

@section('content')
    <!-- HERO SECTION -->
    <section class="py-16">
        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">SB Group — Creating a Future of Excellence</h1>
                <p class="mt-4 text-lg text-gray-700">A leading Bangladeshi conglomerate empowering healthcare, housing, hospitality, education, pharmaceuticals, and more.</p>

                <div class="mt-6 flex gap-4">
                    <a href="#sisters" class="primary-btn inline-block">Explore Our Group</a>
                    <a href="#sisters" class="secondary-btn inline-block">Sister Concerns</a>
                </div>

                <!-- counters -->
                <div class="mt-8 grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-700">{{ $metrics['sisters'] }}</div>
                        <div class="text-sm">Sister Concerns</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold">70+</div>
                        <div class="text-sm">Years of Excellence</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold">{{ $metrics['employees'] }}+</div>
                        <div class="text-sm">Employees</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold">{{ $metrics['industries'] }}+</div>
                        <div class="text-sm">Industries Served</div>
                    </div>
                </div>
            </div>


            <div class="flex justify-center">
                <div class="w-72 h-72 hero-circle flex items-center justify-center">
                    <!-- Replace the inner div with an image tag -->
                    <img src="/images/logo.jpg" alt="Description of the image" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- SISTER CONCERNS -->
    <section id="sisters" class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6">Sister Concerns</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
                @foreach($sisters as $sc)
                    <div class="glass-card p-5">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center text-sm font-bold" style="color:#008D45">{{ strtoupper(substr($sc->name,0,2)) }}</div>
                            <div>
                                <div class="font-semibold">{{ $sc->name }}</div>
                                <div class="text-sm text-gray-600">{{ $sc->short_description }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- INDUSTRIES SLIDER (simple) -->
    <section id="industries" class="py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6">Industries We Serve</h2>
            <div class="flex gap-4 overflow-x-auto py-2">
                @php
                    $industries = ['Healthcare','Medical Education','Housing','Hospitality','Construction','Pharmaceuticals','Lifestyle Products'];
                @endphp
                @foreach($industries as $ind)
                    <div class="min-w-[180px] border rounded-lg p-4 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-bold">{{ substr($ind,0,1) }}</div>
                        <div class="font-medium">{{ $ind }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- PROJECTS -->
    <section id="projects" class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6">Featured Projects</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($projects as $p)
                    <div class="relative rounded overflow-hidden shadow-lg">
                        <img src="{{ $p->image ?? '/images/default-project.jpg' }}" alt="{{ $p->title }}" class="w-full h-48 object-cover">
                        <div class="p-4 bg-white">
                            <div class="font-semibold">{{ $p->title }}</div>
                            <div class="text-sm text-gray-600">{{ $p->location }}</div>
                            <div class="mt-2">
                                <a href="#" class="secondary-btn inline-block">Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Chairman message -->
    <section class="py-12">
        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
            <div class="col-span-1 flex justify-center">
                <div class="w-48 h-48 rounded-full overflow-hidden hero-circle flex items-center justify-center">
                    <img src="{{ asset('images/chairman.jpg') }}" alt="Chairman" class="w-full h-full object-cover">
                </div>
            </div>
            <div class="md:col-span-2">
                <h3 class="text-2xl font-serif mb-2">Chairman's Message</h3>
                <p class="text-gray-700">Welcome to SB Group. We are committed to building a future of excellence across our industries. Our mission is to serve communities with quality, trust, and leadership.</p>
            </div>
        </div>
    </section>

    <!-- News & CSR -->
    <section id="news" class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6">News, Events & CSR</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <article class="col-span-2">
                    <img src="/images/news-feature.jpg" class="w-full h-64 object-cover rounded" alt="">
                    <h4 class="text-xl font-semibold mt-4">SB Group launches community healthcare initiative</h4>
                    <p class="text-gray-600">In partnership with local stakeholders, SB Group has launched ...</p>
                </article>
                <div class="space-y-4">
                    <div class="p-4 bg-white rounded shadow-sm">
                        <div class="text-sm text-green-700 font-semibold">CSR</div>
                        <h5 class="font-medium">Education support program</h5>
                    </div>
                    <div class="p-4 bg-white rounded shadow-sm">
                        <div class="text-sm text-red-700 font-semibold">News</div>
                        <h5 class="font-medium">SB Resort opens new wing</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
