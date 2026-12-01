@extends('layouts.app')

@section('content')
    <h1>{{ __('app.dashboard.title') }}</h1>

    <div class="kpi">
        <div class="card glass"><div class="num">{{ $stats['total_documents'] }}</div><div class="meta">{{ __('app.dashboard.total_documents') }}</div></div>
        <div class="card glass"><div class="num">{{ $stats['total_users'] }}</div><div class="meta">{{ __('app.dashboard.total_users') }}</div></div>
        <div class="card glass"><div class="num">{{ $stats['total_downloads'] }}</div><div class="meta">{{ __('app.dashboard.total_downloads') }}</div></div>
        <div class="card glass"><div class="num">{{ $stats['new_this_month'] }}</div><div class="meta">{{ __('app.dashboard.new_this_month') }}</div></div>
    </div>

    <div class="grid">
        <div class="card glass table-wrap">
            <h2>{{ __('app.dashboard.per_category') }}</h2>
            <table>
                <thead><tr><th>{{ __('app.document.category') }}</th><th>{{ __('app.dashboard.total_documents') }}</th></tr></thead>
                <tbody>
                    @foreach ($perCategory as $row)
                        <tr><td>{{ app()->getLocale() === 'en' ? $row->name_en : $row->name_id }}</td><td>{{ $row->total }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card glass table-wrap">
            <h2>{{ __('app.dashboard.per_program') }}</h2>
            <table>
                <thead><tr><th>{{ __('app.document.program') }}</th><th>{{ __('app.dashboard.total_documents') }}</th></tr></thead>
                <tbody>
                    @foreach ($perProgram as $row)
                        <tr><td>{{ app()->getLocale() === 'en' ? $row->name_en : $row->name_id }}</td><td>{{ $row->total }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if ($isAdmin)
        <h2 style="margin-top:var(--space-6)">{{ __('app.admin.title') }}</h2>
        <div class="row">
            <a class="btn" href="{{ route('admin.documents') }}">{{ __('app.admin.documents') }}</a>
            <a class="btn" href="{{ route('admin.users') }}">{{ __('app.admin.users') }}</a>
            <a class="btn" href="{{ route('admin.master-data') }}">{{ __('app.admin.master_data') }}</a>
        </div>
    @endif
@endsection
