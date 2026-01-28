<x-admin.layout :title="$title">

    {{-- CARD CONTAINER --}}
    <div class="mt-10 bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">

        {{-- HEADER CARD (TITLE + SEARCH) --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

            {{-- TITLE --}}
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Subject List
            </h1>

            {{-- SEARCH --}}
            <form method="GET" class="w-full md:w-auto">
                <div class="flex gap-2">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari subject atau deskripsi..."
                        class="w-full md:w-64 rounded-lg
                               border border-gray-300 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-700
                               text-gray-900 dark:text-white
                               focus:ring-blue-500 focus:border-blue-500
                               px-4 py-2">

                    <button
                        class="bg-gray-800 hover:bg-gray-900
                               text-white text-sm font-medium
                               px-4 py-2 rounded-lg
                               focus:ring-4 focus:ring-gray-300
                               dark:bg-gray-700 dark:hover:bg-gray-600">
                        Search
                    </button>
                </div>
            </form>

        </div>

        {{-- TABLE --}}
        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Nama Subject</th>
                        <th class="px-6 py-3">Deskripsi</th>
                        <th class="px-6 py-3">Guru Pengampu</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($subject as $subj)
                        <tr class="border-b dark:border-gray-700">
                            <td class="px-6 py-4">
                                {{ $subject->firstItem() + $loop->index }}
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                {{ $subj->name }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $subj->description }}
                            </td>
                            <td class="px-6 py-4">
                                <ul class="list-disc list-inside">
                                    @foreach ($subj->teachers as $teacher)
                                        <li>{{ $teacher->name }}</li>
                                    @endforeach
                                </ul>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"
                                class="px-6 py-4 text-center text-gray-500 italic">
                                Data tidak ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-6">
            {{ $subject->links('pagination::tailwind') }}
        </div>

    </div>

</x-admin.layout>
