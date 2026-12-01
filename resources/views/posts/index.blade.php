<x-layout>
    <x-header maintitle="Progetti e stampe 3D" subtitle="Condividi le tue creazioni con rispetto e spirito maker" />
    <main class="container py-4">
        <section class="row g-4">
            @foreach ($posts as $post)
                <article class="col-12 col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <img class="card-img" src="{{ asset($post['img']) }}" alt="{{ $post['title'] }}">
                            <p>{{ $post['title'] }}</p>
                            <p>{{ $post['author'] }}</p>
                            <p>{{ $post['content'] }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    </main>
</x-layout>