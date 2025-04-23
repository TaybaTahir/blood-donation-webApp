@extends('layouts.app')

@section('content')
    <div class="mt-16 ml-4 w-[97%] overflow-hidden shadow-xs mr-4 mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
        <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">Roles And Permissions</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto text-sm text-left">
                <thead class="bg-purple-600 text-white">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Role</th>
                    @foreach ($permissions as $permission)
                        <th class="px-4 py-3 text-xs">{{ucwords($permission->name)}}</th>
                    @endforeach
                    <th class="px-4 py-3">Actions</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                @foreach ($roles as $role)
                    <tr>
                        <form action="{{ route('roles.updatePermissions', $role->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <td class="px-4 py-3">
                                <div class="flex items-center text-sm">
                                    <h2>{{$loop->iteration}}</h2>
                                </div>
                            </td>                            <td class="px-4 py-3">
                                <div class="flex items-center text-sm">
                                    <h2>{{$role->name}}</h2>
                                </div>
                            </td>

                            @foreach ($permissions as $permission)
                                <td class="px-4 py-3">
                                    <input
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        class="form-checkbox text-purple-600 border border-purple-600 "
                                        {{ $role->permissions->contains('name', $permission->name) ? 'checked' : '' }}
                                    >
                                </td>
                            @endforeach

                            <td class="px-4 py-3">
                                <button type="submit"
                                        class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-1 rounded">
                                    Save
                                </button>
                            </td>
                        </form>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
