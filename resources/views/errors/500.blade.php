@extends('errors.tamthanh-layout')

@section('code', '500')
@section('title', 'Lỗi hệ thống máy chủ')
@section('message', 'Hệ thống đang gặp sự cố ngoài ý muốn. Vui lòng thử lại sau ít phút hoặc liên hệ quản trị viên Nhà hàng Tam Thanh để được hỗ trợ.')

@section('actions')
    <a href="/" class="btn btn-primary">Về trang chủ</a>
    <button type="button" onclick="window.location.reload()" class="btn btn-outline">Thử tải lại</button>
@endsection