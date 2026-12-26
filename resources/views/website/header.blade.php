<header class="w-full  sticky top-0 z-50  shadow-sm bg-white">
    <div class="bg-avprf-brown p-2.5">
        <div class="site-container">
            <div class="hidden md:grid grid-cols-2 gap-5">
                <div>
                    <ul class="flex flex-row gap-4 align-middle items-center justify-items-start">
                        <li>
                            <a href="javascript:; "class="text-white flex align-middle items-center gap-2 text-sm"><i
                                    data-lucide="MapPin" class="w-4 h-4"></i>Ramanathapuram, Coimbatore</a>
                        </li>
                        <li>
                            <a href="javascript:;" class="text-white flex align-middle items-center gap-2 text-sm"><i
                                    data-lucide="Phone" class="w-4 h-4"></i>+91 9840616100</a>
                        </li>
                        <li>
                            <a href="javascript:;" class="text-white flex align-middle items-center gap-2 text-sm"><i
                                    data-lucide="Mail" class="w-4 h-4"></i>heal@avpresearch.org</a>
                        </li>
                    </ul>
                </div>
                <div class="text-end">
                    <ul class="flex flex-row gap-4 align-middle items-center justify-end">
                        <li>
                            <a href="javascript:;" class="text-white flex align-middle gap-2 text-sm">Patient Login
                                <span class="border-r" /></a>
                        </li>
                        <li>
                            <a href="javascript:;" class="text-white flex align-middle gap-2 text-sm">Student Login
                                (LMS)<span class="border-r" /></a>
                        </li>
                        <li>
                            <a href="javascript:;" class="text-white flex align-middle gap-2 text-sm">Research
                                Portal</a>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Mobile view --}}
            <div class="grid grid-cols-1 justify-items-center gap-3 md:hidden">
                <div>
                    <ul class="flex flex-row gap-4 align-middle items-center justify-items-start">
                        <li>
                            <a href="javascript:; "class="text-white flex align-middle items-center gap-2 text-sm"><i
                                    data-lucide="MapPin" class="w-4 h-4"></i>Map</a>
                        </li>
                        <li>
                            <a href="javascript:;" class="text-white flex align-middle items-center gap-2 text-sm"><i
                                    data-lucide="Phone" class="w-4 h-4"></i>Phone</a>
                        </li>
                        <li>
                            <a href="javascript:;" class="text-white flex align-middle items-center gap-2 text-sm"><i
                                    data-lucide="Mail" class="w-4 h-4"></i>Email</a>
                        </li>
                    </ul>
                </div>
                <div class="text-end">
                    <ul class="flex flex-row gap-3 align-middle items-center justify-center">
                        <li>
                            <a href="javascript:;" class="text-white flex align-middle gap-2 text-sm">Patient Login
                                <span class="border-r border-1" /></a>
                        </li>
                        <li>
                            <a href="javascript:;" class="text-white flex align-middle gap-2 text-sm">Student
                                Login(LMS)<span class="border-r border-1" /></a>
                        </li>
                        <li>
                            <a href="javascript:;" class="text-white flex align-middle gap-2 text-sm">Research
                                Portal</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <nav class="site-container mx-auto px-4">

        <div class="flex items-center justify-between py-2">

            <a href="/" class="shrink-0">
                <img src="{{ asset('images/Logo.png') }}" alt="AVPRF" class="h-20 w-auto">
            </a>

            <ul class="hidden lg:flex items-center gap-10">

                <li><a href="/" class=" text-black text-[15px] font-medium hover:text-[#FF7600]">Home</a></li>

                <li><a href="/about" class="text-black text-[15px] font-medium hover:text-[#FF7600]">About Us</a></li>

                <li><a href="/clinics" class="text-black text-[15px] font-medium hover:text-[#FF7600]">Specialities</a>
                </li>

                <li><a href="/research" class="text-black text-[15px] font-medium hover:text-[#FF7600]">Find a
                        Doctor</a></li>

                <li><a href="/education" class="text-black text-[15px] font-medium hover:text-[#FF7600]">Research</a>
                </li>

                <li><a href="/education" class="text-black text-[15px] font-medium hover:text-[#FF7600]">Education</a>
                </li>

                <li><a href="/contact" class="text-black text-[15px] font-medium hover:text-[#FF7600]">Medical Informatics</a></li>

                <li><a href="/contact" class="text-black text-[15px] font-medium hover:text-[#FF7600]">Ayurveda E-Health</a></li>

                <li><a href="/contact" class="text-black text-[15px] font-medium hover:text-[#FF7600]">Contact</a></li>

                <li>
                    <a href="/appointment"
                        class="px-5 py-3 rounded-3xl bg-[#FF7600] text-white text-[15px] font-semibold hover:bg-[#572E00]">
                        Book Appointment
                    </a>
                </li>

            </ul>

            <button id="menu-toggle" type="button" class="lg:hidden text-[#572E00]" aria-label="Open menu"
                aria-expanded="false">
                <i data-lucide="menu" class="w-7 h-7"></i>
            </button>

        </div>
        <div id="mobile-overlay"></div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="lg:hidden border-t py-4">

            <ul class="flex flex-col gap-4 px-5 py-5">

                <li class="border-b border-[#e7e6e6]"><a href="/" class="px-3 py-4 flex text-black text-[15px] font-medium hover:text-[#FF7600]">Home</a></li>

                <li class="border-b border-[#e7e6e6] p-2 "><a href="/about" class="px-3 py-4 flextext-black text-[15px] font-medium hover:text-[#FF7600]">About Us</a></li>

                <li class="border-b border-[#e7e6e6] p-2 "><a href="/clinics" class="px-3 py-4 flex text-black text-[15px] font-medium hover:text-[#FF7600]">Specialities</a>
                </li>

                <li class="border-b border-[#e7e6e6] p-2 "><a href="/research" class="px-3 py-4 flex text-black text-[15px] font-medium hover:text-[#FF7600]">Find a
                        Doctor</a></li>

                <li class="border-b border-[#e7e6e6] p-2 "><a href="/education" class="px-3 py-4 flex text-black text-[15px] font-medium hover:text-[#FF7600]">Research</a>
                </li>

                <li class="border-b border-[#e7e6e6] p-2 "><a href="/education" class="text-black text-[15px] font-medium hover:text-[#FF7600]">Education</a>
                </li>

                <li class="border-b border-[#e7e6e6] p-2 "><a href="/contact" class="text-black text-[15px] font-medium hover:text-[#FF7600]">E-Health</a></li>

                <li class="border-b border-[#e7e6e6] p-2 "><a href="/contact" class="text-black text-[15px] font-medium hover:text-[#FF7600]">Contact</a>
                </li>


            </ul>

        </div>

    </nav>
</header>
