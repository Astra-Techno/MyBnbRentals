@extends('admin.layouts.master')

@push('title')
    Edit Partner Listing
@endpush

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                @include('flash-message.flash-message')
                <div class="card">
                    <div class="card-body">
                        <h4>Edit Partner Listing</h4>
                        <form action="{{ route('partner.update.partner.listing') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id" value="{{ $partnerListing->id }}">

                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ $partnerListing->title }}" required>
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" required>{{ $partnerListing->description }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="address">Address</label>
                                <input type="text" class="form-control" id="address" name="address" value="{{ $partnerListing->address }}" required>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ $partnerListing->email }}">
                            </div>

                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="{{ $partnerListing->phone }}">
                            </div>

                            <button type="submit" class="btn btn-primary">Update Listing</button>
                            <a href="{{ route('partner.manage.partner.listing') }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
