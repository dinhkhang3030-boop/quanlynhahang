@extends('errors.tamthanh-layout')

@section('code', '419')
@section('title', 'Phiên làm việc đã hết hạn')
@section('message', 'Trang đã mở quá lâu hoặc mã bảo mật đã hết hiệu lực. Vui lòng tải lại trang và thực hiện lại thao tác của bạn.')

@section('actions')
    <button type="button" onclick="window.location.reload()" class="btn btn-primary">Tải lại trang</button>
    <a href="/" class="btn btn-outline">Về trang chủ</a>
@endsection