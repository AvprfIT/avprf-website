@extends('layouts.website')
@section('content')
    <section class="w-full  max-h-[800px]">
        <div class="swiper heroSwiper w-full">

            <div class="swiper-wrapper">

                <!-- Slide 1 -->
                <div class="swiper-slide  bg-cover bg-no-repeat"
                    style="background-image: url('{{ asset('images/bg.jpg') }}')">
                    <div class="site-container">
                        <div
                            class="relative grid grid-cols-1 lg:grid-cols-[50%_50%] justify-between items-center overflow-hidden">
                            {{-- left --}}
                            <div class="relative">
                                <img src="{{ asset('images/founder.png') }}"
                                    class="w-full h-full object-contain -mb-5 items-baseline" alt="AVPRF Ayurveda">

                                {{-- Mobile bottom gradient overlay --}}
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-[#FFF7ED] via-[#fff]/70 to-transparent lg:hidden">
                                </div>
                            </div>
                            {{-- right --}}

                            <div
                                class="px-4 py-6 text-left max-lg:absolute max-lg:bottom-0 max-lg:left-0 max-lg:w-full max-lg:z-10 lg:relative lg:px-6">
                                <h3 class="font-bold text-2xl lg:text-3xl text-avprf-brown mb-4">AVP Research Foundation
                                </h3>
                                <h3 class="font-bold text-2xl lg:text-3xl text-avprf-brown mb-3">Founder & Leadership</h3>
                                <h2 class="font-extrabold text-4xl lg:text-6xl text-avprf-brown leading-tight mb-1">A Vision
                                    That Inspired a Legacy.</h2>
                                <h2 class="font-extrabold text-4xl lg:text-6xl text-avprf-orange leading-tight mb-5">
                                    A Legacy That Continues.
                                </h2>
                                <p class="font-normal text-sm tracking-wide leading-6 line-clamp-2 mb-5">Founded in 1980 by
                                    P. R.
                                    Krishnakumar Ji, AVPRF continues his vision of advancing Ayurveda through patient care,
                                    education and research under the leadership of Managing Director Sivadas.</p>
                                <a href="/clinics"
                                    class="relative inline-block overflow-hidden px-8 py-3 bg-avprf-brown rounded-full border border-avprf-brown text-white font-semibold transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-white before:transition-all before:duration-300 hover:before:w-full hover:text-avprf-brown">
                                    <span class="relative z-10">Discover Our Journey</span>
                                </a>

                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Navigation -->
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>

            <!-- Pagination -->
            <div class="swiper-pagination"></div>

        </div>
        {{-- 
        <div class="site-container max-h-[800px]">

        </div> --}}
    </section>


    <section class=" w-full py-8">
        <div class="site-container py-5">
            <div class="grid lg:grid-cols-3 gap-5 lg:gap-5">
                <div
                    class="relative isolate overflow-hidden rounded-2xl shadow p-5 xl:pr-35 lg:pr-20 hover:-translate-y-3 transition duration-500">
                    <div class="absolute inset-0 -z-20 bg-cover bg-center"
                        style="background-image: url('{{ asset('images/image1.jpg') }}');">
                    </div>
                    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#fdf4e9] via-[#fdf4e9]/95 to-transparent">
                    </div>
                    <h2
                        class="font-extrabold text-xl lg:text-1.5xl text-avprf-brown mb-3 flex gap-2 align-middle justify-start items-center">
                        <i data-lucide="Stethoscope" class="w-8 h-8 text-avprf-orange"></i>
                        AVPRF Speciality Clinics
                    </h2>
                    <p class="font-normal text-sm tracking-wider leading-6 line-clamp-3 mb-5">Providing holistic,
                        patient-centred Ayurvedic treatments guided by traditional wisdom and clinical expertise.</p>
                    <a href="/clinics"
                        class="relative inline-block overflow-hidden px-8 py-3 bg-avprf-orange rounded-full border border-avprf-orange text-white font-medium transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                        <span class="relative flex gap-2 z-10">Explore Clinics <i data-lucide="MoveRight"></i> </span>
                    </a>
                </div>
                <div
                    class="relative isolate overflow-hidden rounded-2xl shadow p-5 xl:pr-35 lg:pr-20 hover:-translate-y-3 transition duration-500">
                    <div class="absolute inset-0 -z-20 bg-cover bg-center"
                        style="background-image: url('{{ asset('images/image2.jpg') }}');">
                    </div>
                    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#fdf4e9] via-[#fdf4e9]/95 to-transparent">
                    </div>
                    <h2
                        class="font-extrabold text-xl lg:text-1.5xl text-avprf-brown mb-3 flex gap-2 align-middle justify-start items-center">
                        <i data-lucide="Microscope" class="w-8 h-8 text-avprf-orange"></i> Research & Development
                    </h2>
                    <p class="font-normal text-sm tracking-wider leading-6 line-clamp-3 mb-5">Integrating traditional
                        Ayurvedic knowledge with modern scientific approaches to improve healthcare and clinical practice.
                    </p>
                    <a href="/clinics"
                        class="relative inline-block overflow-hidden px-8 py-3 bg-avprf-orange rounded-full border border-avprf-orange text-white font-medium transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                        <span class="relative flex gap-2 z-10">Explore Research <i data-lucide="MoveRight"></i></span>
                    </a>
                </div>
                <div
                    class="relative isolate overflow-hidden rounded-2xl shadow p-5 xl:pr-35 lg:pr-20 hover:-translate-y-3 transition duration-500">
                    <div class="absolute inset-0 -z-20 bg-cover bg-center"
                        style="background-image: url('{{ asset('images/image3.jpg') }}');">
                    </div>
                    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#fdf4e9] via-[#fdf4e9]/95 to-transparent">
                    </div>
                    <h2
                        class="font-extrabold text-xl lg:text-1.5xl text-avprf-brown mb-3 flex gap-2 align-middle justify-start items-center">
                        <i data-lucide="GraduationCap" class="w-8 h-8 text-avprf-orange"></i> Education & Training
                    </h2>
                    <p class="font-normal text-sm tracking-wider leading-6 line-clamp-3 mb-5">Empowering students and
                        healthcare professionals through comprehensive Ayurvedic education and practical clinical training.
                    </p>
                    <a href="/clinics"
                        class="relative inline-block overflow-hidden px-8 py-3 bg-avprf-orange rounded-full border border-avprf-orange text-white font-medium transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                        <span class="relative flex gap-2 z-10">Explore Courses <i data-lucide="MoveRight"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full py-8">
        <div class="site-container">
            <h2 class="font-extrabold text-center text-2xl  text-avprf-brown leading-8 xl:leading-10 mb-8">Ayurvedic Science
                Through National & International Research Partnerships</h2>
            <div
                class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-9  items-center justify-center align-middle gap-4 lg:gap-3 mb-7">
                <div class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-20">
                    <img src="{{ asset('images/logos/ayush.webp') }}" alt="Ministry of AYUSH"
                        class="max-w-full max-h-16 object-contain">
                </div>
                <div class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-20">
                    <img src="{{ asset('images/logos/amis.webp') }}" alt="Ministry of AYUSH"
                        class="max-w-full max-h-16 object-contain">
                </div>
                <div class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-20">
                    <img src="{{ asset('images/logos/ccrs.webp') }}" alt="Ministry of AYUSH"
                        class="max-w-full max-h-16 object-contain">
                </div>
                <div class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-20">
                    <img src="{{ asset('images/logos/dsir.webp') }}" alt="Ministry of AYUSH"
                        class="max-w-full max-h-16 object-contain">
                </div>
                <div class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-20">
                    <img src="{{ asset('images/logos/emblem.webp') }}" alt="Ministry of AYUSH"
                        class="max-w-full max-h-16 object-contain">
                </div>
                <div class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-20">
                    <img src="{{ asset('images/logos/latvia.webp') }}" alt="Ministry of AYUSH"
                        class="max-w-full max-h-16 object-contain">
                </div>
                <div class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-20">
                    <img src="{{ asset('images/logos/tamilnadutamil.webp') }}" alt="Ministry of AYUSH"
                        class="max-w-full max-h-16 object-contain">
                </div>
                <div class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-20">
                    <img src="{{ asset('images/logos/tasu.webp') }}" alt="Ministry of AYUSH"
                        class="max-w-full max-h-16 object-contain">
                </div>
                <div class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-20">
                    <img src="{{ asset('images/logos/who.webp') }}" alt="Ministry of AYUSH"
                        class="max-w-full max-h-16 object-contain">
                </div>
            </div>

        </div>
    </section>


    <section class="w-full py-8">
        <div class="site-container">

            <div class="lg:flex justify-between gap-5">
                <div>
                    <h2 class="font-extrabold text-3xl text-avprf-brown leading-10 mb-5">Our Specialities</h2>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-5 line-clamp-2">Advancing Ayurveda
                        Through
                        Specialised Care, Education & Research</p>
                </div>
                <div>
                    <a href="/clinics"
                        class="relative inline-block overflow-hidden px-8 py-3 bg-white rounded-full border border-avprf-brown text-avprf-brown font-semibold transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                        <span class="relative z-10">View All Specialities</span>
                    </a>
                </div>
            </div>


            <div
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 lg:gap-6 items-center justify-center">

                @if (isset($our_specialities) && count($our_specialities) > 0)
                    @foreach ($our_specialities as $specialities)
                        <a href="#">
                            <div
                                class="p-2 text-left bg-[#fdefe1] flex flex-row  gap-3 items-center rounded-2xl  hover:-translate-y-3 transition duration-500">
                                <img src="{{ asset($specialities['image']) }}" alt="{{ $specialities['name'] }}"
                                    class="w-24 h-24 shrink-0 object-cover rounded-xl">
                                <div class="px-2">
                                    <p class="font-semibold mb-3  text-sm xl:text-[18px]  text-avprf-brown">
                                        {{ $specialities['name'] }}</p>
                                    <p class="font-normal text-sm  text-[#00000]  ">{{ $specialities['description'] }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                @endif


            </div>
        </div>
    </section>



    <section class="w-full bg-[#FFF7ED] py-8">
        <div class="site-container">
            <div class="lg:flex justify-between gap-5">
                <div>
                    <h2 class="font-extrabold text-3xl text-avprf-brown leading-10 mb-5">Our Doctors</h2>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-5 line-clamp-2">Experience
                        Personalised
                        Ayurvedic
                        Care from Our Team of Expert Physicians</p>
                </div>
                <div>
                    <a href="/clinics"
                        class="relative inline-block overflow-hidden px-8 py-3 bg-white rounded-full border border-avprf-brown text-avprf-brown font-semibold transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                        <span class="relative z-10">Meet Our Ayurvedic Experts</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 lg:gap-6">

                @if (isset($our_doctors) && count($our_doctors) > 0)
                    @foreach ($our_doctors as $doctor)
                        <div
                            class="flex flex-row gap-3 items-center bg-[#fdefe1] shadow text-left p-2 rounded-2xl hover:-translate-y-2 transition duration-500">

                            <img src="{{ asset($doctor['image']) }}" alt="{{ $doctor['name'] }}"
                                class="rounded-2xl w-32 h-40 shrink-0 object-cover">

                            <div class="py-3 min-w-0">

                                <p class="font-semibold mb-2 text-[18px] text-avprf-brown">
                                    {{ $doctor['name'] }}
                                </p>

                                <p class="font-normal text-sm mb-3 text-[#333333] leading-5">
                                    {{ $doctor['description'] }}
                                </p>

                                <a href="/clinics"
                                    class="relative inline-block overflow-hidden text-xs px-3 py-2 bg-avprf-orange rounded-full border border-avprf-orange text-white font-medium transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">

                                    <span class="relative z-10">Book Appointment</span>
                                </a>

                            </div>
                        </div>
                    @endforeach
                @endif

            </div>
        </div>
    </section>

    <section class="w-full py-8">
        <div class="site-container ">
            <div class="flex justify-between gap-5">
                <div>
                    <h2 class="font-extrabold text-xl lg:text-3xl text-avprf-brown leading-10 mb-5">Testimonials</h2>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-5 line-clamp-2">Experience Personalised Ayurvedic Care from Our Team of Expert Physicians</p>
                </div>
                <div>
                    <a href="/clinics"
                        class="relative inline-block overflow-hidden px-8 py-3 bg-white rounded-full border border-avprf-brown text-avprf-brown font-semibold transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                        <span class="relative z-10">View More</span>
                    </a>
                </div>
            </div>
        </div>
    </section>


    <section class="w-full bg-[#FFF7ED] py-8">
        <div class="site-container">
            <div class="grid grid-cols-[35%_60%] gap-10">
                <div>
                    <img src="{{ asset('images/Krishnakumar.jpg') }}" class="rounded-3xl object-cover" />
                </div>
                <div
                    class="px-4 py-6 text-left items-center max-lg:absolute max-lg:bottom-0 max-lg:left-0 max-lg:w-full max-lg:z-10 lg:relative lg:px-6">
                    <h3 class="font-bold text-2xl  text-avprf-brown mb-4">AVP Research Foundation Founder & Leadership</h3>
                    <h2 class="font-extrabold text-5xl  text-avprf-brown leading-tight mb-1">A Vision
                        That Inspired a Legacy.</h2>
                    <h2 class="font-extrabold text-5xl  text-avprf-orange leading-tight mb-5">
                        A Legacy That Continues.
                    </h2>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-5">Established in <strong>1980</strong>
                        under the visionary leadership of <strong>Founder P. R. Krishnakumar Ji</strong>, AVP Research
                        Foundation was built on a commitment to preserve, promote and advance the science of Ayurveda.</p>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-5">His vision brought together traditional
                        Ayurvedic wisdom, dedicated patient care, quality education and scientific research to create
                        meaningful contributions to healthcare.</p>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-5">Today, under the leadership of Managing
                        <strong>Director Sivadas</strong>, AVPRF continues this journey by strengthening clinical practice,
                        nurturing the next generation of Ayurveda professionals and advancing research through collaboration
                        and innovation.</p>
                    <a href="/clinics"
                        class="relative inline-block overflow-hidden px-8 py-3 bg-avprf-brown rounded-full border border-avprf-brown text-white font-semibold transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-white before:transition-all before:duration-300 hover:before:w-full hover:text-avprf-brown">
                        <span class="relative z-10">Discover Our Journey</span>
                    </a>

                </div>
            </div>

        </div>
    </section>

    <section class="w-full py-5">
        <div class="site-container py-5">
            <div>
                <h2 class="font-extrabold text-xl lg:text-3xl text-avprf-brown leading-10 mb-5">Frequently Asked
                    Questions
                </h2>
                <p class="font-normal text-[16px] tracking-wide leading-7 mb-5 line-clamp-2">Get answers to common
                    questions about our Ayurvedic treatments, consultations, and healthcare services.</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 align-middle items-center gap-10">
                <div>
                    @if (isset($faqs) && count($faqs) > 0)
                        @foreach ($faqs as $faq)
                            <details class="group bg-[#FFF7ED]  mb-2 rounded-xl p-5">
                                <summary
                                    class="flex justify-between items-center cursor-pointer font-semibold text-avprf-brown">
                                    {{ $faq['question'] }}
                                    <i data-lucide="plus"
                                        class="w-5 h-5 text-avprf-orange group-open:rotate-45 transition"></i>
                                </summary>
                                <p class="text-sm leading-7 mt-4 text-gray-700">
                                    {{ $faq['answer'] }}
                                </p>
                            </details>
                        @endforeach
                    @endif
                </div>
                <div>
                    <img src="{{ asset('images/faq.webp') }}" class="rounded-3xl object-cover lg:h-[550px] w-full" />
                </div>
            </div>
        </div>
    </section>

@endsection
@section('inline')
