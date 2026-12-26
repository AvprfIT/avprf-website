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
                            class="relative grid grid-cols-1 lg:grid-cols-[60%_40%] justify-between items-center overflow-hidden">
                            {{-- left --}}
                            <div class="relative h-[500px] lg:h-[700px]">
                                <img src="{{ asset('images/founder.png') }}"
                                    class="w-full h-full object-contain  items-baseline" alt="AVPRF Ayurveda">

                                {{-- Mobile bottom gradient overlay --}}
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-[#FFF7ED] via-[#fff]/70 to-transparent lg:hidden">
                                </div>
                            </div>
                            {{-- right --}}

                            <div
                                class="px-4 py-6 text-left max-lg:absolute max-lg:bottom-0 max-lg:left-0 max-lg:w-full max-lg:z-10 lg:relative lg:px-4">
                                <h3 class="font-bold text-2xl lg:text-3xl text-avprf-brown mb-4">AVP Research Foundation
                                </h3>
                                <h3 class="font-bold text-2xl lg:text-3xl text-avprf-brown mb-3">Founder & Leadership</h3>
                                <h2 class="font-extrabold text-4xl lg:text-6xl text-avprf-brown leading-tight mb-1">A Vision
                                    That Inspired a Legacy.</h2>
                                <h2 class="font-extrabold text-4xl lg:text-6xl text-avprf-orange leading-tight mb-5">
                                    A Legacy That Continues.
                                </h2>
                                <p class="font-normal text-sm tracking-wide line-clamp-2 mb-5">Founded in 1980 by P. R.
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


                <!-- Slide 2 -->
                <div class="swiper-slide  bg-cover bg-no-repeat"
                    style="background-image: url('{{ asset('images/bg.jpg') }}')">
                    <div class="site-container">
                        <div
                            class="relative grid grid-cols-1 lg:grid-cols-[60%_40%] justify-between items-center overflow-hidden">
                            {{-- left --}}
                            <div class="relative h-[500px] lg:h-[700px]">
                                <img src="{{ asset('images/bg1.png') }}"
                                    class="w-full h-full object-contain  items-baseline" alt="AVPRF Ayurveda">

                                {{-- Mobile bottom gradient overlay --}}
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-[#FFF7ED] via-[#fff]/70 to-transparent lg:hidden">
                                </div>
                            </div>
                            {{-- right --}}

                            <div
                                class="px-4 py-6 text-left max-lg:absolute max-lg:bottom-0 max-lg:left-0 max-lg:w-full max-lg:z-10 lg:relative lg:px-4">
                                <h3 class="font-bold text-2xl lg:text-3xl text-avprf-brown mb-4">AVP Research Foundation
                                </h3>
                                {{-- <hr class="w-30 mb-3 bg-avprf-orange border-avprf-orange h-0.5"> --}}
                                <h3 class="font-bold text-2xl lg:text-3xl text-avprf-brown mb-3">
                                    Patient Care
                                </h3>
                                <h2 class="font-extrabold text-4xl lg:text-6xl text-avprf-brown leading-tight mb-1">
                                    Holistic Healing for a Healthier Life
                                </h2>
                                <h2 class="font-extrabold text-4xl lg:text-6xl text-avprf-orange leading-tight mb-5">
                                    We Guide.
                                </h2>
                                <p class="text-base lg:text-lg text-avprf-brown leading-relaxed line-clamp-2 mb-6">
                                    Personalised Ayurvedic Care Rooted in Tradition and Guided by Science</p>
                                <a href="/clinics"
                                    class="relative inline-block overflow-hidden px-8 py-3 bg-avprf-brown rounded-full border border-avprf-brown text-white font-semibold transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-white before:transition-all before:duration-300 hover:before:w-full hover:text-avprf-brown">
                                    <span class="relative z-10">Explore Our Clinics</span>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Slide 3 -->
                <div class="swiper-slide  bg-cover bg-no-repeat"
                    style="background-image: url('{{ asset('images/bg.jpg') }}')">
                    <div class="site-container">
                        <div
                            class="relative grid grid-cols-1 lg:grid-cols-[60%_40%] justify-between items-center overflow-hidden">
                            {{-- left --}}
                            <div class="relative h-[500px] lg:h-[700px]">
                                <img src="{{ asset('images/education.png') }}"
                                    class="w-full h-full object-contain  items-baseline" alt="AVPRF Ayurveda">

                                {{-- Mobile bottom gradient overlay --}}
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-[#FFF7ED] via-[#fff]/70 to-transparent lg:hidden">
                                </div>
                            </div>
                            {{-- right --}}

                            <div
                                class="px-4 py-6 text-left max-lg:absolute max-lg:bottom-0 max-lg:left-0 max-lg:w-full max-lg:z-10 lg:relative lg:px-4">
                                <h3 class="font-bold text-2xl lg:text-3xl text-avprf-brown mb-4">AVP Research Foundation
                                </h3>
                                <h3 class="font-bold text-2xl lg:text-3xl text-avprf-brown mb-3">Education</h3>
                                <h2 class="font-extrabold text-4xl lg:text-6xl text-avprf-brown leading-tight mb-1">Learn
                                    Ayurveda. Grow Your Expertise.</h2>
                                <h2 class="font-extrabold text-4xl lg:text-6xl text-avprf-orange leading-tight mb-5">
                                    Shape the Future of Ayurveda.
                                </h2>
                                <p class="font-normal text-sm tracking-wide line-clamp-2 mb-5">Advance your Ayurvedic
                                    knowledge through expert-led training, hands-on clinical experience and specialised
                                    professional courses.</p>
                                <a href="/clinics"
                                    class="relative inline-block overflow-hidden px-8 py-3 bg-avprf-brown rounded-full border border-avprf-brown text-white font-semibold transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-white before:transition-all before:duration-300 hover:before:w-full hover:text-avprf-brown">
                                    <span class="relative z-10">Explore Our Courses</span>
                                </a>

                            </div>
                        </div>
                    </div>

                </div>

                <!-- Slide 4 -->
                <div class="swiper-slide  bg-[#FFF7ED]  rounded-4xl">
                    <div
                        class="relative grid grid-cols-1 lg:grid-cols-[60%_35%] justify-between items-center min-h-[500px] lg:max-h-[700px] overflow-hidden rounded-4xl">
                        {{-- left --}}
                        <div class="relative h-[500px] lg:h-[700px]">
                            <img src="{{ asset('images/care.webp') }}" class="w-full h-full object-cover rounded-4xl"
                                alt="AVPRF Ayurveda">

                            {{-- Mobile bottom gradient overlay --}}
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-[#FFF7ED] via-[#fff]/70 to-transparent lg:hidden">
                            </div>
                        </div>
                        {{-- right --}}

                        <div
                            class="px-4 py-6 text-left max-lg:absolute max-lg:bottom-0 max-lg:left-0 max-lg:w-full max-lg:z-10 lg:relative lg:px-4">
                            <h3 class="font-bold text-xl lg:text-3xl text-avprf-brown mb-5">AVP Research Foundation</h3>
                            <h2 class="font-bold text-2xl lg:text-3xl text-avprf-brown mb-3">Research</h2>
                            <h2
                                class="font-extrabold text-3xl lg:text-5xl  text-avprf-orange tracking-wide leading-tight mb-5">
                                Rooted in Tradition.<br> Driven by Research.</h2>
                            <p class="font-normal text-sm tracking-wide line-clamp-1 mb-5">Advancing Ayurveda Through
                                Scientific
                                Research and Innovation.</p>
                            <a href="/clinics"
                                class="relative inline-block overflow-hidden px-8 py-3 bg-white rounded-full border border-avprf-brown text-avprf-brown font-semibold transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                                <span class="relative z-10">Discover Our Research</span>
                            </a>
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


    <section class="relative z-10   w-full py-5">
        <div class="site-container py-5">
            <div class="grid lg:grid-cols-3 gap-5 lg:gap-10">
                <div
                    class="relative isolate overflow-hidden rounded-2xl shadow p-5 lg:pr-35 hover:-translate-y-3 transition duration-500">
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
                    class="relative isolate overflow-hidden rounded-2xl shadow p-5 lg:pr-35 hover:-translate-y-3 transition duration-500">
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
                    class="relative isolate overflow-hidden rounded-2xl shadow p-5 lg:pr-35 hover:-translate-y-3 transition duration-500">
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


    <section class="w-full py-5">
        <div class="site-container py-5">
            <div class="grid xl:grid-cols-[50%_45%] items-center ">
                <div class="xl:pr-15">
                    <h2 class="font-extrabold text-2xl lg:text-3xl text-avprf-brown leading-8 xl:leading-10 mb-8">Welcome
                        to
                        AVP Research
                        Foundation – Advancing Ayurveda Through Care, Education & Research.</h2>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-5">Established in <strong>2002</strong>
                        under the visionary leadership of <strong>Founder P. R. Krishnakumar Ji</strong>, AVP Research
                        Foundation (AVPRF), based in Coimbatore, Tamil Nadu, is dedicated to promoting Ayurveda through
                        quality patient care, comprehensive education, and scientific research. Today, the foundation
                        continues its journey under the leadership of <strong>Managing Director Sivadas.</strong></p>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-5">Inspired by the timeless wisdom of
                        Ayurveda, AVPRF brings together traditional Ayurvedic principles and modern scientific approaches to
                        healthcare. Our team of experienced Ayurvedic physicians, researchers, educators, and trained
                        therapists is committed to providing compassionate patient care, advancing clinical practice, and
                        nurturing the next generation of Ayurveda professionals.</p>
                    <p class="font-normal text-[16px] tracking-wide leading-6 mb-5">Through our three core pillars —
                        <strong>Patient Care, Ayurveda Education, and Research & Development</strong> — we strive to
                        strengthen the understanding, practice, and global recognition of Ayurveda while contributing to
                        healthier lives and a better future.
                    </p>
                    <div class="xl:flex flex-col-1 justify-start gap-5 align-middle items-center">
                        <a href="/clinics"
                            class="xs:w-full relative inline-block overflow-hidden px-8 py-3 bg-avprf-orange rounded-full border border-white text-white font-semibold transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                            <span class="relative z-10">Read More</span>
                        </a>
                        <a href="/clinics"
                            class="xs:w-full relative inline-block overflow-hidden px-8 py-3 bg-white rounded-full border border-avprf-brown text-avprf-brown font-semibold transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                            <span class="relative z-10">Book Appointment</span>
                        </a>
                    </div>

                </div>
                <div>
                     <img src="{{ asset('images/about.png') }}"
                                    class="w-full h-full object-contain items-baseline" alt="AVPRF Ayurveda">
                </div>
            </div>

        </div>
    </section>

    <section class="w-full py-5">
        <div class="site-container py-5">

            <div class="lg:flex justify-between gap-5">
                <div>
                    <h2 class="font-extrabold text-3xl text-avprf-brown leading-10 mb-5">Our Specialities</h2>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-5 line-clamp-2">Advancing Ayurveda Through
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
                class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 lg:gap-6 items-center justify-center">
                <a href=""
                    class="p-2 text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl  hover:-translate-y-3 transition duration-500">
                    <img src="/images/departments/AVPRF_General_Medicine.webp" alt="" class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">General Medicine</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Fever, Body Pain & General Health</p>
                    </div>
                </a>


                <a href=""
                    class="p-2 text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl  hover:-translate-y-3 transition duration-500">
                    <img src="/images/departments/Anorectal_&_Proctology_Clinic.webp" alt="" class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Anorectal & Proctology</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Piles, Fissure & Fistula Care</p>
                    </div>
                </a>


                <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl  hover:-translate-y-3 transition duration-500">
                    <img src="/images/departments/AVPRF_Dermatology_Clinic.webp" alt="" class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Dermatology</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Skin Problems, Acne & Psoriasis</p>
                    </div>
                </a>




                <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl  hover:-translate-y-3 transition duration-500">
                    <img src="/images/departments/AVPRF_Ophthalmology_Eye_Clinic.webp" alt=""
                        class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Ophthalmology / Eye</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Eye Pain, Dry Eyes & Vision Care</p>
                    </div>
                </a>

                <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl  hover:-translate-y-3 transition duration-500">
                    <img src="/images/departments/AVPRF_Gastroenterology_Clinic.webp" alt="" class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Gastroenterology</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Stomach Pain, Acidity & Digestive</p>
                    </div>
                </a>

                <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl  hover:-translate-y-3 transition duration-500">
                    <img src="/images/departments/AVPRF_Urology_&_Nephrology_Clinic.webp" alt=""
                        class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Urology</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Urine, Kidney & Bladder Problems</p>
                    </div>
                </a>


                <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl  hover:-translate-y-3 transition duration-500">
                    <img src="/images/departments/AVPRF_Endocrinology_&_Metabolic_Medicine_Clinic.webp" alt=""
                        class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Endocrinology and Diabetology</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Diabetes, Thyroid & Hormonal</p>
                    </div>
                </a>

                <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl  hover:-translate-y-3 transition duration-500">
                    <img src="/images/departments/AVPRF_Neurology_Clinic.webp" alt="" class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Neurology</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Headache, Migraine & Nerve Care</p>
                    </div>
                </a>



                <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl  hover:-translate-y-3 transition duration-500">
                    <img src="/images/departments/AVPRF_ENT_Otolaryngology_Clinic.webp" alt=""
                        class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">ENT / Otolaryngology</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Ear, Nose & Throat Care</p>
                    </div>
                </a>





                <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl  hover:-translate-y-3 transition duration-500">
                    <img src="/images/departments/AVPRF_Rheumatology_&_Musculoskeletal_Medicine_Clinic.webp"
                        alt="" class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Rheumatology & Musculoskeletal</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Joint Pain, Arthritis & Muscle Pain </p>
                    </div>
                </a>




                <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl  hover:-translate-y-3 transition duration-500">
                    <img src="/images/departments/AVPRF_Sexual_&_Reproductive_Health_Clinic.webp" alt=""
                        class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Sexual & Reproductive</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Sexual Health, Infertility & Reproductive Care</p>
                    </div>
                </a>

                <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl  hover:-translate-y-3 transition duration-500">
                    <img src="/images/departments/AVPRF_Obstetrics_&_Gynaecology_Clinic.webp" alt=""
                        class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Obstetrics & Gynaecology</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Period Problems, PCOS & Women’s Health</p>
                    </div>
                </a>


                {{-- <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl  hover:-translate-y-3 transition duration-500">
                    <img src="/images/departments/AVPRF_Infectious Diseases_Clinic.webp" alt="" class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown  ">Infectious Diseases</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Fever, Infection & Recovery Care</p>
                    </div>
                </a> --}}

                {{-- <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl shadow hover:-translate-y-3 transition duration-500">
                    <img src="/images/AVPRF_Panchabhautik_chikitsa.webp" alt="" class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown  ">Panchabhautik Chikitsa & Wellness</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Health Checkups, Wellness & Disease Prevention</p>
                    </div>
                </a> --}}


                {{-- <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl shadow hover:-translate-y-3 transition duration-500">
                    <img src="/images/AVPRF_Genetics_&_Congenital_Disorders_Clinic.webp" alt="" class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown  ">Genetics & Congenital Disorders</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Genetic & Congenital Disorders Care</p>
                    </div>
                </a> --}}


                {{-- <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl shadow hover:-translate-y-3 transition duration-500">
                    <img src="/images/AVPRF_Oncology_Clinic_Cancer_Care_Clinic.webp" alt="" class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown  ">Oncology</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Cancer Care, Treatment & Support</p>
                    </div>
                </a> --}}



                {{-- <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl shadow hover:-translate-y-3 transition duration-500">
                    <img src="/images/AVPRF_Cardiology_Clinic.webp" alt="" class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown  ">Cardiology</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Chest Pain, Blood Pressure & Heart Care</p>
                    </div>
                </a> --}}
                {{--
                <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl shadow hover:-translate-y-3 transition duration-500">
                    <img src="/images/AVPRF_Pulmonology_Respiratory_Medicine_Clinic.webp" alt="" class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown  ">Pulmonology</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Cough, Asthma & Breathing Care</p>
                    </div>
                </a> --}}

                {{-- <a href=""
                    class="text-center bg-[#fdefe1] flex flex-col align-middle items-center  justify-between rounded-2xl shadow hover:-translate-y-3 transition duration-500">
                    <img src="/images/AVPRF_Paediatrics_clinic.webp" alt="" class="rounded-2xl">
                    <div class="py-8 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown  ">Paediatrics</p>
                        <p class="font-normal text-sm  text-[#00000]  ">Child Health, Fever & Growth Care</p>
                    </div>
                </a> --}}






            </div>
        </div>
    </section>


    <section class="w-full bg-[#FFF7ED] py-5">
        <div class="site-container py-5">
            <div class="lg:flex justify-between gap-5">
                <div>
                    <h2 class="font-extrabold text-3xl text-avprf-brown leading-10 mb-5">Our Doctors</h2>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-5 line-clamp-2">Experience Personalised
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

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 items-center justify-center">

                <div
                    class="relative bg-[#fdefe1] shadow text-center p-2 rounded-2xl hover:-translate-y-3 transition duration-500">
                    <img src="/images/doctors/drsomitkumar.webp" alt="" class="rounded-2xl">
                    <div class="py-3">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Dr. Somit Kumar</p>
                        <p class="font-normal text-sm mb-3  text-[#00000]">BAMS, MD (Ayu), Phd</p>

                        <a href="/clinics"
                            class="relative inline-block overflow-hidden text-sm px-3 py-3 bg-white rounded-full border border-avprf-brown text-avprf-brown font-semibold transition-colors
                                                                duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                            <span class="relative z-10">Book an Appointment</span>
                        </a>

                    </div>
                </div>
                <div
                    class="relative bg-[#fdefe1] shadow text-center p-2 rounded-2xl hover:-translate-y-3 transition duration-500">
                    <img src="/images/doctors/drsrinivasan.webp" alt="" class="rounded-2xl">
                    <div class="py-3 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Dr. Srinivasan</p>
                        <p class="font-normal text-sm mb-3  text-[#00000]">BAMS, MD (Ayu)</p>

                        <a href="/clinics"
                            class="relative inline-block overflow-hidden text-sm px-3 py-3 bg-white rounded-full border border-avprf-brown text-avprf-brown font-semibold transition-colors
                                                                duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                            <span class="relative z-10">Book an Appointment</span>
                        </a>

                    </div>
                </div>

                <div
                    class="relative bg-[#fdefe1] shadow text-center p-2 rounded-2xl hover:-translate-y-3 transition duration-500">
                    <img src="/images/doctors/drragavendara.webp" alt="" class="rounded-2xl">
                    <div class="py-3 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Dr. Ragavendara</p>
                        <p class="font-normal text-sm mb-3  text-[#00000]">BAMS, MD (Ayu), Phd</p>

                        <a href="/clinics"
                            class="relative inline-block overflow-hidden text-sm px-3 py-3 bg-white rounded-full border border-avprf-brown text-avprf-brown font-semibold transition-colors
                                                                duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                            <span class="relative z-10">Book an Appointment</span>
                        </a>

                    </div>
                </div>

                <div
                    class="relative bg-[#fdefe1] shadow text-center p-2 rounded-2xl hover:-translate-y-3 transition duration-500">
                    <img src="/images/doctors/drpremsankar.webp" alt="" class="rounded-2xl">
                    <div class="py-3 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Dr. Pramsankar</p>
                        <p class="font-normal text-sm mb-3  text-[#00000]">BAMS, MD (Ayu), Phd</p>

                        <a href="/clinics"
                            class="relative inline-block overflow-hidden text-sm px-3 py-3 bg-white rounded-full border border-avprf-brown text-avprf-brown font-semibold transition-colors
                                                                duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                            <span class="relative z-10">Book an Appointment</span>
                        </a>

                    </div>
                </div>

                <div
                    class="relative bg-[#fdefe1] shadow text-center p-2 rounded-2xl hover:-translate-y-3 transition duration-500">
                    <img src="/images/doctors/druma.webp" alt="" class="rounded-2xl">
                    <div class="py-3 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Dr. Uma</p>
                        <p class="font-normal text-sm mb-3  text-[#00000]">BAMS, MD (Ayu), Phd</p>

                        <a href="/clinics"
                            class="relative inline-block overflow-hidden text-sm px-3 py-3 bg-white rounded-full border border-avprf-brown text-avprf-brown font-semibold transition-colors
                                                                duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                            <span class="relative z-10">Book an Appointment</span>
                        </a>

                    </div>
                </div>

                <div
                    class="relative bg-[#fdefe1] shadow text-center p-2 rounded-2xl hover:-translate-y-3 transition duration-500">
                    <img src="/images/doctors/druthiraleka.webp" alt="" class="rounded-2xl">
                    <div class="py-3 px-2">
                        <p class="font-semibold mb-3 text-[18px]  text-avprf-brown">Dr. Uthiraleka</p>
                        <p class="font-normal text-sm mb-3  text-[#00000]">BAMS, MD (Ayu), Phd</p>

                        <a href="/clinics"
                            class="relative inline-block overflow-hidden text-sm px-3 py-3 bg-white rounded-full border border-avprf-brown text-avprf-brown font-semibold transition-colors
                                                                duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                            <span class="relative z-10">Book an Appointment</span>
                        </a>

                    </div>
                </div>


            </div>
        </div>
    </section>


    <section class="w-full py-5">
        <div class="site-container py-5">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                <div>
                    <h2 class="font-extrabold text-xl lg:text-3xl text-avprf-brown leading-10 mb-5">A Legacy of Ayurveda
                        Research Since 1980</h2>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-3">Advancing Ayurveda Through Decades of
                        Research, Education & Innovation.</p>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-3">With a journey rooted in 1980, AVP
                        Research Foundation has been committed to preserving, promoting and advancing the science of
                        Ayurveda through research and education.</p>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-3">Over the decades, our journey has
                        witnessed pioneering clinical research initiatives, the development of digital knowledge resources
                        and collaborations with reputed national and international institutions.</p>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-3">From establishing research initiatives
                        and documenting clinical outcomes to digitising classical Ayurvedic texts and developing innovative
                        research platforms, we continue to bridge traditional Ayurvedic wisdom with modern scientific
                        approaches.</p>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-3">Today, AVP Research Foundation carries
                        forward this legacy through specialised healthcare, academic excellence and collaborative research,
                        contributing to the wider recognition and advancement of Ayurveda.</p>
                    <a href="/clinics"
                        class="relative inline-block overflow-hidden px-8 py-3 bg-white rounded-full border border-avprf-brown text-avprf-brown font-semibold transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                        <span class="relative z-10">Discover Our Journey</span>
                    </a>
                </div>

                <div>
                    <h2
                        class="flex gap-2 items-center font-extrabold  text-xl lg:text-3xl text-avprf-brown leading-10 mb-5">
                        <i data-lucide="Globe" class="w-8 h-8 text-avprf-orange"></i>
                        Global Collaborations
                    </h2>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-3">Ayurvedic Science Through
                        National & International Research Partnerships.</p>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-5">Building national and international
                        partnerships to advance Ayurveda through collaborative research, clinical studies and scientific
                        innovation. Our collaborations with leading institutions, universities and research organisations
                        contribute to strengthening the global recognition of Ayurveda.</p>
                    <div
                        class="grid grid-cols-2 sm:grid-cols-5 items-center justify-center align-middle gap-4 lg:gap-3 mb-7">
                        <div
                            class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-24">
                            <img src="{{ asset('images/logos/ayush.webp') }}" alt="Ministry of AYUSH"
                                class="max-w-full max-h-16 object-contain">
                        </div>
                        <div
                            class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-24">
                            <img src="{{ asset('images/logos/amis.webp') }}" alt="Ministry of AYUSH"
                                class="max-w-full max-h-16 object-contain">
                        </div>
                        <div
                            class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-24">
                            <img src="{{ asset('images/logos/ccrs.webp') }}" alt="Ministry of AYUSH"
                                class="max-w-full max-h-16 object-contain">
                        </div>
                        <div
                            class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-24">
                            <img src="{{ asset('images/logos/dsir.webp') }}" alt="Ministry of AYUSH"
                                class="max-w-full max-h-16 object-contain">
                        </div>
                        <div
                            class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-24">
                            <img src="{{ asset('images/logos/emblem.webp') }}" alt="Ministry of AYUSH"
                                class="max-w-full max-h-16 object-contain">
                        </div>
                        <div
                            class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-24">
                            <img src="{{ asset('images/logos/latvia.webp') }}" alt="Ministry of AYUSH"
                                class="max-w-full max-h-16 object-contain">
                        </div>
                        <div
                            class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-24">
                            <img src="{{ asset('images/logos/tamilnadutamil.webp') }}" alt="Ministry of AYUSH"
                                class="max-w-full max-h-16 object-contain">
                        </div>
                        <div
                            class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-24">
                            <img src="{{ asset('images/logos/tasu.webp') }}" alt="Ministry of AYUSH"
                                class="max-w-full max-h-16 object-contain">
                        </div>
                        <div
                            class="flex items-center justify-center p-2 border border-avprf-brown/20 rounded-xl bg-white h-24">
                            <img src="{{ asset('images/logos/who.webp') }}" alt="Ministry of AYUSH"
                                class="max-w-full max-h-16 object-contain">
                        </div>
                    </div>
                    <a href="/clinics"
                        class="relative inline-block overflow-hidden px-8 py-3 bg-white rounded-full border border-avprf-brown text-avprf-brown font-semibold transition-colors duration-300 before:absolute before:inset-0 before:w-0 before:bg-avprf-brown before:transition-all before:duration-300 hover:before:w-full hover:text-white">
                        <span class="relative z-10">Explore Our Collaborations</span>
                    </a>
                </div>
            </div>

        </div>
    </section>

    <section class="w-full  bg-[#FFF7ED] py-5">
        <div class="site-container py-5">
            <div class="flex justify-between gap-5">
                <div>
                    <h2 class="font-extrabold text-xl lg:text-3xl text-avprf-brown leading-10 mb-5">Testimonials</h2>
                    <p class="font-normal text-[16px] tracking-wide leading-7 mb-5 line-clamp-2">Experience Personalised
                        Ayurvedic
                        Care from Our Team of Expert Physicians</p>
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

    <section class="w-full py-5">
        <div class="site-container py-5">
            <div>
                <h2 class="font-extrabold text-xl lg:text-3xl text-avprf-brown leading-10 mb-5">Frequently Asked Questions
                </h2>
                <p class="font-normal text-[16px] tracking-wide leading-7 mb-5 line-clamp-2">Get answers to common
                    questions about our Ayurvedic treatments, consultations, and healthcare services.</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 align-middle items-center gap-10">
                <div>
                    <img src="images/faq.webp" class="rounded-3xl object-cover lg:h-[550px] w-full" />
                </div>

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
            </div>


        </div>
    </section>

@endsection
@section('inline')
