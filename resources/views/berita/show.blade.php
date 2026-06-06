@extends('admin.layouts.app') {{-- Atau layout publik yang kamu gunakan --}}

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            @if($article->image)
                <img src="{{ asset('storage/articles/' . $article->image) }}" class="img-fluid rounded mb-4 w-100" alt="{{ $article->title }}">
            @else
                <img src="{{ asset('SBADMIN2/img/undraw_posting_photo.svg') }}" class="img-fluid rounded mb-4 w-100" alt="Default Image">
            @endif

            <h1 class="mb-3">{{ $article->title }}</h1>

            <div class="mb-4">
                <span class="badge bg-primary text-white me-2">{{ $article->category->name }}</span>
                
                @foreach($article->tags as $tag)
                    <span class="badge bg-secondary text-white me-1">#{{ $tag->name }}</span>
                @endforeach
            </div>

            <hr>

            <div class="article-content fs-5 text-justify mb-5" style="line-height: 1.8;">
                {!! nl2br(e($article->content)) !!}
            </div>

            <hr class="my-5">

            <div class="card p-4 bg-light border-0 shadow-sm rounded">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center mb-3 mb-md-0">
                        <img src="{{ asset('SBADMIN2/img/undraw_profile.svg') }}" class="rounded-circle img-fluid" style="width: 80px;" alt="Author Avatar">
                    </div>
                    <div class="col-md-10">
                        <h5 class="fw-bold mb-1">Penulis: {{ $article->user->name }}</h5>
                        
                        <p class="text-muted small mb-2">
                            <i class="fas fa-phone me-1"></i> 
                            {{ $article->user->profile->phone_number ?? 'Tidak ada nomor telepon' }}
                        </p>
                        
                        <p class="mb-0 text-secondary">
                            {{ $article->user->profile->bio ?? 'Penulis belum menulis biografi.' }}
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection