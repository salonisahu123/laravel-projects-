@extends('layouts.master')

@section('title')
    Send Notification
@endsection

@section('css')
    <link href="{{ URL::asset('build/libs/quill/quill.core.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('build/libs/quill/quill.bubble.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('build/libs/quill/quill.snow.css') }}" rel="stylesheet" type="text/css" />

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css">
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Notifications @endslot
        @slot('title') Send Notification @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header ">
                    <h4 class="card-title mb-0">📢 Send Notification</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('notifications.store') }}" method="POST">
                        @csrf
                        <div class="row g-4">

                            <!-- Users Multi Select -->
                            <div class="col-12">
                                <label for="users" class="form-label fw-semibold">Select Users</label>
                                <select name="user_ids[]" id="users" class="form-select select2 @error('user_ids') is-invalid @enderror" multiple>
                                    <option value="all">All Users</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                                @error('user_ids')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Title -->
                            <div class="col-12">
                                <label for="titleInput" class="form-label fw-semibold">Notification Title</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" id="titleInput" placeholder="Enter title" value="{{ old('title') }}">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Message -->
                            <div class="col-12">
                                <label for="messageInput" class="form-label fw-semibold">Message</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" name="message" id="messageInput" rows="5" placeholder="Write your notification...">{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit -->
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary px-4">Send Notification</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ URL::asset('build/js/app.js') }}"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#users').select2({
                placeholder: "Select users...",
                allowClear: true,
                width: '100%'
            });

            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            @endif
        });
    </script>
@endsection
