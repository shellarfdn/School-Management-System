<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Scholaria</title>
	<!-- Tailwind -->
	<link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
	<!-- Alpine -->
	<script type="module" src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js"></script>
	<script nomodule src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine-ie11.min.js" defer></script>
	<!-- AOS -->
	<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
	<!-- Custom style -->
	<link rel="stylesheet" href="css/skilline.css" />
	<!-- Poppins font -->
	<link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"> 

	<link rel="shortcut icon" href="{{ asset('img/library-svgrepo-com.png') }}" type="image/x-icon/png">
</head>
<body class="antialiased">
	<!-- navbar -->
	<div x-data="{ open: false }" class="w-full text-white" style="background-color: #0d352c;">
    <div class="flex flex-col max-w-screen-xl px-6 mx-auto md:flex-row md:items-center md:justify-between">

        <!-- LEFT: LOGO -->
        <div class="flex items-center justify-between py-6">
            <div class="flex items-center gap-3">
                <img src="img/library-svgrepo-com.png" alt="" width="50px" height="50px">
                <a href="#" 
                   class="text-3xl font-bold tracking-wide"
                   style="color: #B7C7A3;">
                   Scholaria
                </a>
            </div>

            <!-- MOBILE BUTTON -->
            <button class="md:hidden focus:outline-none" @click="open = !open">
                <svg fill="currentColor" viewBox="0 0 20 20" class="w-6 h-6">
                    <path x-show="!open" d="M3 5h14M3 10h14M3 15h10"></path>
                    <path x-show="open" d="M6 6l8 8M6 14L14 6"></path>
                </svg>
            </button>
        </div>

        <!-- RIGHT: MENU -->

        <nav 
            :class="{ 'scale-y-100': open, 'scale-y-0': !open }"
            class="origin-top transform md:transform-none scale-y-0 md:scale-y-100 flex flex-col md:flex-row md:items-center md:space-x-4 transition duration-300">
             <a href="#" class="px-4 py-2 text-sm text-1xl bg-transparent font-medium rounded-full transition duration-300 hover:text-gray-900 focus:outline-none focus:shadow-outline">Home</a>
             @if (Route::has('login'))
                @auth

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                        class="px-6 py-2 mt-2 bg-yellow-500 text-white rounded-full md:mt-8 md:ml-4">
                        Dashboard
                    </a>

                @elseif(auth()->user()->role === 'teacher')
                    <a href="{{ route('teacher.dashboard') }}"
                        class="px-6 py-2 mt-2 bg-yellow-500 text-white rounded-full md:mt-8 md:ml-4">
                        Dashboard
                    </a>

                @elseif(auth()->user()->role === 'student')
                    <a href="{{ route('student.dashboard') }}"
                        class="px-6 py-2 mt-2 bg-yellow-500 text-white rounded-full md:mt-8 md:ml-4">
                        Dashboard
                    </a>
                @endif

            @else
            <a href="{{ route('login') }}"
                class="px-6 py-2 text-sm text-1xl rounded-full text-white"
               style="background-color: #F59E0B;">
               Login
            </a>
            @endauth
            @endif
        </nav>

    </div>
