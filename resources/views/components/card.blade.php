<div class="card mb-3" style="width: 18rem;">
    <img
        src="{{ $post['img'] }}"
        class="card-img-top cardImg"
        alt="Oggetto stampato in 3D: {{ $post['title'] }}"
    >
    <div class="card-body">
        <h5 class="card-title">{{ $post['title'] }}</h5>
        <h6 class="card-subtitle mb-2 text-muted">{{ $post['author'] }}</h6>
        <p class="card-text">{{ $post['content'] }}</p>
        <a href="{{ route('posts.show', ['id' => $post['id']]) }}" class="btn btn-primary">
            Leggi di più
        </a>
    </div>
</div>