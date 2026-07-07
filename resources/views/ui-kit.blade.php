@extends(
    auth()->user()->role === 'Admin' 
        ? 'layouts.admin' 
        : (auth()->user()->role === 'Moderator' ? 'layouts.moderator' : 'layouts.mahasiswa')
)

@section('admin_content')
    @include('ui-kit-demo')
@endsection

@section('mahasiswa_content')
    @include('ui-kit-demo')
@endsection

@section('moderator_content')
    @include('ui-kit-demo')
@endsection
