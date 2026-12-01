<x-layout>
    <x-header maintitle="Detail page" subtitle="A specific product"/>
    <main class="container">
        <section class="row justify-content-center">
            <article class="col-12 col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{$product->title}}</h5>
                        <p class="card-text">{{$product->content}}</p>
                        <p class="card-text">{{$product->price}}€</p>
                    </div>
                </div>
            </article>
        </section>
    </main>
</x-layout>
