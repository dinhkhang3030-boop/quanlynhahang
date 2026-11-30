@extends('errors.tamthanh-layout')

@section('code', '403')
@section('title', 'Không có quyền truy cập')
@section('message', 'Tài khoản của bạn không được cấp quyền vào khu vực này. Vui lòng kiểm tra lại vai trò đăng nhập hoặc quay về trang chủ.')

@section('actions')
    <a href="/" class="btn btn-primary">Về trang chủ</a>
    <button type="button" onclick="window.history.back()" class="btn btn-outline">Quay lại trang trước</button>
@endsection