</div>
	<div style="background-color: #ebffd2;" class="relative overflow-hidden min-h-[650px] flex items-center">
		<div class="max-w-screen-xl px-8 mx-auto flex flex-col lg:flex-row items-start">

			<!--Left Col-->
			<div class="flex flex-col w-full lg:w-6/12 justify-center lg:pt-24 items-start text-center lg:text-left mb-5 md:mb-0">
				<h1 data-aos="fade-right" data-aos-once="true" class="my-4 text-5xl font-bold leading-tight text-darken" style="color: #0E534A;">
					<span class="text-yellow-500">School Management</span><br> Scholaria
				</h1>
				<p data-aos="fade-down" data-aos-once="true" data-aos-delay="300" class="leading-normal text-2xl mb-8">Mengelola siswa, guru, mata pelajaran,<br> dan kelas dengan mudah hanya dengan satu sistem.</p>
				<div data-aos="fade-up" data-aos-once="true" data-aos-delay="700" class="w-full md:flex items-center justify-center lg:justify-start md:space-x-5">
					<a class="lg:mx-0 bg-yellow-500 text-white text-xl font-bold rounded-full py-4 px-9 focus:outline-none transform transition hover:scale-110 duration-300 ease-in-out" href="{{ route('login') }}">
						Get Started
                    </a>
				</div>
			</div>

			<!--Right Col-->
			<div class="w-full lg:w-6/12 lg:-mt-10 relative" id="girl">
				<img data-aos="fade-up" data-aos-once="true" class="w-8/12 md:w-9/12 lg:w-10/12 mx-auto" src="img/girl.png" />
				<!-- teacher -->
				<div data-aos="fade-up" data-aos-delay="300" data-aos-once="true" class="absolute top-20 -left-6 sm:top-32 sm:left-10 md:top-40 md:left-16 lg:-left-0 lg:top-52 floating-4">
					<img class="bg-white bg-opacity-80 rounded-lg h-12 sm:h-16" src="img/teacher.svg" alt="">
				</div>
				<!-- student -->
				<div data-aos="fade-up" data-aos-delay="400" data-aos-once="true" class="absolute top-20 right-10 sm:right-24 sm:top-28 md:top-36 md:right-32 lg:top-32 lg:right-16 floating">
					<img class="bg-white bg-opacity-80 rounded-lg h-12 sm:h-16" src="img/student.svg" alt="">
				</div>
				<!-- class -->
				<div data-aos="fade-up" data-aos-delay="500" data-aos-once="true" class="absolute bottom-14 -left-4 sm:left-2 sm:bottom-20 lg:bottom-24 lg:-left-4 floating">
					<img class="bg-white bg-opacity-80 rounded-lg h-20 sm:h-16" src="img/university.svg" alt="">
				</div>
				<!-- congrats -->
				<div data-aos="fade-up" data-aos-delay="600" data-aos-once="true" class="absolute bottom-20 md:bottom-48 lg:bottom-52 -right-6 lg:right-8 floating-4">
					<img class="bg-white bg-opacity-80 rounded-lg h-12 sm:h-16" src="img/subject.svg" alt="">
				</div>
			</div>
		</div>
	</div>
    <div class="text-white -mt-14 sm:-mt-24 lg:-mt-36 z-40 relative">
			<svg class="xl:h-40 xl:w-full" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
				<path d="M600,112.77C268.63,112.77,0,65.52,0,7.23V120H1200V7.23C1200,65.52,931.37,112.77,600,112.77Z" fill="currentColor"></path>
			</svg>
			<div class="bg-white w-full h-20 -mt-px"></div>
	</div>

	<!-- container -->
	<div class="container px-4 lg:px-8 mx-auto max-w-screen-xl text-gray-700 overflow-x-hidden">

		<!-- All-In-One Cloud Software. -->
		<div data-aos="flip-up" class="max-w-xl mx-auto text-center mt-24">
			<h1 class="font-bold text-darken my-3 text-2xl" style="color: #0E534A;" >Scholaria<span class="text-yellow-500"> Platform.</span></h1>
             <p class="text-gray-500 mt-3"> Semua yang Anda butuhkan untuk mengelola sekolah dengan efisien.</p>

		</div>
		<!-- card -->

		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-y-16 gap-x-5 mt-20">
			<div data-aos="fade-up" class=" lg:col-span-2 shadow-xl p-6 text-center rounded-xl" style="background-color: #ebffd2;">
				<div style="background: #22868a;" class="rounded-full w-16 h-16 flex items-center justify-center mx-auto shadow-lg transform -translate-y-12">
					<svg class="w-6 h-6 text-white" viewBox="0 0 1920 1920" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M960 282c529.355 0 960 430.758 960 960 0 77.139-8.922 153.148-26.541 225.882l-10.504 43.144h-560.188c-27.106 74.88-79.85 140.838-155.52 181.045-47.887 25.185-101.647 38.625-155.633 38.625-123.445 0-236.047-67.651-293.76-176.64-5.873-11.18-11.859-25.75-17.845-43.03H37.045l-10.504-43.144C8.922 1395.148 0 1319.14 0 1242c0-529.242 430.645-960 960-960Zm168.17 1229.026c47.66-49.355 61.214-125.139 27.331-189.064-42.24-79.51-403.765-413.59-403.765-413.59s73.638 486.776 115.765 566.287c7.341 13.892 16.941 25.525 27.219 36.367h-.904c2.033 2.146 4.518 3.614 6.551 5.534 4.63 4.405 9.374 8.47 14.344 12.198 3.727 2.823 7.68 5.308 11.52 7.68 5.195 3.162 10.39 6.098 15.924 8.81 4.292 1.92 8.584 3.726 13.101 5.42 5.422 1.92 10.956 3.727 16.716 5.083a159.91 159.91 0 0 0 14.23 3.049c5.76.904 11.407 1.468 17.167 1.694 2.824.113 5.535.79 8.245.79 1.92 0 3.84-.677 5.76-.677 8.245-.226 16.377-1.355 24.508-2.936 3.727-.791 7.567-1.13 11.294-2.146 11.746-3.163 23.266-7.229 34.335-13.214h.338v-.113c15.7-8.245 28.687-19.2 40.32-31.172Zm361.524-625.807 112.715-112.715-119.717-119.831-112.828 112.715 119.83 119.83Zm-614.4-254.457h169.412V471.29H875.294v159.473ZM430.306 885.22l119.83-119.83-112.715-112.716-119.83 119.83L430.306 885.22Z" 
                        fill="#F5F5FC"/>
                    </svg>
				</div>
				<h1 class="font-medium text-xl mb-3 lg:px-14 text-darken" style="color: #0E534A;">Ringkasan Dashboard</h1>
				<p class="px-4 text-gray-500">Memantau statistik siswa, guru, kelas, dan mata pelajaran dengan grafik interaktif secara real-time</p>
			</div>

			<div data-aos="fade-up" data-aos-delay="150" class="lg:col-span-2 shadow-xl p-6 text-center rounded-xl" style="background-color: #ebffd2;">
				<div style="background: #db7b1c;" class="rounded-full w-16 h-16 flex items-center justify-center mx-auto shadow-lg transform -translate-y-12">
					<svg class="w-6 h-6 text-white" viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path class="st0" d="M473.61,63.16L276.16,2.927C269.788,0.986,263.004,0,256.001,0c-7.005,0-13.789,0.986-20.161,2.927   L38.386,63.16c-3.457,1.064-5.689,3.509-5.689,6.25c0,2.74,2.232,5.186,5.691,6.25l91.401,27.88v77.228   c0.023,39.93,13.598,78.284,38.224,107.981c11.834,14.254,25.454,25.574,40.483,33.633c15.941,8.564,32.469,12.904,49.124,12.904   c16.646,0,33.176-4.34,49.126-12.904c22.597-12.143,42.04-31.646,56.226-56.39c14.699-25.683,22.471-55.155,22.478-85.224v-78.214   l45.244-13.804v64.192c-6.2,0.784-11.007,6.095-11.007,12.5c0,5.574,3.649,10.404,8.872,12.011l-9.596,63.315   c-0.235,1.576,0.223,3.168,1.262,4.386c1.042,1.204,2.554,1.902,4.148,1.902h36.273c1.592,0,3.104-0.699,4.148-1.91   c1.036-1.203,1.496-2.803,1.262-4.386l-9.596-63.307c5.223-1.607,8.872-6.436,8.872-12.011c0-6.405-4.81-11.716-11.011-12.5V81.544   l19.292-5.885c3.457-1.064,5.691-3.517,5.691-6.25C479.303,66.677,477.069,64.223,473.61,63.16z M257.62,297.871   c-10.413,0-20.994-2.842-31.448-8.455c-16.194-8.649-30.908-23.564-41.438-42.011c-4.854-8.478-8.796-17.702-11.729-27.445   c60.877-10.776,98.51-49.379,119.739-80.97c10.242,20.776,27.661,46.754,54.227,58.648c-3.121,24.984-13.228,48.812-28.532,67.212   c-8.616,10.404-18.773,18.898-29.375,24.573C278.606,295.029,268.025,297.871,257.62,297.871z"
                        fill="#F5F5FC"/>
                        <path class="st0" d="M373.786,314.23l-1.004-0.629l-110.533,97.274L151.714,313.6l-1.004,0.629   c-36.853,23.036-76.02,85.652-76.02,156.326v0.955l0.846,0.45C76.291,472.365,152.428,512,262.249,512   c109.819,0,185.958-39.635,186.712-40.038l0.846-0.45v-0.955C449.808,399.881,410.639,337.265,373.786,314.23z"
                        fill="#F5F5FC"/>
					</svg>
				</div>
				<h1 class="font-medium text-xl mb-3 lg:px-14 text-darken" style="color: #0E534A;">Manajemen Siswa</h1>
				<p class="px-4 text-gray-500">Kelola informasi siswa, data pendaftaran, dan catatan akademik secara efisien</p>
			</div>

			<div data-aos="fade-up" data-aos-delay="300" class="lg:col-span-2 shadow-xl p-6 text-center rounded-xl" style="background-color: #ebffd2;">
				<div style="background: #0d9455;" class="rounded-full w-16 h-16 flex items-center justify-center mx-auto shadow-lg transform -translate-y-12">
					<svg class="w-6 h-6 text-white" viewBox="0 0 256 256" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M216,40H40A16.01833,16.01833,0,0,0,24,56V200.001A15.99912,15.99912,0,0,0,40.001,216l13.38965-.00146a7.99978,7.99978,0,0,0,7.2246-4.5669,48.02362,48.02362,0,0,1,86.76954,0,7.99952,7.99952,0,0,0,7.22558,4.5669L216,216a16.01833,16.01833,0,0,0,16-16V56A16.01833,16.01833,0,0,0,216,40ZM104,168a32,32,0,1,1,32-32A32.03667,32.03667,0,0,1,104,168Zm112,32-56.56641-.00146A63.89863,63.89863,0,0,0,146.26563,184H192a8.00008,8.00008,0,0,0,8-8V80a8.00008,8.00008,0,0,0-8-8H64a8.00008,8.00008,0,0,0-8,8v96a7.99618,7.99618,0,0,0,6.02881,7.74518,63.91387,63.91387,0,0,0-13.4624,16.25433L40,200.001V56H216Z"/
                    fill="#F5F5FC">
                    </svg>
				</div>
				<h1 class="font-medium text-xl mb-3 lg:px-14 text-darken" style="color: #0E534A;">Informasi Guru</h1>
				<p class="px-4 text-gray-500"> Mengatur profil guru, penugasan pengajaran, dan tanggung jawab mata pelajaran secara efisien</p>
			</div>

            <div data-aos="fade-up" data-aos-delay="450" class="lg:col-span-2 lg:col-start-2 mt-4 shadow-xl p-6 text-center rounded-xl" style="background-color: #ebffd2;">
				<div style="background: #8f541d;" class="rounded-full w-16 h-16 flex items-center justify-center mx-auto shadow-lg transform -translate-y-12">
					<svg class="w-6 h-6 text-white" viewBox="-351 153 256 256" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M-111.6,381l0.2-68.3h-66.1v-63.4h-17.8v-31.1l-26-25.3v-9h14.5v-13.1h-14.5v-2.6h-2.6v2.6V184v9l-26,25.3v31.1h-17.8v63.3  h-66l0.2,68.3h-6.9v20.3h117.9h117.9V381H-111.6z M-312.3,373.6h-9.2v-45.3h9.2V373.6z M-295.8,373.6h-9.2v-45.3h9.2V373.6z   M-279.2,373.6h-9.2v-45.3h9.2V373.6z M-241.9,282.1v107.3h-12.9V282.1v-4.9l0,0c0.1-3.5,2.9-6.2,6.4-6.2s6.3,2.8,6.4,6.2l0,0v4.9  H-241.9z M-216.1,389.4H-229V282.1c0-4.7,0-4.7,0-4.7l0,0v-0.2l0,0c0.1-3.5,2.9-6.2,6.4-6.2s6.3,2.8,6.4,6.2l0,0v0.2l0,0  c0,0,0,0,0,4.7v107.3H-216.1z M-222.5,242.8c-5,0-9.1-4.1-9.1-9.1s4.1-9.1,9.1-9.1s9.1,4.1,9.1,9.1  C-213.5,238.8-217.5,242.8-222.5,242.8z M-190.3,282.1v107.3h-12.9V282.1v-4.9l0,0c0.1-3.5,2.9-6.2,6.4-6.2s6.3,2.8,6.4,6.2l0,0v4.9  H-190.3z M-156.7,373.6h-9.2v-45.3h9.2V373.6z M-140.1,373.6h-9.2v-45.3h9.2V373.6z M-123.5,373.6h-9.2v-45.3h9.2V373.6z"
                    fill="#F5F5FC"/>
                    </svg>
				</div>
				<h1 class="font-medium text-xl mb-3 lg:px-14 text-darken" style="color: #0E534A;">Koordinasi Kelas</h1>
				<p class="px-4 text-gray-500"> Mengatur data kelas dengan mudah dan efisien</p>
			</div>

            
            <div data-aos="fade-up" data-aos-delay="600" class="lg:col-span-2 mt-4 shadow-xl p-6 text-center rounded-xl" style="background-color: #ebffd2;">
				<div style="background: #6d881c;" class="rounded-full w-16 h-16 flex items-center justify-center mx-auto shadow-lg transform -translate-y-12">
					<svg class="w-6 h-6 text-white" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M60,52V4c0-2.211-1.789-4-4-4H14v51v3h42v8H10c-2.209,0-4-1.791-4-4s1.791-4,4-4h2v-3V0H8  C5.789,0,4,1.789,4,4v54c0,3.313,2.687,6,6,6h49c0.553,0,1-0.447,1-1s-0.447-1-1-1h-1v-8C59.104,54,60,53.104,60,52z M23,14h12  c0.553,0,1,0.447,1,1s-0.447,1-1,1H23c-0.553,0-1-0.447-1-1S22.447,14,23,14z M42,28H23c-0.553,0-1-0.447-1-1s0.447-1,1-1h19  c0.553,0,1,0.447,1,1S42.553,28,42,28z M49,22H23c-0.553,0-1-0.447-1-1s0.447-1,1-1h26c0.553,0,1,0.447,1,1S49.553,22,49,22z"
                    fill="#F5F5FC"/>
                    </svg>
				</div>
				<h1 class="font-medium text-xl mb-3 lg:px-14 text-darken" style="color: #0E534A;">Manajemen Mata Pelajaran</h1>
				<p class="px-4 text-gray-500"> Mengelola detail mata pelajaran, bahan pembelajaran, dan informasi kurikulum secara efektif </p>
			</div>
		</div>

		<!-- Scholaria -->
		<div class="mt-28">
			<div data-aos="flip-down" class="text-center max-w-screen-md mx-auto">
				<h1 class="text-3xl font-bold mb-4" style="color: #0E534A;" >Apa itu <span class="text-yellow-500">Scholaria?</span></h1>
				<p class="text-gray-500">
                    Scholaria adalah sistem manajemen sekolah modern yang dirancang untuk membantu administrator,
                    guru, dan siswa mengelola kegiatan akademik dengan lebih efisien dan efektif.
                    Platform ini menyediakan cara yang terstruktur untuk mengelola data siswa, informasi guru,
                    manajemen kelas, pengelompokan mata pelajaran, serta pemantauan akademik melalui antarmuka
                    yang intuitif dan ramah pengguna.
                </p>
			</div>
            <br>
			<div data-aos="fade-up" class="flex flex-col md:flex-row justify-center space-y-5 md:space-y-0 md:space-x-6 lg:space-x-10 mt-7">
				<div class="relative md:w-5/12">
					<img class="rounded-2xl" src="img/Rectangle 19.png" alt="">
					<div class="absolute bg-black bg-opacity-20 bottom-0 left-0 right-0 w-full h-full rounded-2xl">
						<div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
							<h1 class="uppercase text-white font-bold text-center text-sm lg:text-xl mb-3">Untuk Administrators</h1>
						</div>
					</div>
				</div>

                <div class="relative md:w-5/12">
					<img class="rounded-2xl" src="img/teacher-explaining.png" alt="">
					<div class="absolute bg-black bg-opacity-20 bottom-0 left-0 right-0 w-full h-full rounded-2xl">
						<div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
							<h1 class="uppercase text-white font-bold text-center text-sm lg:text-xl mb-3">Untuk Guru</h1>
						</div>
					</div>
				</div>

				<div class="relative md:w-5/12">
					<img class="rounded-2xl" src="img/Rectangle 21.png" alt="">
					<div class="absolute bg-black bg-opacity-20 bottom-0 left-0 right-0 w-full h-full rounded-2xl">
						<div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
							<h1 class="uppercase text-white font-bold text-center text-sm lg:text-xl mb-3">Untuk Murid</h1>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- <div class="sm:flex items-center sm:space-x-8 mt-36">
			<div data-aos="fade-right" class="sm:w-1/2 relative">
				<div class="bg-yellow-500 rounded-full absolute w-12 h-12 z-0 -left-4 -top-3 animate-pulse"></div>
				<h1 class="font-semibold text-2xl relative z-50 text-darken lg:pr-10">Everything you can do in a physical classroom, <span class="text-yellow-500">you can do with Skilline</span></h1>
				<p class="py-5 lg:pr-32">Skilline’s school management software helps traditional and online schools manage scheduling, attendance, payments and virtual classrooms all in one secure cloud-based system.</p>
				<a href="" class="underline">Learn More</a>
			</div>
			<div data-aos="fade-left" class="sm:w-1/2 relative mt-10 sm:mt-0">
				<div style="background: #23BDEE;" class="floating w-24 h-24 absolute rounded-lg z-0 -top-3 -left-3"></div>
				<img class="rounded-xl z-40 relative" src="img/teacher-explaining.png" alt="">
				<button class="bg-white w-14 h-14 rounded-full flex items-center justify-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 focus:outline-none transform transition hover:scale-110 duration-300 ease-in-out z-50">
					<svg class="w-5 h-5 ml-1" viewBox="0 0 24 28" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M22.5751 12.8097C23.2212 13.1983 23.2212 14.135 22.5751 14.5236L1.51538 27.1891C0.848878 27.5899 5.91205e-07 27.1099 6.25202e-07 26.3321L1.73245e-06 1.00123C1.76645e-06 0.223477 0.848877 -0.256572 1.51538 0.14427L22.5751 12.8097Z" fill="#23BDEE"/>
					</svg>
				</button>
				<div class="bg-yellow-500 w-40 h-40 floating absolute rounded-lg z-10 -bottom-3 -right-3"></div>
			</div>
		</div> -->

		<div class="md:flex mt-40 md:space-x-10 items-start rounded-3xl px-8 py-12">
			<div data-aos="fade-down" class="md:w-7/12 relative">
				<div style="background: #b1cd8f" class="w-32 h-32 rounded-full absolute z-0 left-4 -top-12 animate-pulse"></div>
				<div style="background: #03a08e;" class="w-5 h-5 rounded-full absolute z-0 left-36 -top-12 animate-ping"></div>
				<img class="relative z-50 floating w-64 md:w-7/12 lg:w-10/12"  src="img/girl-with-books.png" alt="">
				<div style="background: #F48C06;" class="w-36 h-36 rounded-full absolute z-0 right-16 -bottom-1 animate-pulse"></div>
				<div style="background: #F2A93B;" class="w-5 h-5 rounded-full absolute z-0 right-52 bottom-1 animate-ping"></div>
			</div>
			<div data-aos="fade-down" class="md:w-5/12 mt-20 md:mt-0 text-gray-500">
				<h1 class="text-2xl font-semibold text-darken lg:pr-40" style="color: #0E534A;"><span class="text-yellow-500">Mengapa memilih</span> Scholaria ?</h1>
				<div class="flex items-center space-x-5 my-5">
					<div class="flex-shrink bg-white shadow-lg rounded-full p-3 flex items-center justify-center">
						<svg class="w-4 h-4" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect width="11.8182" height="11.8182" rx="2" fill="#0E534A"/>
							<rect y="14.1816" width="11.8182" height="11.8182" rx="2" fill="#083933"/>
							<rect x="14.7727" width="11.8182" height="11.8182" rx="2" fill="#083933"/>
							<rect x="14.7727" y="14.1816" width="11.8182" height="11.8182" rx="2" fill="#F48C06"/>
						</svg>
					</div>
					<p>Antarmuka yang sederhana dan intuitif untuk mengelola data sekolah.</p>
				</div>

				<div class="flex items-center space-x-5 my-5">
					<div class="flex-shrink bg-white shadow-lg rounded-full p-3 flex items-center justify-center">
						<svg class="w-4 h-4" viewBox="0 0 30 26" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M4.5 11.375C6.15469 11.375 7.5 9.91758 7.5 8.125C7.5 6.33242 6.15469 4.875 4.5 4.875C2.84531 4.875 1.5 6.33242 1.5 8.125C1.5 9.91758 2.84531 11.375 4.5 11.375ZM25.5 11.375C27.1547 11.375 28.5 9.91758 28.5 8.125C28.5 6.33242 27.1547 4.875 25.5 4.875C23.8453 4.875 22.5 6.33242 22.5 8.125C22.5 9.91758 23.8453 11.375 25.5 11.375ZM27 13H24C23.175 13 22.4297 13.3605 21.8859 13.9445C23.775 15.0668 25.1156 17.093 25.4062 19.5H28.5C29.3297 19.5 30 18.7738 30 17.875V16.25C30 14.4574 28.6547 13 27 13ZM15 13C17.9016 13 20.25 10.4559 20.25 7.3125C20.25 4.16914 17.9016 1.625 15 1.625C12.0984 1.625 9.75 4.16914 9.75 7.3125C9.75 10.4559 12.0984 13 15 13ZM18.6 14.625H18.2109C17.2359 15.1328 16.1531 15.4375 15 15.4375C13.8469 15.4375 12.7688 15.1328 11.7891 14.625H11.4C8.41875 14.625 6 17.2453 6 20.475V21.9375C6 23.2832 7.00781 24.375 8.25 24.375H21.75C22.9922 24.375 24 23.2832 24 21.9375V20.475C24 17.2453 21.5812 14.625 18.6 14.625ZM8.11406 13.9445C7.57031 13.3605 6.825 13 6 13H3C1.34531 13 0 14.4574 0 16.25V17.875C0 18.7738 0.670312 19.5 1.5 19.5H4.58906C4.88438 17.093 6.225 15.0668 8.11406 13.9445Z" 
                            fill="#083933"/>
						</svg>
					</div>
					<p>Otentikasi dan akses berbasis peran untuk keamanan yang lebih baik.</p>
				</div>

				<div class="flex items-center space-x-5 my-5">
                    <div class="flex-shrink bg-white shadow-lg rounded-full p-3 flex items-center justify-center">
						<svg class="w-4 h-4" viewBox="0 0 28 26" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect x="8" y="6" width="20" height="20" rx="2" fill="#083933"/>
							<rect width="21.2245" height="21.2245" rx="2" fill="#F48C06"/>
						</svg>
					</div>
					<p>Melacak informasi dan statistik akademik secara instan.</p>
				</div>
			</div>
		</div>

		<!-- Tools For Teachers And Learners -->
		<!-- <div class="flex flex-col md:flex-row items-center md:space-x-10 mt-16">
			<div data-aos="fade-right" class="md:w-1/2 lg:pl-14">
				<h1 class="text-darken font-semibold text-3xl lg:pr-56"><span class="text-yellow-500">Tools</span> For Teachers And Learners</h1>
				<p class="text-gray-500 my-4 lg:pr-32">Class has a dynamic set of teaching tools built to be deployed and used during class. Teachers can handout assignments in real-time for students to complete and submit.</p>
			</div>
			<img data-aos="fade-left" class="md:w-1/2" src="img/girl-with-books.png">
		</div> -->

		<!-- Assessments, Quizzes, Tests -->
		<!-- <div class="mt-20 flex flex-col-reverse md:flex-row items-center md:space-x-10">
			<div data-aos="fade-right" class="md:w-6/12">
				<img class="md:w-11/12" src="img/true-false.png">
			</div>
			<div data-aos="fade-left" class="md:w-6/12 md:transform md:-translate-y-20">
				<h1 class="font-semibold text-darken text-3xl lg:pr-64">Assessments, <span class="text-yellow-500">Quizzes</span>, Tests</h1>
				<p class="text-gray-500 my-5 lg:pr-52">Easily launch live assignments, quizzes, and tests. Student results are automatically entered in the online gradebook.</p>
			</div>
		</div> -->

		<!-- Class Management Tools for Educators -->
		<!-- <div class="flex flex-col md:flex-row items-center mt-12">
			<div data-aos="fade-right" class="md:w-5/12">
				<h1 class="text-darken font-semibold text-3xl leading-tight lg:pr-32"><span class="text-yellow-500">Class Management</span> Tools for Educators</h1>
				<p class="my-5 lg:pr-14">Class provides tools to help run and manage the class such as Class Roster, Attendance, and more. With the Gradebook, teachers can review and grade tests and quizzes in real-time.</p>
			</div>
			<img data-aos="fade-left" class="md:w-7/12" src="img/gradebook.png">
		</div> -->

		<!-- One-on-One Discussions -->
		<!-- <div class="mt-24 flex flex-col-reverse md:flex-row items-center md:space-x-10">
			<div data-aos="fade-right" class="md:w-7/12">
				<img class="md:w-11/12" src="img/discussion.png">
			</div>
			<div data-aos="fade-left" class="md:w-5/12 md:transform md:-translate-y-6">
				<h1 class="font-semibold text-darken text-3xl lg:pr-64">One-on-One <span class="text-yellow-500">Discussions</span></h1>
				<p class="text-gray-500 my-5 lg:pr-24">Teachers and teacher assistants can talk with students privately without leaving the Zoom environment.</p>
			</div>
		</div> -->

		<!-- <button data-aos="flip-up" class="px-5 py-3 border border-yellow-500 text-yellow-500 font-medium my-14 focus:outline-none transform transition hover:scale-110 duration-300 ease-in-out rounded-full mx-auto block">See more features</button> -->

		<!-- INTEGRATIONS -->
		<!-- <div class="mt-24 flex flex-col md:flex-row items-start md:space-x-10">
			<div data-aos="zoom-in-right" class="md:w-6/12">
				<img class="md:w-8/12 mx-auto" src="img/integrations.png">
			</div>
			<div data-aos="zoom-in-left" class="md:w-6/12">
				<div class="flex items-center space-x-20 mb-5">
					<span class="border border-gray-300 w-14 absolute"></span>
					<h1 class="text-gray-400 tracking-widest text-sm">INTEGRATIONS</h1>
				</div>
				<h1 class="font-semibold text-darken text-2xl lg:pr-40">200+ educational tools and platform <span class="text-yellow-500">integrations</span></h1>
				<p class="text-gray-500 my-5 lg:pr-20">Schoology has every tool your classroom needs and comes pre-integrated with more than 200+ tools, student information systems (SIS), and education platforms.</p>
				<button class="px-5 py-3 border border-yellow-500 text-yellow-500 font-medium my-4 focus:outline-none transform transition hover:scale-110 duration-300 ease-in-out rounded-full">See All Integrations</button>
			</div>
		</div> -->

		<!-- TESTIMONIAL -->
		<!-- <div class="mt-24 flex flex-col-reverse md:flex-row items-start md:space-x-10">
			<div data-aos="zoom-in-right" class="md:w-5/12">
				<div class="flex items-center space-x-20 mb-5">
					<span class="border border-gray-300 w-14 absolute"></span>
					<h1 class="text-gray-400 tracking-widest text-sm">TESTIMONIAL</h1>
				</div>
				<h1 class="font-semibold text-darken text-2xl lg:pr-40">What They Say?</h1>
				<p class="text-gray-500 my-5 lg:pr-36">Skilline has got more than 100k positive ratings from our users around the world.</p>
				<p class="text-gray-500 my-5 lg:pr-36">Some of the students and teachers were greatly helped by the Skilline.</p>
				<p class="text-gray-500 my-5 lg:pr-36">Are you too? Please give your assessment</p>
				<button class="flex items-center space-x-3 pl-3 border-b border-l border-t border-yellow-500 text-yellow-500 font-medium my-4 focus:outline-none transform transition hover:scale-110 duration-300 ease-in-out rounded-full">
					<span>Write your assessment</span>
					<div class="border border-yellow-500 h-14 w-14 rounded-full flex items-center justify-center">
						<svg class="w-5 h-5" viewBox="0 0 26 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M25.7071 8.70711C26.0976 8.31658 26.0976 7.68342 25.7071 7.2929L19.3431 0.928934C18.9526 0.538409 18.3195 0.538409 17.9289 0.928934C17.5384 1.31946 17.5384 1.95262 17.9289 2.34315L23.5858 8L17.9289 13.6569C17.5384 14.0474 17.5384 14.6805 17.9289 15.0711C18.3195 15.4616 18.9526 15.4616 19.3431 15.0711L25.7071 8.70711ZM-8.74228e-08 9L25 9L25 7L8.74228e-08 7L-8.74228e-08 9Z" fill="#F48C06"/>
						</svg>
					</div>
				</button>
			</div>
			<div data-aos="zoom-in-left" class="md:w-7/12">
				<img class="md:w-10/12 mx-auto" src="img/testimonials.png">
			</div>
		</div> -->

		<!-- Latest News and Resources -->
		<div data-aos="zoom-in" class="mt-16 text-center">
			<h1 class="text-darken text-2xl font-semibold" style="color: #0E534A;">Berita dan Sumber Terbaru</h1>
			<p class="text-gray-500 my-5">Melihat perkembangan yang telah terjadi pada Scholaria di seluruh dunia</p>
		</div>
		<div data-aos="zoom-in-up" class="my-14 flex flex-col lg:flex-row lg:space-x-20">
			<div class="lg:w-6/12">
				<img class="w-full mb-6" src="img/laptop-news.png">
				<span class="bg-yellow-300 text-darken font-semibold px-4 py-px text-sm rounded-full">NEWS</span>
				<h1 class="text-gray-800 font-semibold my-3 text-xl">Class menambah $30 juta ke neraca keuangannya untuk solusi edtech yang kompatibel dengan Zoom</h1>
				<p class="text-gray-500 mb-3">Class, yang diluncurkan kurang dari setahun yang lalu oleh salah satu pendiri Blackboard, Michael Chasen, secara eksklusif mengintegrasikan...</p>
				<a href="" class="underline">Baca selengkapnya</a>
			</div>
			<div class="lg:w-7/12 flex flex-col justify-between mt-12 space-y-5 lg:space-y-0 lg:mt-0">
				<div class="flex space-x-5">
					<div class="w-4/12">
						<div class="relative">
							<img class="rounded-xl w-full" src="img/children-laptop.png">
							<span class="absolute bottom-2 right-2 bg-yellow-300 text-darken font-semibold px-4 py-px text-sm rounded-full hidden sm:block">PRESS RELEASE</span>
						</div>
					</div>
					<div class="w-8/12">
						<h1 class="text-gray-800 text-sm sm:text-lg font-semibold">Class Technologies Inc. Menutup Pendanaan Seri A Senilai $30 Juta untuk Menanggapi Permintaan yang Tinggi</h1>
						<p class="text-gray-500 my-2 sm:my-4 text-xs sm:text-md">Class Technologies Inc., perusahaan yang menciptakan Class,...</p>
					</div>
				</div>
				<div class="flex space-x-5">
					<div class="w-4/12">
						<div class="relative">
							<img class="rounded-xl w-full" src="img/girl-laptop.png">
							<span class="absolute bottom-2 right-2 bg-yellow-300 text-darken font-semibold px-4 py-px text-sm rounded-full hidden sm:block">NEWS</span>
						</div>
					</div>
					<div class="w-8/12">
						<h1 class="text-gray-800 text-sm sm:text-lg font-semibold">Para investor awal Zoom bertaruh jutaan dolar demi menghadirkan Zoom yang lebih baik untuk sekolah-sekolah</h1>
						<p class="text-gray-500 my-2 sm:my-4 text-xs sm:text-md">Zoom sebenarnya tidak pernah dirancang sebagai produk konsumen. Namun demikian, ...</p>
					</div>
				</div>
				<div class="flex space-x-5">
					<div class="w-4/12">
						<div class="relative">
							<img class="rounded-xl w-full" src="img/cat-laptop.png">
							<span class="absolute bottom-2 right-2 bg-yellow-300 text-darken font-semibold px-4 py-px text-sm rounded-full hidden sm:block">NEWS</span>
						</div>
					</div>
					<div class="w-8/12">
						<h1 class="text-gray-800 text-sm sm:text-lg font-semibold">Mantan CEO Blackboard Menggalang Dana $16 Juta untuk Menghadirkan Fitur LMS ke Zoom Classrooms</h1>
						<p class="text-gray-500 my-2 sm:my-4 text-xs sm:text-md">Tahun ini, para investor telah meraup keuntungan finansial yang besar berkat investasi mereka di Zoom...</p>
					</div>
				</div>
			</div>
		</div>
		
	</div>
	<!-- .container -->

	<footer class="mt-12 py-3" style="background-color: #0d352c;">
		<div class="max-w-3xl mx-auto px-4">
			<div class="flex py-12 justify-center text-white items-center px-20 sm:px-36">
				<div class="relative">
					<h1 class="font-bold text-xl pr-5 relative z-50" style="color: #F2A93B;">Scholaria</h1>
					<svg class="w-11 h-11 absolute -top-2 -left-3 z-40" viewBox="0 0 79 79" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M35.9645 2.94975C37.9171 0.997129 41.0829 0.997127 43.0355 2.94975L76.0502 35.9645C78.0029 37.9171 78.0029 41.0829 76.0503 43.0355L43.0355 76.0502C41.0829 78.0029 37.9171 78.0029 35.9645 76.0503L2.94975 43.0355C0.997129 41.0829 0.997127 37.9171 2.94975 35.9645L35.9645 2.94975Z" stroke="#26C1F2" stroke-width="2"/>
					</svg>
				</div>
				<span class="border-l border-gray-500 text-sm pl-5 py-2 font-semibold">School Management System</span>
			</div>
			<div class="flex items-center text-gray-400 text-sm justify-center">
				<a href="" class="pr-3">Careers</a>
				<a href="" class="border-l border-gray-400 px-3">Privacy</a>
				<a href="" class="border-l border-gray-400 pl-3">Terms & Conditions</a>
			</div>
			<div class="text-center text-white">
				<p class="my-3 text-gray-400 text-sm">&copy; 2026 School Management System. </p>
			</div>
		</div>
	</footer>

	<!-- AOS init -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
    	AOS.init();
    </script>
</body>
</html>