@extends('errors.tamthanh-layout')

@section('code', '404')
@section('title', 'Không tìm thấy trang')
@section('message', 'Đường dẫn bạn yêu cầu không tồn tại hoặc đã bị thay đổi. Bạn có thể quay về trang chủ hoặc xem thực đơn của Nhà hàng Tam Thanh.')

@section('actions')
    <a href="/" class="btn btn-primary">Về trang chủ</a>
    <a href="/customer/menu" class="btn btn-outline">Xem thực đơn</a>
@endsection