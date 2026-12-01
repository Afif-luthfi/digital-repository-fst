@extends('layouts.app')

@section('content')
    <h1>{{ __('app.admin.master_data') }}</h1>

    <div class="master-grid">
        <div class="card glass">
            <h2>{{ __('app.admin.categories') }}</h2>
            <div class="table-wrap">
                <table>
                    <thead><tr><th scope="col">slug</th><th scope="col">ID</th><th scope="col">EN</th><th scope="col"></th></tr></thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $category->slug }}</td><td>{{ $category->name_id }}</td><td>{{ $category->name_en }}</td>
                                <td><form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="{{ __('app.admin.confirm_delete') }}">
                                    @csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button>
                                </form></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <h3>{{ __('app.admin.add') }}</h3>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="form">
                @csrf
                <input name="slug" placeholder="slug" required maxlength="100">
                <input name="name_id" placeholder="Nama (ID)" required maxlength="255">
                <input name="name_en" placeholder="Name (EN)" required maxlength="255">
                <button class="btn btn-primary" type="submit">{{ __('app.admin.add') }}</button>
            </form>
        </div>

        <div class="card glass">
            <h2>{{ __('app.admin.study_programs') }}</h2>
            <div class="table-wrap">
                <table>
                    <thead><tr><th scope="col">code</th><th scope="col">ID</th><th scope="col">EN</th><th scope="col"></th></tr></thead>
                    <tbody>
                        @foreach ($studyPrograms as $program)
                            <tr>
                                <td>{{ $program->code }}</td><td>{{ $program->name_id }}</td><td>{{ $program->name_en }}</td>
                                <td><form method="POST" action="{{ route('admin.study-programs.destroy', $program) }}" data-confirm="{{ __('app.admin.confirm_delete') }}">
                                    @csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button>
                                </form></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <h3>{{ __('app.admin.add') }}</h3>
            <form method="POST" action="{{ route('admin.study-programs.store') }}" class="form">
                @csrf
                <input name="code" placeholder="code" required maxlength="50">
                <input name="name_id" placeholder="Nama (ID)" required maxlength="255">
                <input name="name_en" placeholder="Name (EN)" required maxlength="255">
                <button class="btn btn-primary" type="submit">{{ __('app.admin.add') }}</button>
            </form>
        </div>
    </div>
@endsection
