<x-layout>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Scrivi un articolo!</h1>

                @if (session('message'))
                    <div class="alert alert-success py-2 shadow my-4">
                        <p>{{ session('message') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger shadow my-4 py-2">
                            <p>{{ $error }}</p>
                        </div>
                    @endforeach
                @endif

                <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo</label>
                        <input name="title" value="{{ old('title') }}" type="text" class="form-control @error('title') is-invalid @enderror" id="title" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3">
                        <textarea name="body" class="form-control @error('body') is-invalid @enderror" placeholder="Scrivi il tuo messaggio" id="" cols="30" rows="10">{{ old('body') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Crea</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>