@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Prescription Attachments</h2>
    @if(count($attachments) > 0)
        <div class="row">
            @foreach($attachments as $file)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $file['original_name'] }}</h5>
                            <p class="card-text">Uploaded at: {{ $file['uploaded_at'] }}</p>
                            <a href="{{ $file['file_url'] }}" target="_blank" class="btn btn-primary">View / Download</a>
                            <form action="{{ url('/admin/prescriptions/' . request()->route('id') . '/attachments/' . $loop->index) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this attachment?')">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>No attachments found for this prescription.</p>
    @endif
    <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection
