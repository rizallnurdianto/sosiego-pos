@if(session('success'))
    <div class="alert alert-success py-2" role="status">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger py-2" role="alert">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger py-2" role="alert">
        @if($errors->count() === 1)
            {{ $errors->first() }}
        @else
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@endif
