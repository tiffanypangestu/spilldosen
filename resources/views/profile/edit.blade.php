@extends(
    auth()->user()->role === 'Admin' 
        ? 'layouts.admin' 
        : (auth()->user()->role === 'Moderator' ? 'layouts.moderator' : 'layouts.mahasiswa')
)

@section('admin_content')
    @include('profile.partials.edit-form')
@endsection

@section('mahasiswa_content')
    @include('profile.partials.edit-form')
@endsection

@section('moderator_content')
    @include('profile.partials.edit-form')
@endsection
