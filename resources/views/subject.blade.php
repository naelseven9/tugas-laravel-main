<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="max-w-4xl mx-auto bg-gray-900 shadow-md rounded-lg overflow-hidden mt-5">
        <table class="min-w-full divide-y divide-gray-700">
            <thead class="bg-gray-800">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">NO</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Subject Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Teachers</th>
                </tr>
            </thead>
            <tbody class="bg-gray-900 divide-y divide-gray-700">
                @foreach ($subject as $index => $name)
                    <tr class="hover:bg-gray-800 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $name["name"] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $name["description"] }}</td>
                        <td class="px-6 py-4 text-sm text-gray-200">
                            @foreach ($name->teachers as $teacher)
                                {{ $teacher->name }} <br>
                            @endforeach
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
