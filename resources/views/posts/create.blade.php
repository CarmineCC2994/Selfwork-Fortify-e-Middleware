<x-layout>
    <x-header maintitle="Oggetto 3D" subtitle="Condividi un nuovo oggetto stampato in 3D" />
    
    <main class="container">
        <section class="row justify-content-center">
            <article class="col-12 col-md-8">
                
                <form method="POST" action="{{ route('post_save') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label text-black">Titolo</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}">
                        @error('title')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="author" class="form-label text-black">Autore</label>
                        <input type="text" class="form-control @error('author') is-invalid @enderror" id="author" name="author" value="{{ old('author') }}">
                        @error('author')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="img" class="form-label">Immagine oggetto 3D</label>
                        <input type="file" class="form-control @error('img') is-invalid @enderror" id="img" name="img">
                        @error('img')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label text-black">Descrizione e note di stampa</label>
                        <textarea class="form-control @error('content') is-invalid @enderror" id="content" cols="30" rows="10" name="content">{{ old('content') }}</textarea>
                        @error('content')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Inoltra</button>
                </form>
            </article>
        </section>
    </main>
</x-layout>