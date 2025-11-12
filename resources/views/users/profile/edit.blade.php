@extends('layouts.app')

@section('title', 'Profile Edit')
    
@section('content')

    <div class="col-8 shadow mx-auto">
        
        <div class="col-10 mx-auto py-5">
            <h3 class="mb-3">Update Profile</h3>
        
            <form action="{{ route('profile.update') }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="row">
                    <div class="col-4">
                        @if ($user->avatar)
                            <img src="{{ $user->avatar }}" alt="#" class="rounded-circle d-block mx-auto avatar-lg">
                        @else
                            <i class="fa-solid fa-circle-user text-secondary d-block text-center icon-lg"></i>
                        @endif
                    </div>
                    <div class="col-8 ps-4 mt-4">
                        <input type="file" name="avatar" id="avatar" class="form-control" aria-describedby="image-info">
                        <div id="image-info" class="form-text">
                            Acceptable formats: jpeg, jpg, png, and gif only. <br>
                            Maxmum file size is 1048kb.
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <label for="name" class="form-label fw-bold">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ $user->name }}">
                </div>

                <div class="mt-3">
                    <label for="email" class="form-label fw-bold">E-Mail Address</label>
                    <input type="text" name="email" id="email" class="form-control" value="{{ $user->email }}">
                </div>

                <div class="mt-3">
                    <label for="introduction" class="form-label fw-bold">Introduction</label>
                    <textarea name="introduction" id="introduction" rows="3" class="form-control">{{ $user->introduction }}</textarea>
                </div>

                <button type="submit" class="btn btn-warning form-control mt-2 btn-sm"><strong>Save</strong></button>
            </form>
        </div>
    </div>
@endsection