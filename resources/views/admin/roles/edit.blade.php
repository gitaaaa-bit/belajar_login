<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Role
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-medium text-gray-900 mb-4">
                    Edit Role: {{ $role->name }}
                </h3>

                <form action="{{ route('admin.roles.update', $role) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Role Name --}}
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            Role Name
                        </label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name', $role->name) }}"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('name')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Permission Checklist (sudah ter-checklist sesuai role) --}}
                    <div class="mb-6 space-y-5">
                        @foreach ($permissions as $group => $items)
                            <div>
                                <h4 class="text-sm font-semibold text-gray-800 uppercase mb-2">
                                    {{ $group }}
                                </h4>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach ($items as $permission)
                                        <label class="inline-flex items-center text-sm text-gray-700">
                                            <input type="checkbox" name="permissions[]"
                                                   value="{{ $permission->name }}"
                                                   {{ in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}
                                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-2">
                                            {{ $permission->name }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.roles.index') }}"
                           class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                            Cancel
                        </a>
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">
                            Save Role
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>