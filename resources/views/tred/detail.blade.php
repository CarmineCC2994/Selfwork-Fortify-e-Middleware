<x-layout>
  <div class="container-fluid py-4">
    <div class="row h-100 justify-content-center align-items-center">
      <div class="col-12 mb-4">
        <h2 class="display-5 text-black text-center text-color">Dettagli dell'oggetto 3D: {{ $post['title'] }}</h2>
      </div>
      <div class="col-12 col-md-6 text-black d-flex flex-column justify-content-center align-items-center">
        <h5>Titolo: {{ $post['title'] }}</h5>
        <h6>Autore: {{ $post['author'] }}</h6>
        <p>Descrizione: {{ $post['content'] }}</p>
      </div>
      <div class="col-12 col-md-6 d-flex justify-content-center">
        <img src="{{ $post['img'] }}" alt="Oggetto stampato in 3D: {{ $post['title'] }}" class="img-fluid">
      </div>
    </div>
  </div>
</x-layout>