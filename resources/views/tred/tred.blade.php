<x-layout>
  <div class="container-fluid py-4">
    <div class="row justify-content-center">
      <div class="col-12">
        <h2 class="display-5 text-white text-center text-color">Gli oggetti stampati in 3D dell'anno</h2>
      </div>

      @foreach ($posts as $post)
        <div class="col-12 col-md-3 mb-4">
          <x-card
            :post="$post"
            :title="$post['title']"
          />
        </div>
      @endforeach
    </div>
  </div>
</x-layout>