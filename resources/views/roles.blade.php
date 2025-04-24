@extends('layouts.app')

@section('content')
    <div class="mt-16 ml-4 w-[97%] shadow-xs mr-4 mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
        <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">Roles and Permissions</h2>

        <div class="overflow-auto">
            <form action="{{ route('roles.updatePermissions') }}" method="POST">
                @csrf
                @method('PUT')
                <table class="w-full whitespace-no-wrap ">
                    <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left  text-white bg-purple-600  uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                    >
                        <th class="px-4 py-3">Permissions</th>
                        @foreach ($roles as $role)
                            <th class="px-4 py-3">{{ $role->name }}</th>
                        @endforeach
                    </tr>
                    </thead>
                    <tbody
                        class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800"
                    >
                    @foreach ($permissions as $permission)
                        <tr class="text-gray-700 dark:text-gray-400">                              <td class="px-4 py-3 text-lg">{{ ucwords($permission->name) }}</td>
                            @foreach ($roles as $role)
                                <td class="px-4 py-3 text-center">
                                    <input
                                        type="checkbox"
                                        name="permissions[{{ $role->id }}][]"
                                        value="{{ $permission->name }}"
                                        class="form-checkbox text-purple-600 border border-purple-600"
                                        {{ $role->permissions->contains('name', $permission->name) ? 'checked' : '' }}>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="mt-6 text-right">
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
