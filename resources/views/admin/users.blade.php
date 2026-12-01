@extends('layouts.app')

@section('content')
    <h1>{{ __('app.admin.users') }}</h1>

    <div class="table-wrap glass card">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>{{ __('app.auth.name') }}</th><th>{{ __('app.auth.email') }}</th>
                    <th>{{ __('app.document.program') }}</th><th>{{ __('app.admin.role') }}</th><th>{{ __('app.admin.active') }}</th><th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->studyProgram?->name() ?? '—' }}</td>
                        <td>{{ $user->role === 'admin' ? __('app.admin.role_admin') : __('app.admin.role_user') }}</td>
                        <td>{{ $user->is_active ? __('app.admin.active') : __('app.admin.inactive') }}</td>
                        <td class="row">
                            <form method="POST" action="{{ route('admin.users.role', $user) }}">
                                @csrf
                                <input type="hidden" name="role" value="{{ $user->role === 'admin' ? 'user' : 'admin' }}">
                                <button class="btn" type="submit">
                                    {{ $user->role === 'admin' ? __('app.admin.role_user') : __('app.admin.role_admin') }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.active', $user) }}">
                                @csrf
                                <button class="btn btn-danger" type="submit">{{ $user->is_active ? __('app.admin.inactive') : __('app.admin.active') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())<nav class="pagination">{{ $users->links() }}</nav>@endif
@endsection
