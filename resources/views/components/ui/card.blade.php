@props(['foto' => '', 'nama' => '', 'deskripsi' => ''])

<div class="card h-100 border-0 shadow-sm">
    <img src="{{ $foto }}" class="card-img-top" alt="{{ $nama }}"
        style="aspect-ratio:1/1; object-fit:cover; object-position:top;">
    <div class="card-body d-flex flex-column">
        <h5 class="card-title fw-bold">{{ $nama }}</h5>
        <p class="card-text small text-body-secondary">{{ $deskripsi }}</p>
        <div class="mt-auto pt-3 border-top d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary">Edit</button>
            <button type="button" class="btn btn-sm btn-outline-danger">Hapus</button>
        </div>
    </div>
</div>
