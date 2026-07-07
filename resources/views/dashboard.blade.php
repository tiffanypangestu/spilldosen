@extends(
    auth()->user()->role === 'Admin' 
        ? 'layouts.admin' 
        : (auth()->user()->role === 'Moderator' ? 'layouts.moderator' : 'layouts.mahasiswa')
)

@section('admin_content')
    @include('dashboard-content')
@endsection

@section('mahasiswa_content')
    @include('dashboard-content')
@endsection

@section('moderator_content')
    @include('dashboard-content')
@endsection
