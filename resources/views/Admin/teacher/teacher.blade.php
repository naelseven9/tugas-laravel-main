<x-admin.layout :title="$title">

    {{-- CARD --}}
    <div class="mt-10 bg-white dark:bg-gray-800 shadow-md rounded-lg">

        {{-- HEADER CARD --}}
        <div class="flex flex-col md:flex-row md:justify-between md:items-center
                    px-6 py-4 border-b border-gray-200 dark:border-gray-700 gap-4">

            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Teacher List
            </h1>

            <div class="flex gap-3 items-center">

                {{-- SEARCH --}}
                <form method="GET" action="{{ route('admin.teacher.index') }}" class="relative w-64">
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search teacher..."
                        class="w-full p-2.5 ps-9 text-sm
                               bg-gray-50 text-gray-900
                               border border-gray-300 rounded-lg
                               focus:ring-gray-400 focus:border-gray-400
                               dark:bg-gray-700 dark:border-gray-600 dark:text-white
                               dark:placeholder-gray-400"
                    >

                    <svg class="absolute left-3 top-3 w-4 h-4 text-gray-500 dark:text-gray-400"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                            d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                </form>

                {{-- ADD BUTTON --}}
                <button
                    data-modal-target="addTeacherModal"
                    data-modal-toggle="addTeacherModal"
                    class="text-white bg-gray-800 hover:bg-gray-900
                           font-medium rounded-lg text-sm px-5 py-2.5
                           focus:ring-4 focus:ring-gray-300
                           dark:bg-gray-700 dark:hover:bg-gray-600">
                    + Add Teacher
                </button>

            </div>
        </div>

        {{-- TABLE --}}
        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">

                <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Mata Pelajaran</th>
                        <th class="px-6 py-3">Telepon</th>
                        <th class="px-6 py-3">Alamat</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($teachers as $teacher)
                        <tr class="border-b hover:bg-gray-50
                                   dark:border-gray-700 dark:hover:bg-gray-700">

                            <td class="px-6 py-4">
                                {{ ($teachers->currentPage() - 1) * $teachers->perPage() + $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                {{ $teacher->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $teacher->subject->name ?? 'N/A' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $teacher->phone }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $teacher->address }}
                            </td>

                            <td class="px-6 py-4 text-right">

                                {{-- DROPDOWN BUTTON --}}
                                <button
                                    id="dropdownButton{{ $teacher->id }}"
                                    data-dropdown-toggle="dropdownMenu{{ $teacher->id }}"
                                    class="text-gray-500 hover:text-gray-700 dark:hover:text-white">

                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zm6-2a2 2 0 100 4 2 2 0 000-4zm4 2a2 2 0 114 0 2 2 0 01-4 0z"/>
                                    </svg>
                                </button>

                                {{-- DROPDOWN MENU --}}
                                <div
                                    id="dropdownMenu{{ $teacher->id }}"
                                    class="hidden z-10 w-36 bg-white divide-y divide-gray-100 rounded-lg shadow
                                           dark:bg-gray-700 dark:divide-gray-600">

                                    <ul class="py-2 text-sm text-gray-700 dark:text-gray-200">
                                        <li>
                                            <button
                                                data-modal-target="updateTeacherModal{{ $teacher->id }}"
                                                data-modal-toggle="updateTeacherModal{{ $teacher->id }}"
                                                class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
                                                Edit
                                            </button>
                                        </li>
                                        <li>
                                            <button
                                                data-modal-target="deleteTeacherModal{{ $teacher->id }}"
                                                data-modal-toggle="deleteTeacherModal{{ $teacher->id }}"
                                                class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100 dark:hover:bg-gray-600">
                                                Delete
                                            </button>
                                        </li>
                                    </ul>
                                </div>

                            </td>
                        </tr>

                        @include('Admin.teacher.update', ['teacher' => $teacher])
                        @include('Admin.teacher.delete', ['teacher' => $teacher])

                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                Data teacher tidak ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
            {{ $teachers->links('pagination::tailwind') }}
        </div>

    </div>

    {{-- CREATE MODAL --}}
    @include('Admin.teacher.create')

    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.js"></script>

</x-admin.layout>
