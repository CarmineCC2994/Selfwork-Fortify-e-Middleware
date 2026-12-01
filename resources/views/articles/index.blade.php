<x-layout>
    <x-header maintitle="I nostri articoli" subtitle="Leggi gli ultimi contenuti pubblicati" />
    <main class="container my-4">
        @if (session('message'))
            <div class="alert alert-success py-2 shadow my-4">
                <p class="mb-0">{{ session('message') }}</p>
            </div>
        @endif

        <section class="row g-4">
            @forelse ($articles as $article)
                <article class="col-12 col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="card-title h5">{{ $article->title }}</h2>
                            <p class="card-text">{{ $article->body }}</p>
                            <div class="d-flex gap-2 mt-3">
                                <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-primary">Dettaglio</a>
                                <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-warning">Modifica</a>
                                <form action="{{ route('articles.delete', $article) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Elimina</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-12">
                    <p>Nessun articolo disponibile.</p>
                </div>
            @endforelse
        </section>
    </main>
</x-layout>