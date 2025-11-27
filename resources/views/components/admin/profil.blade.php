<x-admin.layout :title="$title">
    <div class="flex justify-center items-center min-h-screen bg-gray-100 dark:bg-gray-900">
        <div class="bg-white dark:bg-gray-800 shadow-xl hover:shadow-2xl transition-shadow duration-300 rounded-2xl p-8 border border-gray-200 dark:border-gray-700 w-full max-w-md text-center">
            
            <!-- Foto Profil -->
            <img class="w-28 h-28 rounded-full mx-auto mb-6 border-4 border-indigo-500"
                 src="https://i.pinimg.com/736x/d3/a8/4f/d3a84f4f036b261c675ee2d38d8c4b90.jpg"
                 alt="Foto Profil">
            
            <!-- Judul -->
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Profil Diri</h1>
            
            <!-- Info Profil -->
            <div class="text-left space-y-4">
                <div class="flex justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Nama:</span>
                    <span class="font-semibold text-gray-900 dark:text-white">{{ $nama }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Kelas:</span>
                    <span class="font-semibold text-gray-900 dark:text-white">{{ $kelas }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Sekolah:</span>
                    <span class="font-semibold text-gray-900 dark:text-white">{{ $sekolah }}</span>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>
