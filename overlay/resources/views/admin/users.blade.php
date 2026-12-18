@extends('admin.layout')

@section('panel')
<div class="table-responsive"><table class="table bg-white">
    <tr><th>Họ tên</th><th>Email</th><th>Quyền</th><th>Trạng thái</th></tr>
    @foreach ($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->is_admin ? 'Admin' : 'Người dùng' }}</td>
        <td>@unless ($user->is_admin)
            <form method="post" action="{{ route('admin.users.block', $user) }}" onsubmit="return confirm('Đổi trạng thái tài khoản này?')">@csrf @method('PUT')<button class="btn btn-sm {{ $user->is_blocked ? 'btn-success' : 'btn-outline-danger' }}">{{ $user->is_blocked ? 'Mở khóa' : 'Khóa' }}</button></form>
        @endunless</td></tr>@endforeach
</table></div>
{{ $users->links('pagination::bootstrap-5') }}
@endsection
