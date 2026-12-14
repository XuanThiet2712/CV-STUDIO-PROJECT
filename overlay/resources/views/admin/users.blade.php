@extends('admin.layout')

@section('panel')
<div class="table-responsive"><table class="table bg-white">
    <tr><th>Họ tên</th><th>Email</th><th>Quyền</th></tr>
    @foreach ($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->is_admin ? 'Admin' : 'Người dùng' }}</td></tr>@endforeach
</table></div>
{{ $users->links('pagination::bootstrap-5') }}
@endsection
