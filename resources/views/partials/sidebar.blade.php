<div class="card mb-3">
    <div class="card-header bg-dark text-white">Categories</div>
    <ul class="list-group list-group-flush">
        @foreach($categories as $category)
            <li class="list-group-item">{{ $category }}</li>
        @endforeach
    </ul>

    <div class="mt-3">
        <h6>Number pages </h6>
        <ul class="list-group list-group-flush">
            @for($i = 1; $i <= 5; $i++)
                <li class="list-group-item">{{ $i }}</li>
            @endfor
        </ul>
    </div>
</div>
