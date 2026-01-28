<x-admin.layout :title="$title">

    {{-- CARD --}}
    <div class="mt-10 bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">

        {{-- HEADER DALAM CARD --}}
        <div class="flex justify-between items-center mb-6">

            {{-- JUDUL --}}
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Classroom List
            </h1>

            {{-- KANAN: SEARCH + BUTTON --}}
            <div class="flex items-center gap-3">

                {{-- SEARCH (ENTER ONLY) --}}
                <form method="GET">
                    <input type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama kelas..."
                        class="w-64 rounded-lg border border-gray-300 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white
                               px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                </form>

                {{-- BUTTON TAMBAH --}}
                <a href="{{ route('admin.classroom.create') }}"
                    class="text-white bg-gray-800 hover:bg-gray-900
                           font-medium rounded-lg text-sm px-5 py-2.5
                           focus:ring-4 focus:ring-gray-300
                           dark:bg-gray-700 dark:hover:bg-gray-600">
                    + Tambah Classroom
                </a>

            </div>
        </div>

        {{-- TABLE --}}
        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Nama Kelas</th>
                        <th class="px-6 py-3">Siswa</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($classroom as $room)
                        <tr class="border-b dark:border-gray-700">

                            <td class="px-6 py-4">
                                {{ $classroom->firstItem() + $loop->index }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                {{ $room->name }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($room->students->count())
                                    <ul class="list-disc list-inside">
                                        @foreach ($room->students as $student)
                                            <li>{{ $student->name }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-gray-400 italic">
                                        Belum ada siswa
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3"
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
            {{ $classroom->links('pagination::tailwind') }}
        </div>

    </div>

</x-admin.layout>
