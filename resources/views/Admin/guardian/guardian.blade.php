<x-admin.layout :title="$title">

{{-- CARD --}}
<div class="bg-white dark:bg-gray-800 shadow-md rounded-lg mt-10">

    {{-- HEADER CARD --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center p-6 border-b dark:border-gray-700 gap-4">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            Guardian List
        </h1>

        <div class="flex gap-2 items-center">

            {{-- SEARCH --}}
            <form method="GET" action="{{ route('admin.guardian.index') }}" class="relative">
                <input type="search" name="search" value="{{ request('search') }}"
                    placeholder="Search guardian..."
                    class="w-64 rounded-lg border border-gray-300 dark:border-gray-600
                           bg-gray-800 dark:bg-gray-700 text-white
                           focus:ring-4 focus:ring-gray-300
                           px-4 py-2">

                <svg class="absolute right-3 top-3 w-4 h-4 text-gray-400"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                        d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                </svg>
            </form>

            {{-- ADD BUTTON --}}
            <button data-modal-target="addGuardianModal" data-modal-toggle="addGuardianModal"
                class="bg-gray-800 hover:bg-gray-900 text-white
                       font-medium rounded-lg text-sm px-5 py-2.5
                       focus:ring-4 focus:ring-gray-300
                       dark:bg-gray-700 dark:hover:bg-gray-600">
                + Add Guardian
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
                    <th class="px-6 py-3">Pekerjaan</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Alamat</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($guardian as $i => $item)
                <tr class="bg-white border-b hover:bg-gray-50
                           dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">

                    <td class="px-6 py-4">
                        {{ ($guardian->currentPage()-1)*$guardian->perPage() + $i + 1 }}
                    </td>

                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                        {{ $item->name }}
                    </td>

                    <td class="px-6 py-4">{{ $item->job }}</td>
                    <td class="px-6 py-4">{{ $item->email }}</td>
                    <td class="px-6 py-4">{{ $item->address }}</td>

                    <td class="px-6 py-4 text-right">
                        {{-- DROPDOWN --}}
                        <button id="dropdownButton{{ $item->id }}"
                            data-dropdown-toggle="dropdownMenu{{ $item->id }}"
                            class="text-gray-500 hover:text-gray-700 dark:hover:text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </button>

                        <div id="dropdownMenu{{ $item->id }}"
                            class="hidden z-10 w-36 bg-white divide-y divide-gray-100 rounded-lg shadow
                                   dark:bg-gray-700 dark:divide-gray-600">

                            <ul class="py-2 text-sm text-gray-700 dark:text-gray-200">
                                <li>
                                    <button data-modal-target="editGuardianModal{{ $item->id }}"
                                        data-modal-toggle="editGuardianModal{{ $item->id }}"
                                        class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
                                        Edit
                                    </button>
                                </li>
                                <li>
                                    <button data-modal-target="deleteGuardianModal{{ $item->id }}"
                                        data-modal-toggle="deleteGuardianModal{{ $item->id }}"
                                        class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100 dark:hover:bg-gray-600">
                                        Delete
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>

                @include('Admin.guardian.update', ['guardian' => $item])
                @include('Admin.guardian.delete', ['guardian' => $item])

                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        Data guardian tidak ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="p-4 border-t dark:border-gray-700">
        {{ $guardian->links('pagination::tailwind') }}
    </div>

</div>

@include('Admin.guardian.create')
<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.js"></script>

</x-admin.layout>
